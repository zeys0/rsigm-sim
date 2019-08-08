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
                                <a href="javascript:void(0);" class="m-portlet__nav-link btn btn-sm btn-primary m-btn m-btn--pill btn-sm btn-tambah">
                                    <i class="flaticon-add-circular-button"></i> Tambah Resep
                                </a>
                            </li>
                            <li class="m-portlet__nav-item">
                                <a href="javascript:void(0);" class="m-portlet__nav-link btn btn-sm btn-outline-secondary m-btn m-btn--pill btn-sm btn-refersh">
                                    <i class="flaticon-refresh"></i> Refresh
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group row">
                                <?php
                                echo form_label("Tanggal Pendaftaran", '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo '<div class="input-group input-group-sm">';
                                echo form_input($form['tgl_trn_awal']);
                                echo '<div class="input-group-append">';
                                echo '<span class="input-group-text" id="basic-addon2">';
                                echo 'S/D';
                                echo '</span>';
                                echo '</div>';
                                echo form_input($form['tgl_trn_akhir']);
                                echo '</div>';
                                echo form_error('tgl_trn_awal', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div>
                    </div>
                    <!--begin: Datatable -->
                    <div class="table-responsive">
                        <table class="table table-sm table-striped- table-bordered table-hover table-checkable dataTable">
                            <thead>
                                <tr>
                                    <th style="width: 10px;text-align: center;">
                                        Tindakan
                                    </th>
                                    <th style="width: 110px;text-align: center;">Tanggal</th>
                                    <th style="width: 10px;text-align: center;">No. Trn</th>
                                    <th style="width: 80px;text-align: center;">No. RM</th>
                                    <th style="width: 110px;text-align: center;">Nama Pasien</th>
                                    <th style="width: 80px;text-align: center;">Dokter</th>
                                    <th style="width: 80px;text-align: center;">Status</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>ID</th>
                                    <th>Tanggal</th>
                                    <th>No. Trn</th>
                                    <th>No. RM</th>
                                    <th>Nama Pasien</th>
                                    <th>Dokter</th>
                                    <th>Status</th>
                                </tr>
                            </tfoot>
                            <tbody></tbody>
                        </table> 
                    </div>
                    <!--end: Datatable -->
                </div>
            </div>
        </div>
        <!--/.col-->
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        $(".btn-tambah").click(function(){
            load_url('<?= $add; ?>', 'Resep DGM', 'Transaksi Input Resep DGM');
        });
    });
</script>