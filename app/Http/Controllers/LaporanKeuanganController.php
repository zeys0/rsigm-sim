<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Datatables;
use Carbon\Carbon;
use DB;

use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Spipu\Html2Pdf\Html2Pdf;

use App\LogTindakan;

class LaporanKeuanganController extends Controller
{
    public function penerimaan($bulan = null, $tahun = null)
    {
        $tanggalAwal = ($bulan != null && $tahun != null) ? Carbon::createFromDate($tahun, $bulan)->firstOfMonth()->format('Y-m-d') : null;
        $tanggalAkhir = ($bulan != null && $tahun != null) ? Carbon::createFromDate($tahun, $bulan)->lastOfMonth()->format('Y-m-d') : null;

        return view('pages.laporan_keuangan.laporan_keuangan_penerimaan', compact('tanggalAwal', 'tanggalAkhir'));
    }

    public function penerimaanData(Request $request)
    {
        $result =  $this->filterDataPenerimaanDanJasaMedis('datatable', $request, 'Tidak', false);

        return Datatables::of($result['data'])
            ->with('total_sum', $result['summary'][0])
            ->addIndexColumn()
            ->make(true);
    }

    public function pendapatanDataExcel(Request $request)
    {
        $result =  $this->filterDataPenerimaanDanJasaMedis('report', $request, 'Tidak', false);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_keuangan_penerimaan_' . date('YmdHis') . '.xlsx"');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(public_path('template/template_laporan_keuangan_penerimaan.xlsx'));

        $sheet = $spreadsheet->setActiveSheetIndex(0);
        $sheet->setCellValue('A9', 'Periode : ' . Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY') . " s.d " . Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY'));
        $number         = 1;
        $total_biaya    = 0;
        foreach ($spreadsheet->getActiveSheet()->getRowDimensions() as $rd) {
            $rd->setRowHeight(-1);
        }
        foreach ($result['data'] as $content) {
            $row = 10 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->setCellValue('B' . $row, Carbon::parse($content->tanggal)->locale('id')->isoFormat('Do MMMM YYYY'));
            $sheet->setCellValue('C' . $row, $content->unit);
            $sheet->setCellValue('D' . $row, $content->pasien_type == 'pasien' ? $content->nomor_rm : "Pasien Luar");
            $sheet->setCellValue('E' . $row, $content->pasien_type == 'pasien' ? $content->nama : $content->nama_pasien_luar);
            $sheet->setCellValue('F' . $row, $content->dokter);
            $sheet->setCellValue('G' . $row, $content->kode_tindakan);
            $sheet->setCellValue('H' . $row, $content->nama_tindakan);
            $sheet->setCellValue('I' . $row, $content->tarif_pembulatan);
            $number++;
            $total_biaya    = $total_biaya + $content->tarif_pembulatan;
        }
        $row = 10 + $number;
        $sheet->mergeCells('A' . $row . ':H' . $row);
        $sheet->setCellValue('A' . $row, 'Total');
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('I' . $row, $total_biaya);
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

        // $profitRow = 13 + $number;
        // $initialProfitRow = $profitRow + 1;
        // $numRow = 1;
        // $sheet->mergeCells('A' . $profitRow . ':C' . $profitRow);
        // $sheet->setCellValue('A' . $profitRow, 'Detail per Profit Center');
        // $sheet->getStyle('A' . $profitRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
        // $sheet->getStyle('A' . $profitRow . ':C' . $profitRow)->getFont()->setBold(true);
        // $sheet->getStyle('A' . $profitRow . ':C' . $profitRow)->getFont()->setSize(11);

