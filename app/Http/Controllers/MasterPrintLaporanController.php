<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\Repositories\LogRadiologiRepository;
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

        $filename  = 'Laporan_Radiologi_' . date('YmdHis') . '.xlsx';


        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/template_laporan.xls'));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('G3', $request->nama_laporan);
        $sheet->setCellValue('G5', $request->tanggal_awal);
        $sheet->setCellValue('G7', $request->tanggal_akhir);

        $number = 1;
        foreach ($data->get() as $content) {
            $row = 10 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->setCellValue('B' . $row, $content->pendaftaran->nomor_pendaftaran);
            $sheet->setCellValue('C' . $row, $content->pendaftaran->datetime);
            $sheet->setCellValue('D' . $row, $content->pasien->nomor_rm);
            $sheet->setCellValue('E' . $row, $content->pasien->nama);
            $sheet->setCellValue('F' . $row, $content->pasien->kelamin);
            $sheet->setCellValue('G' . $row, $content->teknik_radiologi->nama);
            $number++;
        }
        ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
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
        } else if ($request->status_finalisasi == "All") {
            $data['data'] = $logRadiologiRepository->getInRangeWithStatusPemeriksaan($request->tanggal_awal, $request->tanggal_akhir, $request->jenis_pemeriksaan)->get();
        }

        $filename  = 'Laporan_Radiologi_' . date('YmdHis') . '.pdf';

        $data['data']->nama_laporan = $request->nama_laporan;
        $data['data']->tanggal_awal =  $request->tanggal_awal;
        $data['data']->tanggal_akhir =  $request->tanggal_akhir;

        $data['dataDetail'] = json_decode($data['data']);

        $content        = view('pages.printTemplate.template_laporan_pdf', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'A4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output($filename, 'D');
    }
}
