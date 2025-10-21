<?php

namespace App\Http\Controllers;

use App\MasterDiagnosa;
use App\MasterTindakan;
use App\Repositories\RekapitulasiRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Datatables;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class RekapitulasiController extends Controller
{
    public function pasien() {
        $data['diagnosa'] = MasterDiagnosa::select("*")
            ->orderBy("diagnosa", "asc")
            ->get();
        $data['terapi'] = MasterTindakan::select("*")
            ->orderBy("tindakan", "asc")
            ->get();
        return view('pages.rekapitulasi.pasien', $data);
    }

    public function dataRekapPasien( Request $request, RekapitulasiRepository $rekapitulasiRepository) {
        $tanggal_awal = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir = date('Y-m-d', strtotime($request->tanggal_akhir));
        $minimal_umur = $request->minimal_umur;
        $maksimal_umur = $request->maksimal_umur;
        $gender = $request->gender;
        $diagnosa = $request->diagnosa;
        $terapi = $request->terapi;

        $data = $rekapitulasiRepository->pasienWithFilter(
            $tanggal_awal,
            $tanggal_akhir,
            $minimal_umur,
            $maksimal_umur,
            $gender,
            $diagnosa,
            $terapi
        );

        return Datatables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

    public function exportRekapPasienToExcel(Request $request, RekapitulasiRepository $rekapitulasiRepository) {
        $tanggal_awal = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir = date('Y-m-d', strtotime($request->tanggal_akhir));
        $minimal_umur = $request->minimal_umur;
        $maksimal_umur = $request->maksimal_umur;
        $gender = $request->gender;
        $diagnosa = $request->diagnosa;
        $terapi = $request->terapi;

        $data = $rekapitulasiRepository->pasienWithFilter(
            $tanggal_awal,
            $tanggal_akhir,
            $minimal_umur,
            $maksimal_umur,
            $gender,
            $diagnosa,
            $terapi
        );
        $template = 'template_rekapitulasi_pasien.xlsx';
        $filename = 'Rekapitulasi_Pasien_' . date('YmdHis') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/' . $template));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A10', 'Rekapitulasi Pasien');
        $sheet->setCellValue('C12', Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));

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
            $sheet->setCellValue('B' . $row, $content->nama)->getStyle('B' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('C' . $row, $content->umur)->getStyle('C' . $row)->getAlignment()->setHorizontal('center');

            $sheet->setCellValue('D' . $row, $content->kelamin)->getStyle('D' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('E' . $row, $content->diagnosa)->getStyle('E' . $row)->getAlignment()->setHorizontal('center');
            $sheet->setCellValue('F' . $row, $content->tindakan)->getStyle('F' . $row)->getAlignment()->setHorizontal('center');


            $sheet->getStyle('A' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('B' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('C' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('D' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('E' . $row)->applyFromArray($setStyle);
            $sheet->getStyle('F' . $row)->applyFromArray($setStyle);
            $number++;
        }

        if (ob_get_contents()) ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function omset() {

        return view('pages.rekapitulasi.omset');
    }

    public function dataOmset(Request $request, RekapitulasiRepository $rekapitulasiRepository) {
        $tanggal_awal = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir = date('Y-m-d', strtotime($request->tanggal_akhir));

        $data = $rekapitulasiRepository->omset($tanggal_awal, $tanggal_akhir);

        return Datatables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

    public function penangananTerbanyak() {

        return view('pages.rekapitulasi.penangananTerbanyak');
    }

    public function dataPenangananTerbanyak(Request $request, RekapitulasiRepository $rekapitulasiRepository) {
        $tanggal_awal = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir = date('Y-m-d', strtotime($request->tanggal_akhir));
        $limit = 10;

        $data = $rekapitulasiRepository->penangananTerbanyak($tanggal_awal, $tanggal_akhir, $limit);

        return Datatables::of($data)
            ->addIndexColumn()
            ->make(true);
    }
}
