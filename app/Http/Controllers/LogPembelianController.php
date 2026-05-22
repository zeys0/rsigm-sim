<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

use App\LogPembelian;
use App\LogPembelianDetail;
use App\LogStockMovement;
use App\MasterObat;
use App\MasterObatSupplier;

class LogPembelianController extends Controller
{
    public function index()
    {
        $supplierList   = MasterObatSupplier::get();
        $obatList       = MasterObat::get();
        return view('pages.obat.data_pembelian', compact('supplierList', 'obatList'));
    }

    public function create(Request $request)
    {
        $this->validate(
            $request,
            [
                'nomor_invoice'               => 'required|unique:log_pembelian,nomor_invoice',
                'tanggal_pembelian'           => 'required',
                'tanggal_jatuh_tempo'         => 'nullable|date',
                'jenis_pembayaran'            => 'required',
                'supplier_id'                 => 'required',
                'detail'                      => 'required|array|min:1',
                'detail.*.master_obat_id'     => 'required',
                'detail.*.nomor_batch'        => 'required',
                'detail.*.expired_date'       => 'required',
                'detail.*.jumlah'             => 'required',
                'detail.*.harga_beli'         => 'required',
            ]
        );

        try {
            DB::transaction(function () use ($request) {
                // 1. Simpan header pembelian
                $pembelian = LogPembelian::create([
                    'nomor_invoice'       => $request->nomor_invoice,
                    'tanggal_pembelian'   => $request->tanggal_pembelian,
                    'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
                    'jenis_pembayaran'    => $request->jenis_pembayaran,
                    'supplier_id'         => $request->supplier_id,
                    'total_nilai'         => collect($request->detail)->sum(function ($d) {
                        return $d['jumlah'] * $d['harga_beli'];
                    }),
                    'created_by'          => auth()->id(),
                ]);

                // 2. Simpan detail + stock movement per item
                foreach ($request->detail as $item) {
                    // Simpan detail pembelian
                    $detail = LogPembelianDetail::create([
                        'pembelian_id'   => $pembelian->id,
                        'master_obat_id' => $item['master_obat_id'],
                        'nomor_batch'    => $item['nomor_batch'],
                        'expired_date'   => $item['expired_date'],
                        'jumlah'         => $item['jumlah'],
                        'harga_beli'     => $item['harga_beli'],
                        'notes'          => $item['notes'] ?? null,
                    ]);

                    // Hitung stok sebelumnya berdasarkan obat + batch + expired_date
                    // Dengan expired_date, batch yang sama tapi exp berbeda dihitung terpisah
                    $stockSebelumnya = LogStockMovement::where('master_obat_id', $item['master_obat_id'])
                                        ->where('nomor_batch', $item['nomor_batch'])
                                        ->where('expired_date', $item['expired_date'])
                                        ->sum('kuantitas');

                    // Simpan stock movement
                    LogStockMovement::create([
                        'master_obat_id'   => $item['master_obat_id'],
                        'nomor_batch'      => $item['nomor_batch'],
                        'expired_date'     => $item['expired_date'],
                        'tipe_pergerakan'  => 'pembelian',
                        'referensi_id'     => $detail->id,
                        'referensi_type'   => 'App\\LogPembelianDetail',
                        'kuantitas'        => $item['jumlah'],
                        'stock_sebelumnya' => $stockSebelumnya,
                        'stock_setelahnya' => $stockSebelumnya + $item['jumlah'],
                        'notes'            => $item['notes'] ?? null,
                        'created_by'       => auth()->id(),
                    ]);
                }
            });

            $response = [
                'status'  => true,
                'message' => 'Simpan data sukses.'
            ];
        } catch (\Exception $e) {
            $response = [
                'status'  => false,
                'message' => 'Simpan data gagal. ' . $e->getMessage()
            ];
        }

        return response()->json($response);
    }

    public function data(Request $request)
    {
        $data = LogPembelian::with('supplier:id,nama_supplier')
                ->with('user:id,name')
                ->withCount('detail')
                ->when($request->tanggal_awal && $request->tanggal_akhir, function ($q) use ($request) {
                    $q->whereBetween('tanggal_pembelian', [
                        $request->tanggal_awal,
                        $request->tanggal_akhir
                    ]);
                });

        return Datatables::of($data)
            ->addColumn('action', function ($data) {
                return '<div class="btn-group">
                            <button id="btn-detail" class="btn btn-xs btn-info"
                                data-id="'      . $data->id            . '"
                                data-invoice="' . $data->nomor_invoice . '"
                                ><i class="icon-eye"></i></button>
                        </div>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    // Tampilkan detail item per invoice
    public function detail(Request $request)
    {
        $this->validate($request, ['id' => 'required']);

        $data = LogPembelianDetail::with('obat:id,nama_obat,merek')
                    ->where('pembelian_id', $request->id)
                    ->get();

        return response()->json($data);
    }
}