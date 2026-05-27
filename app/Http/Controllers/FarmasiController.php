<?php

namespace App\Http\Controllers;

use App\LogFarmasiDetail;
use App\RiwayatPasien;
use App\MasterObat;
use App\Services\DatatableService;
use App\Repositories\LogFarmasiRepository;

use Illuminate\Http\Request;
use App\Helpers\CustomHelpers;
use App\LogFarmasi;
use App\LogResep;
use App\Repositories\NotificationRepository;
use Illuminate\Support\Facades\DB;
use Spipu\Html2Pdf\Html2Pdf;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class FarmasiController extends Controller
{
    public function index()
    {
        $data['app'] = $this->app;
        return view('pages.farmasi.farmasi_list', $data);
    }

    public function report()
    {
        return view('pages.farmasi.report_farmasi');
    }

    public function list(Request $request, DatatableService $datatableService, LogFarmasiRepository $logFarmasiRepository)
    {
        $data = $logFarmasiRepository->getInRangeWithPasien($request->tanggal_awal, $request->tanggal_akhir, $request->filter_pasien, $request->status_finalisasi);

        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function laporanPdf(Request $request, LogFarmasiRepository $logFarmasiRepository)
    {
        $data['data'] = $logFarmasiRepository->getInRangeWithPasien($request->tanggal_awal, $request->tanggal_akhir, $request->filter_pasien, $request->status_finalisasi)->get();
        $data['data']->tanggal_awal     = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->tanggal_akhir    = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->printedBy        = Auth::user()->name;
        $data['data']->printDate        = date('d/m/Y H:i:s', strtotime(now()));
        $filename = "laporan_farmasi".date('ymdHis').".pdf";
        $content        = view('pages.printTemplate.print_laporan_farmasi', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'A4', 'en');
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output($filename);


    }

    public function laporanExcell(Request $request, LogFarmasiRepository $logFarmasiRepository)
    {
        $data = $logFarmasiRepository->getInRangeWithPasien($request->tanggal_awal, $request->tanggal_akhir, $request->filter_pasien, $request->status_finalisasi)->get();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_farmasi_' . date('YmdHis') . '.xlsx"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/template_laporan_farmasi.xlsx'));
        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A9', 'Periode : ' . Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));
        $number         = 1;
        $total_biaya    = 0;
        foreach ($spreadsheet->getActiveSheet()->getRowDimensions() as $rd) {
            $rd->setRowHeight(-1);
        }
        foreach ($data as $content) {
            $row = 10 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->getStyle('A' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->setCellValue('B' . $row, Carbon::parse($content->created_at)->locale('id')->isoFormat('DD-MM-YYYY'));
            $sheet->getStyle('B' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->setCellValue('C' . $row, $content->pendaftaran->pasien->nomor_rm);
            $sheet->getStyle('C' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->setCellValue('D' . $row, $content->pendaftaran->pasien->nama);
            $sheet->getStyle('D' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $namaObat = '';
            $jumlahObat = '';
            $HargaObat = '';
            foreach ($content->logFarmasiDetail as $obat) {
                if ($namaObat == '') {
                    $namaObat .= $obat->nama_obat;
                    $jumlahObat .=$obat->jumlah;
                    $HargaObat .= $obat->harga_jual;
                } else {
                    $namaObat .= PHP_EOL.   $obat->nama_obat;
                    $jumlahObat .= PHP_EOL. $obat->jumlah;
                    $HargaObat .= PHP_EOL.  $obat->harga_jual;
                }
                $total_biaya    = $total_biaya + $obat->harga_jual;
            }
            $sheet->setCellValue('E' . $row, $namaObat);
            $sheet->getStyle('E' . $row)->getAlignment()->setWrapText(true);
            $sheet->setCellValue('F' . $row, $jumlahObat);
            $sheet->getStyle('F' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT)->setWrapText(true);
            $sheet->setCellValue('G' . $row, $HargaObat);
            $sheet->getStyle('G' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT)->setWrapText(true);
            $number++;
        }
        $row = 10 + $number;
        $sheet->mergeCells('A'.$row.':F'.$row);
        $sheet->setCellValue('A'. $row, 'GrandTotal');
        $sheet->getStyle('A'. $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('G'. $row, $total_biaya);
        $sheet->getStyle('A'.$row.':G'.$row)->getFont()->setBold(true);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ],
            ]
        ];
        $sheet->getStyle('A11:G' . $row)->applyFromArray($styleArray);

        if (ob_get_contents()) ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function listAntrian(Request $request, DatatableService $datatableService, LogFarmasiRepository $LogFarmasiRepository)
    {
        $awal = date('Y-m-d', strtotime($request->tanggal_awal));
        $akhir = date('Y-m-d', strtotime($request->tanggal_akhir));
        $data = LogFarmasi::where(DB::raw('LEFT(`log_farmasi`.`created_at`, 10)'), '>=', $awal)
            ->where(DB::raw('LEFT(`log_farmasi`.`created_at`, 10)'), '<=', $akhir)
            ->whereHas('riwayatPasien', function ($query1) {
                $query1->where('log_status', 'Ready');
            })
            ->has('logFarmasiDetail')
            ->with('pendaftaran:id,nomor_pendaftaran,status_pasien')
            ->with('pendaftaran.pasien:id,nomor_rm,nama,kelamin,tanggal_lahir');

        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );

    }

 public function simpanDataObat(Request $request, NotificationRepository $notificationRepository)
    {
        $log_farmasi_id     = $request->log_farmasi_id;
        $total_cost_farmasi = 0;

        try {
            DB::beginTransaction();

            for ($i = 0; $i < $request->totalObat; $i++) {

                $jumlahItem = CustomHelpers::parseNumber($request->jumlah[$i] ?? 0);
                $obatId     = $request->obat_id[$i];

                if ($jumlahItem <= 0) {
                    DB::rollback();
                    return response()->json([
                        'status'  => false,
                        'message' => 'Jumlah obat tidak boleh sama dengan 0'
                    ]);
                }

                // ── Ambil data lengkap dari master_obat beserta relasi ──────
                $masterObat = DB::table('master_obat as mo')
                    ->leftJoin('master_obat_satuan as mos',    'mo.satuan_id',  '=', 'mos.id')
                    ->leftJoin('master_rute_pemberian as mrp', 'mo.rute_id',    '=', 'mrp.id')
                    ->leftJoin('master_sediaan as msd',        'mo.sediaan_id', '=', 'msd.id')
                    ->where('mo.id', $obatId)
                    ->select(
                        'mo.nama_obat',
                        'mo.merek',
                        'mo.dosis',
                        'mo.harga_jual',
                        'mo.satuan_id',
                        'mos.nama_satuan',
                        'mrp.nama_rute as cara_pemberian',
                        'msd.nama_sediaan as sedian_obat'
                    )
                    ->first();

                // ── Ambil aturan_pakai & keterangan dari log_resep_detail (input dokter) ──
                $resepDetail = DB::table('log_resep_detail as lrd')
                    ->join('log_resep as lr', 'lrd.log_resep_id', '=', 'lr.id')
                    ->join('log_farmasi as lf', 'lr.id', '=', 'lf.log_resep_id')
                    ->where('lf.id', $log_farmasi_id)
                    ->where('lrd.obat_id', $obatId)
                    ->select('lrd.aturan_pakai', 'lrd.keterangan', 'lrd.etiket', 'lrd.waktu_pemberian')
                    ->first();

                if (!$masterObat) {
                    DB::rollback();
                    return response()->json([
                        'status'  => false,
                        'message' => "Obat ID {$obatId} tidak ditemukan di master obat"
                    ]);
                }

                // Harga total = harga satuan × jumlah
                $hargaTotal = $masterObat->harga_jual * $jumlahItem;

                // ── Cek apakah sudah pernah disimpan dengan batch ───────────
                $sudahDisimpan = LogFarmasiDetail::where('log_farmasi_id', $log_farmasi_id)
                    ->where('obat_id', $obatId)
                    ->whereNotNull('nomor_batch')
                    ->exists();

                if ($sudahDisimpan) {
                    $total_cost_farmasi += $hargaTotal;
                    continue;
                }

                // ── Ambil distribusi FEFO ────────────────────────────────────
                $batches = DB::table('log_stock_movements')
                    ->select('nomor_batch', 'expired_date', DB::raw('SUM(kuantitas) as sisa_stok'))
                    ->where('master_obat_id', $obatId)
                    ->groupBy('nomor_batch', 'expired_date')
                    ->havingRaw('SUM(kuantitas) > 0')
                    ->orderBy('expired_date', 'asc')
                    ->get();

                $totalStokTersedia = $batches->sum('sisa_stok');

                if ($totalStokTersedia < $jumlahItem) {
                    DB::rollback();
                    return response()->json([
                        'status'  => false,
                        'message' => "Stok {$masterObat->nama_obat} tidak mencukupi. Dibutuhkan: {$jumlahItem}, tersedia: {$totalStokTersedia}"
                    ]);
                }

                // ── Hapus detail lama tanpa batch (dari resepan) ─────────────
                LogFarmasiDetail::where('log_farmasi_id', $log_farmasi_id)
                    ->where('obat_id', $obatId)
                    ->whereNull('nomor_batch')
                    ->delete();

                // ── Loop tiap batch FEFO, buat detail + potong stok ──────────
                $sisaAmbil = $jumlahItem;

                foreach ($batches as $batch) {
                    if ($sisaAmbil <= 0) break;

                    $ambil       = min($sisaAmbil, (int) $batch->sisa_stok);
                    $expiredDate = substr($batch->expired_date, 0, 10);

                    // Harga proporsional per batch
                    $hargaBatch = round(($ambil / $jumlahItem) * $hargaTotal);

                    // 1. Simpan detail per batch
                    // dosis, merek, satuan, cara_pemberian, sediaan → dari master_obat
                    // aturan_pakai, keterangan, etiket, waktu_pemberian → dari form (input apoteker)
                    $detail = LogFarmasiDetail::create([
                        'log_farmasi_id'  => $log_farmasi_id,
                        'obat_id'         => $obatId,
                        'tipe'            => 'NC',
                        // dari master_obat
                        'nama_obat'       => $masterObat->nama_obat,
                        'merek'           => $masterObat->merek,
                        'sedian_obat'     => $masterObat->sedian_obat,
                        'satuan_id'       => $masterObat->satuan_id,
                        'nama_satuan'     => $masterObat->nama_satuan,
                        'dosis'           => $masterObat->dosis,       // angka dari master_obat.dosis
                        'cara_pemberian'  => $masterObat->cara_pemberian, // dari master_rute_pemberian
                        // dari log_resep_detail (input dokter saat peresepan)
                        'aturan_pakai'    => $resepDetail->aturan_pakai    ?? null,
                        'keterangan'      => $resepDetail->keterangan      ?? null,
                        'etiket'          => $resepDetail->etiket          ?? null,
                        'waktu_pemberian' => $resepDetail->waktu_pemberian ?? null,
                        // batch & stok
                        'jumlah'          => $ambil,
                        'harga_jual'      => $hargaBatch,
                        'nomor_batch'     => $batch->nomor_batch,
                        'expired_date'    => $expiredDate,
                    ]);

                    // 2. Potong stok
                    $stokSblm = \App\LogStockMovement::where('master_obat_id', $obatId)
                        ->where('nomor_batch',  $batch->nomor_batch)
                        ->where('expired_date', $expiredDate)
                        ->sum('kuantitas');

                    \App\LogStockMovement::create([
                        'master_obat_id'   => $obatId,
                        'nomor_batch'      => $batch->nomor_batch,
                        'expired_date'     => $expiredDate,
                        'tipe_pergerakan'  => 'penjualan',
                        'referensi_id'     => $detail->id,
                        'referensi_type'   => 'App\LogFarmasiDetail',
                        'kuantitas'        => -abs($ambil),
                        'stock_sebelumnya' => $stokSblm,
                        'stock_setelahnya' => $stokSblm - abs($ambil),
                        'created_by'       => auth()->id() ?? 1,
                    ]);

                    $sisaAmbil -= $ambil;
                }

                $total_cost_farmasi += $hargaTotal;
            }

            // ── Update status & total cost ───────────────────────────────────
            RiwayatPasien::where('id', $request->riwayatPasienId)
                ->update([
                    'log_status' => $request->status,
                    'total_cost' => CustomHelpers::parseNumber($total_cost_farmasi),
                ]);

            if ($request->status == 'Done') {
                $notificationRepository->readBy('Farmasi', $log_farmasi_id);
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Data berhasil disimpan'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }
    
    public function pdfResep($id)
    {
        $data['data']   = LogResep::where('log_pendaftaran_id', $id)->first();
        if($data['data']==null) {
            return '<h1>Data Resep belum ada.</h1>';
        }
        $info = null;
        if ($data['data']->getInformation != null) {
            $info = json_decode($data['data']->getInformation->information, true);
        }
        $data['info']   = $info;
        $content        = view('pages.resep.pdf_resep', $data)->render();
        $html2pdf       = new Html2Pdf('P', array(165, 215), 'en',  false, 'UTF-8', array(4, 2, 4, 2));
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }

    
}
