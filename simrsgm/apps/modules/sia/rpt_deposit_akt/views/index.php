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
$attributes = array(
    'role' => 'form'
    , 'id' => 'form_add'
    , 'name' => 'form_add'
    , 'target' => '_blank');
echo form_open($submit, $attributes);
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
                </div>
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group row">
                                <?php
                                echo form_label($form['angkatan_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo form_dropdown($form['angkatan_id']['name']
                                        , $form['angkatan_id']['data']
                                        , $form['angkatan_id']['value']
                                        , $form['angkatan_id']['attr']);
                                echo form_error('angkatan_id', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <!--begin: Datatable -->
                            <table class="table table-sm table-striped- table-bordered table-hover table-checkable dataTable">
                                <thead>
                                    <tr>
                                        <th style="min-width: 80px;width: 80px;text-align: center;">
                                            Riwayat Deposit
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
                                        <th>Debit</th>
                                        <th>Kredit</th>
                                        <th>Saldo</th>
                                    </tr>
                                </tfoot>
                                <tbody></tbody>
                            </table> 
                            <!--end: Datatable -->
                        </div>
                    </div>
                </div>               
            </div>
        </div>
        <!--/.col-->
    </div>
</div>
<?php echo form_close(); ?>
<script type="text/javascript">
    $(document).ready(function () {
        $("#angkatan_id").change(function () {
            dataTable.ajax.reload();
        });
        
        var column_list = [
            {"data": "id",
                render: function (data, type, row) {
                    var btn = '<center>' +
                            '<a class="btn m-btn btn-outline-brand btn-sm"' +
                            ' data-toggle="modal"' +
                            ' data-title="Riwayat Deposit ' + row.nm + '"' +
                            ' data-width="90%"' +
                            ' data-post-id="' + data + '"' +
                            ' data-action-url="rpt_deposit_akt/form"' +
                            ' data-target="#form-modal"' +
                            ' href="javascript:void(0);">' +
                            ' Riwayat Deposit' +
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

        dataTable = $('.dataTable').DataTable({
            "bProcessing": true,
            "bServerSide": true,
            "lengthMenu": [[10, 25, 50, 100, 200, -1], [10, 25, 50, 100, 200, "All"]],
            "columnDefs": column_def,
            "columns": column_list,
            "order": [[1, "asc"], [4, "asc"]],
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
                aoData.push({"name": "angkatan_id", "value": $('#angkatan_id').val()});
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
//                if (aData.debet !== aData.kredit)
//                {
//                    $('td', nRow).css('background-color', '#f4516c');
//                    $('td', nRow).css('font-weight', 'bold');
//                }
            },
            "sAjaxSource": "<?= site_url('rpt_deposit_akt/json_dgview'); ?>",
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
            $('input', this.footer()).on('keyup change', function (ev) {
                that.search(this.value).draw();
            });
        });
    });
</script>