<?php
foreach ($psn as $key => $value) {
    ?>
    <table width="100%" border="0">
        <tr>
            <td style="font-size: 16px;text-align: center;text-transform: uppercase;">
                <u>LEMBAR KONSUL RADIOGRAFIS</u>
            </td>
        </tr>
    </table>
    <table width="100%" border="0">
        <tr>
            <td style="font-size: 14px;text-transform: uppercase;">
                KD Pasien
            </td>
            <td style="font-size: 14px;text-transform: uppercase;">
                : <?= $value['kd_psn']; ?>
            </td>
            <td style="font-size: 14px;text-transform: uppercase;">
                Tanggal
            </td>
            <td style="font-size: 14px;text-transform: uppercase;">
                : <?= datetime_id($value['tgl_trn']); ?>
            </td>
        </tr>
        <tr>
            <td style="font-size: 14px;text-transform: uppercase;">
                Nama
            </td>
            <td style="font-size: 14px;text-transform: uppercase;">
                : <?= $value['nm_psn']; ?>
            </td>
            <td style="font-size: 14px;text-transform: uppercase;">
                Umur
            </td>
            <td style="font-size: 14px;text-transform: uppercase;">
                : <?= hitung_umur($value['tgl_lhr']); ?>
            </td>
        </tr>
        <tr>
            <td style="font-size: 14px;text-transform: uppercase;">
                No. Telp
            </td>
            <td style="font-size: 14px;text-transform: uppercase;">
                : <?= $value['telp']; ?>
            </td>
            <td style="font-size: 14px;text-transform: uppercase;">
                Jenis Kelamin
            </td>
            <td style="font-size: 14px;text-transform: uppercase;">
                : <?= $value['klmn']; ?>
            </td>
        </tr>
        <tr>
            <td style="font-size: 14px;text-transform: uppercase;">
                Alamat
            </td>
            <td style="font-size: 14px;text-transform: uppercase;" colspan="3">
                : <?= $value['almt']; ?>
            </td>
        </tr>
    </table>
    <hr>
    <table width="100%" border="0">
        <tr>
            <td style="font-size: 14px;font-weight: bold;text-transform: none;width: 25px;">
                <b>Keterangan Klinis (Wajib Isi): </b>
            </td>
        </tr>
        <tr>
            <td style="font-size: 14px;text-transform: none;height: 40px;">

            </td>
        </tr>
        <tr>
            <td style="font-size: 14px;font-weight: bold;text-transform: none;width: 25px;">
                <b>Pemeriksaan Obyektif (Foto Intraoral): </b>
            </td>
        </tr>
        <tr>
            <td style="font-size: 14px;text-transform: none;height: 40px;">

            </td>
        </tr>
    </table>
    <table width="100%" border="1" style="border-collapse: collapse;">
        <tr>
            <td style="font-size: 14px;text-align: center;" rowspan="2">
                Keterangan Tes Gigi
            </td>
            <td style="font-size: 14px;text-align: center;width: 90px;">
                Elemen Gigi
            </td>
            <td style="font-size: 14px;text-align: center;width: 90px;">
                Dingin
            </td>
            <td style="font-size: 14px;text-align: center;width: 90px;">
                Sondasi
            </td>
            <td style="font-size: 14px;text-align: center;width: 90px;">
                Perkusi
            </td>
            <td style="font-size: 14px;text-align: center;width: 90px;">
                Tekan
            </td>
            <td style="font-size: 14px;text-align: center;width: 90px;">
                Mobility
            </td>
            <td style="font-size: 14px;text-align: center;width: 90px;">
                Jaringan Sekitar
            </td>
        </tr>
        <tr>
            <td style="font-size: 14px;text-align: center;height: 40px;">
                &nbsp;
            </td>
            <td style="font-size: 14px;text-align: center;height: 40px;">
                &nbsp;
            </td>
            <td style="font-size: 14px;text-align: center;height: 40px;">
                &nbsp;
            </td>
            <td style="font-size: 14px;text-align: center;height: 40px;">
                &nbsp;
            </td>
            <td style="font-size: 14px;text-align: center;height: 40px;">
                &nbsp;
            </td>
            <td style="font-size: 14px;text-align: center;height: 40px;">
                &nbsp;
            </td>
            <td style="font-size: 14px;text-align: center;height: 40px;">
                &nbsp;
            </td>
        </tr>
    </table>
    <br>
    <?php
}
?>

Yth. Teman sejawat, mohon dilakukan pembuatan/pemeriksaan radiografis
<table width="100%" border="1" style="border-collapse: collapse;">
    <tr>
        <td style="font-size: 12px;font-weight: bold;text-align: center;width: 10px;">
            No. 
        </td>
        <td style="font-size: 12px;font-weight: bold;text-align: left;width: 270px;">
            Jenis Teknik Radiografis
        </td>
        <td style="font-size: 12px;font-weight: bold;text-align: left;">
            Keterangan
        </td>
    </tr>
    <?php
    $no = 1;
    foreach ($radiografis as $value) {
    ?>
    
    <tr>
        <td style="font-size: 12px;text-align: center;height: 20px;">
            <?=$no;?>
        </td>
        <td style="font-size: 12px;">
            <?=$value['nm'];?>
        </td>
        <td style="font-size: 12px;">
            
        </td>
    </tr>
    <?php    
        $no++;
    }
    ?>
</table>
<table width="100%" border="0">
    <tr>
        <td>

        </td>
        <td style="width: 300px;text-align: center;">
            SEMARANG, <?= strtoupper(date_id($psn[0]['tgl_trn_id'])); ?>
        </td>
    </tr>
    <tr>
        <td>

        </td>
        <td style="text-align: center;">
            Dokter Gigi Pengirim
        </td>
    </tr>
    <tr>
        <td>

        </td>
        <td style="border-bottom: solid 1px #000;height: 70px;text-align: center;vertical-align: bottom;">
            <?=$psn[0]['nm_pengirim'];?>
            <br>
            <?=$psn[0]['nm_instansi'];?>
        </td>
    </tr>
</table>
