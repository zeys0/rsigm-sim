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
                    <div class="m-invoice-2">
                        <div class="m-invoice__wrapper">
                            <div class="m-invoice__head">	
                                <div class="m-invoice__container m-invoice__container--centered">			 		 
                                    <table width="100%" border="0" style="border-collapse: collapse; margin-bottom: 10px;">
                                        <tr>
                                            <td style="width:90px;text-align: center;">
                                                <img src="<?= base_url('assets/img/logo-lengkap.png'); ?>" style="height: 80px;"/>
                                            </td>
                                            <td style="text-align: left;word-wrap: break-word;">
                                                <span><b><?= $this->apps->companyname; ?></b></span>
                                                <br>
                                                <span><?= $this->apps->companyaddr; ?></span>
                                                <br>
                                                <span><?= $this->apps->companyinfo; ?></span>
                                            </td>
                                        </tr>
                                    </table>
                                    <div class="m-invoice__items" style="padding: 1rem 0 1rem 0;">
                                        <div class="m-invoice__item">
                                            <span class="m-invoice__subtitle">DATA NAMA PASIEN</span>
                                            <span class="m-invoice__text">
                                                <?= $header->kd_psn; ?>
                                                <br>
                                                <?= $header->nm_psn; ?>
                                            </span>
                                        </div>
                                        <div class="m-invoice__item">
                                            <span class="m-invoice__subtitle">PETUGAS MEDIS</span>
                                            <span class="m-invoice__text"><?= $header->nm_peg; ?></span>
                                        </div>
                                        <div class="m-invoice__item">
                                            <span class="m-invoice__subtitle">KODE / TANGGAL TRANSAKSI</span>
                                            <span class="m-invoice__text">#<?= $header->kd_tran; ?> / <?= $header->tgl_trn; ?></span>
                                        </div>
                                    </div>
                                </div>					 	
                            </div>
                            <div class="m-invoice__body m-invoice__body--centered" style="padding: 0px 0px;">
                                <div class="table-responsive"> 
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Nama Item</th>
                                                <th>Qty</th>
                                                <th>Hrg. Satuan</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>	 
                                            <?php
                                            $total = 0;
                                            foreach ($detail as $value) {
                                                echo '<tr>';
                                                echo '<td>' . $value['item_nm'] . '</td>';
                                                echo '<td>' . number_format($value['qty'], 0, ",", ".") . '</td>';
                                                echo '<td>' . number_format($value['hrg_sat'], 0, ",", ".") . '</td>';
                                                echo '<td class="m--font-danger">' . number_format($value['sub_ttl'], 0, ",", ".") . '</td>';
                                                echo '</tr>';
                                                $total += $value['sub_ttl'];
                                            }
                                            ?>	
                                            <tr style="border-top: solid 1px #000;">
                                                <td style="text-align: right;" colspan="3">Total</td>
                                                <td><?= number_format($footer->ttl, 0, ",", "."); ?></td>
                                            </tr>
                                            <tr style="border-top: solid 0px #000;">
                                                <td style="text-align: right;" colspan="3">Pembulatan</td>
                                                <td><?= number_format($footer->pmb, 0, ",", "."); ?></td>
                                            </tr>
                                            <tr style="border-top: solid 0px #000;">
                                                <td style="text-align: right;" colspan="3">Bayar</td>
                                                <td><?= number_format($footer->byr, 0, ",", "."); ?></td>
                                            </tr>
                                            <tr style="border-top: solid 0px #000;">
                                                <td style="text-align: right;" colspan="3">Kembali</td>
                                                <td><?= number_format($footer->kbl, 0, ",", "."); ?></td>
                                            </tr>						 
                                        </tbody> 
                                    </table>
                                </div>	
                                <div class="terbilang" style="font-size: 16px; font-weight: bold;">
                                    Terbilang :
                                    <br>
                                    <?= ucwords(terbilang($total)) . " Rupiah"; ?>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-lg-12 text-right">
                                        <button type="button" class="btn btn-outline-danger btn-sm m-btn--pill btn-batal">
                                            <i class="fa fa-times-circle"></i>
                                            Tutup
                                        </button> 
                                        <button type="button" class="btn btn-outline-primary btn-sm m-btn--pill btn-submit">
                                            <i class="fa fa-print"></i>
                                            Cetak
                                        </button> 
                                    </div>     
                                </div>                               
                            </div>				 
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
            window.open('<?=site_url('trn_tagihan_terbayar/cetak_tagihan/'.$id.'/'.$jns);?>');
        });
    });
</script>