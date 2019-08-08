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
                                    <th style="width: 10px;text-align: center;">No. Reg</th>
                                    <th style="width: 80px;text-align: center;">No. RM</th>
                                    <th style="width: 110px;text-align: center;">Nama Pasien</th>
                                    <th style="width: 110px;text-align: center;">Tanggal Kunjung</th>
                                    <th style="width: 80px;text-align: center;">Poli</th>
                                    <th style="width: 100px;text-align: center;">Poli Center</th>
                                    <th style="width: 100px;text-align: center;">Poli Dept</th>
                                    <th style="width: 100px;text-align: center;">Bangsal</th>
                                    <th style="width: 80px;text-align: center;">Dokter</th>
                                    <th style="width: 80px;text-align: center;">Status</th>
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
                                    <th>Poli Center</th>
                                    <th>Poli Dept</th>
                                    <th>Bangsal</th>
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
        var column_list = [
            {"data": "id",
                render: function (data, type, row) {
                    if(row.s_aktif_keu==="1"){
                        return '<center><button class="btn btn-danger btn-sm"><i class="flaticon-lock"></i></button></center>';
                    }else{
                        var btn = '<center>' +
                                '<div class="btn-group">' +
                                    '<button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">' +
                                        'Tindakan' +
                                    '</button>' +
                                    '<div class="dropdown-menu" x-placement="bottom-start" >' +
                                        '<a class="dropdown-item" '+
                                        ' onclick="load_url(\'<?= $show_odontogram_awal; ?>/?id=' + row.id + '\', \'<?= $msg_main ?>\', \'<?= $msg_detail ?>\')"' +
                                        'href="javascript:void(0);">' +
                                            'Odontogram Awal' +
                                        '</a>' +
                                        '<a class="dropdown-item" '+
                                        ' onclick="load_url(\'<?= $show_form; ?>/?id=' + row.id + '\', \'<?= $msg_main ?>\', \'<?= $msg_detail ?>\')"' +
                                        'href="javascript:void(0);">' +
                                            'Tindakan Medis' +
                                        '</a>' +
                                    '</div>' +
                                '</div>' +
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
                render: $.fn.dataTable.render.text()
            },
            {"data": "tgl_trn",
                render: function (data, type, row) {
                    return type === 'export' ? data : tgl_id_short(data);
                }
            },
            {"data": "nm_poli",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_poli_center",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_poli_dept",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_bng",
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
                        var sts = "";
                        if(row.s_aktif_keu==="1"){
                            sts = " Sudah Lunas ";
                        }else{
                            sts = " Belum Dibayar ";
                        }
                        
                        return data + "<br><i><small> " + sts + " <small></i>";
                    }
                }
            }
        ];

        var column_def = [
            {
                "orderable": false,
                "targets": 0,
                "width": "10px"
            },
            {
                "orderable": false,
                "targets": 1,
                "visible": false
            },
            {
                "orderable": false,
                "targets": 7,
                "width": "10px"
            }
        ];

        set_datatable('dataTable'
                , "<?= site_url('trn_poli_sp/json_dgview'); ?>"
                , column_list
                , column_def
                , glob_where_datatable
                , [[4, "desc"]]
                , null
                , null
                , null
                , null
                , null
                , false
                );

        $(".btn-refersh").click(function () {
            get_data_table();
        });

        $('#tgl_trn_awal').on("changeDate", function (e) {
            get_data_table();
        });
        $('#tgl_trn_akhir').on("changeDate", function (e) {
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