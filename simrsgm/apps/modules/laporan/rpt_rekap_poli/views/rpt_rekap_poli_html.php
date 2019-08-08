<table width="100%">
    <tr>
        <td style="text-align: center; font-weight: bold; font-size: 22px;">
            REKAP PELAYANAN POLI SPESIALIS RSIGM SULTAN AGUNG
        </td>
    </tr>
    <tr>
        <td style="text-align: center; font-weight: bold; font-size: 16px;">
            <small>Periode : <?=$post['periode_awal']." s/d ".$post['periode_akhir']; ?></small>
        </td>
    </tr>
</table>
<hr>
<b>Rekap Kunjungan</b>
<table width="100%" border="1" style="border-collapse: collapse;">
    <tr>
        <td style="text-align: center; font-weight: bold; ">
            Jumlah Pasien Datang
        </td>
        <td style="text-align: center; font-weight: bold; ">
            Jumlah Kunjungan Pasien
        </td>
        <td style="text-align: center; font-weight: bold; ">
            Total Pasien Baru
        </td>
        <td style="text-align: center; font-weight: bold; ">
            Total Pasien Lama
        </td>
        <td style="text-align: center; font-weight: bold; ">
            Total Pasien Laki-Laki
        </td>
        <td style="text-align: center; font-weight: bold; ">
            Total Pasien Perempuan
        </td>
    </tr>
    <?php
        foreach ($rpt['kunj'] as $value) {
    ?>
    <tr>
        <td style="text-align: center; font-weight: normal; ">
            <?=$value['psn_jml'];?>
        </td>
        <td style="text-align: center; font-weight: normal; ">
            <?=$value['kunjungan'];?>
        </td>
        <td style="text-align: center; font-weight: normal; ">
            <?=$value['psn_baru'];?>
        </td>
        <td style="text-align: center; font-weight: normal; ">
            <?=$value['psn_lama'];?>
        </td>
        <td style="text-align: center; font-weight: normal; ">
            <?=$value['psn_p'];?>
        </td>
        <td style="text-align: center; font-weight: normal; ">
            <?=$value['psn_l'];?>
        </td>
    </tr>
    <?php
        }
    ?>
</table>
<br>
<b>Rekap Diagnosa</b>
<table width="100%" border="1" style="border-collapse: collapse;">
    <tr>
        <td style="text-align: center; font-weight: bold;width: 30px; ">
            No
        </td>
        <td style="text-align: center; font-weight: bold;width: 70px; ">
            ICD-10
        </td>
        <td style="text-align: center; font-weight: bold; ">
            Diagnosa
        </td>
        <td style="text-align: center; font-weight: bold;width: 70px; ">
            Jumlah
        </td>
    </tr>
    <?php
        $no_diag = 1;
        $total_diag = 0;
        foreach ($rpt['diag'] as $value) {
    ?>
    <tr>
        <td style="text-align: center; font-weight: normal; ">
            <?=$no_diag;?>
        </td>
        <td style="text-align: center; font-weight: normal; ">
            <?=$value['code_icd'];?>
        </td>
        <td style="text-align: left; font-weight: normal; ">
            <?=$value['nm'];?>
        </td>
        <td style="text-align: right; font-weight: normal; ">
            <?=$value['jml'];?>
        </td>
    </tr>
    <?php
        $total_diag+=$value['jml'];
        $no_diag++;
        }
    ?>
    <tr>
        <td style="text-align: center; font-weight: bold; " colspan="3">
            Total
        </td>
        <td style="text-align: right; font-weight: bold;width: 70px; ">
            <?=$total_diag;?>
        </td>
    </tr>
</table>
<br>
<b>Rekap Tindakan</b>
<table width="100%" border="1" style="border-collapse: collapse;">
    <tr>
        <td style="text-align: center; font-weight: bold;width: 30px; ">
            No
        </td>
        <td style="text-align: center; font-weight: bold; ">
            Tindakan
        </td>
        <td style="text-align: center; font-weight: bold;width: 70px; ">
            Jumlah
        </td>
    </tr>
    <?php
        $no_tind = 1;
        $total_tind = 0;
        foreach ($rpt['tind'] as $value) {
    ?>
    <tr>
        <td style="text-align: center; font-weight: normal; ">
            <?=$no_tind;?>
        </td>
        <td style="text-align: left; font-weight: normal; ">
            <?=$value['nm'];?>
        </td>
        <td style="text-align: right; font-weight: normal; ">
            <?=$value['jml'];?>
        </td>
    </tr>
    <?php
        $total_tind+=$value['jml'];
        $no_tind++;
        }
    ?>
    <tr>
        <td style="text-align: center; font-weight: bold; " colspan="2">
            Total
        </td>
        <td style="text-align: right; font-weight: bold;width: 70px; ">
            <?=$total_tind;?>
        </td>
    </tr>
</table>
<br>
<b>Rekap DPJP</b>
<table width="100%" border="1" style="border-collapse: collapse;">
    <tr>
        <td style="text-align: center; font-weight: bold;width: 30px; ">
            No
        </td>
        <td style="text-align: center; font-weight: bold; ">
            Nama Dokter Gigi / Dokter Gigi Spesialis
        </td>
        <td style="text-align: center; font-weight: bold;width: 70px; ">
            Jumlah
        </td>
    </tr>
    <?php
        $no_dpjp = 1;
        $total_dpjp = 0;
        foreach ($rpt['dpjp'] as $value) {
    ?>
    <tr>
        <td style="text-align: center; font-weight: normal; ">
            <?=$no_dpjp;?>
        </td>
        <td style="text-align: left; font-weight: normal; ">
            <?=$value['nm'];?>
        </td>
        <td style="text-align: right; font-weight: normal; ">
            <?=$value['jml'];?>
        </td>
    </tr>
    <?php
        $total_dpjp+=$value['jml'];
        $no_dpjp++;
        }
    ?>
    <tr>
        <td style="text-align: center; font-weight: bold; " colspan="2">
            Total
        </td>
        <td style="text-align: right; font-weight: bold;width: 70px; ">
            <?=$total_dpjp;?>
        </td>
    </tr>
</table>
<br>
<table width="100%" border="0">
    <tr>
        <td style="text-align: center; font-weight: normal; ">
            
        </td>
        <td style="text-align: center; font-weight: normal;width: 100px; ">
            Semarang, <?=date_id(date('Y-m-d'));?>
        </td>
    </tr>
    <tr>
        <td style="text-align: center; font-weight: normal; ">
            
        </td>
        <td style="text-align: center; font-weight: normal;">
            Mengetahui
        </td>
    </tr>
    <tr>
        <td style="text-align: center; font-weight: normal; ">
            
        </td>
        <td style="text-align: center; font-weight: normal;">
            Koordinator Poli Spesialis RSIGM SA
        </td>
    </tr>
    <tr>
        <td style="text-align: center; font-weight: normal; ">
            
        </td>
        <td style="text-align: center; font-weight: normal;width: 350px;height: 100px;vertical-align: bottom;">
            Drg. Helmi F, Sp. Prost
        </td>
    </tr>
</table>