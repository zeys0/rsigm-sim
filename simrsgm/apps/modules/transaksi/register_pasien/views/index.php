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
                                <button class="m-portlet__nav-link btn btn-sm btn-success m-btn m-btn--pill btn-sm btn-pasien-baru">
                                    <i class="flaticon-user-ok"></i> Pasien Baru
                                </button>
                            </li>
                            <li class="m-portlet__nav-item">
                                <button class="m-portlet__nav-link btn btn-sm btn-primary m-btn m-btn--pill btn-sm btn-pasien-lama">
                                    <i class="flaticon-user"></i> Pasien Lama
                                </button>
                            </li>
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
                        <table class="table table-sm table-striped- table-bordered 
                               table-hover table-checkable dataTable">
                            <thead>
                                <tr>
                                    <th style="width: 80px;text-align: center;">
                                        Detail
                                    </th>
                                    <th style="width: 100px;text-align: center;">No. Reg</th>
                                    <th style="width: 120px;text-align: center;">No. RM</th>
                                    <th style="width: 250px;">Nama Pasien</th>
                                    <th style="width: 180px;text-align: center;">Tanggal Kunjung</th>
                                    <th style="width: 100px;text-align: center;">Poli</th>
                                    <th style="width: 150px;text-align: center;">Dokter</th>
                                    <th style="width: 100px;text-align: center;">Status</th>
                                    <th style="width: 100px;text-align: center;">B/L</th>
                                    <th style="width: 80px;text-align: center;">
                                        <i class="fa fa-th"></i>
                                    </th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>ID</th>
                                    <th>No. Reg</th>
                                    <th>No. RM</th>
                                    <th>Nama Pasien</th>
                                    <th>Tanggal Kunjung</th>
                                    <th>Poli</th>
                                    <th>Dokter</th>
                                    <th>Status</th>
                                    <th>B/L</th>
                                    <th>ID</th>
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
        $(".btn-pasien-baru").click(function () {
            load_url('<?= $rm_baru; ?>', 'Registrasi Pasien Baru', 'Registrasi pasien yang belum terdaftar');
        });
        $(".btn-pasien-lama").click(function () {
            load_url('<?= $rm_lama; ?>', 'Registrasi Pasien Lama', 'Registrasi pasien yang sudah terdaftar');
        });

        var column_list = [
            {"data": "id",
                render: function (data, type, row) {
                    var btn = '<center>' +
                            '<button class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                            ' data-toggle="modal"' +
                            ' data-title="PASIEN '+row.nm_psn+'"' +
                            ' data-post-id="' + data + '"' +
                            ' data-action-url="register_pasien/rpt_pasien"' +
                            ' data-target="#form-modal"' +
                            ' href="javascript:void(0);">' +
                            '<i class="fa fa-print"></i>' +
                            '</button>' +
                            '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                            ' data-toggle="modal"' +
                            ' data-title="Detail Pasien"' +
                            ' data-post-id="' + data + '"' +
                            ' data-width="80%"' +
                            ' data-action-url="register_pasien/rm_detail"' +
                            ' data-target="#form-modal"' +
                            ' href="javascript:void(0);">' +
                            '<i class="fa fa-file-alt"></i>' +
                            '</a>' +
                            '</center>';
                    return btn;
                }
            },
            {"data": "kd_tran",
                render: function (data, type, row) {
                    return "#" + data;
                }
            },
            {"data": "kd_psn",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_psn",
                render: $.fn.dataTable.render.text()
            },
            {"data": "tgl_trn",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_poli",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_peg",
                render: $.fn.dataTable.render.text()
            },
            {"data": "ket_stat",
                render: function (data, type, row) {
                    if (row.ket_batal) {
                        return data + "<br><i><small>" + row.ket_batal + "<small></i>";
                    } else {
                        return data;
                    }
                }
            },
            {"data": "bl",
                render: $.fn.dataTable.render.text()
            },
            {"data": "id",
                render: function (data, type, row) {
                    if (row.ket_stat === "Menunggu") {
                        var btn = '<center>' +
                                '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                                ' onclick="load_url(\'<?= site_url('register_pasien/rm_edit'); ?>?id=' + data + '\', \'Registrasi Pasien Lama\', \'Registrasi pasien yang sudah terdaftar\');"' +
                                ' href="javascript:void(0);">' +
                                '<i class="fa fa-pencil-alt"></i>' +
                                '</a>' +
                                '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                                ' data-toggle="modal"' +
                                ' data-title="Batalkan Kunjungan"' +
                                ' data-post-id="' + data + '"' +
                                ' data-action-url="register_pasien/rm_batal"' +
                                ' data-target="#form-modal"' +
                                ' href="javascript:void(0);">' +
                                '<i class="fa fa-trash"></i>' +
                                '</a>' +
                                '</center>';
                        return btn;
                    } else {
                        return "";
                    }
                }
            }
        ];

        var column_def = [
            {
                "orderable": false,
                "targets": 0
            },
            {
                "orderable": false,
                "targets": 9,
                "width": "10px"
            }
        ];
        var order = [[1, "desc"]];
        set_datatable('dataTable'
                , "<?= site_url('register_pasien/json_dgview'); ?>"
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
        
        $('#tgl_trn_awal').on("changeDate", function (e) {
            get_data_table();
        });
        $('#tgl_trn_akhir').on("changeDate", function (e) {
            get_data_table();
        });
        $(".btn-refersh").click(function () {
            get_data_table();
        });
        get_data_table();
        function get_data_table() {
            glob_where_datatable = [
                {"name": "tgl_trn_awal", "value": $("#tgl_trn_awal").val()}
                , {"name": "tgl_trn_akhir", "value": $("#tgl_trn_akhir").val()}
            ];
            table.ajax.reload();
        }
    });
</script>