<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Spipu\Html2Pdf\Html2Pdf;

use App\LogTindakan;
use App\MasterDirektur;

class LaporanKeuanganV2Controller extends Controller
{
    public function penerimaan()
    {
        return view('pages.laporan_keuangan.laporan_keuangan_penerimaan_v2');
    }

    public function penerimaanData(Request $request)
    {
        $unit_id        = $request->unit_id;
        $tanggal_awal   = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir  = date('Y-m-d', strtotime($request->tanggal_akhir));
        $addFilters     = "";
        switch ($request->klinik_integrasi) {
            case 'Semua':
                // nothing
                break;
            case 'Ya':
                $addFilters .= " AND mu.unit ='Klinik Integrasi' ";
                break;
            case 'Tidak':
                $addFilters .= " AND mu.unit <> 'Klinik Integrasi' ";
                break;
        }

        if ($request->departemen_id != null) {
            $addFilters .= " AND mu.departemen_id = $request->departemen_id ";
        }

        if ($unit_id != null) {
            $addFilters .= " AND mu.id = $unit_id ";
        }

        $data   = DB::select(
            "SELECT
                lby.pembayaran_tanggal, lp.unit_id, mu.unit, p.nomor_rm, p.nama, '' AS dokter,
                lp.nomor_pendaftaran, lby.pembayaran_tunai, lby.pembayaran_debit_nominal,
                lby.pembayaran_total, (lby.pembayaran_tunai + lby.pembayaran_debit_nominal) AS total_penerimaan
            FROM log_billing_bayar lby
                INNER JOIN log_billing lb ON lby.log_billing_id = lb.id
                INNER JOIN pasien p ON lby.pasien_id = p.id
                INNER JOIN log_pendaftaran lp ON lby.log_pendaftaran_id=lp.id
                INNER JOIN master_unit mu ON lp.unit_id=mu.id
            WHERE
                DATE_FORMAT(lby.pembayaran_tanggal, '%Y-%m-%d') >= '$tanggal_awal' AND
                DATE_FORMAT(lby.pembayaran_tanggal, '%Y-%m-%d') <= '$tanggal_akhir' $addFilters;"
        );

        $data_sum   = DB::select(
            "SELECT
                SUM(lby.pembayaran_tunai) as total_tunai,
                SUM(lby.pembayaran_debit_nominal) as total_non_tunai,
                SUM(lby.pembayaran_tunai + lby.pembayaran_debit_nominal) as total_penerimaan
            FROM log_billing_bayar lby
                INNER JOIN log_billing lb ON lby.log_billing_id = lb.id
                INNER JOIN pasien p ON lby.pasien_id = p.id
                INNER JOIN log_pendaftaran lp ON lby.log_pendaftaran_id=lp.id
                INNER JOIN master_unit mu ON lp.unit_id=mu.id
            WHERE
                DATE_FORMAT(lby.pembayaran_tanggal, '%Y-%m-%d') >= '$tanggal_awal' AND
                DATE_FORMAT(lby.pembayaran_tanggal, '%Y-%m-%d') <= '$tanggal_akhir' $addFilters;"
        );
        return Datatables::of($data)
            ->with('total_sum', $data_sum[0])
            ->addIndexColumn()
            ->make(true);
    }

