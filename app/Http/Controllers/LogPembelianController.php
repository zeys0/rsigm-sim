<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

use App\LogPembelian;
use App\LogPembelianDetail;
use App\LogStockMovement;
use App\MasterObat;
use App\MasterObatSupplier;

class LogPembelianController extends Controller
{
    public function index()
    {
        $supplierList = MasterObatSupplier::get();

        $obatList = MasterObat::leftJoin('master_obat_satuan', 'master_obat.satuan_id', '=', 'master_obat_satuan.id')
                        ->select(
                            'master_obat.id',
                            'master_obat.nama_obat',
                            'master_obat.merek',
                            'master_obat_satuan.nama_satuan'
                        )
                        ->get();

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
                    $detail = LogPembelianDetail::create([
                        'pembelian_id'   => $pembelian->id,
                        'master_obat_id' => $item['master_obat_id'],
                        'nomor_batch'    => $item['nomor_batch'],
                        'expired_date'   => $item['expired_date'],
                        'jumlah'         => $item['jumlah'],
                        'harga_beli'     => $item['harga_beli'],
                        'notes'          => $item['notes'] ?? null,
                    ]);

                    $stockSebelumnya = LogStockMovement::where('master_obat_id', $item['master_obat_id'])
                                        ->where('nomor_batch', $item['nomor_batch'])
                                        ->where('expired_date', $item['expired_date'])
                                        ->sum('kuantitas');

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

        $data = LogPembelianDetail::with(['obat' => function ($q) {
                        $q->select('master_obat.id', 'master_obat.nama_obat', 'master_obat.merek', 'master_obat_satuan.nama_satuan')
                          ->leftJoin('master_obat_satuan', 'master_obat.satuan_id', '=', 'master_obat_satuan.id');
                    }])
                    ->where('pembelian_id', $request->id)
                    ->get();

        return response()->json($data);
    }

    public function export(Request $request)
    {
        // 1. Ambil semua invoice sesuai filter, eager-load relasi yang dibutuhkan
        $invoices = LogPembelian::with([
                        'supplier:id,nama_supplier',
                        'user:id,name',
                        'detail.obat' => function ($q) {
                            $q->select('master_obat.id', 'master_obat.nama_obat', 'master_obat.merek')
                            ->leftJoin('master_obat_satuan', 'master_obat.satuan_id', '=', 'master_obat_satuan.id')
                            ->addSelect('master_obat_satuan.nama_satuan');
                        },
                    ])
                    ->when($request->filled('tanggal_awal') && $request->filled('tanggal_akhir'), function ($q) use ($request) {
                        $q->whereBetween('tanggal_pembelian', [
                            $request->tanggal_awal,
                            $request->tanggal_akhir,
                        ]);
                    })
                    ->orderBy('tanggal_pembelian', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();

        // 2. Load template
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(
            public_path('template/template_laporan_pembelian.xlsx')
        );
        $sheet = $spreadsheet->setActiveSheetIndex(0);

        // 3. Definisi style border + font untuk baris data
        $borderStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color'       => ['argb' => 'FF000000'],
                ],
            ],
            'font' => [
                'name' => 'Arial',
                'size' => 9,
            ],
        ];

        // 4. Isi periode (C11)
        $periodeText = '';
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $periodeText = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('D MMMM YYYY')
                        . ' s.d '
                        . Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('D MMMM YYYY');
        } else {
            $periodeText = 'Semua Periode';
        }
        $sheet->setCellValue('C11', $periodeText);

        // 5. Isi data mulai row 14
        // Kolom (sesuai template):
        // A=No | B=Tgl Pembelian | C=Tgl Jatuh Tempo | D=No. Invoice | E=Supplier
        // F=Nama Barang | G=Merk | H=No. Batch | I=Expired Date
        // J=Jumlah | K=Satuan | L=Harga Beli | M=Jenis Pembayaran

        $startRow = 14;
        $no       = 1;

        foreach ($invoices as $invoice) {
            $tglPembelian    = $invoice->tanggal_pembelian
                ? Carbon::parse($invoice->tanggal_pembelian)->format('d-m-Y')
                : '-';
            $tglJatuhTempo   = $invoice->tanggal_jatuh_tempo
                ? Carbon::parse($invoice->tanggal_jatuh_tempo)->format('d-m-Y')
                : '-';
            $supplier        = $invoice->supplier->nama_supplier ?? '-';
            $jenisPembayaran = $invoice->jenis_pembayaran ?? '-';
            $nomorInvoice    = $invoice->nomor_invoice;

            foreach ($invoice->detail as $item) {
                $namaObat = $item->obat->nama_obat  ?? '-';
                $merek    = $item->obat->merek       ?? '-';
                $satuan   = $item->obat->nama_satuan ?? '-';
                $expDate  = $item->expired_date
                    ? Carbon::parse($item->expired_date)->format('d-m-Y')
                    : '-';

                $sheet->setCellValue('A' . $startRow, $no);
                $sheet->setCellValue('B' . $startRow, $tglPembelian);
                $sheet->setCellValue('C' . $startRow, $tglJatuhTempo);
                $sheet->setCellValue('D' . $startRow, $nomorInvoice);
                $sheet->setCellValue('E' . $startRow, $supplier);
                $sheet->setCellValue('F' . $startRow, $namaObat);
                $sheet->setCellValue('G' . $startRow, $merek);
                $sheet->setCellValue('H' . $startRow, $item->nomor_batch);
                $sheet->setCellValue('I' . $startRow, $expDate);
                $sheet->setCellValue('J' . $startRow, $item->jumlah);
                $sheet->setCellValue('K' . $startRow, $satuan);
                $sheet->setCellValue('L' . $startRow, $item->harga_beli);
                $sheet->setCellValue('M' . $startRow, $jenisPembayaran);

                // Apply border ke seluruh kolom A-M pada baris ini
                $sheet->getStyle('A' . $startRow . ':M' . $startRow)
                    ->applyFromArray($borderStyle);

                $no++;
                $startRow++;
            }
        }

        // 6. Stream ke browser
        $filename = 'laporan_pembelian_' . date('YmdHis') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        if (ob_get_contents()) {
            ob_end_clean();
        }

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
