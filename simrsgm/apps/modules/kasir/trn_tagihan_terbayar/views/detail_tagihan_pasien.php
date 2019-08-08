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
        <td style="width: 100px;height: 25px;">
            KODE REG.
        </td>
        <td style="width: 350px;">
            #<?= $header->kd_tran; ?>
        </td>
        <td style="width: 100px;">
            TANGGAL
        </td>
        <td>
            <?= $header->tgl_trn; ?>
        </td>
    </tr>
    <tr>
        <td>
            NAMA PASIEN
        </td>
        <td>
            <?= $header->kd_psn; ?> / <?= $header->nm_psn; ?>
        </td>
        <td>
            NAMA DOKTER
        </td>
        <td>
            <?= $header->nm_peg; ?>
        </td>
    </tr>
</table>
<hr>
<table class="table" width="100%" border="0" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th style="width: 10px;text-align: center;height: 10px;">No.</th>
            <th style="text-align: left;">Nama Item</th>
            <th style="width: 10px;text-align: center;">Qty</th>
            <th style="width: 150px;text-align: right;">Hrg. Satuan</th>
            <th style="width: 150px;text-align: right;">Subtotal</th>
        </tr>
    </thead>
    <tbody>	 
        <?php
        $total = 0;
        $no = 1;
        foreach ($detail as $value) {
            echo '<tr>';
            echo '<td style="text-align: center;height: 10px;">' . $no . '</td>';
            echo '<td>' . $value['item_nm'] . '</td>';
            echo '<td style="text-align: center;">' . number_format($value['qty'], 0, ",", ".") . '</td>';
            echo '<td style="text-align: right;">' . number_format($value['hrg_sat'], 0, ",", ".") . '</td>';
            echo '<td style="text-align: right;">' . number_format($value['sub_ttl'], 0, ",", ".") . '</td>';
            echo '</tr>';
            $no++;
            $total += $value['sub_ttl'];
        }
        ?>							 
    </tbody> 
    <tfoot>
        <tr style="border-top: solid 1px #000;">
            <th colspan="4" style="height: 10px;text-align: right;">Total</th>
            <th style="text-align: right;"><?= number_format($total, 0, ",", "."); ?></th>
        </tr>
    </tfoot>
</table>

<table class="table" width="100%" border="0" style="border-collapse: collapse;">
    <tr>
        <td style="text-align: right;font-weight: bold;">Pembulatan</td>
        <td style="width: 150px;text-align: right;font-weight: bold;"><?= number_format($footer->pmb, 0, ",", "."); ?></td>
    </tr>
    <tr>
        <td style="text-align: right;font-weight: bold;">Bayar</td>
        <td style="width: 150px;text-align: right;font-weight: bold;"><?= number_format($footer->byr, 0, ",", "."); ?></td>
    </tr>
    <tr>
        <td style="text-align: right;font-weight: bold;">Kembali</td>
        <td style="width: 150px;text-align: right;font-weight: bold;"><?= number_format($footer->kbl, 0, ",", "."); ?></th>
    </tr>
</table>


<table style="width: 100%;" border="0">
    <tr>
        <td style="width: 70%;">
          <div class="terbilang" style="font-size: 16px; font-weight: bold;">
    Terbilang :
    <br>
    <?= ucwords(terbilang($total)) . " Rupiah"; ?>
</div>  
        </td>
        <td style="text-align: center;">
            KASIR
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