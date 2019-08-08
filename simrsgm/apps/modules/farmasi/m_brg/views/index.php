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
                                <a class="m-portlet__nav-link btn btn-outline-success m-btn--icon m-btn--icon-only m-btn--pill btn-sm" href="#" data-toggle="modal"
                                   data-title="Import Data" data-post-id=""
                                   data-action-url="m_brg/form_upload_excel"
                                   data-target="#form-modal">
                                    <i class="la la-arrow-up"></i>
                                </a>
                            </li>
                            <li class="m-portlet__nav-item">
                                <a class="m-portlet__nav-link btn btn-outline-primary m-btn--icon m-btn--icon-only m-btn--pill btn-sm" href="#" data-toggle="modal"
                                   data-title="Tambah Data" data-post-id=""
                                   data-action-url="m_brg/form"
                                   data-width="70%"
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
                                    <th style="width: 80px;text-align: center;">ID</th>
                                    <th style="width: 10px;text-align: center;">Detail</th>
                                    <th style="width: 80px;text-align: center;">Kode Barang</th>
                                    <th style="text-align: center;">Nama Barang</th>
                                    <th style="width: 100px;text-align: center;">Stok Min.</th>
                                    <th style="width: 100px;text-align: center;">Satuan Terkecil</th>
                                    <th style="width: 100px;text-align: center;">Kategori</th>
                                    <th style="width: 100px;text-align: center;">Jenis</th>
                                    <th style="width: 100px;text-align: center;">Satuan Konversi</th>
                                    <th style="min-width: 80px;width: 80px;text-align: center;">
                                        <i class="fa fa-th"></i>
                                    </th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>ID</th>
                                    <th>ID</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Stok Min.</th>
                                    <th>Satuan Terkecil</th>
                                    <th>Kategori</th>
                                    <th>Jenis</th>
                                    <th>Satuan Konversi</th>
                                    <th>Aksi</th>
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
        
        $(".btn-delete-all").click(function () {
            var id = [];
            $('input[name=checkable]:checked').each(function() {
                id.push($(this).val());
            });
            if(id.length===0){
                swal({
                    title: "Peringatan",
                    html: "Silahkan pilih data yang akan dihapus!",
                    type: "error"
                });
            }else{
                swal({
                    title: "Konfirmasi Multiple Hapus",
                    text: "Data yang dihapus, tidak dapat dikembalikan!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#c9302c",
                    confirmButtonText: "Ya, Lanjutkan",
                    cancelButtonText: "Tidak, Batalkan"
                }).then((result) => {
                    if (result.value) {
                        $.ajax({
                            type: "POST",
                            url: "<?php echo $submit; ?>",
                            data: {"id": id
                                , "stat": "deleteall"
                                , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
                            },
                            success: function (resp) {
                                var obj = jQuery.parseJSON(resp);
                                update_csrf(obj);
                                if (obj.state === "1") {
                                    swal({
                                        title: obj.title,
                                        html: obj.msg,
                                        type: "success"
                                    }).then((result) => {
                                        if (result.value) {
                                            table.ajax.reload();
                                        }
                                    });
                                } else {
                                    swal({
                                        title: obj.title,
                                        html: obj.msg,
                                        type: "error"
                                    });
                                }
                            },
                            error: function (event, textStatus, errorThrown) {
                                swal({
                                    title: "Kesalahan!",
                                    html: 'Pesan: ' + textStatus + ' , HTTP: ' + errorThrown,
                                    type: "error"
                                }).then((result) => {
                                    if (result.value) {
                                        location.reload();
                                    }
                                });
                            }
                        });
                    }
                });
            }
        });

        var column_list = [
            {"data": "id",
                render: function (data, type, row) {
                    return ' \n <label class="m-checkbox m-checkbox--single m-checkbox--solid m-checkbox--brand">' +
                            ' \n <input type="checkbox" value="'+data+'" name="checkable" class="m-checkable">' +
                            ' \n <span></span>' +
                            ' \n </label>';
                }
            },
            {"data": "id",
                render: function (data, type, row) {
                    var btn = '<center>' +
                            '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                            ' data-toggle="modal"' +
                            ' data-title="Set Kelompok Satuan ' + row.nm + '"' +
                            ' data-post-id="' + data + '"' +
                            ' data-action-url="m_brg/form_satuan"' +
                            ' data-target="#form-modal"' +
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
            },
            {"data": "konversi",
                render: function (data, type, row) {
                    return data.replace(',', ', <br>');
                }
            },
            {"data": "id",
                render: function (data, type, row) {
                    var btn = '<center>' +
                            '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                            ' data-toggle="modal"' +
                            ' data-title="Edit Data"' +
                            ' data-post-id="' + data + '"' +
                            ' data-action-url="m_brg/form"' +
                            ' data-target="#form-modal"' +
                            ' href="javascript:void(0);">' +
                            '<i class="fa fa-pencil-alt"></i>' +
                            '</a>' +
                            '<a class="m-portlet__nav-link  btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                            ' onclick="deleted(\'' + data + '\');"' +
                            ' href="javascript:void(0);">' +
                            '<i class="fa fa-trash"></i>' +
                            '</a>' +
                            '</center>';
                    return btn;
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
                "targets": [1],
                "orderData": [0, 1]
            },
            {
                "orderable": false,
                "targets": 7
            }
        ];
        
        set_datatable('dataTable', "<?= site_url('m_brg/json_dgview'); ?>", column_list, column_def);
    });

    function deleted(id) {
        swal({
            title: "Konfirmasi Hapus",
            text: "Data yang dihapus, tidak dapat dikembalikan!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#c9302c",
            confirmButtonText: "Ya, Lanjutkan",
            cancelButtonText: "Tidak, Batalkan"
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    type: "POST",
                    url: "<?php echo $submit; ?>",
                    data: {"id": id
                            , "stat": "delete"
                            , "<?= $this->security->get_csrf_token_name(); ?>" : $('meta[name=csrf]').attr("content")
                            },
                    success: function (resp) {
                        var obj = jQuery.parseJSON(resp);
                        update_csrf(obj);
                        if (obj.state === "1") {
                            table.ajax.reload();
                            swal({
                                title: obj.title,
                                html: obj.msg,
                                type: "success"
                            }).then((result) => {
                                if (result.value) {
                                    
                                }
                            }); 
                        } else {
                            swal({
                                title: obj.title,
                                html: obj.msg,
                                type: "error"
                            }).then((result) => {
                                if (result.value) {
                                    
                                }
                            });  
                        }
                    },
                    error: function (event, textStatus, errorThrown) {
                        swal({
                            title: "Kesalahan!",
                            html: 'Pesan: ' + textStatus + ' , HTTP: ' + errorThrown,
                            type: "error"
                        }).then((result) => {
                            if (result.value) {
                                //location.reload();
                            }
                        }); 
                    }
                });
            }
        });
    }
</script>