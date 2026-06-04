<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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

        
        if ($request->filled('search') && isset($request->search['value'])) {
            $keyword = $request->search['value'];
            $data->where(function ($q) use ($keyword) {
                $q->where('mo.nama_obat',      'like', "%{$keyword}%")
                ->orWhere('mo.merek',        'like', "%{$keyword}%")
                ->orWhere('lsm.nomor_batch', 'like', "%{$keyword}%");
            });
        }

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

    /**
     * GET admin/stock/export
     *
     * Export data stock opname ke Excel menggunakan template.
     * Parameter GET (opsional):
     *   - filter_stock    : 'tersedia' | 'kosong'
     *   - filter_obat     : master_obat_id
     *   - filter_kategori : kategori_id
     */
    public function export(Request $request)
    {
        // 1. Bangun query (identik dengan data(), tanpa DataTables)
        $query = DB::table('log_stock_movements as lsm')
            ->join('master_obat as mo',               'lsm.master_obat_id', '=', 'mo.id')
            ->leftJoin('master_obat_satuan as mos',   'mo.satuan_id',       '=', 'mos.id')
            ->leftJoin('master_obat_kategori as mok', 'mo.kategori_id',     '=', 'mok.id')
            ->leftJoin('log_pembelian_detail as lpd', function ($join) {
                $join->on('lsm.master_obat_id', '=', 'lpd.master_obat_id')
                     ->on('lsm.nomor_batch',    '=', 'lpd.nomor_batch')
                     ->on('lsm.expired_date',   '=', 'lpd.expired_date');
            })
            ->leftJoin('log_pembelian as lp',           'lpd.pembelian_id', '=', 'lp.id')
            ->leftJoin('master_obat_supplier as mosup', 'lp.supplier_id',   '=', 'mosup.id')
            ->select(
                'lsm.master_obat_id',
                'lsm.nomor_batch',
                'lsm.expired_date',
                'mo.nama_obat',
                'mo.merek',
                'mos.nama_satuan',
                'mok.nama_kategori',
                'mosup.nama_supplier',
                DB::raw('SUM(lsm.kuantitas) as jumlah_batch'),
                DB::raw('(
                    SELECT SUM(lsm2.kuantitas)
                    FROM log_stock_movements lsm2
                    INNER JOIN master_obat mo2 ON lsm2.master_obat_id = mo2.id
                    WHERE mo2.nama_obat = mo.nama_obat
                      AND mo2.merek    = mo.merek
                ) as total_stok'),
                DB::raw('MAX(lsm.created_at) as last_update'),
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
            )
            ->orderBy('mo.nama_obat', 'asc')
            ->orderBy('mo.merek',     'asc');

        // 2. Filter opsional
        if ($request->filter_stock === 'tersedia') {
            $query->havingRaw('SUM(lsm.kuantitas) > 0');
        }

        if ($request->filter_stock === 'kosong') {
            $query->havingRaw('SUM(lsm.kuantitas) <= 0');
        }

        if ($request->filled('filter_obat')) {
            $query->where('lsm.master_obat_id', $request->filter_obat);
        }

        if ($request->filled('filter_kategori')) {
            $query->where('mo.kategori_id', $request->filter_kategori);
        }

        $rows = $query->get();

        // 3. Load template Excel
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(
            public_path('template/template_laporan_stock_opname.xlsx')
        );
        $sheet = $spreadsheet->setActiveSheetIndex(0);

        // 4. Tulis periode di A9
        $sheet->setCellValue('A9', 'Periode : ' . Carbon::now()->locale('id')->isoFormat('Do MMMM YYYY'));

        // 5. Isi baris data mulai row 11
        // Kolom: A=No | B=Tanggal | C=Nama Barang | D=Merek | E=No Batch
        //        F=Jumlah | G=Total Stock | H=Satuan | I=Kategori | J=Exp Date | K=Supplier
        $number = 1;

        foreach ($rows as $content) {
            $row = 10 + $number;

            $sheet->setCellValue('A' . $row, $number);
            $sheet->getStyle('A' . $row)->getAlignment()
                  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                  ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            $tanggal = $content->last_update
                ? Carbon::parse($content->last_update)->locale('id')->isoFormat('DD-MM-YYYY')
                : '-';
            $sheet->setCellValue('B' . $row, $tanggal);
            $sheet->getStyle('B' . $row)->getAlignment()
                  ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            $sheet->setCellValue('C' . $row, $content->nama_obat ?? '-');
            $sheet->getStyle('C' . $row)->getAlignment()
                  ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            $sheet->setCellValue('D' . $row, $content->merek ?? '-');
            $sheet->getStyle('D' . $row)->getAlignment()
                  ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            $sheet->setCellValue('E' . $row, $content->nomor_batch ?? '-');
            $sheet->getStyle('E' . $row)->getAlignment()
                  ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            $sheet->setCellValue('F' . $row, $content->jumlah_batch ?? 0);
            $sheet->getStyle('F' . $row)->getAlignment()
                  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT)
                  ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            $sheet->setCellValue('G' . $row, $content->total_stok ?? 0);
            $sheet->getStyle('G' . $row)->getAlignment()
                  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT)
                  ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            $sheet->setCellValue('H' . $row, $content->nama_satuan ?? '-');
            $sheet->getStyle('H' . $row)->getAlignment()
                  ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            $sheet->setCellValue('I' . $row, $content->nama_kategori ?? '-');
            $sheet->getStyle('I' . $row)->getAlignment()
                  ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            $expDate = $content->expired_date
                ? substr($content->expired_date, 0, 10)
                : '-';
            $sheet->setCellValue('J' . $row, $expDate);
            $sheet->getStyle('J' . $row)->getAlignment()
                  ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                  ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            $sheet->setCellValue('K' . $row, $content->nama_supplier ?? '-');
            $sheet->getStyle('K' . $row)->getAlignment()
                  ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

            $number++;
        }

        // 6. Border semua baris data
        if ($number > 1) {
            $lastDataRow = 10 + ($number - 1);
            $sheet->getStyle('A11:K' . $lastDataRow)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    ],
                ],
            ]);
        }

        // 7. Reset row height supaya konten tidak terpotong
        foreach ($spreadsheet->getActiveSheet()->getRowDimensions() as $rd) {
            $rd->setRowHeight(-1);
        }

        // 8. Stream ke browser
        $filename = 'laporan_stock_opname_' . date('YmdHis') . '.xlsx';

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