    public function pendapatanDataExcel(Request $request)
    {
        $unit_id        = $request->unit_id;
        $tanggal_awal   = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir  = date('Y-m-d', strtotime($request->tanggal_akhir));
        $addFilters     = "";
        switch ($request->klinik_integrasi) {
            case 'Semua':
                // nothing
                break;
            case 'Ya':
                $addFilters .= " AND mu.unit ='Klinik Integrasi' ";
                break;
            case 'Tidak':
                $addFilters .= " AND mu.unit <> 'Klinik Integrasi' ";
                break;
        }

        if ($request->departemen_id != null) {
            $addFilters .= " AND mu.departemen_id = $request->departemen_id ";
        }

        if ($unit_id != null) {
            $addFilters .= " AND mu.id = $unit_id ";
        }

        $data   = DB::select(
            "SELECT
                lby.pembayaran_tanggal, lp.unit_id, mu.unit, p.nomor_rm, p.nama, '' AS dokter,
                lp.nomor_pendaftaran, lby.pembayaran_tunai, lby.pembayaran_debit_nominal,
                lby.pembayaran_total, (lby.pembayaran_tunai + lby.pembayaran_debit_nominal) AS total_penerimaan
            FROM log_billing_bayar lby
                INNER JOIN log_billing lb ON lby.log_billing_id = lb.id
                INNER JOIN pasien p ON lby.pasien_id = p.id
                INNER JOIN log_pendaftaran lp ON lby.log_pendaftaran_id=lp.id
                INNER JOIN master_unit mu ON lp.unit_id=mu.id
            WHERE
                DATE_FORMAT(lby.pembayaran_tanggal, '%Y-%m-%d') >= '$tanggal_awal' AND
                DATE_FORMAT(lby.pembayaran_tanggal, '%Y-%m-%d') <= '$tanggal_akhir' $addFilters
            ORDER BY lby.pembayaran_tanggal DESC;"
        );

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_keuangan_penerimaan_' . date('YmdHis') . '.xlsx"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/template_laporan_keuangan_penerimaan_v2.xlsx'));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A9', 'Periode : ' . Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));
        $number             = 1;
        $total_tunai        = 0;
        $total_non_tunai    = 0;
        $total_penerimaan   = 0;
        foreach ($spreadsheet->getActiveSheet()->getRowDimensions() as $rd) {
            $rd->setRowHeight(-1);
        }
        foreach ($data as $content) {
            $row = 10 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->setCellValue('B' . $row, Carbon::parse($content->pembayaran_tanggal)->locale('id')->isoFormat('Do MMMM YYYY'));
            $sheet->setCellValue('C' . $row, $content->unit);
            $sheet->setCellValue('D' . $row, $content->nomor_pendaftaran);
            $sheet->setCellValue('E' . $row, $content->nomor_rm);
            $sheet->setCellValue('F' . $row, $content->nama);
            $sheet->setCellValue('G' . $row, $content->pembayaran_tunai);
            $sheet->setCellValue('H' . $row, $content->pembayaran_debit_nominal);
            $sheet->setCellValue('I' . $row, $content->total_penerimaan);
            $number++;
            $total_tunai        = $total_tunai + $content->pembayaran_tunai;
            $total_non_tunai    = $total_non_tunai + $content->pembayaran_debit_nominal;
            $total_penerimaan   = $total_penerimaan + $content->total_penerimaan;
        }
        $row = 10 + $number;
        $sheet->mergeCells('A' . $row . ':F' . $row);
        $sheet->setCellValue('A' . $row, 'Total');
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('G' . $row, $total_tunai);
        $sheet->setCellValue('H' . $row, $total_non_tunai);
        $sheet->setCellValue('I' . $row, $total_penerimaan);
        $sheet->getStyle('A' . $row . ':I' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':I' . $row)->getFont()->setSize(11);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ],
            ]
        ];
        $sheet->getStyle('A11:I' . $row)->applyFromArray($styleArray);

        if (ob_get_contents()) ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function pendapatanDataPdf(Request $request)
    {
        $unit_id        = $request->unit_id;
        $tanggal_awal   = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir  = date('Y-m-d', strtotime($request->tanggal_akhir));
        $addFilters     = "";
        switch ($request->klinik_integrasi) {
            case 'Semua':
                // nothing
                break;
            case 'Ya':
                $addFilters .= " AND mu.unit ='Klinik Integrasi' ";
                break;
            case 'Tidak':
                $addFilters .= " AND mu.unit <> 'Klinik Integrasi' ";
                break;
        }

        if ($request->departemen_id != null) {
            $addFilters .= " AND mu.departemen_id = $request->departemen_id ";
        }

        if ($unit_id != null) {
            $addFilters .= " AND mu.id = $unit_id ";
        }

        $data['data']   = DB::select(
            "SELECT
                lby.pembayaran_tanggal, lp.unit_id, mu.unit, p.nomor_rm, p.nama, '' AS dokter,
                lp.nomor_pendaftaran, lby.pembayaran_tunai, lby.pembayaran_debit_nominal,
                lby.pembayaran_total, (lby.pembayaran_tunai + lby.pembayaran_debit_nominal) AS total_penerimaan
            FROM log_billing_bayar lby
                INNER JOIN log_billing lb ON lby.log_billing_id = lb.id
                INNER JOIN pasien p ON lby.pasien_id = p.id
                INNER JOIN log_pendaftaran lp ON lby.log_pendaftaran_id=lp.id
                INNER JOIN master_unit mu ON lp.unit_id=mu.id
            WHERE
                DATE_FORMAT(lby.pembayaran_tanggal, '%Y-%m-%d') >= '$tanggal_awal' AND
                DATE_FORMAT(lby.pembayaran_tanggal, '%Y-%m-%d') <= '$tanggal_akhir' $addFilters;"
        );

        $data['tanggal_awal']   = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['tanggal_akhir']  = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['printedBy']      = Auth::user()->name;
        $data['printDate']      = date('d/m/Y H:i:s', strtotime(now()));
        $filename               = "laporan_keuangan_penerimaan" . date('ymdHis') . ".pdf";
        $content                = view('pages.printTemplate.print_laporan_penerimaan_v2', $data)->render();
        $html2pdf               = new Html2Pdf('L', 'A4', 'en');
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output($filename);
    }

    public function jasaMedis($bulan = null, $tahun = null)
    {
        $tanggalAwal = ($bulan != null && $tahun != null) ? Carbon::createFromDate($tahun, $bulan)->firstOfMonth()->format('Y-m-d') : null;
        $tanggalAkhir = ($bulan != null && $tahun != null) ? Carbon::createFromDate($tahun, $bulan)->lastOfMonth()->format('Y-m-d') : null;

        return view('pages.laporan_keuangan.laporan_keuangan_jasa_medis', compact('tanggalAwal', 'tanggalAkhir'));
    }

    public function jasaMedisData(Request $request)
    {
        $result =  $this->filterDataPenerimaanDanJasaMedis('datatable', $request, 'Tidak', true);

        return Datatables::of($result['data'])
            ->with('total_sum', $result['summary'][0])
            ->addIndexColumn()
            ->make(true);
    }

    public function headerExcelJasaMedis($spreadsheet, $index, $tanggal_awal, $tanggal_akhir, $dokter)
    {
        $drawing = new Drawing;
        $drawing->setName('Logo');
        $drawing->setPath(public_path('images/header.png'));
        $drawing->setWidthAndHeight(780, 400);
        $drawing->setCoordinates('A1');
        $drawing->setWorksheet($spreadsheet->getActiveSheet($index)->mergeCells('A1:F9'));
        $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(5)->setAutoSize(false);
        $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(15)->setAutoSize(false);
        $spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(15)->setAutoSize(false);
        $spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(28);
        $spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(30);
        $spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(18);
        $spreadsheet->getActiveSheet()->getStyle('A11:A12')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $spreadsheet->getActiveSheet()->mergeCells('A11:F11')->setCellValue('A11', 'LAPORAN RINCIAN JASA MEDIS '.$dokter);
        $spreadsheet->getActiveSheet()->getStyle('A11')->getFont()->setSize(12)->setBold(true);
        $spreadsheet->getActiveSheet()->mergeCells('A12:F12')->setCellValue('A12', 'Periode '.$tanggal_awal.' s.d. '.$tanggal_akhir);
        $spreadsheet->getActiveSheet()->getStyle('A12')->getFont()->setBold(true);
    }

    public function jasaMedisDataExcel(Request $request)
    {
        $direktur = MasterDirektur::first()->nama;
        $result =  $this->filterDataPenerimaanDanJasaMedis('report', $request, 'Tidak', true);

        $tanggal_awal       = Carbon::parse(date('d-m-Y', strtotime($request->tanggal_awal)))->locale('id')->isoFormat('Do MMMM YYYY');
        $tanggal_akhir      = Carbon::parse(date('d-m-Y', strtotime($request->tanggal_akhir)))->locale('id')->isoFormat('Do MMMM YYYY');
        $tanggal_sekarang   = Carbon::parse(date('Y-m-d'))->locale('id')->isoFormat('Do MMMM YYYY');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_keuangan_jasa_medis_' . date('YmdHis') . '.xlsx"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/template_laporan_keuangan_jasa_medis.xlsx'));

        $borderArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ]
        ];

        $dokter     = '';
        $periode = '' ;
        $subTotal   = 0;
        $totalSebelumPPh = 0;
        $PPh = 0;
        $total = 0;
        $nomor = 1 ;
        $row = 14 ;
        $index = 0;

        foreach ($result['data'] as $data) {

            if ($dokter == '') {

                $dokter = $data->dokter;
                $title = explode(" ", $dokter);
                $periode = substr($data->tanggal, 0, 7);

                $this->headerExcelJasaMedis($spreadsheet, $index, $tanggal_awal, $tanggal_akhir, $dokter);
                if (str_word_count($dokter) == 1) {
                    $spreadsheet->setActiveSheetIndex($index)->setTitle($dokter);
                } elseif (str_word_count($dokter) == 2) {
                    $spreadsheet->setActiveSheetIndex($index)->setTitle($dokter);
                } else {
                    $spreadsheet->setActiveSheetIndex($index)->setTitle($title[0]." ".$title[1]." ".$title[2]);
                }

                $spreadsheet->getActiveSheet()->getStyle('B'.$row)->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->setCellValue('B'.$row, Carbon::parse(date('d-m-Y', strtotime($periode)))->locale('id')->isoFormat('MMMM YYYY'));
                $spreadsheet->getActiveSheet()->getStyle('A'.($row+1).':F'.($row+1))->applyFromArray($borderArray);
                $spreadsheet->getActiveSheet()->getStyle('A'.($row+1).':F'.($row+1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $spreadsheet->getActiveSheet()->getStyle('A'.($row+1).':F'.($row+1))->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->setCellValue('A'.($row+1), 'No');
                $spreadsheet->getActiveSheet()->setCellValue('B'.($row+1), 'Tanggal');
                $spreadsheet->getActiveSheet()->setCellValue('C'.($row+1), 'No. RM');
                $spreadsheet->getActiveSheet()->setCellValue('D'.($row+1), 'Pasien');
                $spreadsheet->getActiveSheet()->setCellValue('E'.($row+1), 'Tindakan');
                $spreadsheet->getActiveSheet()->setCellValue('F'.($row+1), 'Jasa Medis');//sheader tabel

                $spreadsheet->getActiveSheet()->getStyle('A'.($row+2).':F'.($row+2))->applyFromArray($borderArray); //isi data
                $spreadsheet->getActiveSheet()->getStyle('A'.($row+2).':C'.($row+2))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $spreadsheet->getActiveSheet()->getStyle('F'.($row+2))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                $spreadsheet->getActiveSheet()->setCellValue('A'.($row+2), $nomor);
                $spreadsheet->getActiveSheet()->setCellValue('B'.($row+2), date('d-m-Y', strtotime($data->tanggal)));
                $spreadsheet->getActiveSheet()->setCellValue('C'.($row+2), $data->nomor_rm);
                $spreadsheet->getActiveSheet()->setCellValue('D'.($row+2), $data->nama);
                $spreadsheet->getActiveSheet()->setCellValue('E'.($row+2), $data->nama_tindakan.' (*'. $data->jumlah .')');
                $spreadsheet->getActiveSheet()->getStyle('E'.($row+2))->getAlignment()->setWrapText(true);
                $spreadsheet->getActiveSheet()->setCellValue('F'.($row+2), $data->total_jasa_medis);//isi data
                $spreadsheet->getActiveSheet()->getStyle('F'.($row+2))->getNumberFormat()->setFormatCode('#,##0');

                $subTotal = $subTotal + $data->total_jasa_medis;
                $PPh      = $PPh + $data->pph_rp;
                $row = $row + 3;
                $nomor++;

            } elseif ($data->dokter != $dokter) {
                $totalSebelumPPh+= $subTotal;
                $DPP            = $totalSebelumPPh / 2;
                $total += $totalSebelumPPh - $PPh;
                $spreadsheet->getActiveSheet()->getStyle('A'.$row.':F'.($row))->applyFromArray($borderArray);
                $spreadsheet->getActiveSheet()->mergeCells('A'.$row.':E'.$row)->setCellValue('A'.$row, 'Sub Total');
                $spreadsheet->getActiveSheet()->setCellValue('E'.($row+1), 'Total Sebelum PPh');
                $spreadsheet->getActiveSheet()->setCellValue('E'.($row+2), 'DPP');
                $spreadsheet->getActiveSheet()->setCellValue('E'.($row+3), 'PPh');
                $spreadsheet->getActiveSheet()->setCellValue('E'.($row+4), 'Total PPh');
                $spreadsheet->getActiveSheet()->setCellValue('E'.($row+5), 'Total Setelah PPh');
                $spreadsheet->getActiveSheet()->getStyle('A'.$row.':F'.($row+5))->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('A'.($row))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $spreadsheet->getActiveSheet()->getStyle('E'.($row+1).':E'.($row+5))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                $spreadsheet->getActiveSheet()->getStyle('F'.($row).':F'.($row+5))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                $spreadsheet->getActiveSheet()->getStyle('F'.($row).':F'.($row+5))->getNumberFormat()->setFormatCode('"Rp" #,##0');
                $spreadsheet->getActiveSheet()->getStyle('A'.($row+1))->getFont()->getSize(12);
                $spreadsheet->getActiveSheet()->setCellValue('F'.$row, $subTotal);
                $spreadsheet->getActiveSheet()->setCellValue('F'.($row+1), $totalSebelumPPh);
                $spreadsheet->getActiveSheet()->setCellValue('F'.($row+2), $DPP);
                $spreadsheet->getActiveSheet()->setCellValue('F'.($row+3), '5%');
                $spreadsheet->getActiveSheet()->setCellValue('F'.($row+4), $PPh);
                $spreadsheet->getActiveSheet()->setCellValue('F'.($row+5), $total);
                $spreadsheet->getActiveSheet()->getStyle('A'.($row+7).':F'.($row+15))->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->getStyle('E'.($row+7))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                $spreadsheet->getActiveSheet()->mergeCells('E'.($row+7).':F'.($row+7))->setCellValue('E'.($row+7), 'Semarang, '.$tanggal_sekarang);
                $spreadsheet->getActiveSheet()->getStyle('A'.($row+8).':F'.($row+9))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $spreadsheet->getActiveSheet()->getStyle('A'.($row+8).':F'.($row+9))->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_BOTTOM);
                $spreadsheet->getActiveSheet()->mergeCells('B'.($row+8).':D'.($row+8))->setCellValue('B'.($row+8), 'Mengetahui Direktur,');
                $spreadsheet->getActiveSheet()->mergeCells('E'.($row+8).':F'.($row+8))->setCellValue('E'.($row+8), 'Dokter,');
                $spreadsheet->getActiveSheet()->mergeCells('B'.($row+9).':D'.($row+14))->setCellValue('B'.($row+9), $direktur);
                $spreadsheet->getActiveSheet()->mergeCells('E'.($row+9).':F'.($row+14))->setCellValue('E'.($row+9), $dokter);

                $dokter = $data->dokter;
                $title = explode(" ", $dokter);
                $row = 14;
                $nomor = 1;
                $total = 0;
                $totalSebelumPPh = 0;
                $PPh = 0;
                $subTotal = 0;
                $periode = substr($data->tanggal, 0, 7);
                $index++;

                $spreadsheet->createSheet();
                $spreadsheet->setActiveSheetIndex($index);
                $this->headerExcelJasaMedis($spreadsheet, $index, $tanggal_awal, $tanggal_akhir, $dokter);
                if (str_word_count($dokter) == 1) {
                    $spreadsheet->setActiveSheetIndex($index)->setTitle($dokter);
                } elseif (str_word_count($dokter) == 2) {
                    $spreadsheet->setActiveSheetIndex($index)->setTitle($dokter);
                } else {
                    $spreadsheet->setActiveSheetIndex($index)->setTitle($title[0]." ".$title[1]." ".$title[2]);
                }

                $spreadsheet->getActiveSheet()->getStyle('B'.$row)->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->setCellValue('B'.$row, Carbon::parse(date('d-m-Y', strtotime($periode)))->locale('id')->isoFormat('MMMM YYYY'));
                $spreadsheet->getActiveSheet()->getStyle('A'.($row+1).':F'.($row+1))->applyFromArray($borderArray);
                $spreadsheet->getActiveSheet()->getStyle('A'.($row+1).':F'.($row+1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $spreadsheet->getActiveSheet()->getStyle('A'.($row+1).':F'.($row+1))->getFont()->setBold(true);
                $spreadsheet->getActiveSheet()->setCellValue('A'.($row+1), 'No');
                $spreadsheet->getActiveSheet()->setCellValue('B'.($row+1), 'Tanggal');
                $spreadsheet->getActiveSheet()->setCellValue('C'.($row+1), 'No. RM');
                $spreadsheet->getActiveSheet()->setCellValue('D'.($row+1), 'Pasien');
                $spreadsheet->getActiveSheet()->setCellValue('E'.($row+1), 'Tindakan');
                $spreadsheet->getActiveSheet()->setCellValue('F'.($row+1), 'Jasa Medis');//sheader tabel

                $spreadsheet->getActiveSheet()->getStyle('A'.($row+2).':F'.($row+2))->applyFromArray($borderArray); //isi data
                $spreadsheet->getActiveSheet()->getStyle('A'.($row+2).':C'.($row+2))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $spreadsheet->getActiveSheet()->getStyle('F'.($row+2))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                $spreadsheet->getActiveSheet()->setCellValue('A'.($row+2), $nomor);
                $spreadsheet->getActiveSheet()->setCellValue('B'.($row+2), date('d-m-Y', strtotime($data->tanggal)));
                $spreadsheet->getActiveSheet()->setCellValue('C'.($row+2), $data->nomor_rm);
                $spreadsheet->getActiveSheet()->setCellValue('D'.($row+2), $data->nama);
                $spreadsheet->getActiveSheet()->setCellValue('E'.($row+2), $data->nama_tindakan.' (*'. $data->jumlah .')');
                $spreadsheet->getActiveSheet()->getStyle('E'.($row+2))->getAlignment()->setWrapText(true);
                $spreadsheet->getActiveSheet()->setCellValue('F'.($row+2), $data->total_jasa_medis);//isi data
                $spreadsheet->getActiveSheet()->getStyle('F'.($row+2))->getNumberFormat()->setFormatCode('#,##0');

                $subTotal = $subTotal + $data->total_jasa_medis;
                $PPh      = $PPh + $data->pph_rp;
                $row = $row+3;
                $nomor++;
            } else {
                $dokter = $data->dokter;
                if ($periode <> substr($data->tanggal, 0, 7)) {
                    $periode = substr($data->tanggal, 0, 7);
                    $spreadsheet->getActiveSheet()->getStyle('A'.$row.':F'.($row))->applyFromArray($borderArray);
                    $spreadsheet->getActiveSheet()->mergeCells('A'.$row.':E'.$row)->setCellValue('A'.$row, 'Sub Total');
                    $spreadsheet->getActiveSheet()->getStyle('A'.$row.':F'.($row+1))->getFont()->setBold(true);
                    $spreadsheet->getActiveSheet()->getStyle('A'.($row).':A'.($row))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $spreadsheet->getActiveSheet()->getStyle('F'.($row).':F'.($row))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $spreadsheet->getActiveSheet()->getStyle('F'.($row))->getNumberFormat()->setFormatCode('"Rp" #,##0');
                    $spreadsheet->getActiveSheet()->setCellValue('F'.$row, $subTotal);
                    $totalSebelumPPh += $subTotal;
                    $DPP            = $totalSebelumPPh / 2;
                    $total = $totalSebelumPPh -$PPh;
                    $subTotal = 0;

                    $row = $row +2;
                    $spreadsheet->getActiveSheet()->getStyle('B'.$row)->getFont()->setBold(true);
                    $spreadsheet->getActiveSheet()->setCellValue('B'.$row, Carbon::parse(date('d-m-Y', strtotime($periode)))->locale('id')->isoFormat('MMMM YYYY'));
                    $spreadsheet->getActiveSheet()->getStyle('A'.($row+1).':F'.($row+1))->applyFromArray($borderArray);
                    $spreadsheet->getActiveSheet()->getStyle('A'.($row+1).':F'.($row+1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $spreadsheet->getActiveSheet()->getStyle('A'.($row+1).':F'.($row+1))->getFont()->setBold(true);
                    $spreadsheet->getActiveSheet()->setCellValue('A'.($row+1), 'No');
                    $spreadsheet->getActiveSheet()->setCellValue('B'.($row+1), 'Tanggal');
                    $spreadsheet->getActiveSheet()->setCellValue('C'.($row+1), 'No. RM');
                    $spreadsheet->getActiveSheet()->setCellValue('D'.($row+1), 'Pasien');
                    $spreadsheet->getActiveSheet()->setCellValue('E'.($row+1), 'Tindakan');
                    $spreadsheet->getActiveSheet()->setCellValue('F'.($row+1), 'Jasa Medis');//sheader tabel

                    $spreadsheet->getActiveSheet()->getStyle('A'.($row+2).':F'.($row+2))->applyFromArray($borderArray); //isi data
                    $spreadsheet->getActiveSheet()->getStyle('A'.($row+2).':C'.($row+2))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $spreadsheet->getActiveSheet()->getStyle('F'.($row+2))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $spreadsheet->getActiveSheet()->setCellValue('A'.($row+2), $nomor);
                    $spreadsheet->getActiveSheet()->setCellValue('B'.($row+2), date('d-m-Y', strtotime($data->tanggal)));
                    $spreadsheet->getActiveSheet()->setCellValue('C'.($row+2), $data->nomor_rm);
                    $spreadsheet->getActiveSheet()->setCellValue('D'.($row+2), $data->nama);
                    $spreadsheet->getActiveSheet()->setCellValue('E'.($row+2), $data->nama_tindakan.' (*'. $data->jumlah .')');
                    $spreadsheet->getActiveSheet()->getStyle('E'.($row+2))->getAlignment()->setWrapText(true);
                    $spreadsheet->getActiveSheet()->setCellValue('F'.($row+2), $data->total_jasa_medis);//isi data
                    $spreadsheet->getActiveSheet()->getStyle('F'.($row+2))->getNumberFormat()->setFormatCode('#,##0');

                    $subTotal = $subTotal + $data->total_jasa_medis;
                    $PPh      = $PPh + $data->pph_rp;
                    $nomor = 0;
                    $nomor++;
                    $row = $row+3 ;
                } else {
                    $periode = substr($data->tanggal, 0, 7);
                    $spreadsheet->getActiveSheet()->getStyle('A'.($row).':F'.($row))->applyFromArray($borderArray); //isi data
                    $spreadsheet->getActiveSheet()->getStyle('A'.($row).':C'.($row))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $spreadsheet->getActiveSheet()->getStyle('F'.($row))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $spreadsheet->getActiveSheet()->setCellValue('A'.($row), $nomor);
                    $spreadsheet->getActiveSheet()->setCellValue('B'.($row), date('d-m-Y', strtotime($data->tanggal)));
                    $spreadsheet->getActiveSheet()->setCellValue('C'.($row), $data->nomor_rm);
                    $spreadsheet->getActiveSheet()->setCellValue('D'.($row), $data->nama);
                    $spreadsheet->getActiveSheet()->setCellValue('E'.($row), $data->nama_tindakan.' (*'. $data->jumlah .')');
                    $spreadsheet->getActiveSheet()->getStyle('E'.($row))->getAlignment()->setWrapText(true);
                    $spreadsheet->getActiveSheet()->setCellValue('F'.($row), $data->total_jasa_medis);//isi data
                    $spreadsheet->getActiveSheet()->getStyle('F'.($row))->getNumberFormat()->setFormatCode('#,##0');

                    $subTotal = $subTotal + $data->total_jasa_medis;
                    $PPh      = $PPh + $data->pph_rp;
                    $nomor++;
                    $row++;
                }
            }
        }
        $totalSebelumPPh += $subTotal;
        $DPP = $totalSebelumPPh / 2;
        $total = $totalSebelumPPh - $PPh;
        $spreadsheet->getActiveSheet()->getStyle('A'.$row.':F'.($row))->applyFromArray($borderArray);
        $spreadsheet->getActiveSheet()->mergeCells('A'.$row.':E'.$row)->setCellValue('A'.$row, 'Sub Total');
        $spreadsheet->getActiveSheet()->setCellValue('E'.($row+1), 'Total Sebelum PPh');
        $spreadsheet->getActiveSheet()->setCellValue('E'.($row+2), 'DPP');
        $spreadsheet->getActiveSheet()->setCellValue('E'.($row+3), 'PPh');
        $spreadsheet->getActiveSheet()->setCellValue('E'.($row+4), 'Total PPh');
        $spreadsheet->getActiveSheet()->setCellValue('E'.($row+5), 'Total Setelah PPh');
        $spreadsheet->getActiveSheet()->getStyle('A'.$row.':F'.($row+5))->getFont()->setBold(true);
        $spreadsheet->getActiveSheet()->getStyle('A'.($row))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $spreadsheet->getActiveSheet()->getStyle('E'.($row+1).':E'.($row+5))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
        $spreadsheet->getActiveSheet()->getStyle('F'.($row).':F'.($row+5))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        $spreadsheet->getActiveSheet()->getStyle('A'.($row+1))->getFont()->getSize(12);
        $spreadsheet->getActiveSheet()->getStyle('F'.($row).':F'.($row+5))->getNumberFormat()->setFormatCode('"Rp" #,##0');
        $spreadsheet->getActiveSheet()->setCellValue('F'.$row, $subTotal);
        $spreadsheet->getActiveSheet()->setCellValue('F'.($row+1), $totalSebelumPPh);
        $spreadsheet->getActiveSheet()->setCellValue('F'.($row+2), $DPP);
        $spreadsheet->getActiveSheet()->setCellValue('F'.($row+3), '5%');
        $spreadsheet->getActiveSheet()->setCellValue('F'.($row+4), $PPh);
        $spreadsheet->getActiveSheet()->setCellValue('F'.($row+5), $total);
        $spreadsheet->getActiveSheet()->getStyle('A'.($row+6).':F'.($row+15))->getFont()->setBold(true);
        $spreadsheet->getActiveSheet()->getStyle('E'.($row+7))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        $spreadsheet->getActiveSheet()->mergeCells('E'.($row+7).':F'.($row+7))->setCellValue('E'.($row+7), 'Semarang, '.$tanggal_sekarang);
        $spreadsheet->getActiveSheet()->getStyle('A'.($row+8).':F'.($row+9))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $spreadsheet->getActiveSheet()->getStyle('A'.($row+8).':F'.($row+9))->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_BOTTOM);
        $spreadsheet->getActiveSheet()->mergeCells('B'.($row+8).':D'.($row+8))->setCellValue('B'.($row+8), 'Mengetahui Direktur,');
        $spreadsheet->getActiveSheet()->mergeCells('E'.($row+8).':F'.($row+8))->setCellValue('E'.($row+8), 'Dokter,');
        $spreadsheet->getActiveSheet()->mergeCells('B'.($row+9).':D'.($row+14))->setCellValue('B'.($row+9), $direktur);
        $spreadsheet->getActiveSheet()->mergeCells('E'.($row+9).':F'.($row+14))->setCellValue('E'.($row+9), $dokter);

        if (ob_get_contents()) ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function jasaMedisDataPdf(Request $request)
    {
        $data =  $this->filterDataPenerimaanDanJasaMedis('report', $request, 'Tidak', true);
        $data['tanggal_awal']       = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['tanggal_akhir']      = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['printedBy']          = Auth::user()->name;
        $data['printDate']          = date('d/m/Y H:i:s', strtotime(now()));
        $data['tanggal_sekarang']   = Carbon::parse(date('Y-m-d'))->locale('id')->isoFormat('Do MMMM YYYY');
        $data['direktur']           = MasterDirektur::first()->nama;

        $tanggal_awal   = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir  = date('Y-m-d', strtotime($request->tanggal_akhir));

        // $data['data']   =  DB::select(
        //     "SELECT a.karyawan_id, b.name, c.*, d.nomor_rm, d.nama AS nama_pasien,
        //     CASE
        //         WHEN c.log_table='log_igd' THEN (SELECT li.log_pendaftaran_id FROM log_igd li WHERE li.id=c.log_id)
        //         WHEN c.log_table='log_spesialist' THEN (SELECT ls.log_pendaftaran_id FROM log_spesialis ls WHERE ls.id=c.log_id)
        //         WHEN c.log_table='log_rawat_inap' THEN (SELECT lri.log_pendaftaran_id FROM log_rawat_inap lri WHERE lri.id=c.log_id)
        //         ELSE 0
        //     END AS pendaftaran_id
        //     FROM log_tindakan_karyawan a
        //             INNER JOIN users b ON a.karyawan_id=b.id
        //             INNER JOIN log_tindakan c ON a.log_tindakan_id=c.id
        //             INNER JOIN pasien d ON c.pasien_id=d.id
        //     WHERE a.sebagai LIKE 'Dokter%' AND LEFT(c.created_at,10)>='$tanggal_awal' AND
        //         LEFT(c.created_at,10)<='$tanggal_akhir'
        //     ORDER BY b.name,c.id,pendaftaran_id;"
        // );

        $filename       = "laporan_keuangan_jasa_medis" . date('ymdHis') . ".pdf";
        $content        = view('pages.printTemplate.print_laporan_jasa_medis', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'A4', 'en');
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output($filename);
    }

    public function klinikIntegrasi($bulan = null, $tahun = null)
    {
        $tanggalAwal = ($bulan != null && $tahun != null) ? Carbon::createFromDate($tahun, $bulan)->firstOfMonth()->format('Y-m-d') : null;
        $tanggalAkhir = ($bulan != null && $tahun != null) ? Carbon::createFromDate($tahun, $bulan)->lastOfMonth()->format('Y-m-d') : null;

        return view('pages.laporan_keuangan.laporan_keuangan_klinik_integrasi', compact('tanggalAwal', 'tanggalAkhir'));
    }

    public function klinikIntegrasiData(Request $request)
    {
        $dataKlinikIntegrasi = $this->filterDataPenerimaanDanJasaMedis('datatable', $request, 'Ya', false);

        return Datatables::of($dataKlinikIntegrasi['data'])
            ->with('total_sum', $dataKlinikIntegrasi['summary'][0])
            ->addIndexColumn()
            ->make(true);
    }

    public function klinikIntegrasiDataExcel(Request $request)
    {
        $dataKlinikIntegrasi = $this->filterDataPenerimaanDanJasaMedis('report', $request, 'Ya', false);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_keuangan_klinik_integrasi_' . date('YmdHis') . '.xlsx"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/template_laporan_keuangan_klinik_integrasi.xlsx'));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A9', 'Periode : ' . Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));
        $number         = 1;
        $total_biaya    = 0;
        foreach ($spreadsheet->getActiveSheet()->getRowDimensions() as $rd) {
            $rd->setRowHeight(-1);
        }
        foreach ($dataKlinikIntegrasi['data'] as $content) {
            $row = 10 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->setCellValue('B' . $row, Carbon::parse($content->tanggal)->locale('id')->isoFormat('Do MMMM YYYY'));
            $sheet->setCellValue('C' . $row, $content->nomor_rm);
            $sheet->setCellValue('D' . $row, $content->nama);

            $sheet->setCellValue('E' . $row, $content->dokter ? $content->dokter : $content->dokter2);
            $sheet->setCellValue('F' . $row, $content->kode_tindakan);
            $sheet->setCellValue('G' . $row, $content->nama_tindakan);
            $sheet->setCellValue('H' . $row, $content->tarif_pembulatan);
            $sheet->setCellValue('I' . $row, $content->jumlah);
            $sheet->setCellValue('J' . $row, $content->total_tarif);
            $number++;
            $total_biaya    = $total_biaya + $content->total_tarif;
        }
        $row = 10 + $number;
        $sheet->mergeCells('A' . $row . ':I' . $row);
        $sheet->setCellValue('A' . $row, 'Total');
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('J' . $row, $total_biaya);
        $sheet->getStyle('A' . $row . ':J' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':J' . $row)->getFont()->setSize(11);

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

    public function klinikIntegrasiDataPdf(Request $request)
    {
        $data['data'] = $this->dataKlinikIntegrasi($request);
        $data['data']->tanggal_awal     = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->tanggal_akhir    = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->printedBy        = Auth::user()->name;
        $data['data']->printDate        = date('d/m/Y H:i:s', strtotime(now()));
        $filename = "laporan_keuangan_klinik_integrasi" . date('ymdHis') . ".pdf";
        $content        = view('pages.printTemplate.print_laporan_klinik_integrasi', $data)->render();
        $html2pdf       = new Html2Pdf('L', 'A4', 'en');
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output($filename);
    }

    public function bukuBesar($bulan = null, $tahun = null)
    {
        $tanggalAwal = ($bulan != null && $tahun != null) ? Carbon::createFromDate($tahun, $bulan)->firstOfMonth()->format('Y-m-d') : null;
        $tanggalAkhir = ($bulan != null && $tahun != null) ? Carbon::createFromDate($tahun, $bulan)->lastOfMonth()->format('Y-m-d') : null;

        return view('pages.laporan_keuangan.laporan_keuangan_buku_besar', compact('tanggalAwal', 'tanggalAkhir'));
    }

    public function bukuBesarData(Request $request)
    {
        $result =  $this->filterDataPenerimaanDanJasaMedis('datatable', $request, 'Semua');

        return Datatables::of($result['data'])
            ->with('total_sum', $result['summary'][0])
            ->addIndexColumn()
            ->make(true);
    }

    public function bukuBesarDataExcel(Request $request)
    {
        $result =  $this->filterDataPenerimaanDanJasaMedis('report', $request, 'Semua');

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_keuangan_buku_besar_' . date('YmdHis') . '.xlsx"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/template_laporan_keuangan_buku_besar.xlsx'));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A9', 'Periode : ' . Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));
        $number                 = 1;
        $sum_total_cost         = 0;
        $sum_laba2              = 0;
        $sum_jasa_medis2        = 0;
        $sum_tarif              = 0;
        $sum_tarif_pembulatan   = 0;
        $sum_jumlah             = 0;
        $sum_total_tarif        = 0;
        foreach ($spreadsheet->getActiveSheet()->getRowDimensions() as $rd) {
            $rd->setRowHeight(-1);
        }
        foreach ($result['data'] as $content) {
            $row = 10 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->setCellValue('B' . $row, Carbon::parse($content->tanggal)->locale('id')->isoFormat('Do MMMM YYYY'));
            $sheet->setCellValue('C' . $row, $content->unit);
            $sheet->setCellValue('D' . $row, $content->nomor_rm);
            $sheet->setCellValue('E' . $row, $content->nama);
            $sheet->setCellValue('F' . $row, $content->dokter);
            $sheet->setCellValue('G' . $row, $content->kode_tindakan);
            $sheet->setCellValue('H' . $row, $content->nama_tindakan);
            $sheet->setCellValue('I' . $row, $content->total_cost);
            $sheet->setCellValue('J' . $row, $content->laba2);
            $sheet->setCellValue('K' . $row, $content->jasa_medis2);
            $sheet->setCellValue('L' . $row, $content->tarif);
            $sheet->setCellValue('M' . $row, $content->tarif_pembulatan);
            $sheet->setCellValue('N' . $row, $content->jumlah);
            $sheet->setCellValue('O' . $row, $content->total_tarif);
            $number++;
            $sum_total_cost         = $sum_total_cost + $content->total_cost;
            $sum_laba2              = $sum_laba2 + $content->laba2;
            $sum_jasa_medis2        = $sum_jasa_medis2 + $content->jasa_medis2;
            $sum_tarif              = $sum_tarif + $content->tarif;
            $sum_tarif_pembulatan   = $sum_tarif_pembulatan + $content->tarif_pembulatan;
            $sum_jumlah   = $sum_jumlah + $content->jumlah;
            $sum_total_tarif   = $sum_total_tarif + $content->total_tarif;
        }
        $row = 10 + $number;
        $sheet->mergeCells('A' . $row . ':H' . $row);
        $sheet->setCellValue('A' . $row, 'Total');
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('I' . $row, $sum_total_cost);
        $sheet->setCellValue('J' . $row, $sum_laba2);
        $sheet->setCellValue('K' . $row, $sum_jasa_medis2);
        $sheet->setCellValue('L' . $row, $sum_tarif);
        $sheet->setCellValue('M' . $row, $sum_tarif_pembulatan);
        $sheet->setCellValue('N' . $row, $sum_jumlah);
        $sheet->setCellValue('O' . $row, $sum_total_tarif);
        $sheet->getStyle('A' . $row . ':O' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':O' . $row)->getFont()->setSize(11);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ],
            ]
        ];
        $sheet->getStyle('A11:O' . $row)->applyFromArray($styleArray);

        if (ob_get_contents()) ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function bukuBesarDataPdf(Request $request)
    {
        $data = $result =  $this->filterDataPenerimaanDanJasaMedis('report', $request, 'Semua');
        $data['tanggal_awal']     = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['tanggal_akhir']    = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['printedBy']        = Auth::user()->name;
        $data['printDate']        = date('d/m/Y H:i:s', strtotime(now()));
        $filename = "laporan_keuangan_buku_besar" . date('ymdHis') . ".pdf";
        $content        = view('pages.printTemplate.print_laporan_buku_besar', $data)->render();
        $html2pdf       = new Html2Pdf('L', 'A4', 'en');
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output($filename);
    }

    public function filterDataPenerimaanDanJasaMedis($type = null, $request, $klinikIntegrasi = 'Tidak', $jasaMedis = false)
    {
        $unit_id = $request->unit_id;
        $tanggal_awal = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir = date('Y-m-d', strtotime($request->tanggal_akhir));
        $addFilters = "";
        $orderBy = "ORDER BY tanggal;";
        switch ($klinikIntegrasi) {
            case 'Semua':
                // nothing
                break;
            case 'Ya':
                $addFilters .= " AND c.unit='Klinik Integrasi' ";
                break;
            case 'Tidak':
                $addFilters .= " AND c.unit<>'Klinik Integrasi' ";
                break;
        }

        if ($request->departemen_id != null) {
            $addFilters .= " AND e.id = $request->departemen_id ";
        }

        if ($unit_id != null) {
            $addFilters .= " AND b.unit_id=$unit_id ";
        }

        if ($jasaMedis == true) {
            $addFilters .= " AND f.sebagai LIKE 'Dokter%' AND jasa_medis != 0 ";
            $orderBy = "ORDER BY f.karyawan_id, tanggal;";

            // query jasa medis
            $dataPendapatan = DB::select(
                "SELECT ltk.id, DATE_FORMAT(ltk.created_at, '%Y-%m-%d') AS tanggal, u.name AS dokter, u2.unit,
                p.nomor_rm, p.nama, lt.kode_tindakan, lt.nama_tindakan, lt.jumlah,
                (ltk.total_jasa_medis - ltk.jasa_medis_rp) as jasa_medis, ltk.jasa_medis_pr, ltk.jasa_medis_rp, ltk.pph_rp,
                (ltk.total_jasa_medis - ltk.jasa_medis_rp) * lt.jumlah AS total_jasa_medis
                FROM log_tindakan_karyawan ltk
                    INNER JOIN log_tindakan lt ON ltk.log_tindakan_id = lt.id
                    INNER JOIN riwayat_pasien rp ON lt.log_pendaftaran_id = rp.log_pendaftaran_id
                        AND rp.log_type = 'Billing' AND rp.log_status = 'Done'
                    INNER JOIN riwayat_pasien b ON lt.log_pendaftaran_id=b.log_pendaftaran_id
                        AND lt.log_type=b.log_type AND lt.log_table=b.log_table AND lt.log_id=b.log_id
                    INNER JOIN pasien p ON lt.pasien_id = p.id
                    INNER JOIN users u ON ltk.karyawan_id = u.id
                    INNER JOIN master_unit u2 ON u2.id = b.unit_id
                WHERE LEFT(ltk.created_at, 10)>='$tanggal_awal' AND LEFT(ltk.created_at, 10)<='$tanggal_akhir'
                AND ltk.deleted_at IS NULL AND ltk.total_jasa_medis != 0
                ORDER BY ltk.karyawan_id, tanggal"
            );
        } else {
            $dataPendapatan = DB::select(
                "SELECT a.id, DATE_FORMAT(a.created_at, '%Y-%m-%d') AS tanggal, c.unit, e.nama AS nama_dep, b.pasien_type, d.nomor_rm, d.nama, f.karyawan_id, g.name AS dokter, i.name AS dokter2,
                    a.kode_tindakan, a.nama_tindakan, a.fixed_cost, a.variable_cost, a.total_cost, a.laba,
                    a.diskon_laba_pr, a.diskon_laba_rp, a.jasa_medis, a.diskon_jasa_medis_pr, a.diskon_jasa_medis_rp, a.pph_pr, a.pph_rp * a.jumlah AS pph_rp,
                    a.harga_jual, a.tarif, a.tarif_pembulatan, a.jumlah, a.total_tarif, (a.laba - a.diskon_laba_rp) AS laba2,
                    (a.jasa_medis - a.diskon_jasa_medis_rp) * a.jumlah AS jasa_medis2
                FROM log_tindakan a
                    JOIN riwayat_pasien rp ON a.log_pendaftaran_id = rp.log_pendaftaran_id
                        AND rp.log_type = 'Billing' AND rp.log_status = 'Done'
                    INNER JOIN riwayat_pasien b ON a.log_pendaftaran_id=b.log_pendaftaran_id
                        AND a.log_type=b.log_type AND a.log_table=b.log_table AND a.log_id=b.log_id
                    INNER JOIN master_unit c ON b.unit_id = c.id
                    INNER JOIN master_departemen e ON c.departemen_id = e.id
                    INNER JOIN pasien d ON a.pasien_id = d.id
                    LEFT JOIN (log_tindakan_karyawan f INNER JOIN users g ON f.karyawan_id = g.id)
                        ON a.id = f.log_tindakan_id AND f.sebagai LIKE 'Dokter%'
                    LEFT JOIN (log_pendaftaran h INNER JOIN users i ON json_unquote(json_extract(h.information, '$.mahasiswa_id')) = i.id)
                        ON a.log_pendaftaran_id = h.id
                WHERE LEFT(a.created_at, 10)>='$tanggal_awal' AND LEFT(a.created_at, 10)<='$tanggal_akhir'
                AND a.deleted_at IS NULL
                " . $addFilters . " " . $orderBy
            );
        }

        if ($type == 'datatable') {
            $dataPendapatanSummary = DB::select(
                "SELECT COUNT(a.kode_tindakan) AS sum_tindakan, SUM(a.fixed_cost) AS sum_fixed_cost,
                    SUM(a.variable_cost) AS sum_variable_cost, SUM(a.total_cost) AS sum_total_cost,
                    SUM(a.laba) AS sum_laba, SUM(a.diskon_laba_rp) AS sum_diskon_laba_rp,
                    SUM(a.jasa_medis) AS sum_jasa_medis, SUM(a.diskon_jasa_medis_rp) AS sum_diskon_jasa_medis,
                    SUM(a.harga_jual) AS sum_harga_jual, SUM(a.tarif) AS sum_tarif,
                    SUM(a.tarif_pembulatan) AS sum_tarif_pembulatan,
                    SUM(a.jumlah) AS sum_jumlah,
                    SUM(a.total_tarif) AS sum_total_tarif,
                    SUM(a.laba - a.diskon_laba_rp) AS sum_laba2,
                    SUM(a.jasa_medis - a.diskon_jasa_medis_rp) AS sum_jasa_medis2,
                    SUM((a.jasa_medis - a.diskon_jasa_medis_rp) * a.jumlah) AS sum_total_jasa_medis
                FROM log_tindakan a
                    JOIN riwayat_pasien rp ON a.log_pendaftaran_id = rp.log_pendaftaran_id
                        AND rp.log_type = 'Billing' AND rp.log_status = 'Done'
                    INNER JOIN riwayat_pasien b ON a.log_pendaftaran_id=b.log_pendaftaran_id
                        AND a.log_type=b.log_type AND a.log_table=b.log_table AND a.log_id=b.log_id
                    INNER JOIN master_unit c ON b.unit_id = c.id
                    INNER JOIN master_departemen e ON c.departemen_id = e.id
                    INNER JOIN pasien d ON a.pasien_id = d.id
                    LEFT JOIN (log_tindakan_karyawan f INNER JOIN users g ON f.karyawan_id = g.id)
                        ON a.id = f.log_tindakan_id AND f.sebagai LIKE 'Dokter%'
                WHERE LEFT(a.created_at, 10)>='$tanggal_awal' AND LEFT(a.created_at, 10)<='$tanggal_akhir'
                AND a.deleted_at IS NULL
                " . $addFilters . ";"
            );
        }

        $result = array(
            'data' => $dataPendapatan,
            'summary' => $type == 'datatable' ? $dataPendapatanSummary : []
        );

        return $result;
    }

    public function dataKlinikIntegrasi($request) {
        return LogTindakan::where(DB::raw('LEFT(created_at, 10)'), '>=', date('Y-m-d', strtotime($request->tanggal_awal)))
            ->where(DB::raw('LEFT(created_at, 10)'), '<=', date('Y-m-d', strtotime($request->tanggal_akhir)))
            ->where('deleted_at', null)
            ->where(function ($q) {
                $q->where('log_type', 'Pendaftaran')
                    ->orWhere('log_type', 'Klinik Integrasi');
            })
            ->with(['riwayat_pasien' => function ($query) {
                return $query->where('unit_id', 20);
            }])
            ->with('pasien:id,nama,nomor_rm')
            ->with('tindakan_karyawan')
            ->orderBy('log_pendaftaran_id', 'DESC')
            ->get();
    }
}
