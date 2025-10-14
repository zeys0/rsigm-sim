<?php

namespace App\Http\Controllers;

use App\MasterTindakan;
use App\Repositories\LogRadiologiRepository;
use App\Repositories\RawatInapRepository;
use App\Repositories\LogSpesialisRepository;
use App\Repositories\LogIgdRepository;
use App\Repositories\LogOralScreeningRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Spipu\Html2Pdf\Html2Pdf;
use App\Repositories\BillingRepository;
use App\Repositories\LogKlinikIntegrasiRepository;
use App\Repositories\LogLabDentalRepository;
use App\Repositories\LogPendaftaranRepository;
use stdClass;

class MasterPrintLaporanController extends Controller
{

    /**
     * Untuk mengeksport data dari Radiologi
     *
     * @param object $request                menerima berbagai request yang diberikan
     * @param object $logRadiologiRepository untuk mengolah data yang dihasilkan oleh laporan radiologi
     *
     * @return void
     */
    public function lapRadiologiToExcel(Request $request, LogRadiologiRepository $logRadiologiRepository)
    {
        if ($request->status_finalisasi == "All" && $request->jenis_pemeriksaan == "semua") {
            $data = $logRadiologiRepository->getInrange($request->tanggal_awal, $request->tanggal_akhir);
            $dataTotal = $logRadiologiRepository->getInrange($request->tanggal_awal, $request->tanggal_akhir)->get()->groupBy('teknik_radiologi.tindakan');
        } else if ($request->status_finalisasi == "All") {
            $data = $logRadiologiRepository->getInRangeWithStatusPemeriksaan($request->tanggal_awal, $request->tanggal_akhir, $request->jenis_pemeriksaan);
        }

        if ($request->jenis_pemeriksaan != 'semua') {
            $data->jenis_pemeriksaan = MasterTindakan::find($request->jenis_pemeriksaan)->tindakan;
        } else {
            $data->jenis_pemeriksaan = $request->jenis_pemeriksaan;
        }

        $template       = 'template_laporan.xlsx';
        $filename       = 'Laporan_Radiologi_' . date('YmdHis') . '.xlsx';
        $data->request  = $request;
        $this->exportExcel($data, $filename, $template, $dataTotal);
    }

    /**
     * Eksport data dalam format Pdf
     *
     * @param object $request                menerima berbagai request yang diberikan
     * @param object $logRadiologiRepository untuk mengolah data yang dihasilkan oleh laporan radiologi
     *
     * @return void
     */
    public function lapRadiologiToPdf(Request $request, LogRadiologiRepository $logRadiologiRepository)
    {
        if ($request->status_finalisasi == "All" && $request->jenis_pemeriksaan == "semua") {
            $data['data'] = $logRadiologiRepository->getInrange($request->tanggal_awal, $request->tanggal_akhir)->get();
            $data['total'] = $logRadiologiRepository->getInrange($request->tanggal_awal, $request->tanggal_akhir)->get()->groupBy('teknik_radiologi.tindakan');
        } else if ($request->status_finalisasi == "All") {
            $data['data'] = $logRadiologiRepository->getInRangeWithStatusPemeriksaan($request->tanggal_awal, $request->tanggal_akhir, $request->jenis_pemeriksaan)->get();
        }

        if ($request->jenis_pemeriksaan != 'semua') {
            $data['data']->jenis_pemeriksaan = MasterTindakan::find($request->jenis_pemeriksaan)->tindakan;
        } else {
            $data['data']->jenis_pemeriksaan = $request->jenis_pemeriksaan;
        }

        $filename                       = 'Laporan_Radiologi_' . date('YmdHis') . '.pdf';
        $template                       = 'template_laporan_pdf';
        $data['data']->nama_laporan     = 'Laporan ' . $request->nama_laporan;
        $data['data']->tanggal_awal     = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->tanggal_akhir    = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->printedBy        = Auth::user()->name;
        $data['data']->printDate        = date('d/m/Y H:i:s', strtotime(now()));
        $data['data']->totalData        = $data['data']->count();
        $data['dataDetail']             = json_decode($data['data']);

        $this->exportPdf(
            $data,
            $filename,
            $template
        );
    }

    public function lapRawatInapToPdf(Request $request, RawatInapRepository $RawatInapRepository)
    {
        $data['data'] = $RawatInapRepository->getInRangeWithStatusFilter($request->tanggal_awal, $request->tanggal_akhir, $request->status_finalisasi, $request->filter_dokter, $request->filter_pasien)->get();

        $filename                       = 'Laporan_RawatInap_' . date('YmdHis') . '.pdf';
        $template                       = 'print_laporan_rawat_inap';
        $data['data']->nama_laporan     = 'Laporan Rawat Inap';
        $data['data']->tanggal_awal     = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->tanggal_akhir    = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->printedBy        = Auth::user()->name;
        $data['data']->printDate        = date('d/m/Y H:i:s', strtotime(now()));
        $data['data']->totalData        = $data['data']->count();
        $data['dataDetail']             = json_decode($data['data']);

        $this->exportPdf(
            $data,
            $filename,
            $template
        );
    }

