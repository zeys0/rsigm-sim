<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

use App\LogStockMovement;
use App\MasterObat;
use App\MasterObatKategori;
use App\Services\FEFOService;

class LogStockMovementController extends Controller
{
    public function index()
    {
        $obatList     = MasterObat::get();
        $kategoriList = MasterObatKategori::get();
        return view('pages.obat.data_stock_opname', compact('obatList', 'kategoriList'));
    }

    public function data(Request $request)
    {
        $data = DB::table('log_stock_movements as lsm')
            ->join('master_obat as mo',               'lsm.master_obat_id', '=', 'mo.id')
            ->leftJoin('master_obat_satuan as mos',   'mo.satuan_id',       '=', 'mos.id')
            ->leftJoin('master_obat_kategori as mok', 'mo.kategori_id',     '=', 'mok.id')
            ->leftJoin('log_pembelian_detail as lpd', function ($join) {
                $join->on('lsm.master_obat_id', '=', 'lpd.master_obat_id')
                     ->on('lsm.nomor_batch',    '=', 'lpd.nomor_batch')
                     ->on('lsm.expired_date',   '=', 'lpd.expired_date');
            })
            ->leftJoin('log_pembelian as lp',             'lpd.pembelian_id', '=', 'lp.id')
            ->leftJoin('master_obat_supplier as mosup',   'lp.supplier_id',   '=', 'mosup.id')
            ->select(
                'lsm.master_obat_id',
                'lsm.nomor_batch',
                'lsm.expired_date',
                'mo.nama_obat',
                'mo.merek',
                'mos.nama_satuan',
                'mok.nama_kategori',
                'mosup.nama_supplier',

                // Stok per kombinasi obat + batch + expired_date
                DB::raw('SUM(lsm.kuantitas) as jumlah_batch'),

                // Total stok seluruh batch & expired per obat + merek
                DB::raw('(
                    SELECT SUM(lsm2.kuantitas)
                    FROM log_stock_movements lsm2
                    INNER JOIN master_obat mo2 ON lsm2.master_obat_id = mo2.id
                    WHERE mo2.nama_obat = mo.nama_obat
                      AND mo2.merek    = mo.merek
                ) as total_stok'),

                DB::raw('MAX(lsm.created_at) as last_update'),

                // expired_date diambil langsung dari kolom lsm (sudah ada di GROUP BY)
                DB::raw('DATE_FORMAT(lsm.expired_date, "%Y-%m-%d") as expired_date_fmt')
            )
            ->groupBy(
                'lsm.master_obat_id',
                'lsm.nomor_batch',
                'lsm.expired_date',
                'mo.nama_obat',
                'mo.merek',
                'mos.nama_satuan',
                'mok.nama_kategori',
                'mosup.nama_supplier'
            );

        if ($request->filter_stock == 'tersedia') {
            $data->havingRaw('SUM(lsm.kuantitas) > 0');
        }

        if ($request->filter_stock == 'kosong') {
            $data->havingRaw('SUM(lsm.kuantitas) <= 0');
        }

        return Datatables::of($data)
            ->addColumn('action', function ($row) {
                $supplier    = $row->nama_supplier ?? '-';
                $expiredDate = $row->expired_date  ?? '';
                return '
                    <div class="btn-group">
                        <button type="button"
                            class="btn btn-success btn-xs btn-update-opname"
                            title="Update Stock Opname"
                            data-obat-id="'      . $row->master_obat_id . '"
                            data-batch="'        . $row->nomor_batch    . '"
                            data-expired-date="' . $expiredDate         . '"
                            data-nama-obat="'    . $row->nama_obat      . '"
                            data-merek="'        . $row->merek          . '"
                            data-supplier="'     . $supplier            . '"
                            data-stok="'         . $row->jumlah_batch   . '"
                            ><i class="fas fa-edit"></i>
                        </button>
                    </div>';
            })
            ->editColumn('expired_date', function ($row) {
                return $row->expired_date ? substr($row->expired_date, 0, 10) : '-';
            })
            ->addIndexColumn()
            ->make(true);
    }

    // Riwayat pergerakan stok per obat + batch + expired_date

    public function riwayat(Request $request)
    {
        $this->validate($request, [
            'master_obat_id' => 'required',
            'nomor_batch'    => 'required',
            'expired_date'   => 'required|date',
        ]);

        $data = LogStockMovement::with('user:id,name')
                    ->where('master_obat_id', $request->master_obat_id)
                    ->where('nomor_batch',    $request->nomor_batch)
                    ->where('expired_date',   $request->expired_date)
                    ->orderBy('created_at', 'desc');

        return Datatables::of($data)->addIndexColumn()->make(true);
    }

    // Hitung stok terkini per obat + batch + expired_date (AJAX)

    public function stokTerkini(Request $request)
    {
        $this->validate($request, [
            'master_obat_id' => 'required',
            'nomor_batch'    => 'required',
            'expired_date'   => 'required|date',
        ]);

        $stok = LogStockMovement::where('master_obat_id', $request->master_obat_id)
                    ->where('nomor_batch',  $request->nomor_batch)
                    ->where('expired_date', $request->expired_date)
                    ->sum('kuantitas');

        return response()->json([
            'status'         => true,
            'master_obat_id' => $request->master_obat_id,
            'nomor_batch'    => $request->nomor_batch,
            'expired_date'   => $request->expired_date,
            'stok_terkini'   => $stok,
        ]);
    }

    /**
     * GET admin/stock/batches/{obat_id}
     *
     * Mengembalikan daftar batch tersedia untuk satu obat,
     * diurutkan FEFO (expired terdekat dulu).
     * Dipanggil via AJAX loadBatch() di halaman farmasi (untuk dropdown batch racik).
     */
    public function getBatchesByObat($obat_id)
    {
        $fefoService = new FEFOService();
        $batches     = $fefoService->getAvailableBatches($obat_id);

        return response()->json($batches);
    }

    /**
     * GET admin/stock/fefo-preview?obat_id=X&jumlah=Y
     *
     * Menghitung distribusi FEFO untuk jumlah yang diminta
     * dan mengembalikan detail per batch (nomor_batch, expired_date, sisa_stok, akan_diambil).
     * Dipanggil via AJAX loadFefoPreview() di halaman farmasi (untuk preview obat non-racik).
     */
    public function fefoPreview(Request $request)
    {
        $this->validate($request, [
            'obat_id' => 'required|integer',
            'jumlah'  => 'required|numeric|min:1',
        ]);

        $fefoService = new FEFOService();
        $result      = $fefoService->calculateDistribution(
            $request->obat_id,
            $request->jumlah
        );

        return response()->json($result);
    }
}