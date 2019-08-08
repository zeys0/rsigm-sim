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
<div class="row">
    <div class="col-lg-3">
        <div class="form-group row">
            <?=form_label("Tanggal", '', array('class' => 'col-sm-12 col-form-label',));?>
            <div class="col-sm-12">
                <div class="input-group">
                    <?=form_input($form['periode_awal']);?>
                    <div class="input-group-append">
                        <button class="btn btn-sm btn-info btn-reset" type="button">Reset</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12">
        <!--begin: Datatable -->
        <div class="table-responsive">
            <table class="table table-sm table-striped- table-bordered table-hover table-checkable table-histroy-deposit">
                <thead>
                    <tr>
                        <th style="width: 100px;text-align: center;">Tanggal</th>
                        <th style="width: 100px;text-align: center;">No. Reff</th>
                        <th style="text-align: center;">Keterangan</th>
                        <th style="width: 100px;text-align: center;">Debit</th>
                        <th style="width: 100px;text-align: center;">Kredit</th>
                        <th style="width: 100px;text-align: center;">Saldo</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>ID</th>
                        <th>No. Reff</th>
                        <th>Keterangan</th>
                        <th>Debit</th>
                        <th>Kredit</th>
                        <th>Saldo</th>
                    </tr>
                </tfoot>
                <tbody></tbody>
            </table> 
        </div>
        <!--end: Datatable -->
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm" data-dismiss="modal" aria-label="Close">
        Tutup
    </button>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        $('#periode_awal').on("changeDate", function (e) {
            tb_his_deposit.ajax.reload();
        });
        $(".btn-reset").click(function(){
            $('#periode_awal').val('');
            tb_his_deposit.ajax.reload();
        });
        var column_list = [
            {"data": "tgl_trn",
                render: function (data, type, row) {
                    return type === 'export' ? data : tgl_id_short(data);
                }
            },
            {"data": "ref_kd",
                render: $.fn.dataTable.render.text()
            },
            {"data": "ket",
                render: $.fn.dataTable.render.text()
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
                "orderable": true,
                "targets": 0,
            }
        ];

        tb_his_deposit = $('.table-histroy-deposit').DataTable({
            "bProcessing": true,
            "bServerSide": true,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
            "columnDefs": column_def,
            "columns": column_list,
            "ordering": false,
            "fnServerParams": function (aoData) {
                aoData.push({"name": $('meta[name=csrf]').attr("id")
                    , "value": $('meta[name=csrf]').attr("content")});
                aoData.push({"name": "peg_id"
                    , "value": "<?= $peg_id; ?>"});
                aoData.push({"name": "periode_awal"
                    , "value": $("#periode_awal").val()});
            },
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

            },
            "sAjaxSource": "<?= site_url('rpt_deposit_akt/json_dgview_detail'); ?>",
            buttons: [
                {
                    extend: 'copy',
                    exportOptions: {orthogonal: 'export'},
                    className: 'btn btn-default btn-sm m-btn m-btn m-btn--icon m-btn--pill'
                },
                {
                    text: '<i class="la la-refresh"></i>',
                    action: function (e, dt, node, config) {
                        tb_his_deposit.ajax.reload();
                    },
                    className: 'btn btn-sm m-btn m-btn m-btn--icon m-btn--pill'
                },
                {
                    extend: 'excel',
                    exportOptions: {orthogonal: 'export'},
                    className: 'btn btn-success btn-sm m-btn m-btn m-btn--icon m-btn--pill bg-success'
                }
            ],
            "sDom": "<'row'<'col-sm-6' B><'col-sm-6 text-right' l> r> t <'row'<'col-sm-6' i><'col-sm-6 text-right' p>> ",
            "oLanguage": {
                "sLengthMenu": "_MENU_",
                "sZeroRecords": "Tidak Ada Data",
                "sProcessing": "<i class=\"m-loader m-loader--brand\"></i> <span style=\"padding-left: 15px;\">Silahkan Tunggu</span>",
                "sInfo": "_START_ - _END_ / _TOTAL_",
                "sInfoEmpty": "0 - 0 / 0",
                "infoFiltered": "(_MAX_)",
                "oPaginate": {
                    "sPrevious": "<i class='fa fa-angle-double-left''></i>",
                    "sNext": "<i class='fa fa-angle-double-right'></i>"
                }
            }
        });

        $('.table-histroy-deposit').tooltip({
            selector: "[data-toggle=tooltip]",
            container: "body"
        });

        $('.table-histroy-deposit tfoot th').each(function () {
            var title = $('.table-histroy-deposit tfoot th').eq($(this).index()).text();
            if (title !== "Aksi" && title !== "ID") {
                $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="" />');
            } else {
                $(this).html('');
            }
        });

        tb_his_deposit.columns().every(function () {
            var that = this;
            $('input', this.footer()).on('keyup change', function (ev) {
                that.search(this.value).draw();
            });
        });
    });
</script>