    public function lapSpesialisToPdf(Request $request, LogSpesialisRepository $logSpesialisRepository)
    {
        $data['data'] = $logSpesialisRepository->getInRangeWithDokterAndPasien($request->tanggal_awal, $request->tanggal_akhir, $request->filter_pasien, $request->status_finalisasi, $request->unit_id)->get();


        if ($request->unit_id == "9") {
            $data['data']->nama_laporan   = "Laporan Poli Prosto";
            $filename       = 'Laporan_Spesialis_Poli_Prosto_' . date('YmdHis') . '.pdf';
        } else if ($request->unit_id == "10") {
            $data['data']->nama_laporan   = "Laporan Poli Konservasi";
            $filename       = 'Laporan_Spesialis_Poli_Konservasi_' . date('YmdHis') . '.pdf';
        } else if ($request->unit_id == "11") {
            $data['data']->nama_laporan   = "Laporan Poli Orto";
            $filename       = 'Laporan_Spesialis_Poli_Orto_' . date('YmdHis') . '.pdf';
        } else if ($request->unit_id == "12") {
            $data['data']->nama_laporan   = "Laporan Poli Perio";
            $filename       = 'Laporan_Spesialis_Poli_Perio_' . date('YmdHis') . '.pdf';
        } else if ($request->unit_id == "13") {
            $data['data']->nama_laporan   = "Laporan Poli Bedah Mulut";
            $filename       = 'Laporan_Spesialis_Poli_Bedah_Mulut_' . date('YmdHis') . '.pdf';
        } else if ($request->unit_id == "14") {
            $data['data']->nama_laporan   = "Laporan Poli Anak";
            $filename       = 'Laporan_Spesialis_Poli_Anak_' . date('YmdHis') . '.pdf';
        } else if ($request->unit_id == "15") {
            $data['data']->nama_laporan   = "Laporan Poli Prosto";
            $filename       = 'Laporan_Spesialis_Poli_Prosto_' . date('YmdHis') . '.pdf';
        } else if ($request->unit_id == "3") {
            $data['data']->nama_laporan   = "Laporan Poli Umum";
            $filename       = 'Laporan_Spesialis_Poli_Umum_' . date('YmdHis') . '.pdf';
        }

        $template                       = 'print_laporan_spesialis';

        $template                       = 'print_laporan_spesialis';
        $data['data']->tanggal_awal     = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->tanggal_akhir    = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->printedBy        = Auth::user()->name;
        $data['data']->printDate        = date('d/m/Y H:i:s', strtotime(now()));
        $data['data']->totalData        = $data['data']->count();
        $data['dataDetail']             = json_decode($data['data']);

        $this->exportPdf(
            $data,
            $filename,
            $template
        );
    }


    public function lapRawatInapToExcel(Request $request, RawatInapRepository $RawatInapRepository)
    {

        $data = $RawatInapRepository->getInRangeWithStatusFilter($request->tanggal_awal, $request->tanggal_akhir, $request->status_finalisasi, $request->filter_dokter, $request->filter_pasien)->get();

        $template       = 'template_laporan_rawat_inap.xlsx';
        $filename       = 'Laporan_Rawat_Inap_' . date('YmdHis') . '.xlsx';
        $data->request  = $request;
        $this->exportExcelRawatInap($data, $filename, $template);
    }

    public function lapSpesialisToExcel(Request $request, LogSpesialisRepository $logSpesialisRepository)
    {


        $data = $logSpesialisRepository->getInRangeWithDokterAndPasien($request->tanggal_awal, $request->tanggal_akhir, $request->filter_pasien, $request->status_finalisasi, $request->unit_id)->get();


        if ($request->unit_id == "9") {
            $nama_laporan   = "Laporan Poli Prosto";
            $filename       = 'Laporan_Spesialis_Poli_Prosto_' . date('YmdHis') . '.xlsx';
        } else if ($request->unit_id == "10") {
            $nama_laporan   = "Laporan Poli Konservasi";
            $filename       = 'Laporan_Spesialis_Poli_Konservasi_' . date('YmdHis') . '.xlsx';
        } else if ($request->unit_id == "11") {
            $nama_laporan   = "Laporan Poli Orto";
            $filename       = 'Laporan_Spesialis_Poli_Orto_' . date('YmdHis') . '.xlsx';
        } else if ($request->unit_id == "12") {
            $nama_laporan   = "Laporan Poli Perio";
            $filename       = 'Laporan_Spesialis_Poli_Perio_' . date('YmdHis') . '.xlsx';
        } else if ($request->unit_id == "13") {
            $nama_laporan   = "Laporan Poli Bedah Mulut";
            $filename       = 'Laporan_Spesialis_Poli_Bedah_Mulut_' . date('YmdHis') . '.xlsx';
        } else if ($request->unit_id == "14") {
            $nama_laporan   = "Laporan Poli Anak";
            $filename       = 'Laporan_Spesialis_Poli_Anak_' . date('YmdHis') . '.xlsx';
        } else if ($request->unit_id == "15") {
            $nama_laporan   = "Laporan Poli Prosto";
            $filename       = 'Laporan_Spesialis_Poli_Prosto_' . date('YmdHis') . '.xlsx';
        } else if ($request->unit_id == "3") {
            $nama_laporan   = "Laporan Poli Umum";
            $filename       = 'Laporan_Spesialis_Poli_Umum_' . date('YmdHis') . '.xlsx';
        }


        $template       = 'template_laporan_poli_spesialis.xlsx';
        $data->request  = $request;
        $this->exportExcelSpesialis($data, $filename, $template, $nama_laporan);
    }


