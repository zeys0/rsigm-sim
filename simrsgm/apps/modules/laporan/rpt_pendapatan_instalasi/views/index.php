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
                                <a href="javascript:void(0);" class="m-portlet__nav-link btn btn-sm btn-secondary m-btn m-btn--pill btn-sm btn-refersh">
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
                                echo form_label("Periode", '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo '<div class="input-group input-group-sm">';
                                echo form_input($form['periode_awal']);
                                echo '<div class="input-group-append">';
                                echo '<span class="input-group-text" id="basic-addon2">';
                                echo 'S/D';
                                echo '</span>';
                                echo '</div>';
                                echo form_input($form['periode_akhir']);
                                echo '</div>';
                                echo form_error('periode_awal', '<div class="note">', '</div>');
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
                                    <th style="width: 130px;text-align: center;">
                                        Tanggal
                                    </th>
                                    <th style="width: 100px;text-align: center;">Kd Reff.</th>
                                    <th style="width: 90px;text-align: center;">Nama Poli</th>
                                    <th style="width: 90px;text-align: center;">No. RM</th>
                                    <th style="width: 250px;text-align: center;">Nama Pasien</th>
                                    <th style="width: 70px;text-align: center;">Tarif</th>
                                    <th style="width: 70px;text-align: center;">Jasa Medis Sblm Diskon</th>
                                    <th style="width: 70px;text-align: center;">Disc. Jasmed</th>
                                    <th style="width: 70px;text-align: center;">Disc. RS</th>
                                    <th style="width: 70px;text-align: center;">Sub Total</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kd Reff.</th>
                                    <th>Nama Poli</th>
                                    <th>No. RM</th>
                                    <th>Nama Pasien</th>
                                    <th>Tarif</th>
                                    <th>Jasa Medis Sblm Diskon</th>
                                    <th>Disc. Jasmed</th>
                                    <th>Disc. RS</th>
                                    <th>Sub Total</th>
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
        glob_where_datatable = "";
        var column_list = [
            {"data": "tgl_trn",
                render: function (data, type, row) {
                    return type === 'export' ? data : tgl_id_short(data);
                }
            },
            {"data": "ref_kd",
                render: $.fn.dataTable.render.text()
            },
            {"data": "poli_nm",
                render: $.fn.dataTable.render.text()
            },
            {"data": "kd",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm",
                render: $.fn.dataTable.render.text()
            },
            {"data": "hrg_jual",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }
            },
            {"data": "jasmed",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }
            },
            {"data": "dis_jasmed",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }
            },
            {"data": "dis_rs",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }
            },
            {"data": "ttl",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }
            }
        ];

        var column_def = [
            {
                "orderable": true,
                "targets": 0
            },
            {
                "orderable": true,
                "targets": 3,
                "className": "text-center"
            },
            {
                "orderable": true,
                "targets": 5,
                "className": "text-right"
            },
            {
                "orderable": true,
                "targets": 6,
                "className": "text-right"
            },
            {
                "orderable": true,
                "targets": 7,
                "className": "text-right"
            },
            {
                "orderable": true,
                "targets": 8,
                "className": "text-right"
            },
            {
                "orderable": true,
                "targets": 9,
                "className": "text-right"
            }
        ];
        var order = [[0, "asc"]];
        set_datatable('dataTable'
                , "<?= site_url('rpt_pendapatan_instalasi/json_dgview'); ?>"
                , column_list
                , column_def
                , null
                , order
                , null
                , null
                , null
                , null
                , null
                , false
                );
        
        $('#periode_awal').on("changeDate", function (e) {
            get_data_table();
        });
        $('#periode_akhir').on("changeDate", function (e) {
            get_data_table();
        });
        $(".btn-refersh").click(function () {
            get_data_table();
        });
        get_data_table();
        function get_data_table() {
            glob_where_datatable = [
                {"name": "periode_awal", "value": $("#periode_awal").val()}
                , {"name": "periode_akhir", "value": $("#periode_akhir").val()}
            ];
            table.ajax.reload();
        }
    });
</script>