<?php

/*
 * ***************************************************************
 * Script : rpt_aruskas_excel.php 
 * Version : 1.0.0
 * Date : Nov 17, 2018 / 9:28:22 PM
 * Author : Pudyasto
 * Email : mr.pudyasto@gmail.com
 * Description : 
 * ***************************************************************
 */

require_once APPPATH . 'libraries/PHPExcel.php';
$objPHPExcel = new PHPExcel();
$idxsheet = 0;
define('FORMAT_INDONESIA_CURRENCY', '#,##0.00');
define('FORMAT_INDONESIA_NUMBER', '#,##');
$array = $this->input->post();
foreach ($rpt['header'] as $value) {
    $objWorkSheet = $objPHPExcel->createSheet($idxsheet);
    $objWorkSheet->setTitle(substr($value['nm_peg'], 0, 30));

    $tg['periode_awal'] = $this->apps->dateconvert($post['periode_awal']);
    $tg['periode_akhir'] = $this->apps->dateconvert($post['periode_akhir']);

    $title = array(
        "PERINCIAN HONOR DOKTER RAWAT JALAN",
        "NAMA : " . $value['nm_peg'],
        'PERIODE : ' . date_id($tg['periode_awal']) . ' s/d ' . date_id($tg['periode_akhir']),
    );
    $row = 1;
    foreach ($title as $title_value) {
        $objWorkSheet->setCellValueByColumnAndRow(0, $row, $title_value);
        $objWorkSheet->getStyleByColumnAndRow(0, $row)
                ->getAlignment()
                ->setHorizontal(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getRowDimension($row)->setRowHeight(18);
        $objWorkSheet->mergeCellsByColumnAndRow(0, $row, 9, $row);
        $row++;
    }

    // Set pada kolom ke 9 autosize true, rata kiri, format uang indonesia
    $objWorkSheet->getColumnDimensionByColumn(9)->setAutoSize(true);
    $objWorkSheet->getStyle("J:J")
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
    $objWorkSheet->getStyle("J:J")
            ->getNumberFormat()
            ->setFormatCode(FORMAT_INDONESIA_CURRENCY);

    $objWorkSheet->getColumnDimensionByColumn(0)->setWidth(4);
    
    $total = 0;
    foreach ($rpt['pasien'] as $sub_value) {
        if ($sub_value['peg_id'] == $value['peg_id']) {
            $objWorkSheet->getRowDimension($row)->setRowHeight(15);
            $objWorkSheet->setCellValueByColumnAndRow(0, $row, "No. RM");
            $objWorkSheet->mergeCellsByColumnAndRow(0, $row, 1, $row);

            $objWorkSheet->setCellValueByColumnAndRow(2, $row, $sub_value['no_rm']);
            $objWorkSheet->mergeCellsByColumnAndRow(2, $row, 4, $row);

            $objWorkSheet->setCellValueByColumnAndRow(5, $row, "Tanggal");
            $objWorkSheet->mergeCellsByColumnAndRow(5, $row, 6, $row);

            $objWorkSheet->setCellValueByColumnAndRow(7, $row, datetime_id($sub_value['tgl_trn']));
            $objWorkSheet->mergeCellsByColumnAndRow(7, $row, 9, $row);

            $row += 1;
            $objWorkSheet->getRowDimension($row)->setRowHeight(18);
            $objWorkSheet->setCellValueByColumnAndRow(0, $row, "Nama Pasien");
            $objWorkSheet->mergeCellsByColumnAndRow(0, $row, 1, $row);

            $objWorkSheet->setCellValueByColumnAndRow(2, $row, $sub_value['nm_psn']);
            $objWorkSheet->mergeCellsByColumnAndRow(2, $row, 4, $row);

            $objWorkSheet->setCellValueByColumnAndRow(5, $row, "Kode Reff");
            $objWorkSheet->mergeCellsByColumnAndRow(5, $row, 6, $row);

            $objWorkSheet->setCellValueByColumnAndRow(7, $row, $sub_value['ref_kd']);
            $objWorkSheet->mergeCellsByColumnAndRow(7, $row, 9, $row);

            $row += 1;
            $no = 1;
            
            $objWorkSheet->getRowDimension($row)->setRowHeight(15);
            $objWorkSheet->setCellValueByColumnAndRow(0, $row, "No.");

            $objWorkSheet->setCellValueByColumnAndRow(1, $row, "Nama Tindakan");
            $objWorkSheet->mergeCellsByColumnAndRow(1, $row, 8, $row);

            $objWorkSheet->setCellValueByColumnAndRow(9, $row, "Jasa Medis");
            $row += 1;
            $sub_total = 0;
            foreach ($rpt['detail'] as $v_detail) {
                if ($v_detail['id'] === $sub_value['id']) {
                    $objWorkSheet->getRowDimension($row)->setRowHeight(15);
                    $objWorkSheet->setCellValueByColumnAndRow(0, $row, $no);

                    $objWorkSheet->setCellValueByColumnAndRow(1, $row, $v_detail['item']);
                    $objWorkSheet->mergeCellsByColumnAndRow(1, $row, 8, $row);

                    $objWorkSheet->setCellValueByColumnAndRow(9, $row, $v_detail['sub_ttl']);
                    $sub_total += $v_detail['sub_ttl'];
                    $row += 1;
                    $no++;
                }
            }
            
            $objWorkSheet->getRowDimension($row)->setRowHeight(15);
            $objWorkSheet->getStyleByColumnAndRow(0, $row)
                    ->getAlignment()
                    ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $objWorkSheet->getStyleByColumnAndRow(0, $row, 9, $row)
                ->getFont()
                ->setBold(true);
            $objWorkSheet->setCellValueByColumnAndRow(0, $row, "Sub Total");
            $objWorkSheet->mergeCellsByColumnAndRow(0, $row, 8, $row);
            $objWorkSheet->setCellValueByColumnAndRow(9, $row, $sub_total);
            $total+=$sub_total;
            $row += 2;
        }
    }
    
    $row += 1;
    $objWorkSheet->getRowDimension($row)->setRowHeight(15);
    $objWorkSheet->getStyleByColumnAndRow(0, $row)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
    $objWorkSheet->getStyleByColumnAndRow(0, $row, 9, $row)
        ->getFont()
        ->setBold(true);
    $objWorkSheet->setCellValueByColumnAndRow(0, $row, "Total Sebelum PPh");
    $objWorkSheet->mergeCellsByColumnAndRow(0, $row, 7, $row);
    $objWorkSheet->setCellValueByColumnAndRow(9, $row, $total);
    
    $row += 1;
    $objWorkSheet->getRowDimension($row)->setRowHeight(15);
    $objWorkSheet->getStyleByColumnAndRow(0, $row)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
    $objWorkSheet->getStyleByColumnAndRow(0, $row, 9, $row)
        ->getFont()
        ->setBold(true);
    $objWorkSheet->setCellValueByColumnAndRow(0, $row, "DPP");
    $objWorkSheet->mergeCellsByColumnAndRow(0, $row, 7, $row);
    
    if($total<=50000000){
        $dpp = "";
        $total_dpp = ((50/100) * $total);
    }else{
        $dpp = "";
        $total_dpp = (5/100) * $total;
    }
    
    $objWorkSheet->setCellValueByColumnAndRow(8, $row, $pph);
    $objWorkSheet->setCellValueByColumnAndRow(9, $row, $total_dpp);
    
    $row += 1;
    $objWorkSheet->getRowDimension($row)->setRowHeight(15);
    $objWorkSheet->getStyleByColumnAndRow(0, $row)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
    $objWorkSheet->getStyleByColumnAndRow(0, $row, 9, $row)
        ->getFont()
        ->setBold(true);
    $objWorkSheet->setCellValueByColumnAndRow(0, $row, "PPh 5%");
    $objWorkSheet->mergeCellsByColumnAndRow(0, $row, 7, $row);
    
    if($total<=50000000){
        $pph = "";
        $total_pph = (5/100) * ($total_dpp);
    }else{
        $pph = "";
        $total_pph = (5/100) * ($total_dpp);
    }
    $objWorkSheet->setCellValueByColumnAndRow(8, $row, $pph);
    $objWorkSheet->setCellValueByColumnAndRow(9, $row, $total_pph);
    
    $row += 1;
    $objWorkSheet->getRowDimension($row)->setRowHeight(15);
    $objWorkSheet->getStyleByColumnAndRow(0, $row)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
    $objWorkSheet->getStyleByColumnAndRow(0, $row, 9, $row)
        ->getFont()
        ->setBold(true);
    $objWorkSheet->setCellValueByColumnAndRow(0, $row, "Total Setelah PPh");
    $objWorkSheet->mergeCellsByColumnAndRow(0, $row, 7, $row);
    $objWorkSheet->setCellValueByColumnAndRow(9, $row, ($total - $total_pph));
    
    $row += 4;
    $objWorkSheet->getRowDimension($row)->setRowHeight(15);
    $objWorkSheet->getStyleByColumnAndRow(0, $row)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objWorkSheet->getStyleByColumnAndRow(0, $row, 3, $row)
        ->getFont()
        ->setBold(true);
    $objWorkSheet->setCellValueByColumnAndRow(0, $row, "Mengetahui");
    $objWorkSheet->mergeCellsByColumnAndRow(0, $row, 3, $row);
    
    $objWorkSheet->getStyleByColumnAndRow(7, $row)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objWorkSheet->getStyleByColumnAndRow(7, $row, 9, $row)
        ->getFont()
        ->setBold(true);
    $objWorkSheet->setCellValueByColumnAndRow(7, $row, "Semarang ,". date_id(date('Y-m-d')));
    $objWorkSheet->mergeCellsByColumnAndRow(7, $row, 9, $row);
    
    $row += 1;
    $objWorkSheet->getRowDimension($row)->setRowHeight(15);
    $objWorkSheet->getStyleByColumnAndRow(0, $row)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objWorkSheet->getStyleByColumnAndRow(0, $row, 3, $row)
        ->getFont()
        ->setBold(true);
    $objWorkSheet->setCellValueByColumnAndRow(0, $row, "Direktur");
    $objWorkSheet->mergeCellsByColumnAndRow(0, $row, 3, $row);
    
    $objWorkSheet->getRowDimension($row)->setRowHeight(15);
    $objWorkSheet->getStyleByColumnAndRow(7, $row)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objWorkSheet->getStyleByColumnAndRow(7, $row, 9, $row)
        ->getFont()
        ->setBold(true);
    $objWorkSheet->setCellValueByColumnAndRow(7, $row, "Tanda Tangan");
    $objWorkSheet->mergeCellsByColumnAndRow(7, $row, 9, $row);
    
    
    $row += 1;
    $objWorkSheet->getRowDimension($row)->setRowHeight(55);
    $objWorkSheet->getStyleByColumnAndRow(0, $row)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objWorkSheet->getStyleByColumnAndRow(0, $row, 3, $row)
        ->getFont()
        ->setBold(true);
    $objWorkSheet->setCellValueByColumnAndRow(0, $row, "");
    $objWorkSheet->mergeCellsByColumnAndRow(0, $row, 3, $row);
    
    $objWorkSheet->getRowDimension($row)->setRowHeight(55);
    $objWorkSheet->getStyleByColumnAndRow(7, $row)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objWorkSheet->getStyleByColumnAndRow(7, $row, 9, $row)
        ->getFont()
        ->setBold(true);
    $objWorkSheet->setCellValueByColumnAndRow(7, $row, "");
    $objWorkSheet->mergeCellsByColumnAndRow(7, $row, 9, $row);
    
    $row += 1;
    $objWorkSheet->getRowDimension($row)->setRowHeight(15);
    $objWorkSheet->getStyleByColumnAndRow(0, $row)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objWorkSheet->getStyleByColumnAndRow(0, $row, 3, $row)
        ->getFont()
        ->setBold(true);
    $objWorkSheet->setCellValueByColumnAndRow(0, $row, "drg.H. Benni Benyamin, M. Biotech");
    $objWorkSheet->mergeCellsByColumnAndRow(0, $row, 3, $row);
    
    $objWorkSheet->getRowDimension($row)->setRowHeight(15);
    $objWorkSheet->getStyleByColumnAndRow(7, $row)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objWorkSheet->getStyleByColumnAndRow(7, $row, 9, $row)
        ->getFont()
        ->setBold(true);
    $objWorkSheet->setCellValueByColumnAndRow(7, $row, $value['nm_peg']);
    $objWorkSheet->mergeCellsByColumnAndRow(7, $row, 9, $row);
    
    $idxsheet++;
}
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('./files/rincian_honor.xls');
