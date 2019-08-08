<?php

/* 
 * ***************************************************************
 * Script : 
 * Version : 
 * Date :
 * Author : Pudyasto Adi W.
 * Email : mr.pudyasto@gmail.com
 * Description : 
 * ***************************************************************
 */

//var_dump($bbm);

$pdf=new PDF_Ean13('P','mm','label_pasien');
$pdf->SetMargins(1,1,1,1);
$pdf->AddPage();
foreach ($psn AS $val) {
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(64, 5, substr($val['nm_psn'], 0, 19), 0, 1);
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(24, 5, kode_psn($val['kd_psn']), 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(10, 5, substr($val['klmn'], 0,1), 0, 0,'R');
    $pdf->Cell(30, 5, str_replace("-", "/", $this->apps->dateConvert($val['tgl_lhr'])), 0, 1,'R');
    $pdf->SetFont('Arial', '', 9);
    $pdf->MultiCell(64, 5, $val['almt'],0,'L');
    $pdf->SetFont('Arial', '', 10);
    $pdf->Text(2, 24, hitung_umur($val['tgl_lhr']));
    $pdf->Code128(2,25, $val['kd_tran'],63,12);
    $pdf->SetFont('Arial', '', 9);
    $pdf->Text(22, 40, $val['kd_tran']);
}
$pdf->Output();