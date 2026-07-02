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
use App\Repositories\MedicationDispenseRepository;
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
        $data['data'] = $logFarmasiRepository
            ->getInRangeWithPasien(
                $request->tanggal_awal,
                $request->tanggal_akhir,
                $request->filter_pasien,
                $request->status_finalisasi
            )
            ->with([
                'logFarmasiDetail',
                'logFarmasiDetail.racikan_komponen',
                'logResep.dokter:id,name',
                'pendaftaran.masterUnit:id,unit',
            ])
            ->get();

        $data['data']->tanggal_awal  = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->tanggal_akhir = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->printedBy     = Auth::user()->name;
        $data['data']->printDate     = date('d/m/Y H:i:s', strtotime(now()));

        $filename = "laporan_farmasi" . date('ymdHis') . ".pdf";
        $content  = view('pages.printTemplate.print_laporan_farmasi', $data)->render();
        $html2pdf = new Html2Pdf('P', 'A4', 'en');
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output($filename);
    }

    public function laporanExcell(Request $request, LogFarmasiRepository $logFarmasiRepository)
    {
        $data = $logFarmasiRepository->getInRangeWithPasien($request->tanggal_awal, $request->tanggal_akhir, $request->filter_pasien, $request->status_finalisasi)
            ->with(['logFarmasiDetail', 'logFarmasiDetail.racikan_komponen'])
            ->get();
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

            $obatIdDalamRacikan = [];
            foreach ($content->logFarmasiDetail as $obat) {
                if ($obat->tipe === 'EP') {
                    $ids = \App\LogFarmasiRacikanDetail::where('log_farmasi_detail_id', $obat->id)
                        ->pluck('obat_id')
                        ->toArray();
                    $obatIdDalamRacikan = array_merge($obatIdDalamRacikan, $ids);
                }
            }
            $obatIdDalamRacikan = array_unique($obatIdDalamRacikan);

            foreach ($content->logFarmasiDetail as $obat) {

                if ($obat->tipe === 'SD') continue;
                if ($obat->tipe === 'NC' && in_array($obat->obat_id, $obatIdDalamRacikan)) continue;

                $rowItems = []; // array of ['nama' => ..., 'jumlah' => ..., 'harga' => ...]

                if ($obat->tipe === 'EP') {
                    $komponenRacikan = \App\LogFarmasiRacikanDetail::where('log_farmasi_detail_id', $obat->id)
                        ->join('master_obat', 'log_farmasi_racikan_detail.obat_id', '=', 'master_obat.id')
                        ->leftJoin('master_obat_satuan', 'master_obat.satuan_id', '=', 'master_obat_satuan.id')
                        ->select(
                            'log_farmasi_racikan_detail.jumlah',
                            'log_farmasi_racikan_detail.harga_jual as harga_per_satuan',
                            'master_obat.nama_obat as nama_komponen',
                            'master_obat_satuan.nama_satuan'
                        )
                        ->get();

                    // Baris header racikan
                    $hargaRacikan = ($obat->harga_jual > 0)
                        ? $obat->harga_jual
                        : $komponenRacikan->sum(function ($k) {
                            return ($k->jumlah ?? 0) * ($k->harga_per_satuan ?? 0);
                          });

                    $rowItems[] = [
                        'nama'   => $obat->nama_obat,
                        'jumlah' => $obat->jumlah . ' paket',
                        'harga'  => $hargaRacikan,
                    ];

                    // Baris per komponen racikan
                    foreach ($komponenRacikan as $k) {
                        $satuan = $k->nama_satuan ?? '';
                        $rowItems[] = [
                            'nama'   => '  ↳ ' . $k->nama_komponen . ' (' . $satuan . ')',
                            'jumlah' => $k->jumlah,
                            'harga'  => ($k->jumlah ?? 0) * ($k->harga_per_satuan ?? 0),
                        ];
                    }
                } else {
                    $rowItems[] = [
                        'nama'   => $obat->nama_obat,
                        'jumlah' => $obat->jumlah,
                        'harga'  => $obat->harga_jual * $obat->jumlah,
                    ];
                }

                foreach ($rowItems as $item) {
                    $row = 10 + $number;

                    // A: No
                    $sheet->setCellValue('A' . $row, $number);
                    $sheet->getStyle('A' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

                    // B: Tanggal
                    $sheet->setCellValue('B' . $row, Carbon::parse($content->created_at)->locale('id')->isoFormat('DD-MM-YYYY'));
                    $sheet->getStyle('B' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

                    // C: No. Resep
                    $sheet->setCellValue('C' . $row, $content->no_resep ?? '-');
                    $sheet->getStyle('C' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

                    // D: No. RM
                    $sheet->setCellValue('D' . $row, $content->pendaftaran->pasien->nomor_rm ?? '-');
                    $sheet->getStyle('D' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

                    // E: Nama Pasien
                    $sheet->setCellValue('E' . $row, $content->pendaftaran->pasien->nama ?? '-');
                    $sheet->getStyle('E' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

                    // F: Dokter
                    $sheet->setCellValue('F' . $row, optional(optional($content->logResep)->dokter)->name ?? '-');
                    $sheet->getStyle('F' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

                    // G: Unit
                    $sheet->setCellValue('G' . $row, optional($content->pendaftaran->masterUnit)->unit ?? '-');
                    $sheet->getStyle('G' . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

                    // H: Nama Obat
                    $sheet->setCellValue('H' . $row, $item['nama']);
                    $sheet->getStyle('H' . $row)->getAlignment()->setWrapText(true)->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);

                    // I: Jumlah
                    $sheet->setCellValue('I' . $row, $item['jumlah']);
                    $sheet->getStyle('I' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT)->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);

                    // J: Harga Obat
                    $sheet->setCellValue('J' . $row, $item['harga']);
                    $sheet->getStyle('J' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT)->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);

                    $total_biaya += $item['harga'];
                    $number++;
                }
            }
        }

        // Grand Total — merge A:I, nilai di J
        $row = 10 + $number;
        $sheet->mergeCells('A'.$row.':I'.$row);
        $sheet->setCellValue('A'. $row, 'Grand Total');
        $sheet->getStyle('A'. $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('J'. $row, $total_biaya);
        $sheet->getStyle('A'.$row.':J'.$row)->getFont()->setBold(true);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ],
            ]
        ];
        $sheet->getStyle('A11:J' . $row)->applyFromArray($styleArray);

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
            ->with('pendaftaran:id,nomor_pendaftaran,status_pasien,tipe,unit_id')
            ->with('pendaftaran.masterUnit:id,unit')
            ->with('pendaftaran.pasien:id,nomor_rm,nama,kelamin,tanggal_lahir')
            ->with('logResep.dokter:id,name');

        return $datatableService->logTransaction(
            $data,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );
    }

    public function simpanSemuaObat(Request $request, NotificationRepository $notificationRepository)
    {
        $log_farmasi_id     = $request->log_farmasi_id;
        $total_cost_farmasi = 0;

        try {
            DB::beginTransaction();

            $obatIds   = $request->obat_id   ?? [];
            $jumlahArr = $request->jumlah    ?? [];
            $totalObat = (int) $request->totalObat;

            for ($i = 0; $i < $totalObat; $i++) {
                $obatId     = $obatIds[$i]   ?? null;
                $jumlahItem = CustomHelpers::parseNumber($jumlahArr[$i] ?? 0);

                if (is_null($obatId) || $obatId === '' || (int)$obatId === 0) continue;

                if ($jumlahItem <= 0) {
                    DB::rollback();
                    return response()->json([
                        'status'  => false,
                        'message' => 'Jumlah obat tidak boleh sama dengan 0'
                    ]);
                }

                $masterObat = DB::table('master_obat as mo')
                    ->leftJoin('master_obat_satuan as mos',    'mo.satuan_id',  '=', 'mos.id')
                    ->leftJoin('master_rute_pemberian as mrp', 'mo.rute_id',    '=', 'mrp.id')
                    ->leftJoin('master_sediaan as msd',        'mo.sediaan_id', '=', 'msd.id')
                    ->where('mo.id', $obatId)
                    ->select(
                        'mo.nama_obat', 'mo.merek', 'mo.dosis', 'mo.harga_jual', 'mo.satuan_id',
                        'mos.nama_satuan', 'mrp.nama_rute as cara_pemberian', 'msd.nama_sediaan as sedian_obat'
                    )
                    ->first();

                $resepDetail = DB::table('log_resep_detail as lrd')
                    ->join('log_resep as lr', 'lrd.log_resep_id', '=', 'lr.id')
                    ->join('log_farmasi as lf', 'lr.id', '=', 'lf.log_resep_id')
                    ->where('lf.id', $log_farmasi_id)
                    ->where('lrd.obat_id', $obatId)
                    ->whereNull('lrd.racikan_reference')
                    ->select('lrd.aturan_pakai', 'lrd.keterangan', 'lrd.etiket', 'lrd.waktu_pemberian')
                    ->first();

                if (!$masterObat) {
                    DB::rollback();
                    return response()->json([
                        'status'  => false,
                        'message' => "Obat ID {$obatId} tidak ditemukan di master obat"
                    ]);
                }

                $hargaTotal = $masterObat->harga_jual * $jumlahItem;

                $sudahDisimpan = LogFarmasiDetail::where('log_farmasi_id', $log_farmasi_id)
                    ->where('obat_id', $obatId)
                    ->where('tipe', 'NC')
                    ->whereNotNull('nomor_batch')
                    ->exists();

                if ($sudahDisimpan) {
                    $total_cost_farmasi += $hargaTotal;
                    continue;
                }

                $batches = DB::table('log_stock_movements')
                    ->select('nomor_batch', 'expired_date', DB::raw('SUM(kuantitas) as sisa_stok'))
                    ->where('master_obat_id', $obatId)
                    ->whereRaw('DATE(expired_date) >= CURDATE()')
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

                LogFarmasiDetail::where('log_farmasi_id', $log_farmasi_id)
                    ->where('obat_id', $obatId)
                    ->where('tipe', 'NC')
                    ->where(function($q) {
                        $q->whereNull('nomor_batch')->orWhere('nomor_batch', '');
                    })
                    ->delete();

                $sisaAmbil = $jumlahItem;

                foreach ($batches as $batch) {
                    if ($sisaAmbil <= 0) break;

                    $ambil       = min($sisaAmbil, (int) $batch->sisa_stok);
                    $expiredDate = substr($batch->expired_date, 0, 10);
                    $hargaBatch  = round(($ambil / $jumlahItem) * $hargaTotal);

                    $detail = LogFarmasiDetail::create([
                        'log_farmasi_id'  => $log_farmasi_id,
                        'obat_id'         => $obatId,
                        'tipe'            => 'NC',
                        'nama_obat'       => $masterObat->nama_obat,
                        'merek'           => $masterObat->merek,
                        'sedian_obat'     => $masterObat->sedian_obat,
                        'satuan_id'       => $masterObat->satuan_id,
                        'nama_satuan'     => $masterObat->nama_satuan,
                        'dosis'           => $masterObat->dosis,
                        'cara_pemberian'  => $masterObat->cara_pemberian,
                        'aturan_pakai'    => $resepDetail->aturan_pakai    ?? null,
                        'keterangan'      => $resepDetail->keterangan      ?? null,
                        'etiket'          => $resepDetail->etiket          ?? null,
                        'waktu_pemberian' => $resepDetail->waktu_pemberian ?? null,
                        'jumlah'          => $ambil,
                        'harga_jual'      => $masterObat->harga_jual,
                        'nomor_batch'     => $batch->nomor_batch,
                        'expired_date'    => $expiredDate,
                    ]);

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

            if ($request->has('racikan_items') && !empty($request->racikan_items)) {
                $racikanItems = is_string($request->racikan_items)
                    ? json_decode($request->racikan_items, true)
                    : $request->racikan_items;

                if (is_array($racikanItems)) {
                    foreach ($racikanItems as $kelompokRacikan => $components) {

                        $existingFarmasiDetail = LogFarmasiDetail::where('log_farmasi_id', $log_farmasi_id)
                            ->where('tipe', 'EP')
                            ->where('racikan_reference', $kelompokRacikan)
                            ->first();

                        if ($existingFarmasiDetail) {
                            $sudahAdaKomponen = \App\LogFarmasiRacikanDetail::where('log_farmasi_detail_id', $existingFarmasiDetail->id)->exists();

                            if ($sudahAdaKomponen) {
                                $existingCost = \App\LogFarmasiRacikanDetail::where('log_farmasi_detail_id', $existingFarmasiDetail->id)
                                    ->join('master_obat', 'log_farmasi_racikan_detail.obat_id', '=', 'master_obat.id')
                                    ->selectRaw('SUM(log_farmasi_racikan_detail.jumlah * master_obat.harga_jual) as total')
                                    ->value('total');
                                $total_cost_farmasi += $existingCost ?? 0;
                                continue;
                            }

                            $existingFarmasiDetail->delete();
                        }

                        $resepRacikDetail = DB::table('log_resep_detail as lrd')
                            ->join('log_resep as lr', 'lrd.log_resep_id', '=', 'lr.id')
                            ->join('log_farmasi as lf', 'lr.id', '=', 'lf.log_resep_id')
                            ->where('lf.id', $log_farmasi_id)
                            ->where('lrd.racikan_reference', $kelompokRacikan)
                            ->whereIn('lrd.tipe', ['SD', 'EP'])
                            ->select('lrd.nama_obat', 'lrd.jumlah', 'lrd.aturan_pakai', 'lrd.keterangan')
                            ->first();

                        $namaRacikanDisplay = $resepRacikDetail->nama_obat ?? ('Obat Racikan ' . ($components[0]['metode_racikan'] ?? ''));
                        $jumlahBungkus      = $resepRacikDetail->jumlah ?? 1;
                        $aturanPakaiRacik   = $resepRacikDetail->aturan_pakai ?? null;
                        $keteranganRacik    = $resepRacikDetail->keterangan ?? null;

                        $racikanDetail = LogFarmasiDetail::create([
                            'log_farmasi_id'   => $log_farmasi_id,
                            'racikan_reference' => $kelompokRacikan,
                            'obat_id'          => null,
                            'tipe'             => 'EP',
                            'nama_obat'        => $namaRacikanDisplay,
                            'jumlah'           => $jumlahBungkus, 
                            'aturan_pakai'     => $aturanPakaiRacik,
                            'keterangan'       => $keteranganRacik,
                            'harga_jual'       => 0,
                        ]);

                        $totalHargaGroup = 0;

                        foreach ($components as $component) {
                            $jumlahComponent      = CustomHelpers::parseNumber($component['jumlah'] ?? 0);
                            $obatId               = $component['obat_id'] ?? null;
                            $selectedBatchNomor   = $component['selected_batch_nomor']  ?? null;
                            $selectedBatchExpired = $component['selected_batch_expired'] ?? null;

                            if (empty($obatId) || $jumlahComponent <= 0) {
                                DB::rollback();
                                return response()->json([
                                    'status'  => false,
                                    'message' => 'Data komponen racikan tidak lengkap (obat_id atau jumlah kosong)'
                                ]);
                            }

                            $masterObat = DB::table('master_obat as mo')
                                ->leftJoin('master_obat_satuan as mos', 'mo.satuan_id', '=', 'mos.id')
                                ->leftJoin('master_sediaan as msd',     'mo.sediaan_id', '=', 'msd.id')
                                ->where('mo.id', $obatId)
                                ->select(
                                    'mo.nama_obat', 'mo.merek', 'mo.dosis', 'mo.harga_jual', 'mo.satuan_id',
                                    'mos.nama_satuan', 'msd.nama_sediaan as sedian_obat'
                                )
                                ->first();

                            if (!$masterObat) {
                                DB::rollback();
                                return response()->json([
                                    'status'  => false,
                                    'message' => "Obat ID {$obatId} tidak ditemukan"
                                ]);
                            }

                            if (!empty($selectedBatchNomor) && !empty($selectedBatchExpired)) {

                                $batch = DB::table('log_stock_movements')
                                    ->select('nomor_batch', DB::raw('DATE(expired_date) as expired_date'), DB::raw('SUM(kuantitas) as sisa_stok'))
                                    ->where('master_obat_id', $obatId)
                                    ->where('nomor_batch', $selectedBatchNomor)
                                    ->whereRaw('DATE(expired_date) = ?', [substr($selectedBatchExpired, 0, 10)])
                                    ->groupBy('nomor_batch', DB::raw('DATE(expired_date)'))
                                    ->havingRaw('SUM(kuantitas) > 0')
                                    ->first();
                            } else {
                                $batch = DB::table('log_stock_movements')
                                    ->select('nomor_batch', DB::raw('DATE(expired_date) as expired_date'), DB::raw('SUM(kuantitas) as sisa_stok'))
                                    ->where('master_obat_id', $obatId)
                                    ->whereRaw('DATE(expired_date) >= CURDATE()')
                                    ->groupBy('nomor_batch', DB::raw('DATE(expired_date)'))
                                    ->havingRaw('SUM(kuantitas) > 0')
                                    ->orderBy('expired_date', 'asc')
                                    ->first();
                            }

                            if (!$batch || $batch->sisa_stok < $jumlahComponent) {
                                $tersedia = $batch->sisa_stok ?? 0;
                                DB::rollback();
                                return response()->json([
                                    'status'  => false,
                                    'message' => "Stok batch untuk {$masterObat->nama_obat} tidak mencukupi. "
                                               . "Dibutuhkan: {$jumlahComponent}, tersedia: {$tersedia}"
                                ]);
                            }

                            $expiredDate     = substr($batch->expired_date, 0, 10);
                            $hargaComponent  = $masterObat->harga_jual * $jumlahComponent;
                            $totalHargaGroup += $hargaComponent;

                            $racikanKomponen = \App\LogFarmasiRacikanDetail::create([
                                'log_farmasi_detail_id' => $racikanDetail->id,
                                'obat_id'               => $obatId,
                                'nama_obat'             => $masterObat->nama_obat,
                                'merek'                 => $masterObat->merek,
                                'sedian_obat'           => $masterObat->sedian_obat,
                                'dosis'                 => $masterObat->dosis,
                                'satuan_id'             => $masterObat->satuan_id,
                                'nama_satuan'           => $masterObat->nama_satuan,
                                'harga_jual'            => $masterObat->harga_jual,
                                'nomor_batch'           => $batch->nomor_batch,
                                'expired_date'          => $expiredDate,
                                'jumlah'                => $jumlahComponent,
                            ]);

                            $stokSblm = \App\LogStockMovement::where('master_obat_id', $obatId)
                                ->where('nomor_batch',  $batch->nomor_batch)
                                ->where('expired_date', $expiredDate)
                                ->sum('kuantitas');

                            $logStockMovement = \App\LogStockMovement::create([
                                'master_obat_id'   => $obatId,
                                'nomor_batch'      => $batch->nomor_batch,
                                'expired_date'     => $expiredDate,
                                'tipe_pergerakan'  => 'penjualan',
                                'referensi_id'     => $racikanKomponen->id,
                                'referensi_type'   => 'App\LogFarmasiRacikanDetail',
                                'kuantitas'        => -abs($jumlahComponent),
                                'stock_sebelumnya' => $stokSblm,
                                'stock_setelahnya' => $stokSblm - abs($jumlahComponent),
                                'created_by'       => auth()->id() ?? 1,
                            ]);

                            $racikanKomponen->update(['log_stock_movement_id' => $logStockMovement->id]);

                            $total_cost_farmasi += $hargaComponent;
                        }

                        $racikanDetail->update(['harga_jual' => $totalHargaGroup]);
                    }
                }
            }

            RiwayatPasien::where('id', $request->riwayatPasienId)
                ->update([
                    'log_status' => $request->status ?? 'Ready',
                    'total_cost' => CustomHelpers::parseNumber($total_cost_farmasi),
                ]);

            if (($request->status ?? '') == 'Done') {
                $notificationRepository->readBy('Farmasi', $log_farmasi_id);

                (new MedicationDispenseRepository())->createForLogFarmasi($log_farmasi_id);
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Data berhasil disimpan'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status'  => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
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

                if (is_null($obatId) || $obatId === '' || (int)$obatId === 0) {
                    $total_cost_farmasi += 0; // LF harga = 0
                    continue;
                }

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

                $resepDetail = DB::table('log_resep_detail as lrd')
                    ->join('log_resep as lr', 'lrd.log_resep_id', '=', 'lr.id')
                    ->join('log_farmasi as lf', 'lr.id', '=', 'lf.log_resep_id')
                    ->where('lf.id', $log_farmasi_id)
                    ->where('lrd.obat_id', $obatId)
                    ->whereNull('lrd.racikan_reference')
                    ->select('lrd.aturan_pakai', 'lrd.keterangan', 'lrd.etiket', 'lrd.waktu_pemberian')
                    ->first();

                if (!$masterObat) {
                    DB::rollback();
                    return response()->json([
                        'status'  => false,
                        'message' => "Obat ID {$obatId} tidak ditemukan di master obat"
                    ]);
                }

                $hargaTotal = $masterObat->harga_jual * $jumlahItem;


                $sudahDisimpan = LogFarmasiDetail::where('log_farmasi_id', $log_farmasi_id)
                    ->where('obat_id', $obatId)
                    ->where('tipe', 'NC')
                    ->whereNotNull('nomor_batch')
                    ->exists();

                if ($sudahDisimpan) {
                    $total_cost_farmasi += $hargaTotal;
                    continue;
                }

                $batches = DB::table('log_stock_movements')
                    ->select('nomor_batch', 'expired_date', DB::raw('SUM(kuantitas) as sisa_stok'))
                    ->where('master_obat_id', $obatId)
                    ->whereRaw('DATE(expired_date) >= CURDATE()')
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

                LogFarmasiDetail::where('log_farmasi_id', $log_farmasi_id)
                    ->where('obat_id', $obatId)
                    ->where('tipe', 'NC')
                    ->where(function($q) {
                        $q->whereNull('nomor_batch')->orWhere('nomor_batch', '');
                    })
                    ->delete();

                $sisaAmbil = $jumlahItem;

                foreach ($batches as $batch) {
                    if ($sisaAmbil <= 0) break;

                    $ambil       = min($sisaAmbil, (int) $batch->sisa_stok);
                    $expiredDate = substr($batch->expired_date, 0, 10);

                    $hargaBatch = round(($ambil / $jumlahItem) * $hargaTotal);

                    $detail = LogFarmasiDetail::create([
                        'log_farmasi_id'  => $log_farmasi_id,
                        'obat_id'         => $obatId,
                        'tipe'            => 'NC',
                        'nama_obat'       => $masterObat->nama_obat,
                        'merek'           => $masterObat->merek,
                        'sedian_obat'     => $masterObat->sedian_obat,
                        'satuan_id'       => $masterObat->satuan_id,
                        'nama_satuan'     => $masterObat->nama_satuan,
                        'dosis'           => $masterObat->dosis,
                        'cara_pemberian'  => $masterObat->cara_pemberian,
                        'aturan_pakai'    => $resepDetail->aturan_pakai    ?? null,
                        'keterangan'      => $resepDetail->keterangan      ?? null,
                        'etiket'          => $resepDetail->etiket          ?? null,
                        'waktu_pemberian' => $resepDetail->waktu_pemberian ?? null,
                        'jumlah'          => $ambil,
                        'harga_jual'      => $hargaBatch,
                        'nomor_batch'     => $batch->nomor_batch,
                        'expired_date'    => $expiredDate,
                    ]);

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

            RiwayatPasien::where('id', $request->riwayatPasienId)
                ->update([
                    'log_status' => $request->status,
                    'total_cost' => CustomHelpers::parseNumber($total_cost_farmasi),
                ]);

            if ($request->status == 'Done') {
                $notificationRepository->readBy('Farmasi', $log_farmasi_id);
                (new MedicationDispenseRepository())->createForLogFarmasi($log_farmasi_id);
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

    public function simpanRacikan(Request $request)
    {
        $log_farmasi_id = $request->log_farmasi_id;
        $total_cost_farmasi = 0;

        try {
            DB::beginTransaction();

            if (!$request->has('racikan_items') || empty($request->racikan_items)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Tidak ada data racikan untuk disimpan'
                ]);
            }

            $racikanItems = $request->racikan_items;

            foreach ($racikanItems as $kelompokRacikan => $components) {

                $existingFarmasiDetail = LogFarmasiDetail::where('log_farmasi_id', $log_farmasi_id)
                    ->where('tipe', 'EP')
                    ->where('racikan_reference', $kelompokRacikan)
                    ->first();

                if ($existingFarmasiDetail) {
                    $sudahAdaKomponen = \App\LogFarmasiRacikanDetail::where('log_farmasi_detail_id', $existingFarmasiDetail->id)->exists();

                    if ($sudahAdaKomponen) {
                        $existingCost = \App\LogFarmasiRacikanDetail::where('log_farmasi_detail_id', $existingFarmasiDetail->id)
                            ->join('master_obat', 'log_farmasi_racikan_detail.obat_id', '=', 'master_obat.id')
                            ->selectRaw('SUM(log_farmasi_racikan_detail.jumlah * master_obat.harga_jual) as total')
                            ->value('total');
                        $total_cost_farmasi += $existingCost ?? 0;
                        continue;
                    }

                    $existingFarmasiDetail->delete();
                }

                $namaRacikanDisplay = DB::table('log_resep_detail as lrd')
                    ->join('log_resep as lr', 'lrd.log_resep_id', '=', 'lr.id')
                    ->join('log_farmasi as lf', 'lr.id', '=', 'lf.log_resep_id')
                    ->where('lf.id', $log_farmasi_id)
                    ->where('lrd.racikan_reference', $kelompokRacikan)
                    ->whereIn('lrd.tipe', ['SD', 'EP'])
                    ->value('lrd.nama_obat');

                $namaRacikanDisplay = $namaRacikanDisplay ?? ('Obat Racikan ' . ($components[0]['metode_racikan'] ?? ''));

                $racikanDetail = LogFarmasiDetail::create([
                    'log_farmasi_id'   => $log_farmasi_id,
                    'racikan_reference' => $kelompokRacikan,
                    'obat_id'          => null,
                    'tipe'             => 'EP',
                    'nama_obat'        => $namaRacikanDisplay,
                    'jumlah'           => 1,
                    'harga_jual'       => 0,
                ]);

                $totalHargaGroup = 0;

                foreach ($components as $component) {
                    $jumlahComponent = CustomHelpers::parseNumber($component['jumlah'] ?? 0);
                    $obatId          = $component['obat_id'] ?? null;

                    $selectedBatchNomor   = $component['selected_batch_nomor']   ?? null;
                    $selectedBatchExpired = $component['selected_batch_expired']  ?? null;

                    if (empty($obatId) || $jumlahComponent <= 0) {
                        DB::rollback();
                        return response()->json([
                            'status'  => false,
                            'message' => 'Data komponen racikan tidak lengkap (obat_id atau jumlah kosong)'
                        ]);
                    }

                    $masterObat = DB::table('master_obat as mo')
                        ->leftJoin('master_obat_satuan as mos', 'mo.satuan_id', '=', 'mos.id')
                        ->leftJoin('master_sediaan as msd',     'mo.sediaan_id', '=', 'msd.id')
                        ->where('mo.id', $obatId)
                        ->select(
                            'mo.nama_obat', 'mo.merek', 'mo.dosis', 'mo.harga_jual', 'mo.satuan_id',
                            'mos.nama_satuan', 'msd.nama_sediaan as sedian_obat'
                        )
                        ->first();

                    if (!$masterObat) {
                        DB::rollback();
                        return response()->json([
                            'status'  => false,
                            'message' => "Obat ID {$obatId} tidak ditemukan"
                        ]);
                    }

                    if (!empty($selectedBatchNomor) && !empty($selectedBatchExpired)) {
                        $batch = DB::table('log_stock_movements')
                            ->select('nomor_batch', 'expired_date', DB::raw('SUM(kuantitas) as sisa_stok'))
                            ->where('master_obat_id', $obatId)
                            ->where('nomor_batch', $selectedBatchNomor)
                            ->where('expired_date', $selectedBatchExpired)
                            ->groupBy('nomor_batch', 'expired_date')
                            ->havingRaw('SUM(kuantitas) > 0')
                            ->first();
                    } else {
                        $batch = DB::table('log_stock_movements')
                            ->select('nomor_batch', 'expired_date', DB::raw('SUM(kuantitas) as sisa_stok'))
                            ->where('master_obat_id', $obatId)
                            ->groupBy('nomor_batch', 'expired_date')
                            ->havingRaw('SUM(kuantitas) > 0')
                            ->orderBy('expired_date', 'asc')
                            ->first();
                    }

                    if (!$batch || $batch->sisa_stok < $jumlahComponent) {
                        $tersedia = $batch->sisa_stok ?? 0;
                        DB::rollback();
                        return response()->json([
                            'status'  => false,
                            'message' => "Stok batch untuk {$masterObat->nama_obat} tidak mencukupi. "
                                       . "Dibutuhkan: {$jumlahComponent}, tersedia: {$tersedia}"
                        ]);
                    }

                    $expiredDate    = substr($batch->expired_date, 0, 10);
                    $hargaComponent = $masterObat->harga_jual * $jumlahComponent;
                    $totalHargaGroup += $hargaComponent;

                    $racikanKomponen = \App\LogFarmasiRacikanDetail::create([
                        'log_farmasi_detail_id' => $racikanDetail->id,
                        'obat_id'               => $obatId,
                        'nama_obat'             => $masterObat->nama_obat,
                        'merek'                 => $masterObat->merek,
                        'sedian_obat'           => $masterObat->sedian_obat,
                        'dosis'                 => $masterObat->dosis,
                        'satuan_id'             => $masterObat->satuan_id,
                        'nama_satuan'           => $masterObat->nama_satuan,
                        'harga_jual'            => $masterObat->harga_jual,
                        'nomor_batch'           => $batch->nomor_batch,
                        'expired_date'          => $expiredDate,
                        'jumlah'                => $jumlahComponent,
                    ]);

                    $stokSblm = \App\LogStockMovement::where('master_obat_id', $obatId)
                        ->where('nomor_batch',  $batch->nomor_batch)
                        ->where('expired_date', $expiredDate)
                        ->sum('kuantitas');

                    $logStockMovement = \App\LogStockMovement::create([
                        'master_obat_id'   => $obatId,
                        'nomor_batch'      => $batch->nomor_batch,
                        'expired_date'     => $expiredDate,
                        'tipe_pergerakan'  => 'penjualan',
                        'referensi_id'     => $racikanKomponen->id,
                        'referensi_type'   => 'App\LogFarmasiRacikanDetail',
                        'kuantitas'        => -abs($jumlahComponent),
                        'stock_sebelumnya' => $stokSblm,
                        'stock_setelahnya' => $stokSblm - abs($jumlahComponent),
                        'created_by'       => auth()->id() ?? 1,
                    ]);

                    $racikanKomponen->update(['log_stock_movement_id' => $logStockMovement->id]);

                    $total_cost_farmasi += $hargaComponent;
                }

                $racikanDetail->update(['harga_jual' => $totalHargaGroup]);
            }

            RiwayatPasien::where('id', $request->riwayatPasienId)
                ->update([
                    'log_status' => $request->status ?? 'Done',
                    'total_cost' => CustomHelpers::parseNumber($total_cost_farmasi),
                ]);

            (new MedicationDispenseRepository())->createForLogFarmasi($log_farmasi_id);

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Racikan berhasil disimpan'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status'  => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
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




    public function cetakLabel($id, Request $request)
    {
        $type         = $request->query('type', 'tunggal');
        $catatanLabel = $request->query('catatan_label');
        $expiredLabel = $request->query('expired_label');

        /** @var \App\User $apoteker */
        $apoteker = Auth::user();

        if ($type === 'racik') {

            $details = \App\LogFarmasiDetail::where('racikan_reference', $id)
                ->whereIn('tipe', ['SD', 'EP'])
                ->with('racikan_komponen')
                ->get();

            if ($details->isEmpty()) {
                return '<h3 style="font-family:Arial;padding:20px;">Data racikan tidak ditemukan.</h3>';
            }

            $firstDetail = $details->first();
            $logFarmasi  = \App\LogFarmasi::find($firstDetail->log_farmasi_id);
            $pendaftaran = $logFarmasi ? $logFarmasi->pendaftaran : null;
            $pasien      = $pendaftaran ? $pendaftaran->pasien    : null;

            $resepDetail = \App\LogResepDetail::where('racikan_reference', $id)
                ->whereIn('tipe', ['EP', 'SD'])
                ->first();

            $epFarmasiParent = $details->whereIn('tipe', ['EP'])->first()
                            ?? $details->first();

            $namaObatDisplay = $resepDetail->nama_obat
                            ?? $epFarmasiParent->nama_obat
                            ?? 'Obat Racikan';

            $keteranganFinal = ($catatanLabel !== null && $catatanLabel !== '')
                             ? $catatanLabel
                             : ($resepDetail->keterangan ?? null);

            $aturanPakaiFinal = $resepDetail->aturan_pakai
                             ?? $epFarmasiParent->aturan_pakai
                             ?? null;

            $expiredDateFinal = $expiredLabel ?: null;

            $data = [
                'type'             => 'racik',
                'details'          => $details,
                'resepDetail'      => $resepDetail,
                'epFarmasiParent'  => $epFarmasiParent,
                'namaObatDisplay'  => $namaObatDisplay,
                'keteranganLabel'  => $keteranganFinal,
                'aturanPakai'      => $aturanPakaiFinal,
                'expiredDate'      => $expiredDateFinal,
                'pasien'           => $pasien,
                'pendaftaran'      => $pendaftaran,
                'apoteker'         => $apoteker,
                'printDate'        => date('d-m-Y H:i:s'),
                'printedBy'        => $apoteker->name,
            ];

        } else {

            $detail = \App\LogFarmasiDetail::with('master_obat')->find($id);

            if (!$detail) {
                return '<h3 style="font-family:Arial;padding:20px;">Data obat tidak ditemukan.</h3>';
            }

            $logFarmasi  = \App\LogFarmasi::find($detail->log_farmasi_id);
            $pendaftaran = $logFarmasi ? $logFarmasi->pendaftaran : null;
            $pasien      = $pendaftaran ? $pendaftaran->pasien    : null;

            $resepDetail = \App\LogResepDetail::where('log_resep_id', optional($logFarmasi)->log_resep_id)
                ->where('obat_id', $detail->obat_id)
                ->first();

            $keteranganFinal = ($catatanLabel !== null && $catatanLabel !== '')
                             ? $catatanLabel
                             : ($resepDetail->keterangan ?? null);

            $aturanPakaiFinal = $resepDetail->aturan_pakai
                             ?? $detail->aturan_pakai
                             ?? null;

            $expiredDateFinal = $expiredLabel ?: $detail->expired_date;

            $data = [
                'type'            => 'tunggal',
                'detail'          => $detail,
                'resepDetail'     => $resepDetail,
                'keteranganLabel' => $keteranganFinal,
                'aturanPakai'     => $aturanPakaiFinal,
                'expiredDate'     => $expiredDateFinal,
                'pasien'          => $pasien,
                'pendaftaran'     => $pendaftaran,
                'apoteker'        => $apoteker,
                'printDate'       => date('d-m-Y H:i:s'),
                'printedBy'       => $apoteker->name,
            ];
        }

        $content = view('pages.printTemplate.print_label_obat', $data)->render();

        if (ob_get_contents()) {
            ob_end_clean();
        }

        $customSize = [80, 101];

        $html2pdf = new \Spipu\Html2Pdf\Html2Pdf(
            'P',
            $customSize,
            'en',
            false,
            'UTF-8',
            [0, 0, 0, 0]
        );

        $html2pdf->writeHTML($content);
        $html2pdf->output('label_obat_' . $id . '.pdf');
    }

}