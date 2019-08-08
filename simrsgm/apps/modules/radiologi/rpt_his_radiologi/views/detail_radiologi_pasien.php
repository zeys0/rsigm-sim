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

<div class="row">
    <div class="col-lg-12">
        <table class="table table-hover table-bordered" width="100%" >
            <tr>
                <td style="width: 140px;">No. RM</td>
                <td><?= $header->kd_psn; ?></td>
                <td style="width: 140px;">Tanggal</td>
                <td><?= datetime_id($header->tgl_add); ?></td>
            </tr>
            <tr>
                <td style="width: 140px;">Nama Pasien</td>
                <td><?= $header->nm_psn; ?></td>
                <td style="width: 140px;">Umur</td>
                <td><?= hitung_umur($header->tgl_lhr_psn); ?></td>
            </tr>
            <tr>
                <td style="width: 140px;">Alamat</td>
                <td><?= $header->almt_psn; ?></td>
                <td style="width: 140px;">Jenis Kelamin</td>
                <td><?= ($header->klmn_psn); ?></td>
            </tr>
        </table>
    </div>
    <div class="col-lg-12">
        <table class="table table-hover table-bordered" width="100%">
            <tr>
                <td>
                    <b>Keterangan Klinis : </b>
                    <br>
                    <?= $header->rujukan_ket; ?>
                </td>
            </tr>
        </table>
        <hr>
    </div>
    <div class="col-lg-12">
        <table class="table table-bordered" width="100%" border="1" style="border-collapse: collapse;">
            <tr>
                <td colspan="8">
                    <b>Pemeriksaan Objektif : </b>
                </td>
            </tr>
            <tr>
                <td rowspan="2" style="width: 150px;vertical-align: middle;text-align: center;font-weight: bold;">
                    Keterangan Tes Gigi
                </td>
                <td style="text-align: center;font-weight: bold;">
                    Elemen Gigi
                </td>
                <td style="text-align: center;font-weight: bold;">
                    Dingin
                </td>
                <td style="text-align: center;font-weight: bold;">
                    Sondasi
                </td>
                <td style="text-align: center;font-weight: bold;">
                    Perkusi
                </td>
                <td style="text-align: center;font-weight: bold;">
                    Tekan
                </td>
                <td style="text-align: center;font-weight: bold;">
                    Mobility
                </td>
                <td style="text-align: center;font-weight: bold;">
                    Jaringan Sekitar
                </td>
            </tr>
            <tr>
                <td style="text-align: center;">
                    <?= $header->elemen_gigi; ?>
                    &nbsp;
                </td>
                <td style="text-align: center;">
                    <?= $header->dingin; ?>
                    &nbsp;
                </td>
                <td style="text-align: center;">
                    <?= $header->sondasi; ?>
                    &nbsp;
                </td>
                <td style="text-align: center;">
                    <?= $header->perkusi; ?>
                    &nbsp;
                </td>
                <td style="text-align: center;">
                    <?= $header->tekan; ?>
                    &nbsp;
                </td>
                <td style="text-align: center;">
                    <?= $header->mobility; ?>
                    &nbsp;
                </td>
                <td style="text-align: center;">
                    <?= $header->jaringan; ?>
                    &nbsp;
                </td>
            </tr>
        </table>
        <hr>
    </div>
    <div class="col-lg-12">
        <table class="table table-sm table-striped- table-bordered table-hover table-checkable dataTable"  width="100%" border="1" style="border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="width: 10px;text-align: center;">No.</th>
                    <th style="width: 150px;text-align: center;">Tanggal</th>
                    <th style="text-align: center;">Jenis Radiografis</th>
                    <th style="text-align: center;">Keterangan</th>
                    <th style="width: 70px;text-align: center;">Dosis</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($detail as $value) {
                    ?>
                    <tr>
                        <td style="text-align: center;"><?= $no; ?></td>
                        <td style="text-align: center;"><?= datetime_id($value['tgl_add']); ?></td>
                        <td><?= $value['nm']; ?></td>
                        <td><?= $value['ket']; ?></td>
                        <td style="text-align: center;"><?= $value['dosis']; ?></td>
                    </tr>
                    <?php
                    $no++;
                }
                ?>
            </tbody>
        </table> 
    </div>
</div>