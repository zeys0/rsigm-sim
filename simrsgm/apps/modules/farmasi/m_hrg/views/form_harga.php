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
    <div class="col-lg-5">
        <?php
        $attributes = array('id' => 'form_add'
            , 'name' => 'form_add');
        echo form_open($submit, $attributes);
        ?>
        <div class="form-group row">
            <?php
            echo form_input($form['id']);
            echo form_input($form['brg_id']);
            echo form_label($form['hrg_beli_akhir']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
            echo '<div class="col-sm-12">';
            echo form_input($form['hrg_beli_akhir']);
            echo form_error('hrg_beli_akhir', '<div class="note">', '</div>');
            echo '</div>';
            ?>
        </div>  
        <div class="row">
            <div class="col-lg-12">
                <div class="form-group row">
                    <?php
                    echo form_label($form['jns']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                    echo '<div class="col-sm-12">';
                    echo form_dropdown($form['jns']['name']
                            , $form['jns']['data']
                            , $form['jns']['value']
                            , $form['jns']['attr']);
                    echo form_error('jns', '<div class="note">', '</div>');
                    echo '</div>';
                    ?>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group row">
                    <?php
                    echo form_label($form['ps_hrg']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                    echo '<div class="col-sm-12">';
                    echo '<div class="input-group input-group-sm">';
                    echo form_input($form['ps_hrg']);
                    echo form_input($form['rp_hrg']);
                    echo '</div>';
                    echo form_error('ps_hrg', '<div class="note">', '</div>');
                    echo '</div>';
                    ?>
                </div> 
            </div>
            <div class="col-lg-6" style="display: none;">
                <div class="form-group row">
                    <?php
                    echo form_label($form['tax_hrg']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                    echo '<div class="col-sm-12">';
                    echo '<div class="input-group input-group-sm">';
                    echo form_input($form['tax_hrg']);
                    echo form_input($form['rptax_hrg']);
                    echo '</div>';
                    echo form_error('ps_hrg', '<div class="note">', '</div>');
                    echo '</div>';
                    ?>
                </div> 
            </div>
            <div class="col-lg-6">
                <div class="form-group row">
                    <?php
                    echo form_label($form['hrg_sbp']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                    echo '<div class="col-sm-12">';
                    echo form_input($form['hrg_sbp']);
                    echo form_error('hrg_sbp', '<div class="note">', '</div>');
                    echo '</div>';
                    ?>
                </div>   
            </div>
            <div class="col-lg-12">
                <div class="form-group row">
                    <?php
                    echo form_label($form['hrg_stp']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                    echo '<div class="col-sm-12">';
                    echo form_input($form['hrg_stp']);
                    echo form_error('hrg_stp', '<div class="note">', '</div>');
                    echo '</div>';
                    ?>
                </div>    
            </div>
        </div>  
        <div class="form-group row">
            <div class="col-sm-12">
                <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm btn-reset">
                    Reset
                </button>
                <button type="submit" class="btn btn-outline-primary m-btn--pill btn-sm">
                    Simpan
                </button>
            </div>
        </div> 
        <?php echo form_close(); ?>
    </div>
    <div class="col-lg-7">
        <!--begin: Datatable -->
        <div class="table-responsive">
            <table class="table table-sm table-striped- table-bordered table-hover table-checkable table-harga">
                <thead>
                    <tr>
                        <th style="width: 80px;text-align: center;">ID</th>
                        <th style="text-align: center;">Jenis Harga</th>
                        <th style="width: 80px;text-align: center;">Markup (%)</th>
                        <th style="text-align: center;">Harga/Satuan</th>
                        <th style="text-align: center;">Harga Pembulatan</th>
                        <th style="width: 80px;text-align: center;">
                            <i class="fa fa-th"></i>
                        </th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>ID</th>
                        <th>Jenis Harga</th>
                        <th>Markup (%)</th>
                        <th>Harga/Satuan</th>
                        <th>Harga Pembulatan</th>
                        <th>Aksi</th>
                    </tr>
                </tfoot>
                <tbody></tbody>
            </table> 
        </div>
        <!--end: Datatable -->
    </div>
</div>
<div style="margin-top: 10px;">
    <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm" data-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function () {        
        $(".btn-reset").click(function(){
            $("#id").val('');
            $("#ps_hrg").val('');
            $("#rp_hrg").val('');
            $("#tax_hrg").val('');
//            $("#rptax_hrg").val('');
            $("#hrg_sbp").val('');
            $("#hrg_stp").val('');
        });
        
        $("#ps_hrg").keyup(function(){
            hitung_harga();
        });
        
        $("#tax_hrg").keyup(function(){
            hitung_harga();
        });
        
        table_harga = $('.table-harga').DataTable({
            "bProcessing": true,
            "responsive": !0,
            "bServerSide": true,
            "columns": [
                {"data": "id",
                    render: function (data, type, row) {
                        return ' \n <label class="m-checkbox m-checkbox--single m-checkbox--solid m-checkbox--brand">' +
                                ' \n <input type="checkbox" value="' + data + '" name="checkable" class="m-checkable">' +
                                ' \n <span></span>' +
                                ' \n </label>';
                    }
                },
                {"data": "nm_jns",
                    render: $.fn.dataTable.render.text()
                },
                {"data": "ps_hrg",
                    render: $.fn.dataTable.render.text()
                },
                {"data": "hrg_sbp",
                    render: function (data, type, row) {
                        return type === 'export' ? data : numeral(data).format('0,0');
                    }
                },
                {"data": "hrg_stp",
                    render: function (data, type, row) {
                        return type === 'export' ? data : numeral(data).format('0,0');
                    }
                },
                {"data": "id",
                    render: function (data, type, row) {
                        var btn = '<center>' +
                                '<a class="m-portlet__nav-link  btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                                ' onclick="edit_harga(\'' + row.id + '\',\'' + row.jns + '\',\'' + row.ps_hrg + '\',\'' + row.hrg_sbp + '\',\'' + row.hrg_stp + '\');"' +
                                ' href="javascript:void(0);">' +
                                '<i class="fa fa-pencil-alt"></i>' +
                                '</a>' +
                                '<a class="m-portlet__nav-link  btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                                ' onclick="delete_harga(\'' + data + '\');"' +
                                ' href="javascript:void(0);">' +
                                '<i class="fa fa-trash"></i>' +
                                '</a>' +
                                '</center>';
                        return btn;
                    }
                }
            ],
            "columnDefs": [
                {
                    "orderable": false,
                    "targets": 0,
                    "width": "10px"
                },
                {
                    "orderable": false,
                    "targets": 5
                }
            ],
            "order": [[1, "asc"]],
            "lengthMenu": [[10, 25, -1], [10, 25, "All"]],
            "pagingType": "full_numbers",
            "fnServerParams": function (aoData) {
                aoData.push({"name": $('meta[name=csrf]').attr("id")
                    , "value": $('meta[name=csrf]').attr("content")});
                aoData.push({"name": "brg_id"
                    , "value": $("#brg_id").val()});
            },
            "headerCallback": function (e, a, t, n, s) {
                e.getElementsByTagName("th")[0].innerHTML = '\n <label class="m-checkbox m-checkbox--single m-checkbox--solid m-checkbox--brand">\n <input type="checkbox" value="" class="m-group-checkable">\n <span></span>\n </label>';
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
            "sAjaxSource": "<?= site_url('m_hrg/json_dgview_harga'); ?>",
            buttons: [
                {
                    text: 'Hapus Semua',
                    className: 'btn btn-secondary btn-danger btn-sm m-btn m-btn--icon m-btn--pill btn-sm bg-danger',
                    action: function (e, dt, node, config) {
                        var id = [];
                        $('input[name=checkable]:checked').each(function () {
                            id.push($(this).val());
                        });
                        if (id.length === 0) {
                            swal({
                                title: "Peringatan",
                                html: "Silahkan pilih data yang akan dihapus!",
                                type: "error"
                            });
                        } else {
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
                                        url: "<?= site_url('m_hrg/submit_harga'); ?>",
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
                                                        table_harga.ajax.reload();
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
                    }
                },
                {
                    extend: 'copy',
                    exportOptions: {orthogonal: 'export'},
                    className: 'btn btn-default btn-sm m-btn m-btn m-btn--icon m-btn--pill btn-sm'
                },
                {
                    extend: 'excel',
                    exportOptions: {orthogonal: 'export'},
                    className: 'btn btn-success btn-sm m-btn m-btn m-btn--icon m-btn--pill btn-sm bg-success'
                }
            ],
            "sDom": "<'row'<'col-sm-6'B><'col-sm-6 text-right' l> r> t <'row'<'col-sm-6'i><'col-sm-6 text-right'p>> ",
            "oLanguage": {
                "sLengthMenu": "_MENU_",
                "sZeroRecords": "Maaf, data yang anda cari tidak ditemukan",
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

        $('.table-harga').tooltip({
            selector: "[data-toggle=tooltip]",
            container: "body"
        });

        $('.table-harga tfoot th').each(function () {
            var title = $('.table-harga  tfoot th').eq($(this).index()).text();
            if (title !== "Aksi" && title !== "ID") {
                $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
            } else {
                $(this).html('');
            }
        });

        table_harga.columns().every(function () {
            var that = this;
            $('input', this.footer()).on('keyup change', function (ev) {
                //if (ev.keyCode == 13) { //only on enter keypress (code 13)
                that
                        .search(this.value)
                        .draw();
                //}
            });
        });

        table_harga.on("change", ".m-group-checkable", function () {
            var e = $(this).closest("table").find("td:first-child .m-checkable"), a = $(this).is(":checked");
            $(e).each(function () {
                a ? ($(this).prop("checked", !0), $(this).closest("tr").addClass("active")) : ($(this).prop("checked", !1), $(this).closest("tr").removeClass("active"));
            });
        });

        $("#form_add").on("submit", function (event) {
            event.preventDefault();
            $("#hrg_sbp").val(numeral($("#hrg_sbp").val()).value());
            $("#hrg_stp").val(numeral($("#hrg_stp").val()).value());
            var input = $(this).serialize();
            $.ajax({
                type: "POST",
                url: "<?= site_url('m_hrg/submit_harga'); ?>",
                data: input,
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
                                $("#id").val('');
                                $("#ps_hrg").val('');
                                $("#rp_hrg").val('');
                                $("#hrg_sbp").val('');
                                $("#hrg_stp").val('');
//                                $("#tax_hrg").val('');
                                $("#rptax_hrg").val('');
                                table_harga.ajax.reload();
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
    
    function hitung_harga(){
        var hrg_beli_akhir = $("#hrg_beli_akhir").val();
        var ps_hrg = $("#ps_hrg").val();
        var tax_hrg = $("#tax_hrg").val();
        
        var rp_hrg = Math.round((Number(ps_hrg)/100) * numeral(hrg_beli_akhir).value());
        
        var hrg_sbp = numeral(hrg_beli_akhir).value() + Number(rp_hrg);
        $("#rp_hrg").val(numeral(hrg_sbp).format("0,0"));
        
        // Hitung dengan PPn
        var hrg_tax = Math.round((Number(tax_hrg)/100) * numeral(hrg_sbp).value());
        $("#rptax_hrg").val(numeral(hrg_tax).format("0,0"));
        
        var hrg_final = numeral(hrg_sbp).value() + Number(hrg_tax);
        
        var dua_digit = hrg_final.toString().substring(hrg_final.toString().length - 2 , hrg_final.toString().length);
        if(Number(dua_digit)>0){
            dua_digit = 100 - Number(dua_digit);
        }else{
            dua_digit = 0;
        }
        $("#hrg_sbp").val(numeral(hrg_final).format("0,0"));
        $("#hrg_stp").val(numeral(Number(hrg_final) + Number(dua_digit)).format("0,0"));
    }
    
    function edit_harga(id, jns, ps_hrg, hrg_sbp, hrg_stp) {
        $("#id").val(id);
        $("#jns").val(jns);
        $("#ps_hrg").val(ps_hrg);
        $("#hrg_sbp").val(numeral(hrg_sbp).format("0,0"));
        hitung_harga();
        if(Number(hrg_stp)>0){
            $("#hrg_stp").val(numeral(hrg_stp).format("0,0"));
        }
    }

    function delete_harga(id) {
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
                    url: "<?= site_url('m_hrg/submit_harga'); ?>",
                    data: {"id": id
                        , "stat": "delete"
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
                                    $("#id").val('');
                                    $("#nm").val('');
                                    table_harga.ajax.reload();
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