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
                                <a href="javascript:void(0);" class="m-portlet__nav-link btn btn-sm btn-primary m-btn m-btn--pill btn-sm btn-trn-manual">
                                    <i class="flaticon-add-circular-button"></i> Transaksi Manual
                                </a>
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
                        <table class="table table-sm table-striped- table-bordered table-hover table-checkable dataTable">
                            <thead>
                                <tr>
                                    <th style="min-width: 10px;width: 10px;text-align: center;">
                                        Detail
                                    </th>
                                    <th style="min-width: 70px;width: 100px;text-align: center;">No. Reg</th>
                                    <th style="min-width: 70px;width: 100px;text-align: center;">No. RM</th>
                                    <th style="text-align: center;">Nama Pasien</th>
                                    <th style="min-width: 150px;width: 150px;text-align: center;">Tanggal Kunjung</th>
                                    <th style="min-width: 120px;width: 100px;text-align: center;">Poli</th>
                                    <th style="text-align: center;">Dokter</th>
                                    <th style="min-width: 80px;text-align: center;">Status</th>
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
        $(".btn-trn-manual").click(function(){
            load_url('<?= $add_manual; ?>', 'Transaksi Kasir Manual', 'Membuat tagihan pasien secara manual')
        });
        var column_list = [
            {"data": "id",
                render: function (data, type, row) {
                    var btn = '<center>' +
                            '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                            ' onclick="load_url(\'<?= $add; ?>/?id=' + row.id + '&jns=' + row.jns + '&kd=' + row.kd_tran + '\', \'<?= $msg_main ?>\', \'<?= $msg_detail ?>\')"' +
                            'href="javascript:void(0);">' +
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
                , "<?= site_url('trn_tagihan/json_dgview'); ?>"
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