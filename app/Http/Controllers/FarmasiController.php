<?php

namespace App\Http\Controllers;

use App\LogFarmasi;
use App\LogFarmasiDetail;
use App\RiwayatPasien;
use App\MasterObat;
use App\Services\DatatableService;
use App\Repositories\LogFarmasiRepository;

use Illuminate\Http\Request;
use App\Helpers\CustomHelpers;
use App\LogResep;
use App\Repositories\NotificationRepository;
use App\Services\NotificationService;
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
        ob_end_clean();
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

        ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function listAntrian(Request $request, DatatableService $datatableService, LogFarmasiRepository $LogFarmasiRepository)
    {
        $listDataDone = [];
        $logPendaftaranId = $LogFarmasiRepository->getLogIdPendaftaran();
        for ($indexId = 0; $indexId < count($logPendaftaranId); $indexId++) {
            $farmasiId = $LogFarmasiRepository->getReadyFarmasiId($logPendaftaranId[$indexId]->log_pendaftaran_id);
            if (!empty($farmasiId)) {
                $listDataDone[$indexId] = $farmasiId[0]->log_pendaftaran_id;
            }
        }
        $listDataFarmasi = $LogFarmasiRepository->getDataAntrian($listDataDone);

        return $datatableService->logTransaction(
            $listDataFarmasi,
            function ($datum) {
                return url('/pendaftaran/' . $datum->log_pendaftaran_id);
            }
        );

    }

    public function simpanDataObat(Request $request, NotificationRepository $notificationRepository)
    {
        $log_farmasi_id = $request->log_farmasi_id;
        $total_cost_farmasi = 0;

        try {
            DB::beginTransaction();
            for ($i = 0; $i < $request->totalObat; $i++) {

                if ($request->jumlah[$i] == 0) {
                    $response = [
                        'status' => false,
                        'message' => 'Jumlah obat tidak boleh sama dengan 0'
                    ];
                    return response()->json($response);
                }

                $namaObat = MasterObat::where('id', $request->obat_id[$i])->first()->nama_obat;

                LogFarmasiDetail::where('log_farmasi_id', $log_farmasi_id)
                    ->where('obat_id', $request->old_obat_id[$i])
                    ->update(
                        [
                            'log_farmasi_id' => $log_farmasi_id,
                            'obat_id' => $request->obat_id[$i],
                            'dosis' => $request->dosis[$i],
                            'jumlah' => CustomHelpers::parseNumber($request->jumlah[$i]),
                            'harga_jual' => CustomHelpers::parseNumber($request->total[$i]),
                            'cara_pemberian' => $request->cara_pemberian[$i],
                            'waktu_pemberian' => $request->waktu_pemberian[$i],
                            'nama_obat' => $namaObat
                        ]
                    );
                $total_cost_farmasi += CustomHelpers::parseNumber($request->total[$i]);
                RiwayatPasien::where('id', $request->riwayatPasienId)
                    ->update(
                        [
                            'log_status' => $request->status
                        ]
                    );

                if ($request->status == 'Done') {
                    $notificationRepository->readBy('Farmasi', $log_farmasi_id);
                }

            }
            RiwayatPasien::where('id', $request->riwayatPasienId)
                ->update(
                    [
                        'total_cost' => CustomHelpers::parseNumber($total_cost_farmasi)
                    ]
                );
            DB::commit();
            $response = [
                'status' => true,
                'message' => 'Data berhasil disimpan'
            ];
        } catch (\Exception $e) {
            DB::rollback();
            $response = [
                'status' => false,
                'message' => 'Gagal mengedit data'
            ];
            throw $e;
        }

        return response()->json($response);
    }

    public function pdfResep($id)
    {
        // if ($temp != null) {
        //     $data['data']       = LogPendaftaranTemp::where('id', '=', $request->id)->with('pasienTemp.pasien_pekerjaan')->first();
        //     $template           = 'pasien.pdf_formulir_pendaftaran_pasien_temp';
        // } else {
        //     $data['data']       = LogPendaftaran::where('id', '=', $request->id)->first();
        //     $template           = 'pasien.pdf_formulir_pendaftaran_pasien';
        // }

        // $data['dataDetail'] = json_decode($data['data']->information);
        $data['data']   = LogResep::where('log_pendaftaran_id', $id)->first();
        // $data['data']->printedBy        = Auth::user()->name;
        // $data['data']->printDate        = date('d/m/Y H:i:s', strtotime(now()));
        // dd($data['data']);
        $content        = view('pages.resep.pdf_resep', $data)->render();
        // $html2pdf       = new Html2Pdf('P', 'A4', 'en');
        $html2pdf       = new Html2Pdf('P', array(165, 215), 'en',  false, 'UTF-8', array(4, 2, 4, 2));
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }
}
