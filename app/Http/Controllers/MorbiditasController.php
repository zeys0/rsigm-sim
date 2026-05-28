<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;


class MorbiditasController extends Controller
{

    public function index(Request $request)
    {
        $data['app'] = $this->app;
        return view('pages.morbiditas.morbiditas', $data);
    }

    public function rawatInap(Request $request)
    {
        $data['app'] = $this->app;
        return view('pages.morbiditas.rincian_rawat_inap', $data);
    }

    public function data(Request $request)
    {
        $tanggalAwal = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggalAkhir = date('Y-m-d', strtotime($request->tanggal_akhir));
        $data = DB::select(
            "SELECT
                final_result.kode_icd10, final_result.nama_icd10,
                SUM(final_result.perempuan_0_6_hari) AS sum_p_0_6_hari,
                SUM(final_result.lakilaki_0_6_hari) AS sum_l_0_6_hari,
                SUM(final_result.perempuan_7_28_hari) AS sum_p_7_28_hari,
                SUM(final_result.lakilaki_7_28_hari) AS sum_l_7_28_hari,
                SUM(final_result.perempuan_29_365_hari) AS sum_p_29_365_hari,
                SUM(final_result.lakilaki_29_365_hari) AS sum_l_29_365_hari,
                SUM(final_result.perempuan_1_4_tahun) AS sum_p_1_4_tahun,
                SUM(final_result.lakilaki_1_4_tahun) AS sum_l_1_4_tahun,
                SUM(final_result.perempuan_5_14_tahun) AS sum_p_5_14_tahun,
                SUM(final_result.lakilaki_5_14_tahun) AS sum_l_5_14_tahun,
                SUM(final_result.perempuan_15_24_tahun) AS sum_p_15_24_tahun,
                SUM(final_result.lakilaki_15_24_tahun) AS sum_l_15_24_tahun,
                SUM(final_result.perempuan_25_44_tahun) AS sum_p_25_44_tahun,
                SUM(final_result.lakilaki_25_44_tahun) AS sum_l_25_44_tahun,
                SUM(final_result.perempuan_45_64_tahun) AS sum_p_45_64_tahun,
                SUM(final_result.lakilaki_45_64_tahun) AS sum_l_45_64_tahun,
                SUM(final_result.perempuan_65_tahun) AS sum_p_65_tahun,
                SUM(final_result.lakilaki_65_tahun) AS sum_l_65_tahun,
                COUNT(final_result.kode_icd10) AS total
            FROM (
                SELECT
                    result.kode_icd10, result.nama_icd10, result.umur_hari, result.umur_tahun, result.kelamin,
                        IF (result.kelamin='Perempuan' AND result.umur_hari <= 6, 1, 0) AS perempuan_0_6_hari,
                        IF (result.kelamin='Laki-laki' AND result.umur_hari <= 6, 1, 0) AS lakilaki_0_6_hari,
                        IF (result.kelamin='Perempuan' AND result.umur_hari >= 7 AND result.umur_hari <= 28, 1, 0) AS perempuan_7_28_hari,
                        IF (result.kelamin='Laki-laki' AND result.umur_hari >= 7 AND result.umur_hari <= 28, 1, 0) AS lakilaki_7_28_hari,
                        IF (result.kelamin='Perempuan' AND result.umur_hari >= 29 AND result.umur_hari <= 365, 1, 0) AS perempuan_29_365_hari,
                        IF (result.kelamin='Laki-laki' AND result.umur_hari >= 29 AND result.umur_hari <= 365, 1, 0) AS lakilaki_29_365_hari,
                        IF (result.kelamin='Perempuan' AND result.umur_hari > 365 AND result.umur_tahun >= 1 AND result.umur_tahun <= 4, 1, 0) AS perempuan_1_4_tahun,
                        IF (result.kelamin='Laki-laki' AND result.umur_hari > 365 AND result.umur_tahun >= 1 AND result.umur_tahun <= 4, 1, 0) AS lakilaki_1_4_tahun,
                        IF (result.kelamin='Perempuan' AND result.umur_tahun >= 5 AND result.umur_tahun <= 14, 1, 0) AS perempuan_5_14_tahun,
                        IF (result.kelamin='Laki-laki' AND result.umur_tahun >= 5 AND result.umur_tahun <= 14, 1, 0) AS lakilaki_5_14_tahun,
                        IF (result.kelamin='Perempuan' AND result.umur_tahun >= 15 AND result.umur_tahun <= 24, 1, 0) AS perempuan_15_24_tahun,
                        IF (result.kelamin='Laki-laki' AND result.umur_tahun >= 15 AND result.umur_tahun <= 24, 1, 0) AS lakilaki_15_24_tahun,
                        IF (result.kelamin='Perempuan' AND result.umur_tahun >= 25 AND result.umur_tahun <= 44, 1, 0) AS perempuan_25_44_tahun,
                        IF (result.kelamin='Laki-laki' AND result.umur_tahun >= 25 AND result.umur_tahun <= 44, 1, 0) AS lakilaki_25_44_tahun,
                        IF (result.kelamin='Perempuan' AND result.umur_tahun >= 45 AND result.umur_tahun <= 64, 1, 0) AS perempuan_45_64_tahun,
                        IF (result.kelamin='Laki-laki' AND result.umur_tahun >= 45 AND result.umur_tahun <= 64, 1, 0) AS lakilaki_45_64_tahun,
                        IF (result.kelamin='Perempuan' AND result.umur_tahun >= 65, 1, 0) AS perempuan_65_tahun,
                        IF (result.kelamin='Laki-laki' AND result.umur_tahun >= 65, 1, 0) AS lakilaki_65_tahun
                FROM (
                    SELECT
                        a.kode_icd10, a.nama_icd10,
                        TIMESTAMPDIFF(DAY, c.tanggal_lahir, b.`datetime`) AS umur_hari,
                        TIMESTAMPDIFF(YEAR, c.tanggal_lahir, b.`datetime`) AS umur_tahun,
                        c.kelamin
                    FROM log_icd10 a
                        INNER JOIN log_pendaftaran b ON a.log_pendaftaran_id=b.id AND b.deleted_at IS NULL
                        INNER JOIN pasien c ON b.pasien_id=c.id
                    WHERE b.instalasi_id=2 AND a.deleted_at IS NULL
                        AND cast(b.`datetime` as DATE)>='$tanggalAwal' AND cast(b.`datetime` as DATE)<='$tanggalAkhir'
                    ORDER BY a.kode_icd10
                ) result
            ) final_result
            GROUP BY
                final_result.kode_icd10, final_result.nama_icd10
            ORDER BY
                final_result.kode_icd10, final_result.nama_icd10"
        );

        return $data;
    }

