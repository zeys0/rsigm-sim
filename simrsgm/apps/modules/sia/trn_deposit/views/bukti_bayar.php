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
?> 
<table class="table" width="100%" border="0" style="border-collapse: collapse;">
    <tr>
        <td style="width: 170px;height: 25px;font-size: 18px;">
            KODE TRN.
        </td>
        <td style="width: 350px;font-size: 18px;">
            #<?= $header[0]['kd_tran']; ?>
        </td>
        <td style="width: 130px;font-size: 18px;">
            TANGGAL
        </td>
        <td style="font-size: 18px;">
            <?= datetime_id($header[0]['tgl_add']); ?>
        </td>
    </tr>
</table>
<hr>
<div style="text-align: center;">
    <h2><u>BUKTI PEMBAYARAN DEPOSIT MAHASISWA</u></h2>
</div>
<table class="table" width="100%" border="0" style="border-collapse: collapse;">
    <tr>
        <td style="vertical-align: top;width: 170px;height: 40px;font-size: 15px;">
            Telah Diterima Dari
        </td>
        <td style="vertical-align: top;font-size: 15px;">
            <table>
                <tr>
                    <td style="font-size: 15px;">NIM</td>
                    <td style="font-size: 15px;">: <?= $header[0]['kd_peg']; ?></td>
                </tr>
                <tr>
                    <td style="font-size: 15px;">NAMA LENGKAP</td>
                    <td style="font-size: 15px;">: <?= $header[0]['nm_peg']; ?></td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td style="font-size: 15px;height: 40px;">
            Sejumlah 
        </td>
        <td style="font-size: 15px;">
            Rp. <?= number_format($header[0]['sub_ttl'], 0, ",", "."); ?>
        </td>
    </tr>
    <tr>
        <td style="height: 100px;vertical-align: top;font-size: 15px;">
            Untuk Pembayaran 
        </td>
        <td style="vertical-align: top;font-size: 15px;">
            <?= $header[0]['ket']; ?>
        </td>
    </tr>
</table>

<table style="width: 100%;" border="0">
    <tr>
        <td style="width: 70%;">
    <div class="terbilang" style="font-size: 16px; font-weight: bold;">
    Terbilang :
    <br>
    <?= ucwords(terbilang($header[0]['sub_ttl'])) . " Rupiah"; ?>
</div>        
        </td>
        <td style="text-align: center;">
            TTD
        </td>
    </tr>
    <tr>
        <td style="width: 70%;">
            
        </td>
        <td style="text-align: center;height: 50px;vertical-align: bottom;">
            <?=$this->session->userdata('name');?>
        </td>
    </tr>
</table>