        // $sheet->setCellValue('A' . $initialProfitRow, "No");
        // $sheet->setCellValue('B' . $initialProfitRow, "Profit Center");
        // $sheet->setCellValue('C' . $initialProfitRow, "Total");
        // $sheet->getStyle('A' . $initialProfitRow)->getFont()->setBold(true);
        // $sheet->getStyle('A' . $initialProfitRow)->getFont()->setSize(11);
        // $sheet->getStyle('A' . $initialProfitRow)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        // $sheet->getStyle('A' . $initialProfitRow)->getFill()->getStartColor()->setRGB('CCCCCC');
        // $sheet->getStyle('A' . $initialProfitRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        // $sheet->getStyle('B' . $initialProfitRow)->getFont()->setBold(true);
        // $sheet->getStyle('B' . $initialProfitRow)->getFont()->setSize(11);
        // $sheet->getStyle('B' . $initialProfitRow)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        // $sheet->getStyle('B' . $initialProfitRow)->getFill()->getStartColor()->setRGB('CCCCCC');
        // $sheet->getStyle('B' . $initialProfitRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        // $sheet->getStyle('C' . $initialProfitRow)->getFont()->setBold(true);
        // $sheet->getStyle('C' . $initialProfitRow)->getFont()->setSize(11);
        // $sheet->getStyle('C' . $initialProfitRow)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        // $sheet->getStyle('C' . $initialProfitRow)->getFill()->getStartColor()->setRGB('CCCCCC');
        // $sheet->getStyle('C' . $initialProfitRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        // $profitRow = $initialProfitRow + 1;

        // foreach ($dataPerProfitCenter as $profit) {
        //     $sheet->setCellValue('A' . $profitRow, $numRow++);
        //     $sheet->setCellValue('B' . $profitRow, $profit->nama_unit);
        //     $sheet->getStyle('B' . $profitRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
        //     $sheet->setCellValue('C' . $profitRow, number_format($profit->total));
        //     $sheet->getStyle('C' . $profitRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        //     $profitRow++;
        // }