    public function datatable(Request $request)
    {
        $data = $this->data($request);

        return DataTables::of($data)
            ->addIndexColumn()
            ->make(true);
    }

    public function exportExcel(Request $request)
    {
        $template = 'template_laporan_morbiditas.xlsx';
        $filename = 'Data_Morbiditas_' . date('YmdHis') . '.xlsx';
        $data = $this->data($request);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/' . $template));
        $sheet = $spreadsheet->setActiveSheetIndex(0);

        $number = 1;
        foreach ($data as $content) {
            $row = 11 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->setCellValue('B' . $row, $content->kode_icd10);
            $sheet->setCellValue('C' . $row, $content->nama_icd10);
            $sheet->setCellValue('D' . $row, $content->sum_l_0_6_hari);
            $sheet->setCellValue('E' . $row, $content->sum_p_0_6_hari);
            $sheet->setCellValue('F' . $row, $content->sum_l_7_28_hari);
            $sheet->setCellValue('G' . $row, $content->sum_p_7_28_hari);
            $sheet->setCellValue('H' . $row, $content->sum_l_29_365_hari);
            $sheet->setCellValue('I' . $row, $content->sum_p_29_365_hari);
            $sheet->setCellValue('J' . $row, $content->sum_l_1_4_tahun);
            $sheet->setCellValue('K' . $row, $content->sum_p_1_4_tahun);
            $sheet->setCellValue('L' . $row, $content->sum_l_5_14_tahun);
            $sheet->setCellValue('M' . $row, $content->sum_p_5_14_tahun);
            $sheet->setCellValue('N' . $row, $content->sum_l_15_24_tahun);
            $sheet->setCellValue('O' . $row, $content->sum_p_15_24_tahun);
            $sheet->setCellValue('P' . $row, $content->sum_l_25_44_tahun);
            $sheet->setCellValue('Q' . $row, $content->sum_p_25_44_tahun);
            $sheet->setCellValue('R' . $row, $content->sum_l_45_64_tahun);
            $sheet->setCellValue('S' . $row, $content->sum_p_45_64_tahun);
            $sheet->setCellValue('T' . $row, $content->sum_l_65_tahun);
            $sheet->setCellValue('U' . $row, $content->sum_p_65_tahun);
            $sheet->setCellValue('V' . $row, $content->total);
            $number++;
        }

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ],
            ]
        ];
        $sheet->getStyle('A11:V' . $row)->applyFromArray($styleArray);

        if (ob_get_contents()) ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function dataRawatInap(Request $request)
    {
        $tanggalAwal = date("Y-m-d", strtotime($request->tanggal_awal));
        $tanggalAkhir = date("Y-m-d", strtotime($request->tanggal_akhir));

        $query = "SELECT
                result.keterangan, COUNT(result.keterangan) AS jumlah_pasien,
                SUM(hari_perawatan) AS total_hari_perawatan
            FROM (
                SELECT
                    c.keterangan, b.nomor,
                    TIMESTAMPDIFF(DAY, a.`tanggal_mulai`, IFNULL(a.tanggal_selesai, a.updated_at)) AS hari_perawatan
                FROM log_rekam_medis a
                    INNER JOIN kamar b ON a.kamar_id=b.id
                    INNER JOIN kamar_type c ON b.kamar_type_id=c.id
                WHERE
                    a.tipe='Rawat Inap' AND
                    a.deleted_at IS NULL AND
                    cast(a.`tanggal_mulai` as DATE)>='$tanggalAwal' AND
                    cast(a.`tanggal_mulai` as DATE)<='$tanggalAkhir'
                ) result
            GROUP BY result.keterangan
            ORDER BY result.keterangan;";
        $data['rawatInap'] = DB::select($query);

        $data['sumPasien'] = 0;
        $data['sumHari'] = 0;
        foreach($data['rawatInap'] as $eachData) {
            $data['sumPasien'] =  $data['sumPasien'] + $eachData->jumlah_pasien;
            $data['sumHari'] = $data['sumHari'] + $eachData->total_hari_perawatan;
        }

        return view('pages.morbiditas.result_rawat_inap', $data);
    }
}

