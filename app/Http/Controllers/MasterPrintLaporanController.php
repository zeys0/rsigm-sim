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
        $data = [];
        if ($request->nama_laporan == 'Radiologi') {
            $data = $logRadiologiRepository->getInRangeWithStatus($request->tanggal_awal, $request->tanggal_akhir, $request->status_finalisasi);
            $filename  = 'Laporan_Radiologi_' . date('YmdHis') . '.xlsx';
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/template_laporan.xls'));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('G3', $request->nama_laporan);
        $sheet->setCellValue('G5', $request->tanggal_awal);
        $sheet->setCellValue('G7', $request->tanggal_akhir);

        $number = 1;
        foreach ($data as $content) {
            $row = 10 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->setCellValue('B' . $row, $content->pendaftaran->nomor_pendaftaran);
            $sheet->setCellValue('C' . $row, $content->pendaftaran->created_at);
            $sheet->setCellValue('D' . $row, $content->pasien->nomor_rm);
            $sheet->setCellValue('E' . $row, $content->pasien->nama);
            $sheet->setCellValue('F' . $row, $content->pasien->kelamin);
            $sheet->setCellValue('G' . $row, $content->pasien->kelamin);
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
    public function exportPdf(Request $request, LogRadiologiRepository $logRadiologiRepository)
    {
        $data = [];
        if ($request->nama_laporan == 'Radiologi') {
            $data = $logRadiologiRepository->getInRangeWithStatus($request->tanggal_awal, $request->tanggal_akhir, $request->status_finalisasi);
            $filename  = 'Laporan_Radiologi_' . date('YmdHis') . '.xlsx';
        }

        $content        = view('pages.printTemplate.template_laporan_pdf', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'A4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }
}
