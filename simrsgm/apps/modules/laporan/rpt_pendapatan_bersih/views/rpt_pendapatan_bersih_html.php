<table width="100%">
    <tr>
        <td style="text-align: center; font-weight: bold; font-size: 22px;">
            REKAP PENDAPATAN BERSIH RSIGM SULTAN AGUNG
        </td>
    </tr>
    <tr>
        <td style="text-align: center; font-weight: bold; font-size: 16px;">
            <small>Periode : <?= $post['periode_awal'] . " s/d " . $post['periode_akhir']; ?></small>
        </td>
    </tr>
</table>
<hr>
<table width="100%" border="1" style="border-collapse: collapse;">
    <tr>
        <td style="text-align: center; font-weight: bold;width: 10px; ">
            No.
        </td>
        <td style="text-align: center; font-weight: bold;width: 80px; ">
            Tanggal
        </td>
        <td style="text-align: center; font-weight: bold;width: 100px; ">
            Kode Referensi
        </td>
        <td style="text-align: center; font-weight: bold;width: 100px; ">
            No. RM
        </td>
        <td style="text-align: center; font-weight: bold; ">
            Nama Pasien
        </td>
        <td style="text-align: center; font-weight: bold; ">
            Tindakan
        </td>
        <td style="text-align: center; font-weight: bold;width: 90px; ">
            Harga
        </td>
    </tr>
    <?php
    $no = 1;
    $total = 0;
    foreach ($rpt['all_keu'] as $h_value) {
        ?>
        <tr>
            <td style="text-align: center; font-weight: normal;">
                <?= $no; ?>
            </td>
            <td style="text-align: center; font-weight: normal;">
                <?= $h_value['tgl_trn']; ?>
            </td>
            <td style="text-align: left; font-weight: normal;">
                <?= $h_value['ref_kd']; ?>
            </td>
            <td style="text-align: left; font-weight: normal;">
                <?= $h_value['kd_psn']; ?>
            </td>
            <td style="text-align: left; font-weight: normal;">
                <?= $h_value['nm_psn']; ?>
            </td>
            <td style="text-align: left; font-weight: normal;">
                <?= $h_value['item_nm']; ?>
            </td>
            <td style="text-align: right; font-weight: normal;">
               <?= number_format($h_value['sub_ttl'], 0, ',', '.'); ?>
            </td>
        </tr>
        <?php
        $total+=$h_value['sub_ttl'];
        $no++;
    }
    ?>
    <tr>
        <td style="text-align: right; font-weight: bold; " colspan="6">
            Total
        </td>
        <td style="text-align: right; font-weight: bold;width: 90px; ">
            <?= number_format($total, 0, ',', '.'); ?>
        </td>
    </tr>
</table>