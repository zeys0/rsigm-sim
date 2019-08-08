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
                                <a class="m-portlet__nav-link btn btn-outline-primary m-btn--icon m-btn--icon-only m-btn--pill btn-sm" href="#" data-toggle="modal"
                                   data-title="Tambah Data" data-post-id=""
                                   data-action-url="trn_deposit/form"
                                   data-target="#form-modal">
                                    <i class="la la-plus-square"></i>
                                </a>
                            </li>
                            <li class="m-portlet__nav-item">
                                <a href="javascript:void(0);" class="m-portlet__nav-link btn btn-outline-danger m-btn--icon m-btn--icon-only m-btn--pill btn-sm btn-delete-all">
                                    <i class="la la-trash"></i>
                                </a>
                            </li>
                            <li class="m-portlet__nav-item">
                                <a href="javascript:void(0);" class="m-portlet__nav-link btn btn-outline-dark m-btn--icon m-btn--icon-only m-btn--pill btn-sm btn-refersh">
                                    <i class="la la-refresh"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <!--begin: Datatable -->
                    <div class="table-responsive">
                        <table class="table table-sm table-striped- table-bordered table-hover table-checkable dataTable">
                            <thead>
                                <tr>
                                    <th style="min-width: 80px;width: 80px;text-align: center;">
                                        Deposit
                                    </th>
                                    <th style="width: 100px;text-align: center;">NIM</th>
                                    <th style="text-align: center;">Nama Mahasiswa</th>
                                    <th style="width: 130px;text-align: center;">Tgl Transaksi Terakhir</th>
                                    <th style="width: 100px;text-align: center;">Debit</th>
                                    <th style="width: 100px;text-align: center;">Kredit</th>
                                    <th style="width: 100px;text-align: center;">Saldo</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>ID</th>
                                    <th>NIM</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>Tgl Transaksi Terakhir</th>
                                    <th>ID</th>
                                    <th>ID</th>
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
        $(".btn-refersh").click(function () {
            table.ajax.reload();
        });

        var column_list = [
            {"data": "id",
                render: function (data, type, row) {
                    var btn = '<center>' +
                            '<a class="btn m-btn btn-outline-primary btn-sm"' +
                            ' data-toggle="modal"' +
                            ' data-title="Set Deposit ' + row.nm + '"' +
                            ' data-width="90%"' +
                            ' data-post-id="' + data + '"' +
                            ' data-action-url="trn_deposit/form"' +
                            ' data-target="#form-modal"' +
                            ' href="javascript:void(0);">' +
                            ' Set Deposit' +
                            '</a>' +
                            '</center>';
                    return btn;
                }
            },
            {"data": "kd",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm",
                render: $.fn.dataTable.render.text()
            },
            {"data": "tgl_trn",
                render: function (data, type, row) {
                    return type === 'export' ? data : tgl_id_short(data);
                },
                "className": "text-center"
            },
            {"data": "debet",
                render: function (data, type, row) {
                    return type === 'export' ? data : money_id(data);
                },
                "className": "text-right"
            },
            {"data": "kredit",
                render: function (data, type, row) {
                    return type === 'export' ? data : money_id(data);
                },
                "className": "text-right"
            },
            {"data": "saldo",
                render: function (data, type, row) {
                    return type === 'export' ? data : money_id(data);
                },
                "className": "text-right"
            }
        ];

        var column_def = [
            {
                "orderable": false,
                "targets": 0,
                "width": "10px"
            }
        ];

        set_datatable('dataTable', "<?= site_url('trn_deposit/json_dgview'); ?>"
                        , column_list, column_def, null, [[1, "asc"]], null, null, null, null, null, false);
    });
</script>