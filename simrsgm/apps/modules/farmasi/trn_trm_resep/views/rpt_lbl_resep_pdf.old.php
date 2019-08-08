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

$pdf=new PDF_Ean13('P','mm','label_resep');
$x_pos = 0;
$y_pos = 0;
$pdf->SetMargins(2,0,2);
$jml = 1;
//foreach ($data['header'] as $key) {
for($x=0;$x<3;$x++){
    foreach ($detail AS $val) {
        $pdf->AddPage();
        $pdf->Image('./assets/img/logo-lengkap-mini.png',2,5,7);
//        $barcode = $header->kd;
//        $pdf->Code128(2,65, $barcode,63,8);
        $pdf->SetFont('Arial', '', 6);
        $pdf->Text(10, 8, "INSTALASI FARMASI");
        $pdf->Text(10, 11, "RSIGM SULTAN AGUNG");
        $pdf->SetFont('Arial', '', 5);
        $pdf->Text(10, 13, "Jl. Raya Kaligawe Km. 4 Semarang");
        $pdf->Line(2,15,64,15);
        
        $pdf->setY(16);
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(64, 5, "Apoteker: Arifin Santoso, MSc.,Apt" , 0 ,1);
        $pdf->Cell(64, 5, "SIPA No. : 449.1/449/DPM-PTSP/SIPA/XI/2017" , 0 ,1);
        $pdf->ln();
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(44, 5, "Nama : ". ucwords(strtolower($header->nm_psn)) , 0 ,0);
        $pdf->Cell(20, 5, "No. : ".$jml , 0 ,1);
        $pdf->MultiCell(64, 10, substr($val['nm_brg'], 0, strpos($val['nm_brg'], "(")), 0 ,'L');
        $pdf->SetFont('Arial', 'b', 10);
        $pdf->Cell(44, 5, $val['dosis'] , 0 ,0);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(20, 5, $val['qty'] . " / " . $val['sat_kd'] , 0 ,1);
        $pdf->SetFont('Arial', 'b', 10);
        $pdf->Cell(20, 5, $val['aturan'] , 0 ,1);
        $pdf->SetFont('Arial', 'b', 8);
        $pdf->setY(56);
        $pdf->MultiCell(64, 5, "Semoga Cepat Sembuh", 1 ,'C');
        $jml++;
    }
}
//}     
$pdf->Output();