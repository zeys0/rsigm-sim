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
    if ($id == $value['id']) {
        $objWorkSheet = $objPHPExcel->createSheet($idxsheet);
        $objWorkSheet->setTitle("Sheet 1");

        $tg['periode_awal'] = $this->apps->dateconvert($post['periode_awal']);
        $tg['periode_akhir'] = $this->apps->dateconvert($post['periode_akhir']);

        $title = array(
            "LAPORAN PEMBELIAN BARANG",
            "RUMAH SAKIT ISLAM SULTAN AGUNG SEMARANG",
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

        for($col=2;$col<=9;$col++){
            $objWorkSheet->getColumnDimensionByColumn($col)->setAutoSize(true);
        }

        $objWorkSheet->getStyle("E:E")
                ->getAlignment()
                ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $objWorkSheet->getStyle("E:E")
                ->getNumberFormat()
                ->setFormatCode(FORMAT_INDONESIA_CURRENCY);

        $objWorkSheet->getStyle("G7:J3000")
                ->getAlignment()
                ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $objWorkSheet->getStyle("G7:J3000")
                ->getNumberFormat()
                ->setFormatCode(FORMAT_INDONESIA_CURRENCY);

        $objWorkSheet->getColumnDimensionByColumn(0)->setWidth(4);

        $objWorkSheet->getRowDimension($row)->setRowHeight(15);

        $objWorkSheet->setCellValueByColumnAndRow(0, $row, "Nama Pelanggan");
        $objWorkSheet->mergeCellsByColumnAndRow(0, $row, 1, $row);

        $objWorkSheet->setCellValueByColumnAndRow(2, $row, $value['nm_psn']);
        $objWorkSheet->mergeCellsByColumnAndRow(2, $row, 4, $row);

        $objWorkSheet->setCellValueByColumnAndRow(6, $row, "No. Faktur");
        $objWorkSheet->mergeCellsByColumnAndRow(6, $row, 7, $row);

        $objWorkSheet->setCellValueByColumnAndRow(8, $row, $value['kd']);
        $objWorkSheet->mergeCellsByColumnAndRow(8, $row, 9, $row);

        $row += 1;
        $objWorkSheet->getRowDimension($row)->setRowHeight(15);

        $objWorkSheet->setCellValueByColumnAndRow(0, $row, "Keterangan");
        $objWorkSheet->mergeCellsByColumnAndRow(0, $row, 1, $row + 1);

        $objWorkSheet->setCellValueByColumnAndRow(2, $row, $value['ket']);
        $objWorkSheet->mergeCellsByColumnAndRow(2, $row, 4, $row + 1);

        $objWorkSheet->setCellValueByColumnAndRow(6, $row, "No. Referensi");
        $objWorkSheet->mergeCellsByColumnAndRow(6, $row, 7, $row);

        $objWorkSheet->setCellValueByColumnAndRow(8, $row, $value['ref_kd']);
        $objWorkSheet->mergeCellsByColumnAndRow(8, $row, 9, $row);

        $row += 1;
        $objWorkSheet->getRowDimension($row)->setRowHeight(15);

        $objWorkSheet->setCellValueByColumnAndRow(6, $row, "Tanggal Pembelian");
        $objWorkSheet->mergeCellsByColumnAndRow(6, $row, 7, $row);

        $objWorkSheet->setCellValueByColumnAndRow(8, $row, datetime_id($value['tgl_trn']));
        $objWorkSheet->mergeCellsByColumnAndRow(8, $row, 9, $row);

        $row += 1;
        $col_title = array(
            "No.",
            "Kode",
            "Nama Barang",
            "Tgl. Exp",
            "Jumlah",
            "Satuan",
            "Harga",
            "Diskon (%)",
            "PPn (10%)",
            "Subtotal",
        );
        $col = 0;
        foreach ($col_title as $col_title_value) {
            $objWorkSheet->setCellValueByColumnAndRow($col, $row, $col_title_value);
            $objWorkSheet->getStyleByColumnAndRow($col, $row)
                    ->getAlignment()
                    ->setHorizontal(PHPExcel_Style_Alignment::VERTICAL_CENTER);
            $objWorkSheet->getRowDimension($row)->setRowHeight(18);
            $col++;
        }

        $no = 1;
        $total = 0;
        $row += 1;
        foreach ($rpt['detail'] as $sub_value) {
            if ($sub_value['id'] == $value['id']) {
                $objWorkSheet->getRowDimension($row)->setRowHeight(15);
                $objWorkSheet->setCellValueByColumnAndRow(0, $row, $no);
                $objWorkSheet->setCellValueByColumnAndRow(1, $row, $sub_value['kd_brg']);
                $objWorkSheet->setCellValueByColumnAndRow(2, $row, $sub_value['nm_brg']);
                $objWorkSheet->setCellValueByColumnAndRow(3, $row, $sub_value['tgl_exp']);
                $objWorkSheet->setCellValueByColumnAndRow(4, $row, $sub_value['qty']);
                $objWorkSheet->setCellValueByColumnAndRow(5, $row, $sub_value['kd_sat']);
                $objWorkSheet->setCellValueByColumnAndRow(6, $row, $sub_value['hrg_sat']);
                $objWorkSheet->setCellValueByColumnAndRow(7, $row, $sub_value['disc_brg']);
                $objWorkSheet->setCellValueByColumnAndRow(8, $row, $sub_value['ppn']);
                $objWorkSheet->setCellValueByColumnAndRow(9, $row, $sub_value['sub_ttl']);
                $total += $sub_value['sub_ttl'];
                $row += 1;
                $no++;
            }
        }

        foreach ($rpt['footer'] as $footer) {
            if ($footer['id'] == $value['id']) {
                $objWorkSheet->getRowDimension($row)->setRowHeight(15);
                $objWorkSheet->setCellValueByColumnAndRow(8, $row, "Total Kotor");
                $objWorkSheet->setCellValueByColumnAndRow(9, $row, $footer['ttl_ktr']);
                $row += 1;
                $objWorkSheet->getRowDimension($row)->setRowHeight(15);
                $objWorkSheet->setCellValueByColumnAndRow(8, $row, "Diskon (Rp)");
                $objWorkSheet->setCellValueByColumnAndRow(9, $row, $footer['disc_rp']);
                $row += 1;
                $objWorkSheet->getRowDimension($row)->setRowHeight(15);
                $objWorkSheet->setCellValueByColumnAndRow(8, $row, "Diskon (%)");
                $objWorkSheet->setCellValueByColumnAndRow(9, $row, $footer['disc_rp']);
                $row += 1;
                $objWorkSheet->getRowDimension($row)->setRowHeight(15);
                $objWorkSheet->setCellValueByColumnAndRow(8, $row, "PPn (Rp)");
                $objWorkSheet->setCellValueByColumnAndRow(9, $row, $footer['ppn_rp']);
                $row += 1;
                $objWorkSheet->getRowDimension($row)->setRowHeight(15);
                $objWorkSheet->setCellValueByColumnAndRow(8, $row, "PPn (%)");
                $objWorkSheet->setCellValueByColumnAndRow(9, $row, $footer['ppn_ps']);
                $row += 1;
                $objWorkSheet->getRowDimension($row)->setRowHeight(15);
                $objWorkSheet->setCellValueByColumnAndRow(8, $row, "Total Bersih");
                $objWorkSheet->setCellValueByColumnAndRow(9, $row, $footer['ttl']);
            }
        }
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save("./files/" . $nama_file);
    }
}
