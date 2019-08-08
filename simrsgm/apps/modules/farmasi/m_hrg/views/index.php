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
                                    <th style="width: 10px;text-align: center;">Detail</th>
                                    <th style="width: 80px;text-align: center;">Kode Barang</th>
                                    <th style="text-align: center;">Nama Barang</th>
                                    <th style="width: 100px;text-align: center;">Stok Min.</th>
                                    <th style="width: 100px;text-align: center;">Satuan Terkecil</th>
                                    <th style="width: 100px;text-align: center;">Kategori</th>
                                    <th style="width: 100px;text-align: center;">Jenis</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>ID</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Stok Min.</th>
                                    <th>Satuan Terkecil</th>
                                    <th>Kategori</th>
                                    <th>Jenis</th>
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
                            '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                            ' data-toggle="modal"' +
                            ' data-title="Set Harga : ' + row.nm + '"' +
                            ' data-post-id="' + data + '"' +
                            ' data-action-url="m_hrg/form_harga"' +
                            ' data-target="#form-modal"' +
                            ' data-width="98%"' +
                            ' href="javascript:void(0);">' +
                            '<i class="fa fa-cube"></i>' +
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
            {"data": "stk_min",
                render: $.fn.dataTable.render.text(),
                "class": "text-center"
            },
            {"data": "kd_sat",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_ktg",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_jns",
                render: $.fn.dataTable.render.text()
            }
        ];

        var column_def = [
            {
                "orderable": false,
                "targets": 0,
                "width": "10px"
            },
            {
                "targets": [1],
                "orderData": [0, 1]
            }
        ];

        set_datatable('dataTable', "<?= site_url('m_hrg/json_dgview'); ?>"
                , column_list
                , column_def
                , null
                , null
                , null
                , null
                , null
                , null
                , null
                , false);
    });
</script>