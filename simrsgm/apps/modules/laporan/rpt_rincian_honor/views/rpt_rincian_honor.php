<table width="100%">
    <tr>
        <td style="text-align: center;font-weight: bold;">
            PERINCIAN HONOR DOKTER RAWAT JALAN
            <br>
            Nama : <?= $head['nm_peg']; ?>
            <br>
            Periode : <?=
            date_id($this->apps->dateconvert($post['periode_awal']))
            . " s/d "
            . date_id($this->apps->dateconvert($post['periode_akhir']));
            ?>
        </td>
    </tr>
</table>
<hr>
<?php
$total = 0;
foreach ($rpt['pasien'] as $value) {
    if ($value['peg_id'] == $head['peg_id']) {
        ?>
        <table width="100%" border="0">
            <tr>
                <td style="text-align: left; width: 90px;">
                    No. RM
                </td>
                <td style="text-align: left; ">
                    : <?= $value['no_rm']; ?>
                </td>
                <td style="text-align: right; ">
                    Tanggal
                </td>
                <td style="text-align: left; width: 210px;">
                    : <?= datetime_id($value['tgl_trn']); ?>
                </td>
            </tr>
            <tr>
                <td style="text-align: left; ">
                    Nama Pasien
                </td>
                <td style="text-align: left; ">
                    : <?= $value['nm_psn']; ?>
                </td>
                <td style="text-align: right;">
                    Kode Reff
                </td>
                <td style="text-align: left;;">
                    : <?= $value['ref_kd']; ?>
                </td>
            </tr>
            <tr>
                <td colspan="4">
                    <table border="1" style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="width: 10px;text-align: center;">No.</td>
                            <td style="text-align: center;;">Nama Tindakan</td>
                            <td style="width: 250px;text-align: center;">Jasa Medis (Rp.)</td>
                        </tr>
                        <?php
                        $no = 1;
                        $sub_total = 0;
                        foreach ($rpt['detail'] as $v_detail) {
                            if ($v_detail['id'] === $value['id']) {
                                ?>
                                <tr>
                                    <td style="text-align: center;"><?= $no; ?></td>
                                    <td style="text-align: left;"><?= $v_detail['item']; ?></td>
                                    <td style="text-align: right;"><?= money_id($v_detail['sub_ttl']); ?></td>
                                </tr>
                                <?php
                                $sub_total += $v_detail['sub_ttl'];
                                $no++;
                            }
                        }
                        $total +=$sub_total;
                        ?>
                        <tr>
                            <td colspan="2" style="text-align: right;font-weight: bold;">Sub Total</td>
                            <td style="text-align: right;font-weight: bold;"><?= money_id($sub_total); ?></td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td colspan="4">&nbsp;</td>
            </tr>
        </table>
        <?php
    }
}
?>
<table border="1" style="width: 100%;border-collapse: collapse;">
    <tr>
        <td style="width: 50%;text-align: center;font-weight: bold;font-size: 14px;">Total</td>
        <td style="width: 50%;text-align: center;font-weight: bold;font-size: 14px;">Tanda Tangan</td>
    </tr>
    <tr>
        <td style="height: 90px;text-align: center;font-weight: bold;font-size: 14px;vertical-align: bottom;"><?= money_id($total); ?></td>
        <td style="text-align: center;font-weight: bold;font-size: 14px;vertical-align: bottom;"><?= $head['nm_peg']; ?></td>
    </tr>
</table>
<br>
<br>
<br>
<br>
<table width="100%" border="0">
    <tr>
        <td style="text-align: center; font-weight: normal; ">

        </td>
        <td style="text-align: center; font-weight: normal;width: 100px; ">
            Semarang, <?= date_id(date('Y-m-d')); ?>
        </td>
    </tr>
    <tr>
        <td style="text-align: center; font-weight: normal; ">

        </td>
        <td style="text-align: center; font-weight: normal;">
            Direktur,
        </td>
    </tr>
    <tr>
        <td style="text-align: center; font-weight: normal; ">

        </td>
        <td style="text-align: center; font-weight: normal;">

        </td>
    </tr>
    <tr>
        <td style="text-align: center; font-weight: normal; ">

        </td>
        <td style="text-align: center; font-weight: normal;width: 350px;height: 100px;vertical-align: bottom;">

            drg.H. Benni Benyamin, M. Biotech
        </td>
    </tr>
</table>