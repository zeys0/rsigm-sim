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
    , 'class' => 'form-horizontal'
    , 'name' => 'form_add');
echo form_open($submit, $attributes);
?> 
<div class="form-group row">
    <?php
    echo form_input($form['id']);
    echo form_input($form['peg_id']);
    echo form_label($form['kd']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo form_input($form['kd']);
    echo form_error('kd', '<div class="note">', '</div>');
    echo '</div>';
    ?>
</div>   
<div class="form-group row">
    <?php
    echo form_label($form['ket']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo form_textarea($form['ket']);
    echo form_error('ket', '<div class="note">', '</div>');
    echo '</div>';
    ?>
</div> 
<div class="form-group row">
    <?php
    echo form_label('Pilih Item Pembayaran', '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo form_dropdown($form['item_kd']['name'], $form['item_kd']['data']
            , $form['item_kd']['value'], $form['item_kd']['attr']);
    echo form_error('item_kd', '<div class="note">', '</div>');
    echo '</div>';
    ?>
</div>
<div class="form-group row">
    <?php
    echo form_label($form['sub_ttl']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo form_input($form['sub_ttl']);
    echo form_error('sub_ttl', '<div class="note">', '</div>');
    echo '</div>';
    ?>
</div>  
<div class="row">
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
                        <th style="width: 100px;text-align: center;">
                            <i class="fa fa-th-large"></i>
                        </th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>Tanggal</th>
                        <th>No. Reff</th>
                        <th>Keterangan</th>
                        <th>Debit</th>
                        <th>Kredit</th>
                        <th>Saldo</th>
                        <th>ID</th>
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
        Batal
    </button>
    <button type="submit" class="btn btn-outline-primary m-btn--pill btn-sm">
        Simpan
    </button>
</div>
<?php echo form_close(); ?>

<script type="text/javascript">
    $(document).ready(function () {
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
            },
            {"data": "id",
                render: function (data, type, row) {
                    if(Number(row.debet)>0 && row.stat_peg==="0"){
                        var btn = '<center>' +
                                '<button type="button" class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                                ' onclick="edit_data(' + data + ')">' +
                                '<i class="fa fa-pencil-alt"></i>' +
                                '</button>' +
                                '<button type="button" class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                                ' onclick="hapus_data(\'' + data + '\',\'' + row.ref_kd + '\')">' +
                                '<i class="fa fa-trash"></i>' +
                                '</button>' +
                                '</center>';
                        return btn;
                    }else{
                        return '';
                    }
                },
                "className": "text-center"
            }
        ];
        var column_def = [
            {
                "orderable": true,
                "targets": 0,
            },
        ];

        tb_his_deposit = $('.table-histroy-deposit').DataTable({
            "bProcessing": true,
            "bServerSide": true,
            "lengthMenu": [[50, 100, -1], [50, 100, "All"]],
            "columnDefs": column_def,
            "columns": column_list,
            "ordering": false,
            "fnServerParams": function (aoData) {
                aoData.push({"name": $('meta[name=csrf]').attr("id")
                    , "value": $('meta[name=csrf]').attr("content")});
                aoData.push({"name": "peg_id"
                    , "value": $('#peg_id').val()});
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
            "sAjaxSource": "<?= site_url('trn_deposit/json_dgview_detail'); ?>",
            buttons: [
                {
                    extend: 'copy',
                    exportOptions: {orthogonal: 'export'},
                    className: 'btn btn-default btn-sm m-btn m-btn m-btn--icon m-btn--pill'
                },
                {
                    text: '<i class="la la-refresh"></i>',
                    action: function ( e, dt, node, config ) {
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
        
        $("#form_add").on("submit", function (event) {
            $("#sub_ttl").val(numeral($("#sub_ttl").val()).value());
            event.preventDefault();
            var item_nm = $("#item_kd :selected").text();
            var input = $(this).serialize();
            var submit = "<?php echo $submit; ?>";
            $.ajax({
                type: "POST",
                url: submit,
                data: input + "&item_nm=" + item_nm,
                success: function (resp) {
                    var obj = jQuery.parseJSON(resp);
                    update_csrf(obj);
                    if (obj.state === "1") {
                        table.ajax.reload();
                        tb_his_deposit.ajax.reload();
                        $("#id").val("");
                        $("#kd").val("");
                        $("#ket").val("");
                        $("#sub_ttl").val("");              
                        swal({
                            title: "Data Berhasil Di Simpan",
                            text: "Silahkan Cetak Bukti Pembayaran",
                            type: "info",
                            confirmButtonColor: "#c9302c",
                            confirmButtonText: "Cetak Bukti Pembayaran"
                        }).then((result) => {
                            if (result.value) {
                                window.open("<?= site_url('trn_deposit/cetak_bukti_bayar/'); ?>" + obj.id);
                                $('#form-modal').modal("hide");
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
        });
    });
    
    function edit_data(id){
        $.ajax({
                type: "POST",
                url: "<?=site_url('trn_deposit/edit_data');?>",
                data: {
                    "id": id,
                    "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
                },
                success: function (resp) {
                    var obj = jQuery.parseJSON(resp);
                    $.each(obj, function (key, value) {
                        $("#id").val(value.id);
                        $("#kd").val(value.ref_kd);
                        $("#ket").val(value.ket);
                        $("#sub_ttl").val(value.debet);
                    });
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

    function hapus_data(id, kd) {
        swal({
            title: "Konfirmasi Hapus",
            text: "Data yang dihapus, tidak dapat dikembalikan!",
            type: "warning",
            input: "textarea",
            inputPlaceholder: "Masukkan Alasan Hapus",
            inputValidator: (value) => {
                return !value && 'Alasan Wajib Diisi!';
            },
            showCancelButton: true,
            confirmButtonColor: "#c9302c",
            confirmButtonText: "Ya, Lanjutkan",
            cancelButtonText: "Tidak, Batalkan"
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    type: "POST",
                    url: "<?= site_url('trn_deposit/hapus_data'); ?>",
                    data: {
                        "id": id
                        , "kd": kd
                        , "ket": result.value
                        , "stat": "delete"
                        , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
                    },
                    success: function (resp) {
                        var obj = jQuery.parseJSON(resp);
                        update_csrf(obj);
                        if (obj.state === "1") {
                            table.ajax.reload();
                            tb_his_deposit.ajax.reload();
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