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
        echo form_input($form['id']);
        ?>
        <div class="form-group row">
            <?php
            echo form_label($form['radiografis_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
            echo '<div class="col-sm-12">';
            echo form_dropdown($form['radiografis_id']['name']
                    , $form['radiografis_id']['data']
                    , $form['radiografis_id']['value']
                    , $form['radiografis_id']['attr']);
            echo form_error('radiografis_id', '<div class="note">', '</div>');
            echo form_error('radiografis_id', '<div class="note">', '</div>');
            echo '</div>';
            ?>
        </div> 
        <div class="form-group row">
            <?php
            echo form_label($form['jenis_hrg_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
            echo '<div class="col-sm-12">';
            echo form_dropdown($form['jenis_hrg_id']['name']
                    , $form['jenis_hrg_id']['data']
                    , $form['jenis_hrg_id']['value']
                    , $form['jenis_hrg_id']['attr']);
            echo form_error('jenis_hrg_id', '<div class="note">', '</div>');
            echo '</div>';
            ?>
        </div>
        <div class="row">
            <div class="col-6">
                <div class="form-group row">
                    <?php
                    echo form_label($form['fix_cost']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                    echo '<div class="col-sm-12">';
                    echo form_input($form['fix_cost']);
                    echo form_error('fix_cost', '<div class="note">', '</div>');
                    echo '</div>';
                    ?>
                </div> 
            </div>
            <div class="col-6">
                <div class="form-group row">
                    <?php
                    echo form_label($form['var_cost']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                    echo '<div class="col-sm-12">';
                    echo form_input($form['var_cost']);
                    echo form_error('var_cost', '<div class="note">', '</div>');
                    echo '</div>';
                    ?>
                </div> 
            </div>
            <div class="col-6">
                <div class="form-group row">
                    <?php
                    echo form_label($form['total_cost']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                    echo '<div class="col-sm-12">';
                    echo form_input($form['total_cost']);
                    echo form_error('total_cost', '<div class="note">', '</div>');
                    echo '</div>';
                    ?>
                </div> 
            </div>
            <div class="col-6">
                <div class="form-group row">
                    <?php
                    echo form_label($form['laba']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                    echo '<div class="col-sm-12">';
                    echo form_input($form['laba']);
                    echo form_error('laba', '<div class="note">', '</div>');
                    echo '</div>';
                    ?>
                </div> 
            </div>
            <div class="col-6">
                <div class="form-group row">
                    <?php
                    echo form_label($form['hrg_jual']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                    echo '<div class="col-sm-12">';
                    echo form_input($form['hrg_jual']);
                    echo form_error('hrg_jual', '<div class="note">', '</div>');
                    echo '</div>';
                    ?>
                </div> 
            </div>
            <div class="col-6">
                <div class="form-group row">
                    <?php
                    echo form_label($form['jasmed']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                    echo '<div class="col-sm-12">';
                    echo form_input($form['jasmed']);
                    echo form_error('jasmed', '<div class="note">', '</div>');
                    echo '</div>';
                    ?>
                </div> 
            </div>
            <div class="col-6">
                <div class="form-group row">
                    <?php
                    echo form_label($form['tarif']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                    echo '<div class="col-sm-12">';
                    echo form_input($form['tarif']);
                    echo form_error('tarif', '<div class="note">', '</div>');
                    echo '</div>';
                    ?>
                </div> 
            </div>
            <div class="col-6">
                <div class="form-group row">
                    <?php
                    echo form_label($form['tarif_fix']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                    echo '<div class="col-sm-12">';
                    echo form_input($form['tarif_fix']);
                    echo form_error('tarif_fix', '<div class="note">', '</div>');
                    echo '</div>';
                    ?>
                </div> 
            </div>
        </div>
        <div class="form-group row">
            <div class="col-sm-12">
                <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm" data-dismiss="modal" aria-label="Close">
                    Batal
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
            <table class="table table-sm table-striped- table-bordered table-hover table-checkable table-jenis">
                <thead>
                    <tr>
                        <th style="width: 80px;text-align: center;">ID</th>
                        <th style="width: 100px;text-align: center;">Nama Tarif</th>
                        <th style="text-align: center;">Fixed Cost</th>
                        <th style="text-align: center;">Variable Cost</th>
                        <th style="text-align: center;">Total Cost</th>
                        <th style="text-align: center;">Laba</th>
                        <th style="text-align: center;">Harga Jual</th>
                        <th style="text-align: center;">Jasa Medis</th>
                        <th style="text-align: center;">Tarif</th>
                        <th style="text-align: center;">Pembulatan</th>
                        <th style="min-width: 80px;width: 80px;text-align: center;">
                            <i class="fa fa-th"></i>
                        </th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>ID</th>
                        <th>Nama Poli</th>
                        <th>Fixed Cost</th>
                        <th>Variable Cost</th>
                        <th>Total Cost</th>
                        <th>Laba</th>
                        <th>Harga Jual</th>
                        <th>Jasa Medis</th>
                        <th>Tarif</th>
                        <th>Pembulatan</th>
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
            Batal
        </button>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        $("#radiografis_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_radiografis'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        page: params.page
                    };
                },
                processResults: function (data, params) {
                    params.page = params.page || 1;

                    return {
                        results: data.items,
                        pagination: {
                            more: (params.page * 30) < data.total_count
                        }
                    };
                },
                cache: true
            },
            placeholder: 'Masukkan Teknik Radiografis ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        var radiografis_id = "<?= @$radiografis_id; ?>";

        if (radiografis_id) {
            var radiografis_idSelect = $('#radiografis_id');
            $.ajax({
                url: "<?= site_url('r_data/get_m_radiografis'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    id: radiografis_id
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                radiografis_idSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                radiografis_idSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
                table_tarif.ajax.reload();
            });
        }
        
        $('#radiografis_id').on('select2:select', function (e) {
            table_tarif.ajax.reload();
            reset_tarif();
        });
        
        $("#jenis_hrg_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_ref_jenis_hrg'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        page: params.page
                    };
                },
                processResults: function (data, params) {
                    params.page = params.page || 1;

                    return {
                        results: data.items,
                        pagination: {
                            more: (params.page * 30) < data.total_count
                        }
                    };
                },
                cache: true
            },
            placeholder: 'Masukkan Jenis Tarif ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $('#jenis_hrg_id').on('select2:select', function (e) {
            table_tarif.ajax.reload();
        });
        
        $("#hrg_jual").keyup(function(){
            hitung_tarif();
        });
        
        $("#jasmed").keyup(function(){
            hitung_tarif();
        });
        
        $("#fix_cost").keyup(function(){
            hitung_total_cost();
        });
        
        $("#var_cost").keyup(function(){
            hitung_total_cost();
        });
        
        $("#laba").keyup(function(){
            hitung_harga_jual();
        });

        table_tarif = $('.table-jenis').DataTable({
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
                {"data": "nm",
                    render: $.fn.dataTable.render.text()
                },
                {"data": "fix_cost",
                    "className": "text-right",
                    render: function (data, type, row) {
                        return type === 'export' ? data : numeral(data).format('0,0');
                    }
                },
                {"data": "var_cost",
                    "className": "text-right",
                    render: function (data, type, row) {
                        return type === 'export' ? data : numeral(data).format('0,0');
                    }
                },
                {"data": "total_cost",
                    "className": "text-right",
                    render: function (data, type, row) {
                        return type === 'export' ? data : numeral(data).format('0,0');
                    }
                },
                {"data": "laba",
                    "className": "text-right",
                    render: function (data, type, row) {
                        return type === 'export' ? data : numeral(data).format('0,0');
                    }
                },
                {"data": "hrg_jual",
                    "className": "text-right",
                    render: function (data, type, row) {
                        return type === 'export' ? data : numeral(data).format('0,0');
                    }
                },
                {"data": "jasmed",
                    "className": "text-right",
                    render: function (data, type, row) {
                        return type === 'export' ? data : numeral(data).format('0,0');
                    }
                },
                {"data": "tarif",
                    "className": "text-right",
                    render: function (data, type, row) {
                        return type === 'export' ? data : numeral(data).format('0,0');
                    }
                },
                {"data": "tarif_fix",
                    "className": "text-right",
                    render: function (data, type, row) {
                        return type === 'export' ? data : numeral(data).format('0,0');
                    }
                },
                {"data": "id",
                    render: function (data, type, row) {
                        var btn = '<center>' +
                                '<a class="m-portlet__nav-link  btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                                ' onclick="edit_tarif(\'' + row.id 
                                + '\',\'' + row.radiografis_id 
                                + '\',\'' + row.fix_cost 
                                + '\',\'' + row.var_cost 
                                + '\',\'' + row.total_cost 
                                + '\',\'' + row.laba 
                                + '\',\'' + row.hrg_jual 
                                + '\',\'' + row.jasmed 
                                + '\',\'' + row.tarif 
                                + '\',\'' + row.tarif_fix 
                                + '\');"' +
                                ' href="javascript:void(0);">' +
                                '<i class="fa fa-pencil-alt"></i>' +
                                '</a>' +
                                '<a class="m-portlet__nav-link  btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                                ' onclick="delete_tarif(\'' + data + '\');"' +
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
                    "targets": 6
                }
            ],
            "order": [[1, "asc"]],
            "lengthMenu": [[10, 25, -1], [10, 25, "All"]],
            "pagingType": "full_numbers",
            "fnServerParams": function (aoData) {
                aoData.push({"name": $('meta[name=csrf]').attr("id")
                    , "value": $('meta[name=csrf]').attr("content")});
                aoData.push({"name": "radiografis_id"
                    , "value": $("#radiografis_id").val()});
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
            "sAjaxSource": "<?= site_url('m_radiografis/json_dgview_tarif'); ?>",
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
                                        url: "<?= site_url('m_radiografis/submit_tarif'); ?>",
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
                                                        table_tarif.ajax.reload();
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

        $('.table-jenis').tooltip({
            selector: "[data-toggle=tooltip]",
            container: "body"
        });

        $('.table-jenis tfoot th').each(function () {
            var title = $('.table-jenis  tfoot th').eq($(this).index()).text();
            if (title !== "Aksi" && title !== "ID") {
                $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
            } else {
                $(this).html('');
            }
        });

        table_tarif.columns().every(function () {
            var that = this;
            $('input', this.footer()).on('keyup change', function (ev) {
                //if (ev.keyCode == 13) { //only on enter keypress (code 13)
                that
                        .search(this.value)
                        .draw();
                //}
            });
        });

        table_tarif.on("change", ".m-group-checkable", function () {
            var e = $(this).closest("table").find("td:first-child .m-checkable"), a = $(this).is(":checked");
            $(e).each(function () {
                a ? ($(this).prop("checked", !0), $(this).closest("tr").addClass("active")) : ($(this).prop("checked", !1), $(this).closest("tr").removeClass("active"));
            });
        });

        $("#form_add").on("submit", function (event) {
            $("#fix_cost").val(numeral($("#fix_cost").val()).value());
            $("#var_cost").val(numeral($("#var_cost").val()).value());
            $("#total_cost").val(numeral($("#total_cost").val()).value());
            $("#laba").val(numeral($("#laba").val()).value());
            
            $("#hrg_jual").val(numeral($("#hrg_jual").val()).value());
            $("#jasmed").val(numeral($("#jasmed").val()).value());
            $("#tarif").val(numeral($("#tarif").val()).value());
            $("#tarif_fix").val(numeral($("#tarif_fix").val()).value());
            event.preventDefault();
            var input = $(this).serialize();
            $.ajax({
                type: "POST",
                url: "<?= site_url('m_radiografis/submit_tarif'); ?>",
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
                                reset_tarif();
                                table_tarif.ajax.reload();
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
    
    function reset_tarif(){
        $("#id").val("");
        
        $("#fix_cost").val("0");
        $("#var_cost").val("0");
        $("#total_cost").val("0");
        $("#laba").val("0");
        
        $("#hrg_jual").val("0");
        $("#jasmed").val("0");
        $("#tarif").val("0");
        $("#tarif_fix").val("0");
        $('#jenis_hrg_id').val('').trigger('change');
    }
    
    function hitung_total_cost(){
        var fix_cost = $("#fix_cost").val();
        var var_cost = $("#var_cost").val();
        var total_cost = numeral(fix_cost).value() + numeral(var_cost).value();
        $("#total_cost").val(numeral(total_cost).format("0,0"));
        hitung_harga_jual();
    }
    
    function hitung_harga_jual(){
        var laba = $("#laba").val();
        var total_cost = $("#total_cost").val();
        var hrg_jual = numeral(laba).value() + numeral(total_cost).value();
        $("#hrg_jual").val(numeral(hrg_jual).format("0,0"));
        hitung_tarif();
    }
    
    function hitung_tarif(){
        var hrg_jual = $("#hrg_jual").val();
        var jasmed = $("#jasmed").val();
        var tarif = numeral(hrg_jual).value() + numeral(jasmed).value();
        $("#tarif").val(numeral(tarif).format("0,0"));
        $("#tarif_fix").val(numeral(tarif).format("0,0"));
    }
    
    function edit_tarif(id, radiografis_id, fix_cost, var_cost, total_cost
                        , laba, hrg_jual, jasmed, tarif, tarif_fix){
        $("#id").val(id);
        if (radiografis_id) {
            var radiografis_idSelect = $('#radiografis_id');
            $.ajax({
                url: "<?= site_url('r_data/get_m_radiografis'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    id: radiografis_id
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                radiografis_idSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                radiografis_idSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }
        $("#fix_cost").val(numeral(fix_cost).format("0,0"));
        $("#var_cost").val(numeral(var_cost).format("0,0"));
        $("#total_cost").val(numeral(total_cost).format("0,0"));
        $("#laba").val(numeral(laba).format("0,0"));
        
        $("#hrg_jual").val(numeral(hrg_jual).format("0,0"));
        $("#jasmed").val(numeral(jasmed).format("0,0"));
        $("#tarif").val(numeral(tarif).format("0,0"));
        $("#tarif_fix").val(numeral(tarif_fix).format("0,0"));
    }
    
    function delete_tarif(id) {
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
                    url: "<?= site_url('m_radiografis/submit_tarif'); ?>",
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
                                    table_tarif.ajax.reload();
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

    function format_nama_terpilih(repo) {
        return repo.full_name || repo.text;
    }

    function format_nama(repo) {
        if (repo.loading)
            return "Mencari data ... ";


        var markup = "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__meta'>" +
                "<div class='select2-result-repository__title'>" + repo.text + "</div>";

        markup += "</div>" +
                "</div>";
        return markup;
    }
</script>