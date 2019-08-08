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
                    <!--begin: Datatable -->
                    <div class="table-responsive">
                        <table class="table table-sm table-striped- table-bordered table-hover table-checkable dataTable">
                            <thead>
                                <tr>
                                    <th style="width: 60px;text-align: center;" rowspan="2">
                                        Kode Tindakan
                                    </th>
                                    <th style="text-align: center;" rowspan="2">Nama Tindakan</th>
                                    <th style="width: 100px;text-align: center;" colspan="3">Tarif</th>
                                </tr>
                                <tr>
                                    <th style="width: 100px;text-align: center;">Poli Mahasiswa</th>
                                    <th style="width: 100px;text-align: center;">Poli Umum</th>
                                    <th style="width: 100px;text-align: center;">Poli Spesialis</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>Kode Tindakan</th>
                                    <th>Nama Tindakan</th>
                                    <th>Poli Mahasiswa</th>
                                    <th>Poli Umum</th>
                                    <th>Poli Spesialis</th>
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
        var column_list = [
            {"data": "kd",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm",
                render: $.fn.dataTable.render.text()
            },
            {"data": "poli_mhs",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }
            },
            {"data": "poli_umum",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }
            },
            {"data": "poli_sp",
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
                "targets": 1,
                "className": "text-left"
            },
            {
                "orderable": true,
                "targets": 2,
                "className": "text-right"
            },
            {
                "orderable": true,
                "targets": 3,
                "className": "text-right"
            },
            {
                "orderable": true,
                "targets": 4,
                "className": "text-right"
            }
        ];

        dataTable = $('.dataTable').DataTable({
            "bProcessing": true,
            "bServerSide": true,
            "lengthMenu": [[10,25,50,100,200,-1], [10,25,50,100,200,"All"]],
            "columnDefs": column_def,
            "columns": column_list,
            "order": [[1, "asc"], [0, "asc"]],
            "fnServerParams": function (aoData) {
                aoData.push({"name": $('meta[name=csrf]').attr("id")
                    , "value": $('meta[name=csrf]').attr("content")});
            },
            buttons: [
                {
                    extend: 'copy',
                    exportOptions: {orthogonal: 'export'},
                    className: 'btn btn-default btn-sm m-btn m-btn m-btn--icon m-btn--pill'
                },
                {
                    extend: 'excel',
                    exportOptions: {orthogonal: 'export'},
                    footer: true,
                    className: 'btn btn-success btn-sm m-btn m-btn m-btn--icon m-btn--pill bg-success'
                }
            ],
            "fnServerData": function (sSource, aoData, fnCallback) {
                $.ajax({
                    "dataType": 'json',
                    "type": "POST",
                    "url": sSource,
                    "data": aoData,
                    "beforeSend": function () {
                        $(".btn").addClass('disabled');
                    },
                    "success": function (resp) {
                        $(".btn").removeClass('disabled');
                        update_csrf(resp);
                        fnCallback(resp);
                    },
                    "error": function (event, textStatus, errorThrown) {
                        $(".btn").removeClass('disabled');
                        swal({
                            title: "Kesalahan!",
                            html: 'Pesan: Tidak dapat menerima token, halaman akan di reload',
                            type: "info"
                        }).then((result) => {
                            if (result.value) {
                                location.reload();
                            }
                        });
                    }
                });
            },
            "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                if (aData.debet !== aData.kredit)
                {
                    $('td', nRow).css('background-color', '#f4516c');
                    $('td', nRow).css('font-weight', 'bold');
                }
            },
            "sAjaxSource": "<?= site_url('rpt_harga/json_dgview'); ?>",
            "sDom": "<'row'<'col-sm-6' B><'col-sm-6 text-right' l> r> t <'row'<'col-sm-6' i><'col-sm-6 text-right'p>> ",
            "oLanguage": {
                "sLengthMenu": "_MENU_",
                "sZeroRecords": "Tidak ada data",
                "sProcessing": "<i class=\"m-loader m-loader--brand\"></i> <span style=\"padding-left: 15px;\">Silahkan Tunggu</span>",
                "sInfo": "_START_ - _END_ / _TOTAL_",
                "sInfoEmpty": "0 - 0 / 0",
                "infoFiltered": "(_MAX_)",
                "oPaginate": {
                    "sPrevious": "<i class='fa fa-angle-double-left'></i>",
                    "sNext": "<i class='fa fa-angle-double-right'></i>"
                }
            }
        });

        $('.dataTable').tooltip({
            selector: "[data-toggle=tooltip]",
            container: "body"
        });

        $('.dataTable tfoot th').each(function () {
            var title = $('.dataTable tfoot th').eq($(this).index()).text();
            if (title !== "Aksi" && title !== "ID") {
                $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
            } else {
                $(this).html('');
            }
        });

        dataTable.columns().every(function () {
            var that = this;
            $('input',this.footer()).on('keyup change', function (ev) {
                that.search(this.value).draw();
            });
        });
        $(".btn-refersh").click(function () {
            location.reload();
        });
    });
</script>