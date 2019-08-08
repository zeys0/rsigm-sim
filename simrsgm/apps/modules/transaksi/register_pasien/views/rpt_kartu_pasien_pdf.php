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
//var_dump($psn[0]);
//var_dump($psn[0]['kd_psn']);
//var_dump($psn[0]['nm_psn']);
//var_dump($psn[0]['tgl_lhr']);
//var_dump($psn[0]['klmn']);
//exit;
$pdf = new PDF_Ean13('P', 'mm', 'kartu_pasien');
$x_pos = 0;
$y_pos = 10;
$pdf->SetMargins(2, 2, 2, 2);
$jml = 1;
$margintop = $this->input->post('margintop');
if ($margintop === 0) {
    $margintop = 27;
}
if ($x_pos == 0 && $y_pos == 10) {
    $pdf->AddPage();
}

$barcode = str_replace("-", "", $psn[0]['kd_psn']);
$pdf->Ln(30);
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(109,5,$psn[0]['nm_psn'],0,1,'R');

$pdf->SetFont('Arial', '', 14);
if($psn[0]['is_yayasan']=="t"){
$pdf->Cell(109,5,$psn[0]['jabatan'],0,1,'R'); //"Kepala Sekolah".
}else{
$pdf->Cell(109,5,"",0,1,'R');    
}
$pdf->Cell(109,5, $psn[0]['klmn'] . ", " . str_replace("-", "/", $this->apps->dateconvert($psn[0]['tgl_lhr'])),0,1,'R');
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(109,5,"RM : " . $psn[0]['kd_psn'],0,1,'R');

$pdf->Code128(57, 53, $barcode, 53, 10);

$pdf->Output();
