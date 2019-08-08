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
<div class="animated fadeIn">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text card-title">-</h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <ul class="m-portlet__nav">
                            <li class="m-portlet__nav-item">

                            </li>
                        </ul>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-lg-12">
                            <table class="table table-hover table-bordered">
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
                            <table class="table table-hover table-bordered">
                                <tr>
                                    <td>
                                        <b>Keterangan Klinis : </b>
                                        <br>
                                        <?= $header->rujukan_ket; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-lg-12">
                            <div class="table-responsive">
                                <table class="table table-bordered">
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
                                        </td>
                                        <td style="text-align: center;">
                                            <?= $header->dingin; ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <?= $header->sondasi; ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <?= $header->perkusi; ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <?= $header->tekan; ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <?= $header->mobility; ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <?= $header->jaringan; ?>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="table-responsive">
                                <table class="table table-sm table-striped- table-bordered table-hover table-checkable dataTable">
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
                                                <td><?= datetime_id($value['tgl_add']); ?></td>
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
                        <div class="col-lg-12 text-right">
                            <hr>
                            <button type="button" class="btn btn-outline-danger btn-sm m-btn--pill btn-batal">
                                <i class="fa fa-times-circle"></i>
                                Tutup
                            </button> 
                            <button type="button" class="btn btn-outline-primary btn-sm m-btn--pill btn-submit">
                                <i class="fa fa-print"></i>
                                Cetak Transaksi
                            </button> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--/.col-->
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        $(".btn-batal").click(function () {
            load_url('<?= $reload; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>');
        });
        $(".btn-submit").click(function () {
            window.open('<?= site_url('rpt_his_radiologi/cetak_transaksi/' . $header->id); ?>');
        });
    });
</script>