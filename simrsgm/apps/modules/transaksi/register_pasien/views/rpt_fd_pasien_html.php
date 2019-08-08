<?php
    foreach ($psn as $key => $value) {
?>
<table width="100%" border="0">
    <tr>
        <td style="font-size: 16px;text-align: center;text-transform: uppercase;">
            Formulir Pendaftaran Pasien
        </td>
    </tr>
</table>
<table width="100%" border="0">
    <tr>
        <td style="font-size: 14px;font-weight: bold;text-transform: uppercase;width: 25px;">
            I.
        </td>
        <td style="font-size: 14px;font-weight: bold;text-transform: uppercase;width: 200px;">
            Data Wajib
        </td>
        <td style="font-size: 14px;font-weight: bold;text-transform: uppercase;">
            
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Nama
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            : <?=$value['nm_psn'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Jenis Kartu Identitas
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            : <?=$value['jn_idn'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            No. Identitas
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            : <?=$value['no_idn'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Jenis Kelamin
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            : <?=$value['klmn'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Pendidikan Terakhir
        </td>
        <td style="font-size: 14px;text-transform: uppercase;"> 
            : <?=$value['pend'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Pekerjaan
        </td>
        <td style="font-size: 14px;text-transform: uppercase;"> 
            : <?=$value['kerja'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Agama
        </td>
        <td style="font-size: 14px;text-transform: uppercase;"> 
            : <?=$value['agama'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Status Pernikahan
        </td>
        <td style="font-size: 14px;text-transform: uppercase;"> 
            : <?=$value['nm_nkh'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Golongan Darah
        </td>
        <td style="font-size: 14px;text-transform: uppercase;"> 
            : <?=$value['gol_drh'];?>
        </td>
    </tr>
</table>
<hr>
<table width="100%" border="0">
    <tr>
        <td style="font-size: 14px;font-weight: bold;text-transform: uppercase;width: 25px;">
            II.
        </td>
        <td style="font-size: 14px;font-weight: bold;text-transform: uppercase;width: 200px;">
            Alamat
        </td>
        <td style="font-size: 14px;font-weight: bold;text-transform: uppercase;">
            
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Alamat Lengkap
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            : <?=$value['almt'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Kota
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            : <?=$value['nm_kota'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Provinsi
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            : <?=$value['nm_prov'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Negara
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            : <?=$value['ngr'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            No. Telp
        </td>
        <td style="font-size: 14px;text-transform: uppercase;"> 
            : <?=$value['telp'];?>
        </td>
    </tr>
</table>
<hr>
<table width="100%" border="0">
    <tr>
        <td style="font-size: 14px;font-weight: bold;text-transform: uppercase;width: 25px;">
            III.
        </td>
        <td style="font-size: 14px;font-weight: bold;text-transform: uppercase;width: 200px;">
            Data Pendukung
        </td>
        <td style="font-size: 14px;font-weight: bold;text-transform: uppercase;">
            
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Penanggung Jawab
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            : <?=$value['pj_stat'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Nama
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            : <?=$value['pj_nm'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Operator
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            : <?=$value['nm_peg'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Alamat
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            : <?=$value['pj_almt'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Pekerjaan
        </td>
        <td style="font-size: 14px;text-transform: uppercase;"> 
            : <?=$value['pj_kerja'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            No. Telp
        </td>
        <td style="font-size: 14px;text-transform: uppercase;"> 
            : <?=$value['pj_telp'];?>
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px;text-transform: uppercase;">
            
        </td>
        <td style="font-size: 14px;text-transform: uppercase;">
            Alergi Obat/Makanan
        </td>
        <td style="font-size: 14px;text-transform: uppercase;"> 
            : 
        </td>
    </tr>
</table>
<br>
<?php
}
?>
<table width="100%" border="0">
    <tr>
        <td>
            
        </td>
        <td style="width: 250px;text-align: center;">
            SEMARANG, <?= strtoupper(date_id($value['tgl_trn_id']));?>
        </td>
    </tr>
    <tr>
        <td>
            
        </td>
        <td style="text-align: center;">
            TTD
        </td>
    </tr>
    <tr>
        <td>
            
        </td>
        <td style="border-bottom: solid 1px #000;height: 70px;">
            &nbsp;
        </td>
    </tr>
</table>