        // $sheet->getStyle('A' . $initialProfitRow . ':C' . ($profitRow - 1))->applyFromArray($styleArray);

        ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function pendapatanDataPdf(Request $request)
    {
        $data =  $this->filterDataPenerimaanDanJasaMedis('report', $request, 'Tidak', false);
        $data['tanggal_awal']     = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['tanggal_akhir']    = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['printedBy']        = Auth::user()->name;
        $data['printDate']        = date('d/m/Y H:i:s', strtotime(now()));
        $filename = "laporan_keuangan_penerimaan" . date('ymdHis') . ".pdf";
        $content        = view('pages.printTemplate.print_laporan_penerimaan', $data)->render();
        $html2pdf       = new Html2Pdf('L', 'A4', 'en');
        ob_end_clean();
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
                $spreadsheet->getActiveSheet()->setCellValue('C'.($row+2), $data->pasien_type == 'pasien' ? $data->nomor_rm : 'Pasien Luar');
                $spreadsheet->getActiveSheet()->setCellValue('D'.($row+2), $data->pasien_type == 'pasien' ? $data->nama : $data->nama_pasien_luar);
                $spreadsheet->getActiveSheet()->setCellValue('E'.($row+2), $data->nama_tindakan.' (*'. $data->jumlah .')');
                $spreadsheet->getActiveSheet()->getStyle('E'.($row+2))->getAlignment()->setWrapText(true);
                $spreadsheet->getActiveSheet()->setCellValue('F'.($row+2), $data->jasa_medis2);//isi data
                $spreadsheet->getActiveSheet()->getStyle('F'.($row+2))->getNumberFormat()->setFormatCode('#,##0');

                $subTotal = $subTotal + $data->jasa_medis2;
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
                $spreadsheet->getActiveSheet()->mergeCells('B'.($row+9).':D'.($row+14))->setCellValue('B'.($row+9), 'drg. H. Benni Benyamin, M. Biotech');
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
                $spreadsheet->getActiveSheet()->setCellValue('C'.($row+2), $data->pasien_type == 'pasien' ? $data->nomor_rm : 'Pasien Luar');
                $spreadsheet->getActiveSheet()->setCellValue('D'.($row+2), $data->pasien_type == 'pasien' ? $data->nama : $data->nama_pasien_luar);
                $spreadsheet->getActiveSheet()->setCellValue('E'.($row+2), $data->nama_tindakan.' (*'. $data->jumlah .')');
                $spreadsheet->getActiveSheet()->getStyle('E'.($row+2))->getAlignment()->setWrapText(true);
                $spreadsheet->getActiveSheet()->setCellValue('F'.($row+2), $data->jasa_medis2);//isi data
                $spreadsheet->getActiveSheet()->getStyle('F'.($row+2))->getNumberFormat()->setFormatCode('#,##0');
                
                $subTotal = $subTotal + $data->jasa_medis2;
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
                    $spreadsheet->getActiveSheet()->getStyle('F'.($row).':F'.($row))->getNumberFormat()->setFormatCode('"Rp" #,##0');
                    $spreadsheet->getActiveSheet()->setCellValue('F'.$row, 'Rp. '.$subTotal);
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
                    $spreadsheet->getActiveSheet()->setCellValue('C'.($row+2), $data->pasien_type == 'pasien' ? $data->nomor_rm : 'Pasien Luar');
                    $spreadsheet->getActiveSheet()->setCellValue('D'.($row+2), $data->pasien_type == 'pasien' ? $data->nama : $data->nama_pasien_luar);
                    $spreadsheet->getActiveSheet()->setCellValue('E'.($row+2), $data->nama_tindakan.' (*'. $data->jumlah .')');
                    $spreadsheet->getActiveSheet()->getStyle('E'.($row+2))->getAlignment()->setWrapText(true);
                    $spreadsheet->getActiveSheet()->setCellValue('F'.($row+2), $data->jasa_medis2);//isi data
                    $spreadsheet->getActiveSheet()->getStyle('F'.($row+2))->getNumberFormat()->setFormatCode('#,##0');

                    $subTotal = $subTotal + $data->jasa_medis2;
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
                    $spreadsheet->getActiveSheet()->setCellValue('C'.($row), $data->pasien_type == 'pasien' ? $data->nomor_rm : 'Pasien Luar');
                    $spreadsheet->getActiveSheet()->setCellValue('D'.($row), $data->pasien_type == 'pasien' ? $data->nama : $data->nama_pasien_luar);
                    $spreadsheet->getActiveSheet()->setCellValue('E'.($row), $data->nama_tindakan.' (*'. $data->jumlah .')');
                    $spreadsheet->getActiveSheet()->getStyle('E'.($row))->getAlignment()->setWrapText(true);
                    $spreadsheet->getActiveSheet()->setCellValue('F'.($row), $data->jasa_medis2);//isi data
                    $spreadsheet->getActiveSheet()->getStyle('F'.($row))->getNumberFormat()->setFormatCode('#,##0');

                    $subTotal = $subTotal + $data->jasa_medis2;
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
        $spreadsheet->getActiveSheet()->setCellValue('F'.$row, 'Rp. '.$subTotal);
        $spreadsheet->getActiveSheet()->setCellValue('F'.($row+1), 'Rp. '.$totalSebelumPPh);
        $spreadsheet->getActiveSheet()->setCellValue('F'.($row+2), 'Rp. '.$DPP);
        $spreadsheet->getActiveSheet()->setCellValue('F'.($row+3), '5%');
        $spreadsheet->getActiveSheet()->setCellValue('F'.($row+4), 'Rp. '.$PPh);
        $spreadsheet->getActiveSheet()->setCellValue('F'.($row+5), 'Rp. '.$total);
        $spreadsheet->getActiveSheet()->getStyle('A'.($row+6).':F'.($row+15))->getFont()->setBold(true);
        $spreadsheet->getActiveSheet()->getStyle('E'.($row+7))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
        $spreadsheet->getActiveSheet()->mergeCells('E'.($row+7).':F'.($row+7))->setCellValue('E'.($row+7), 'Semarang, '.$tanggal_sekarang);
        $spreadsheet->getActiveSheet()->getStyle('A'.($row+8).':F'.($row+9))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $spreadsheet->getActiveSheet()->getStyle('A'.($row+8).':F'.($row+9))->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_BOTTOM);
        $spreadsheet->getActiveSheet()->mergeCells('B'.($row+8).':D'.($row+8))->setCellValue('B'.($row+8), 'Mengetahui Direktur,');
        $spreadsheet->getActiveSheet()->mergeCells('E'.($row+8).':F'.($row+8))->setCellValue('E'.($row+8), 'Dokter,');
        $spreadsheet->getActiveSheet()->mergeCells('B'.($row+9).':D'.($row+14))->setCellValue('B'.($row+9), 'drg. H. Benni Benyamin, M. Biotech');
        $spreadsheet->getActiveSheet()->mergeCells('E'.($row+9).':F'.($row+14))->setCellValue('E'.($row+9), $dokter);

