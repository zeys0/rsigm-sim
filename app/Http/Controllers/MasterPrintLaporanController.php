<?php

namespace App\Http\Controllers;

use App\MasterTeknikRadiologi;
use App\Repositories\LogRadiologiRepository;
use App\Repositories\LogSpesialisRepository;
use App\Repositories\LogIgdRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Spipu\Html2Pdf\Html2Pdf; 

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
        } else if ($request->status_finalisasi == "All") {
            $data = $logRadiologiRepository->getInRangeWithStatusPemeriksaan($request->tanggal_awal, $request->tanggal_akhir, $request->jenis_pemeriksaan);
        }

        if ($request->jenis_pemeriksaan != 'semua') {
            $data->jenis_pemeriksaan = MasterTeknikRadiologi::find($request->jenis_pemeriksaan)->nama;
        } else {
            $data->jenis_pemeriksaan = $request->jenis_pemeriksaan;
        }

        $template       = 'template_laporan.xlsx';
        $filename       = 'Laporan_Radiologi_' . date('YmdHis') . '.xlsx';
        $data->request  = $request;
        $this->exportExcel($data, $filename, $template);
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
            $data['total'] = $logRadiologiRepository->getInrange($request->tanggal_awal, $request->tanggal_akhir)->get()->groupBy('teknik_radiologi.nama');
        } else if ($request->status_finalisasi == "All") {
            $data['data'] = $logRadiologiRepository->getInRangeWithStatusPemeriksaan($request->tanggal_awal, $request->tanggal_akhir, $request->jenis_pemeriksaan)->get();
        }

        if ($request->jenis_pemeriksaan != 'semua') {
            $data['data']->jenis_pemeriksaan = MasterTeknikRadiologi::find($request->jenis_pemeriksaan)->nama;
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

 
    public function lapSpesialisToPdf(Request $request, LogSpesialisRepository $logSpesialisRepository) 
    {
        
        
        if ($request->status_finalisasi == "All" && $request->filter_dokter == "semua" && $request->filter_pasien == "semua") {
            $data['data'] = $logSpesialisRepository->getInrange($request->tanggal_awal, $request->tanggal_akhir, $request->unit_id)->get();
            $data['total'] = $logSpesialisRepository->getInrange($request->tanggal_awal, $request->tanggal_akhir, $request->unit_id)->get()->groupBy('dokter.nama');
        } else if ($request->status_finalisasi == "All") {
            $data['data'] = $logSpesialisRepository->getInRangeWithDokterAndPasien($request->tanggal_awal, $request->tanggal_akhir, $request->filter_dokter, $request->filter_pasien, $request->status_finalisasi, $request->unit_id)->get();
        }
         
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
        }
        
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

    public function lapSpesialisToExcel(Request $request, LogSpesialisRepository $logSpesialisRepository)
    {
        
        if ($request->status_finalisasi == "All" && $request->filter_dokter == "semua" && $request->filter_pasien == "semua") {
            $data = $logSpesialisRepository->getInrange($request->tanggal_awal, $request->tanggal_akhir, $request->unit_id)->get();
        } else if ($request->status_finalisasi == "All") {
            $data = $logSpesialisRepository->getInRangeWithDokterAndPasien($request->tanggal_awal, $request->tanggal_akhir, $request->filter_dokter, $request->filter_pasien, $request->status_finalisasi, $request->unit_id)->get();
        } 
        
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

        ob_end_clean();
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
        if ($request->status_finalisasi == "All" && $request->dokter_id == 'semua' && $request->pasien_id == 'semua') {
            $data['data'] = $logIgdRepository->getInRange($request->tanggal_awal, $request->tanggal_akhir)->get();
        } else {
            $data['data'] = $logIgdRepository->getInRangeWithDokterAndPasien($request->tanggal_awal, $request->tanggal_akhir, $request->dokter_id, $request->pasien_id, $request->status_finalisasi)->get();
        }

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
        if ($request->status_finalisasi == "All" && $request->dokter_id == 'semua' && $request->pasien_id == 'semua') {
            $data = $logIgdRepository->getInRange($request->tanggal_awal, $request->tanggal_akhir)->get();
        } else {
            $data = $logIgdRepository->getInRangeWithDokterAndPasien($request->tanggal_awal, $request->tanggal_akhir, $request->dokter_id, $request->pasien_id, $request->status_finalisasi)->get();
        }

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
        $html2pdf       = new Html2Pdf('P', 'A4', 'en');
        ob_end_clean();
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
    public function exportExcel($data, $filename, $template)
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
            $sheet->setCellValue('G' . $row, $content->teknik_radiologi->nama);
            $sheet->getStyle('A' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('B' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('C' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('D' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('E' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('F' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('G' . $row)->applyFromArray($setStyle);
            $number++;
        }

        ob_end_clean();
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

        ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