    public function exportExcelSpesialis($data, $filename, $template, $nama_laporan)
    {
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/' . $template));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A10', $nama_laporan);
        $sheet->setCellValue('C12', Carbon::parse($data->request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($data->request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));


        $setStyle = [
            'borders' => [
                'top' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'right' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'bottom' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'left' => [
                    'borderStyle' => Border::BORDER_THIN
                ],

            ],
            'font' => [
                'size' => '11px'
            ]
        ];

        $number = 1;
        foreach ($data as $content) {
            $row = 14 + $number;
            $sheet->setCellValue('A' . $row, $number)->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('B' . $row, Carbon::parse($content->datetime)->locale('id')->isoFormat('DD MMMM YYYY, HH:mm'))->getStyle('B' . $row);
            $sheet->setCellValue('C' . $row, $content->pasien->nama);
            $sheet->setCellValue('D' . $row, $content->pasien->nomor_rm)->getStyle('D' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('E' . $row, Carbon::parse(date('Y-m-d', strtotime($content->pasien->tanggal_lahir)))->age)->getStyle('E' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('F' . $row, $content->pasien->kelamin);
            if($content->billing){
                $sheet->setCellValue('G' . $row, $content->billing->pembayaran_jenis);
            }else{
                $sheet->setCellValue('G' . $row, 'Belum ditentukan');
            }

            $sheet->setCellValue('H' . $row, $content->pendaftaran->status_pasien);

            foreach($content->getIcd10 as $icd10){
                if($icd10->nama_icd10){
                    $sheet->setCellValue('I' . $row, $icd10->nama_icd10);
                }else{
                    $sheet->setCellValue('I' . $row, 'Belum ditentukan');
                }
            }

            foreach($content->getIcd9 as $icd9){
                if($icd9->nama_icd9){
                    $sheet->setCellValue('J' . $row, $icd9->nama_icd9);
                }else{
                    $sheet->setCellValue('J' . $row, 'Belum ditentukan');
                }
            }

            if ($content->dokter) {
                $sheet->setCellValue('K' . $row, $content->dokter->name);
            } else {
                $sheet->setCellValue('K' . $row, 'Belum ditentukan');
            }
            $sheet->getStyle('A' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('B' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('C' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('D' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('E' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('F' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('G' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('H' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('I' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('J' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('K' . $row)->applyFromArray($setStyle);
            $number++;
        }

        if (ob_get_contents()) ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Eksport data IGD ke dalam pdf
     *
     * @param Request          $request          menerima request dari user
     * @param LogIgdRepository $logIgdRepository menerima request dari database
     *
     * @return mixed
     */
    public function lapIgdToPdf(Request $request, LogIgdRepository $logIgdRepository)
    {
        $data['data'] = $logIgdRepository->getInRangeWithDokterAndPasien($request->tanggal_awal, $request->tanggal_akhir, $request->pasien_id, $request->status_finalisasi)->get();

        $filename                       = 'Laporan_IGD_' . date('YmdHis') . '.pdf';
        $template                       = 'template_laporan_IGD_pdf';
        $data['data']->nama_laporan     = 'Laporan ' . $request->nama_laporan;
        $data['data']->tanggal_awal     = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->tanggal_akhir    = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->printedBy        = Auth::user()->name;
        $data['data']->printDate        = date('d/m/Y H:i:s', strtotime(now()));
        $data['data']->totalData        = $data['data']->count();
        $data['dataDetail']             = json_decode($data['data']);

        $this->exportPdf(
            $data,
            $filename,
            $template
        );
    }

    /**
     * Eksport data IGD ke excel
     *
     * @param Request          $request          menerima request
     * @param LogIgdRepository $logIgdRepository mengirim request ke database
     *
     * @return mixed
     */
    public function lapIgdToExcel(Request $request, LogIgdRepository $logIgdRepository)
    {
        $data = $logIgdRepository->getInRangeWithDokterAndPasien($request->tanggal_awal, $request->tanggal_akhir, $request->pasien_id, $request->status_finalisasi)->get();

        $template           = 'template_laporan_igd.xlsx';
        $filename           = 'Laporan_IGD_' . date('YmdHis') . '.xlsx';
        $data->request      = $request;
        if (isset($data->dokter)) {
            $data->namaDokter   = $data->dokter->nama;
        } else {
            $data->namaDokter   = 'Belum ditentukan';
        }

        $this->exportIgdExcel($data, $filename, $template);
    }

    public function lapOralScreeningToPdf(Request $request, LogOralScreeningRepository $logOralScreeningRepository)
    {

        $data['data']  = $logOralScreeningRepository->getInRangeWithStatusFilter($request->tanggal_awal, $request->tanggal_akhir, $request->status_finalisasi, $request->filter_pasien)->get();
        $data['total']  = $logOralScreeningRepository->getInRangeWithStatusFilter($request->tanggal_awal, $request->tanggal_akhir, $request->status_finalisasi, $request->filter_pasien)->get()->groupBy('dokter.nama');

        $filename                       = 'Laporan_Oral Screening_' . date('YmdHis') . '.pdf';
        $template                       = 'print_laporan_oral_screening';
        $data['data']->tanggal_awal     = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->tanggal_akhir    = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->printedBy        = Auth::user()->name;
        $data['data']->printDate        = date('d/m/Y H:i:s', strtotime(now()));
        $data['data']->totalData        = $data['data']->count();
        $data['data']->nama_laporan     = 'Laporan ' . $request->nama_laporan;
        $data['dataDetail']             = json_encode($data['data']);

        $this->exportPdf(
            $data,
            $filename,
            $template
        );
    }

    public function lapDentalToPdf(Request $request)
    {
        $data = new stdClass();
        $request->request->add(['id_unit' => 6]);
        $dentalRepo             = new LogLabDentalRepository();
        $logRekamMedisController= new LogRekamMedisController();
        // $data->report           = $logRekamMedisController->getDataReport($request);
        // $dental_repo = new LogLabDentalRepository();
        $data->report = $dentalRepo->reportData($request->tanggal_awal, $request->tanggal_akhir, 6);

        $filename           = 'Laporan_Lab Dental_' . date('YmdHis') . '.pdf';
        $template           = 'print_laporan_lab_dental';
        $data->tanggal_awal = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data->tanggal_akhir= Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data->printedBy    = Auth::user()->name;
        $data->printDate    = date('d/m/Y H:i:s', strtotime(now()));
        $data->nama_laporan = 'Laporan ' . $request->nama_laporan;
        $data = array(
            "data" => $data
        );
        $data['dataDetail']             = json_encode($data);

        $content        = view('pages.printTemplate.' . $template, $data)->render();
        $html2pdf       = new Html2Pdf('L', 'A3', 'en');
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output($filename);
    }

    public function lapOralScreeningToExcel(Request $request, LogOralScreeningRepository $logOralScreeningRepository)
    {

        $data = $logOralScreeningRepository->getInRangeWithStatusFilter($request->tanggal_awal, $request->tanggal_akhir, $request->status_finalisasi, $request->filter_pasien)->get();

        $template       = 'template_laporan_oral_screening.xlsx';
        $filename       = 'Laporan_Oral_Screening_' . date('YmdHis') . '.xlsx';
        $data->request  = $request;
        $this->exportExcelOralScreening($data, $filename, $template);
    }






    /**
     * Master Export ke pdf mengeksport data ke dalam bentuk laporan pdf
     *
     * @param object|array $data     menerima data yang akan ditampilkan
     * @param string       $filename menerima nama file yang akan disave
     * @param string       $template menerima template dalam format html yang sudah dilayout
     *
     * @return mixed
     */
    public function exportPdf($data, $filename, $template)
    {
        $content        = view('pages.printTemplate.' . $template, $data)->render();
        $html2pdf       = new Html2Pdf('L', 'A4', 'en');
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output($filename);
    }

    /**
     * Master Export ke excel mengeksport data ke dalam bentuk laporan excel
     *
     * @param object|array $data     menerima data yang akan ditampilkan
     * @param string       $filename menerima nama file yang akan disave
     * @param string       $template menerima template dalam format xls
     *
     * @return mixed
     */
    public function exportExcel($data, $filename, $template, $dataTotal=[])
    {
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/' . $template));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A10', 'Laporan ' . $data->request->nama_laporan);
        $sheet->setCellValue('c11', ucfirst($data->jenis_pemeriksaan));
        $sheet->setCellValue('C12', Carbon::parse($data->request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($data->request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));


        $setStyle = [
            'borders' => [
                'top' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'right' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'bottom' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'left' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
            ],
            'font' => [
                'size' => '11px'
            ]
        ];


        $number = 1;
        foreach ($data->get() as $content) {
            $row = 14 + $number;
            $sheet->setCellValue('A' . $row, $number)->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('B' . $row, $content->pendaftaran->nomor_pendaftaran)->getStyle('B' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('C' . $row, Carbon::parse($content->pendaftaran->datetime)->locale('id')->isoFormat('Do MMMM YYYY, H:m'))->getStyle('C' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('D' . $row, $content->pasien->nomor_rm)->getStyle('D' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('E' . $row, $content->pasien->nama);
            $sheet->setCellValue('F' . $row, $content->pasien->kelamin);
            $sheet->setCellValue('G' . $row, $content->teknik_radiologi->tindakan);
            $sheet->getStyle('A' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('B' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('C' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('D' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('E' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('F' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('G' . $row)->applyFromArray($setStyle);
            $number++;
        }

        if (count($dataTotal)>0) {
            $sheet = $spreadsheet->setActiveSheetIndex(1);
            $number = 2;
            foreach($dataTotal as $jenisPemeriksaan => $key) {
                $sheet->setCellValue('A' . $number, $jenisPemeriksaan);
                $sheet->setCellValue('B' . $number, count($key));
                $number++;
            }
        }

        if (ob_get_contents()) ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }



    public function exportExcelRawatInap($data, $filename, $template)
    {
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/' . $template));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A10', 'Laporan Rawat Inap');
        $sheet->setCellValue('C12', Carbon::parse($data->request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($data->request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));


        $setStyle = [
            'borders' => [
                'top' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'right' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'bottom' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'left' => [
                    'borderStyle' => Border::BORDER_THIN
                ],

            ],
            'font' => [
                'size' => '11px'
            ]
        ];


        $number = 1;
        foreach ($data as $content) {
            $row = 14 + $number;
            $sheet->setCellValue('A' . $row, $number)->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('B' . $row, $content->pendaftaran->nomor_pendaftaran)->getStyle('B' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('C' . $row, Carbon::parse($content->pendaftaran->datetime)->locale('id')->isoFormat('Do MMMM YYYY, H:m'))->getStyle('C' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('D' . $row, $content->pasien->nomor_rm)->getStyle('D' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('E' . $row, $content->pasien->nama);
            $sheet->setCellValue('F' . $row, $content->pasien->kelamin);
            if ($content->dokter) {
                $sheet->setCellValue('G' . $row, $content->dokter->nama);
            } else {
                $sheet->setCellValue('G' . $row, 'Belum ditentukan');
            }
            if ($content->kamar) {
                $sheet->setCellValue('H' . $row, $content->kamar->nomor . '-' . $content->kamar->kamar_type->type);
            } else {
                $sheet->setCellValue('H' . $row, 'Belum ditentukan');
            }
            $sheet->getStyle('A' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('B' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('C' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('D' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('E' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('F' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('G' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('H' . $row)->applyFromArray($setStyle);
            $number++;
        }

        if (ob_get_contents()) ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Master Export ke excel mengeksport data ke dalam bentuk laporan excel
     *
     * @param object|array $data     menerima data yang akan ditampilkan
     * @param string       $filename menerima nama file yang akan disave
     * @param string       $template menerima template dalam format xls
     *
     * @return mixed
     */
    public function exportIgdExcel($data, $filename, $template)
    {
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/' . $template));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A10', 'Laporan ' . $data->request->nama_laporan);
        $sheet->setCellValue('C12', Carbon::parse($data->request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($data->request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));


        $setStyle = [
            'borders' => [
                'top' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'right' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'bottom' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'left' => [
                    'borderStyle' => Border::BORDER_THIN
                ],

            ],
            'font' => [
                'size' => '11px'
            ]
        ];

        $number = 1;
        foreach ($data as $content) {
            $row = 14 + $number;
            $sheet->setCellValue('A' . $row, $number)->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('B' . $row, $content->pendaftaran->nomor_pendaftaran)->getStyle('B' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('C' . $row, Carbon::parse($content->pendaftaran->datetime)->locale('id')->isoFormat('Do MMMM YYYY, H:m'))->getStyle('C' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('D' . $row, $content->pasien->nomor_rm)->getStyle('D' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('E' . $row, $content->pasien->nama);
            $sheet->setCellValue('F' . $row, $content->pasien->kelamin);
            if ($content->dokter == null) {
                $sheet->setCellValue('G' . $row, $data->namaDokter);
            } else {
                $sheet->setCellValue('G' . $row, $content->dokter->nama);
            }
            $sheet->getStyle('A' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('B' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('C' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('D' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('E' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('F' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('G' . $row)->applyFromArray($setStyle);
            $number++;
        }

        if (ob_get_contents()) ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function exportExcelOralScreening($data, $filename, $template)
    {
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/' . $template));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A10', 'Laporan Oral Screening');
        $sheet->setCellValue('C12', Carbon::parse($data->request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($data->request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));


        $setStyle = [
            'borders' => [
                'top' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'right' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'bottom' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'left' => [
                    'borderStyle' => Border::BORDER_THIN
                ],

            ],
            'font' => [
                'size' => '11px'
            ]
        ];

        $number = 1;
        foreach ($data as $content) {
            $row = 14 + $number;
            $sheet->setCellValue('A' . $row, $number)->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('B' . $row, $content->pendaftaran->nomor_pendaftaran)->getStyle('B' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('C' . $row, Carbon::parse($content->pendaftaran->datetime)->locale('id')->isoFormat('Do MMMM YYYY, H:m'))->getStyle('C' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('D' . $row, $content->pasien->nomor_rm)->getStyle('D' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('E' . $row, $content->pasien->nama);
            $sheet->setCellValue('F' . $row, $content->pasien->kelamin);
            if ($content->dokter) {
                $sheet->setCellValue('G' . $row, $content->dokter->nama);
            } else {
                $sheet->setCellValue('G' . $row, 'Belum ditentukan');
            }
            $sheet->getStyle('A' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('B' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('C' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('D' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('E' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('F' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('G' . $row)->applyFromArray($setStyle);
            $number++;
        }

        if (ob_get_contents()) ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Mencetak laporan billing dalam pdf
     *
     * @param Request           $request           menerima request
     * @param BillingRepository $billingRepository men-generate data
     *
     * @return mixed
     */
    public function lapBillingPdf(Request $request, BillingRepository $billingRepository)
    {
        $listDataDone = [];
        $logPendaftaranId = $billingRepository->getLogPendaftaranIdFromBilling('Done');
        for ($indexId = 0; $indexId < count($logPendaftaranId); $indexId++) {
            $billingId = $billingRepository->getDoneBillingId($logPendaftaranId[$indexId]->log_pendaftaran_id);
            if (!empty($billingId)) {
                $listDataDone[$indexId] = $billingId[0]->log_pendaftaran_id;
            }
        }

        $data['data'] = $billingRepository->getListDataReport($request->tanggal_awal, $request->tanggal_akhir, $request->filter_pasien, $listDataDone)->get();
        $data['data']->nama_laporan   = "Laporan Billing";
        $filename       = 'Laporan_Billing_' . date('YmdHis') . '.pdf';

        $template                       = 'print_laporan_billing';
        $data['data']->tanggal_awal     = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->tanggal_akhir    = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->printedBy        = Auth::user()->name;
        $data['data']->printDate        = date('d/m/Y H:i:s', strtotime(now()));
        $data['data']->totalData        = $data['data']->count();
        $data['dataDetail']             = json_decode($data['data']);

        $this->exportPdf(
            $data,
            $filename,
            $template
        );
    }

    /**
     * Mencetak laporan billing ke excel
     *
     * @param Request           $request           menerima request
     * @param BillingRepository $billingRepository men-generate data
     *
     * @return mixed
     */
    public function lapBillingExcel(Request $request, BillingRepository $billingRepository)
    {
        $listDataDone = [];
        $logPendaftaranId = $billingRepository->getLogPendaftaranIdFromBilling('Done');
        for ($indexId = 0; $indexId < count($logPendaftaranId); $indexId++) {
            $billingId = $billingRepository->getDoneBillingId($logPendaftaranId[$indexId]->log_pendaftaran_id);
            if (!empty($billingId)) {
                $listDataDone[$indexId] = $billingId[0]->log_pendaftaran_id;
            }
        }

        $data = $billingRepository->getListDataReport($request->tanggal_awal, $request->tanggal_akhir, $request->filter_pasien, $listDataDone)->get();
        $nama_laporan   = "Laporan Billing";
        $filename       = 'Laporan_Billing_' . date('YmdHis') . '.xlsx';

        $template       = 'template_laporan_billing.xlsx';
        $data->request  = $request;
        $this->exportExcelBilling($data, $filename, $template, $nama_laporan);
    }

    public function exportExcelBilling($data, $filename, $template, $nama_laporan)
    {
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/' . $template));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A10', $nama_laporan);
        $sheet->setCellValue('C12', Carbon::parse($data->request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($data->request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));


        $setStyle = [
            'borders' => [
                'top' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'right' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'bottom' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'left' => [
                    'borderStyle' => Border::BORDER_THIN
                ],

            ],
            'font' => [
                'size' => '11px'
            ]
        ];

        $number = 1;
        $grandTotal = 0;
        foreach ($data as $content) {
            $row = 14 + $number;
            $sheet->setCellValue('A' . $row, $number)->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('B' . $row, $content->logPendaftaran->nomor_pendaftaran)->getStyle('B' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('C' . $row, Carbon::parse($content->logPendaftaran->datetime)->locale('id')->isoFormat('Do MMMM YYYY, H:m'))->getStyle('C' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('D' . $row, $content->pasien->nomor_rm)->getStyle('D' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('E' . $row, $content->pasien->nama);
            $sheet->setCellValue('F' . $row, $content->pasien->kelamin);
            $sheet->setCellValue('G' . $row, number_format($content->pembayaran_diskon))->getStyle('G' . $row)->getAlignment()->setHorizontal('right');
            $sheet->getStyle('A' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('B' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('C' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('D' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('E' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('F' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('G' . $row)->applyFromArray($setStyle);
            $number++;
            $grandTotal += $content->pembayaran_diskon;
        }
        $lastRow = 14 + $number;
        $sheet->setCellValue('F' . $lastRow, 'Grand Total');
        $sheet->setCellValue('G' . $lastRow, number_format($grandTotal))->getStyle('G' . $lastRow)->getAlignment()->setHorizontal('right');
        $sheet->getStyle('F' . $lastRow)->applyFromArray($setStyle);
        $sheet->getStyle('G' . $lastRow)->applyFromArray($setStyle);

        if (ob_get_contents()) ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function pdfLaporanKunjungan(Request $request, LogPendaftaranRepository $logPendaftaranRepository)
    {
        $data['data'] = $logPendaftaranRepository->getInRangeWithStatus($request->tanggal_awal, $request->tanggal_akhir, $request->filter_pasien, $request->status_finalisasi)->get();
        $data['data']->nama_laporan   = "Laporan Kunjungan";
        $filename       = 'Laporan_Kunjungan_' . date('YmdHis') . '.pdf';
        $template                       = 'print_laporan_kunjungan';
        $data['data']->printDate        = date('d/m/Y H:i:s', strtotime(now()));
        $data['data']->tanggal_awal     = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->tanggal_akhir    = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->printedBy        = Auth::user()->name;

        $this->exportPdf(
            $data,
            $filename,
            $template
        );
    }

    public function excelLaporanKunjungan(LogPendaftaranRepository $logPendaftaranRepository, Request $request)
    {
        $data = $logPendaftaranRepository->getInRangeWithStatus($request->tanggal_awal, $request->tanggal_akhir, $request->filter_pasien, $request->status_finalisasi)->get();


        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="Laporan_Kunjungan_'.date('YmdHis').'.xlsx'. '"');

        $setStyle = [
            'borders' => [
                'top' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'right' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'bottom' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'left' => [
                    'borderStyle' => Border::BORDER_THIN
                ],

            ],
        ];

        $borderArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ]
        ];

        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/template_laporan_kunjungan.xlsx'));

        $drawing = new Drawing;
        $drawing->setName('Logo');
        $drawing->setPath(public_path('images/header.png'));
        $drawing->setWidthAndHeight(850, 400);
        $drawing->setCoordinates('A1');
        $drawing->setWorksheet($spreadsheet->getActiveSheet(0)->mergeCells('A1:G9'));
        $spreadsheet->getDefaultStyle()->getFont()->setName('Times New Roman')->setSize(10);
        $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(5)->setAutoSize(false);
        $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(14)->setAutoSize(false);
        $spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(14)->setAutoSize(false);
        $spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(14);
        $spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(26);
        $spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(15);
        $spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(18);

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->getStyle('A13')->getFont()->setSize(12)->setBold(true);
        $sheet->getStyle('A14')->getFont()->setBold(true);
        $sheet->mergeCells('A13:G13')->setCellValue('A13', 'Laporan Kunjungan Pasien');
        $sheet->mergeCells('A14:G14')->setCellValue('A14', Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));
        $spreadsheet->getActiveSheet()->getStyle('A11:G16')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A16', 'No.');
        $sheet->setCellValue('B16', 'No Pendaftaran');
        $sheet->setCellValue('C16', 'Tgl Pendaftaran');
        $sheet->setCellValue('D16', 'Nomor RM');
        $sheet->setCellValue('E16', 'Nama Pasien');
        $sheet->setCellValue('F16', 'Jenis Kelamin');
        $sheet->setCellValue('G16', 'Unit');
        $sheet->getStyle('A16:G16')->applyFromArray($borderArray);

        $number = 1;
        foreach ($data as $content) {
            $row = 16 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->setCellValue('B' . $row, $content->nomor_pendaftaran);
            $sheet->setCellValue('C' . $row, Carbon::parse($content->datetime)->format('d-m-Y'));
            $sheet->setCellValue('D' . $row, $content->pasien->nomor_rm);
            $sheet->setCellValue('E' . $row, $content->pasien->nama);
            $sheet->setCellValue('F' . $row, $content->pasien->kelamin);
            $sheet->setCellValue('G' . $row, $content->masterUnit->unit);
            $sheet->getStyle('A'.$row.':D'.$row)->getAlignment()->setHorizontal('center');
            $sheet->getStyle('A'.$row.':G'.$row)->applyFromArray($borderArray);
            $number++;
        }
        $lastRow = 14 + $number;
        $sheet->getStyle('F' . $lastRow)->applyFromArray($setStyle);
        $sheet->getStyle('G' . $lastRow)->applyFromArray($setStyle);

        if (ob_get_contents()) ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function lapKlinikIntegrasiToPdf(Request $request, LogKlinikIntegrasiRepository $logKlinikIntegrasiRepository)
    {
        $unitId = $request->unit_id;
        $status_finalisasi = $request->status_finalisasi ?? 'Ready';

        $data['data'] = $logKlinikIntegrasiRepository->getInRange($request->tanggal_awal, $request->tanggal_akhir, $status_finalisasi, $request->filter_pasien)->get();

        if ($request->unit_id == "20") {
            $data['data']->nama_laporan   = "Laporan Klinik Integrasi";
            $filename       = 'Laporan_Klinik_Integrasi_' . date('YmdHis') . '.pdf';
        }

        $template                       = 'print_klinik_integrasi';

        $template                       = 'print_klinik_integrasi';
        $data['data']->tanggal_awal     = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->tanggal_akhir    = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->printedBy        = Auth::user()->name;
        $data['data']->printDate        = date('d/m/Y H:i:s', strtotime(now()));
        $data['data']->totalData        = $data['data']->count();
        $data['dataDetail']             = json_decode($data['data']);

        $this->exportPdf(
            $data,
            $filename,
            $template
        );
    }

    public function lapKlinikIntegrasiToExcel(Request $request, LogKlinikIntegrasiRepository $logKlinikIntegrasiRepository)
    {
        $unitId = $request->unit_id;
        $status_finalisasi = $request->status_finalisasi ?? 'Ready';
        $data = [];

        $logKlinikIntegrasiRepository->getInRange($request->tanggal_awal, $request->tanggal_akhir, $status_finalisasi, $request->filter_pasien)
            ->chunk(5000, function ($chunkData) use (&$data, $unitId, $request) {
                $data = $chunkData;

                if ($unitId == "20") {
                    $nama_laporan = "Laporan Klinik Integrasi";
                    $filename = 'Laporan_Klinik_Integrasi_' . date('YmdHis') . '.xlsx';
                }

                $template = 'template_laporan_klinik_integrasi.xlsx';
                $data->request = $request;
                $this->exportExcelKlinikIntegrasi($data, $filename, $template, $nama_laporan);
            });
    }


    public function exportExcelKlinikIntegrasi($data, $filename, $template, $nama_laporan)
    {
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/' . $template));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A10', $nama_laporan);
        $sheet->setCellValue('C12', Carbon::parse($data->request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($data->request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));


        $setStyle = [
            'borders' => [
                'top' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'right' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'bottom' => [
                    'borderStyle' => Border::BORDER_THIN
                ],
                'left' => [
                    'borderStyle' => Border::BORDER_THIN
                ],

            ],
            'font' => [
                'size' => '11px'
            ]
        ];

        $number = 1;
        foreach ($data as $content) {
            // Tanggal lahir
            $tanggal_lahir = Carbon::parse($content->pasien->tanggal_lahir);
            // Tanggal kunjungan
            $tanggal_kunjungan = Carbon::parse($content->created_at);
            // Hitung umur
            $umur = $tanggal_lahir->diffInYears($tanggal_kunjungan);

            $row = 14 + $number;
            $sheet->setCellValue('A' . $row, $number)->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('B' . $row, Carbon::parse($content->created_at)->locale('id')->isoFormat('Do MMMM YYYY'))->getStyle('B' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('C' . $row, $content->pasien->nama)->getStyle('C' . $row);
            $sheet->setCellValue('D' . $row, $content->pasien->nomor_rm)->getStyle('D' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('E' . $row, $umur . ' Tahun');
            $sheet->setCellValue('F' . $row, $content->pasien->kelamin);
            if($content->logBilling){
                $sheet->setCellValue('G' . $row, $content->logBilling->pembayaran_jenis);
            }else{
                $sheet->setCellValue('G' . $row, 'Belum ditentukan');
            }
            $sheet->setCellValue('H' . $row, $content->pendaftaran->status_pasien);

            foreach($content->dataIcd10 as $icd10){
                if($icd10){
                    $sheet->setCellValue('I' . $row, $icd10->nama_icd10);
                }else{
                    $sheet->setCellValue('I' . $row, 'Belum ditentukan');
                }
            }
            foreach($content->dataIcd9 as $icd9){
                if($icd10){
                    $sheet->setCellValue('J' . $row, $icd9->nama_icd9);
                }else{
                    $sheet->setCellValue('J' . $row, 'Belum ditentukan');
                }
            }
            $sheet->setCellValue('K' . $row, $content->mahasiswa->name);

            if ($content->getDokter) {
                $sheet->setCellValue('L' . $row, $content->getDokter->name);
            } else {
                $sheet->setCellValue('L' . $row, 'Belum ditentukan');
            }
            $sheet->getStyle('A' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('B' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('C' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('D' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('E' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('F' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('G' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('H' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('I' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('J' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('K' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('L' . $row)->applyFromArray($setStyle);
            $number++;
        }

        if (ob_get_contents()) ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