        ob_end_clean();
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
        ob_end_clean();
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
        $dataKlinikIntegrasi = LogTindakan::where(DB::raw('LEFT(created_at, 10)'), '>=', date('Y-m-d', strtotime($request->tanggal_awal)))
            ->where(DB::raw('LEFT(created_at, 10)'), '<=', date('Y-m-d', strtotime($request->tanggal_akhir)))
            ->where('log_type', '=', 'Klinik Integrasi')
            ->with('pasien:id,nama,nomor_rm')
            ->with('tindakan_karyawan')
            ->get();

        return Datatables::of($dataKlinikIntegrasi)
            ->with('total_sum', $dataKlinikIntegrasi->sum('tarif_pembualatan'))
            ->addColumn(
                'tanggal',
                function ($dataKlinikIntegrasi) {
                    return date('d-m-Y', strtotime($dataKlinikIntegrasi->created_at));
                }
            )
            ->addColumn(
                'dgm',
                function ($dataKlinikIntegrasi) {
                    $columnDokter = '';
                    foreach ($dataKlinikIntegrasi->tindakan_karyawan as $listDokter) {
                            $columnDokter .= $listDokter->karyawan ? $listDokter->karyawan->name : "" . '<br>';
                    }
                    return $columnDokter;
                }
            )
            ->addColumn(
                'tarif',
                function ($dataKlinikIntegrasi) {
                    return number_format($dataKlinikIntegrasi->tarif_pembulatan);
                }
            )
            ->addColumn(
                'jasa_medis',
                function ($dataKlinikIntegrasi) {
                    return number_format($dataKlinikIntegrasi->jasa_medis);
                }
            )
            ->rawColumns(['dokter'])
            ->addIndexColumn()
            ->make(true);
    }

    public function klinikIntegrasiDataExcel(Request $request)
    {
        $dataKlinikIntegrasi = LogTindakan::where(DB::raw('LEFT(created_at, 10)'), '>=', date('Y-m-d', strtotime($request->tanggal_awal)))
            ->where(DB::raw('LEFT(created_at, 10)'), '<=', date('Y-m-d', strtotime($request->tanggal_akhir)))
            ->where('log_type', '=', 'Klinik Integrasi')
            ->get();
        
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
        foreach ($dataKlinikIntegrasi as $content) {
            $row = 10 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->setCellValue('B' . $row, Carbon::parse($content->created_at)->locale('id')->isoFormat('Do MMMM YYYY'));
            if ($content->pasien <> null) {
                $sheet->setCellValue('C' . $row, $content->pasien->nomor_rm);
                $sheet->setCellValue('D' . $row, $content->pasien->nama);
            }

            $namaDokter     = '';
            foreach ($content->tindakan_karyawan as $listDokter) {
                $namaDokter .= $listDokter->karyawan->name;
            }
            
            $sheet->setCellValue('E' . $row, $namaDokter);
            $sheet->setCellValue('F' . $row, $content->kode_tindakan);
            $sheet->setCellValue('G' . $row, $content->nama_tindakan);
            $sheet->setCellValue('H' . $row, $content->tarif_pembulatan);
            $number++;
            $total_biaya    = $total_biaya + $content->tarif_pembulatan;
        }
        $row = 10 + $number;
        $sheet->mergeCells('A' . $row . ':G' . $row);
        $sheet->setCellValue('A' . $row, 'Total');
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->setCellValue('H' . $row, $total_biaya);
        $sheet->getStyle('A' . $row . ':H' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':H' . $row)->getFont()->setSize(11);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ],
            ]
        ];
        $sheet->getStyle('A11:H' . $row)->applyFromArray($styleArray);

        ob_end_clean();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function klinikIntegrasiDataPdf(Request $request)
    {
        $data['data'] = LogTindakan::where(DB::raw('LEFT(created_at, 10)'), '>=', date('Y-m-d', strtotime($request->tanggal_awal)))
            ->where(DB::raw('LEFT(created_at, 10)'), '<=', date('Y-m-d', strtotime($request->tanggal_akhir)))
            ->where('log_type', '=', 'Klinik Integrasi')
            ->get();
        $data['data']->tanggal_awal     = Carbon::parse($request->tanggal_awal)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->tanggal_akhir    = Carbon::parse($request->tanggal_akhir)->locale('id')->isoFormat('Do MMMM YYYY');
        $data['data']->printedBy        = Auth::user()->name;
        $data['data']->printDate        = date('d/m/Y H:i:s', strtotime(now()));
        $filename = "laporan_keuangan_klinik_integrasi" . date('ymdHis') . ".pdf";
        $content        = view('pages.printTemplate.print_laporan_klinik_integrasi', $data)->render();
        $html2pdf       = new Html2Pdf('L', 'A4', 'en');
        ob_end_clean();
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
        foreach ($spreadsheet->getActiveSheet()->getRowDimensions() as $rd) {
            $rd->setRowHeight(-1);
        }
        foreach ($result['data'] as $content) {
            $row = 10 + $number;
            $sheet->setCellValue('A' . $row, $number);
            $sheet->setCellValue('B' . $row, Carbon::parse($content->tanggal)->locale('id')->isoFormat('Do MMMM YYYY'));
            $sheet->setCellValue('C' . $row, $content->unit);
            $sheet->setCellValue('D' . $row, $content->pasien_type == 'pasien' ? $content->nomor_rm : "Pasien Luar");
            $sheet->setCellValue('E' . $row, $content->pasien_type == 'pasien' ? $content->nama : $content->nama_pasien_luar);
            $sheet->setCellValue('F' . $row, $content->dokter);
            $sheet->setCellValue('G' . $row, $content->kode_tindakan);
            $sheet->setCellValue('H' . $row, $content->nama_tindakan);
            $sheet->setCellValue('I' . $row, $content->total_cost);
            $sheet->setCellValue('J' . $row, $content->laba2);
            $sheet->setCellValue('K' . $row, $content->jasa_medis2);
            $sheet->setCellValue('L' . $row, $content->tarif);
            $sheet->setCellValue('M' . $row, $content->tarif_pembulatan);
            $number++;
            $sum_total_cost         = $sum_total_cost + $content->total_cost;
            $sum_laba2              = $sum_laba2 + $content->laba2;
            $sum_jasa_medis2        = $sum_jasa_medis2 + $content->jasa_medis2;
            $sum_tarif              = $sum_tarif + $content->tarif;
            $sum_tarif_pembulatan   = $sum_tarif_pembulatan + $content->tarif_pembulatan;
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
        $sheet->getStyle('A' . $row . ':M' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':M' . $row)->getFont()->setSize(11);

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ],
            ]
        ];
        $sheet->getStyle('A11:M' . $row)->applyFromArray($styleArray);

        ob_end_clean();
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
        ob_end_clean();        $html2pdf->writeHTML($content);
        $html2pdf->output($filename);
    }

    public function filterDataPenerimaanDanJasaMedis($type = null, $request, $klinikIntegrasi = 'Tidak', $jasaMedis = false) 
    {
        $unit_id = $request->unit_id;
        $tanggal_awal = date('Y-m-d', strtotime($request->tanggal_awal));
        $tanggal_akhir = date('Y-m-d', strtotime($request->tanggal_akhir));
        $addFilters = "";
        $orderBy = "ORDER BY a.log_pendaftaran_id;";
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

        if ($unit_id != null) {
            $addFilters .= " AND b.unit_id=$unit_id ";
        }

        if ($jasaMedis == true) {
            $addFilters .= " AND f.sebagai LIKE 'Dokter%' AND jasa_medis != 0 ";
            $orderBy = "ORDER BY f.karyawan_id, tanggal;";
        }

        $dataPendapatan = DB::select(
            "SELECT a.id, DATE_FORMAT(a.created_at, '%Y-%m-%d') AS tanggal, c.unit, e.nama AS nama_dep, b.pasien_type, d.nomor_rm, d.nama, h.nama AS nama_pasien_luar, f.karyawan_id, g.name AS dokter,
                a.kode_tindakan, a.nama_tindakan, a.fixed_cost, a.variable_cost, a.total_cost, a.laba,
                a.diskon_laba_pr, a.diskon_laba_rp, a.jasa_medis, a.diskon_jasa_medis_pr, a.diskon_jasa_medis_rp, a.pph_pr, a.pph_rp * a.jumlah AS pph_rp,
                a.harga_jual, a.tarif, a.tarif_pembulatan, a.jumlah, (a.laba - a.diskon_laba_rp) AS laba2, 
                (a.jasa_medis - a.diskon_jasa_medis_rp) * a.jumlah AS jasa_medis2
            FROM log_tindakan a
                INNER JOIN riwayat_pasien b ON a.log_pendaftaran_id=b.log_pendaftaran_id
                    AND a.log_type=b.log_type AND a.log_table=b.log_table AND a.log_id=b.log_id
                INNER JOIN master_unit c ON b.unit_id = c.id
                INNER JOIN master_departemen e ON c.departemen_id = e.id
                INNER JOIN pasien d ON a.pasien_id = d.id
                LEFT JOIN master_pasien_luar h ON a.pasien_id = h.id
                LEFT JOIN (log_tindakan_karyawan f INNER JOIN users g ON f.karyawan_id = g.id)
                    ON a.id = f.log_tindakan_id AND f.sebagai LIKE 'Dokter%'
            WHERE LEFT(a.created_at, 10)>='$tanggal_awal' AND LEFT(a.created_at, 10)<='$tanggal_akhir' 
            AND a.deleted_at IS NULL 
            " . $addFilters . " " . $orderBy
        );

        if ($type == 'datatable') {
            $dataPendapatanSummary = DB::select(
                "SELECT COUNT(a.kode_tindakan) AS sum_tindakan, SUM(a.fixed_cost) AS sum_fixed_cost, 
                    SUM(a.variable_cost) AS sum_variable_cost, SUM(a.total_cost) AS sum_total_cost, 
                    SUM(a.laba) AS sum_laba, SUM(a.diskon_laba_rp) AS sum_diskon_laba_rp, 
                    SUM(a.jasa_medis) AS sum_jasa_medis, SUM(a.diskon_jasa_medis_rp) AS sum_diskon_jasa_medis,
                    SUM(a.harga_jual) AS sum_harga_jual, SUM(a.tarif) AS sum_tarif, 
                    SUM(a.tarif_pembulatan) AS sum_tarif_pembulatan,
                    SUM(a.laba - a.diskon_laba_rp) AS sum_laba2, 
                    SUM(a.jasa_medis - a.diskon_jasa_medis_rp) AS sum_jasa_medis2 
                FROM log_tindakan a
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
}
