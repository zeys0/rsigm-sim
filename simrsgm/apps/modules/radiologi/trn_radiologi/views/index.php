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
                                echo form_label("Tanggal Rujukan", '', array('class' => 'col-sm-12 col-form-label',));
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
                                        Detail
                                    </th>
                                    <th style="width: 10px;text-align: center;">No. Rujukan</th>
                                    <th style="width: 70px;text-align: center;">No. RM</th>
                                    <th style="width: 150px;text-align: center;">Nama Pasien</th>
                                    <th style="width: 150px;text-align: center;">Dokter Pengirim</th>
                                    <th style="text-align: center;">Ket. Diagnosa</th>
                                    <th style="text-align: center;">Ket. Rujukan</th>
                                    <th style="text-align: center;">Ket. Hasil</th>
                                    <th style="width: 70px;text-align: center;">Tgl. Rujuk</th>
                                    <th style="width: 70px;text-align: center;">Tgl. Proses</th>
                                    <th style="width: 70px;text-align: center;">Status</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>ID</th>
                                    <th>No. Rujukan</th>
                                    <th>No. RM</th>
                                    <th>Nama Pasien</th>
                                    <th>Dokter Pengirim</th>
                                    <th>Ket. Diagnosa</th>
                                    <th>Ket. Rujukan</th>
                                    <th>Ket. Hasil</th>
                                    <th>Tgl. Rujuk</th>
                                    <th>Tgl. Proses</th>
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
        glob_where_datatable = "";
        var column_list = [
            {"data": "id",
                render: function (data, type, row) {
                    if(row.jns_psn_id==="1"){
                        var btn = '<center>' +
                                '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                                ' onclick="load_url(\'<?= $add; ?>/?id=' + row.id + '\', \'Pasien Radiologi : '+row.nm_psn+'\', \'No. RM : '+row.kd_psn+'\')"' +
                                'href="javascript:void(0);">' +
                                '<i class="fa fa-file-alt"></i>' +
                                '</a>' +
                                '</center>';
                        return btn;
                    }else{
                        var btn = '<center>' +
                                '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                                ' onclick="load_url(\'<?= $add_rujukan; ?>/?id=' + row.id + '\', \'Pasien Radiologi : '+row.nm_psn+'\', \'Kode Pasien : '+row.kd_psn+'\')"' +
                                'href="javascript:void(0);">' +
                                '<i class="fa fa-file-alt"></i>' +
                                '</a>' +
                                '</center>';
                        return btn;
                    }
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
                render: function (data, type, row) {
                    return type === 'export' ? data : data + "<br><small>"+row.jns_psn+"</small>";
                }
            },
            {"data": "nm_dpjp",
                render: $.fn.dataTable.render.text()
            },
            {"data": "diag_ket",
                render: $.fn.dataTable.render.text()
            },
            {"data": "rujukan_ket",
                render: $.fn.dataTable.render.text()
            },
            {"data": "hasil_ket",
                render: $.fn.dataTable.render.text()
            },
            {"data": "tgl_add",
                render: function (data, type, row) {
                    return type === 'export' ? data : tgl_id_short(data);
                }
            },
            {"data": "tgl_update",
                render: function (data, type, row) {
                    return type === 'export' ? data : tgl_id_short(data);
                }
            },
            {"data": "stat",
                render: $.fn.dataTable.render.text()
            }
        ];

        var column_def = [
            {
                "orderable": false,
                "targets": 0,
                "width": "10px"
            }
        ];
        var order = [[1, "desc"]];
        set_datatable('dataTable'
                , "<?= site_url('trn_radiologi/json_dgview'); ?>"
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