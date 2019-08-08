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
            echo form_label($form['lks_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
            echo '<div class="col-sm-12">';
            echo form_dropdown($form['lks_id']['name']
                    , $form['lks_id']['data']
                    , $form['lks_id']['value']
                    , $form['lks_id']['attr']);
            echo form_error('lks_id', '<div class="note">', '</div>');
            echo '</div>';
            ?>
        </div>
        <div class="form-group row">
            <?php
            echo form_input($form['id']);
            echo form_label($form['kd']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
            echo '<div class="col-sm-12">';
            echo form_input($form['kd']);
            echo form_error('kd', '<div class="note">', '</div>');
            echo '</div>';
            ?>
        </div> 
        <div class="form-group row">
            <?php
            echo form_label($form['nm']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
            echo '<div class="col-sm-12">';
            echo form_input($form['nm']);
            echo form_error('nm', '<div class="note">', '</div>');
            echo '</div>';
            ?>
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
                        <th style="width: 100px;text-align: center;">Nama Lokasi</th>
                        <th style="text-align: center;">Kode</th>
                        <th style="text-align: center;">Nama Rak</th>
                        <th style="min-width: 80px;width: 80px;text-align: center;">
                            <i class="fa fa-th"></i>
                        </th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>ID</th>
                        <th>Nama Lokasi</th>
                        <th>Kode</th>
                        <th>Nama Rak</th>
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

        $("#lks_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_lks'); ?>",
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
            placeholder: 'Masukkan Lokasi Barang ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $('#lks_id').on('select2:select', function (e) {
            table_rak.ajax.reload();
        });

        var lks_id = "<?= @$lks_id; ?>";

        if (lks_id) {
            var lks_idSelect = $('#lks_id');
            $.ajax({
                url: "<?= site_url('r_data/get_m_lks'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    id: lks_id
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                lks_idSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                lks_idSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
                table_rak.ajax.reload();
            });
        }

        table_rak = $('.table-jenis').DataTable({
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
                {"data": "nm_lks",
                    render: $.fn.dataTable.render.text()
                },
                {"data": "kd",
                    render: $.fn.dataTable.render.text()
                },
                {"data": "nm",
                    render: $.fn.dataTable.render.text()
                },
                {"data": "id",
                    render: function (data, type, row) {
                        var btn = '<center>' +
                                '<a class="m-portlet__nav-link  btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                                ' onclick="edit_rak(\'' + row.id + '\',\'' + row.nm + '\');"' +
                                ' href="javascript:void(0);">' +
                                '<i class="fa fa-pencil-alt"></i>' +
                                '</a>' +
                                '<a class="m-portlet__nav-link  btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                                ' onclick="delete_rak(\'' + data + '\');"' +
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
                    "targets": 3
                }
            ],
            "order": [[2, "asc"]],
            "lengthMenu": [[10, 25, -1], [10, 25, "All"]],
            "pagingType": "full_numbers",
            "fnServerParams": function (aoData) {
                aoData.push({"name": $('meta[name=csrf]').attr("id")
                    , "value": $('meta[name=csrf]').attr("content")});
                aoData.push({"name": "lks_id"
                    , "value": $("#lks_id").val()});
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
            "sAjaxSource": "<?= site_url('m_lks/json_dgview_rak'); ?>",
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
                                        url: "<?= site_url('m_lks/submit_rak'); ?>",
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
                                                        table_rak.ajax.reload();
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

        table_rak.columns().every(function () {
            var that = this;
            $('input', this.footer()).on('keyup change', function (ev) {
                //if (ev.keyCode == 13) { //only on enter keypress (code 13)
                that
                        .search(this.value)
                        .draw();
                //}
            });
        });

        table_rak.on("change", ".m-group-checkable", function () {
            var e = $(this).closest("table").find("td:first-child .m-checkable"), a = $(this).is(":checked");
            $(e).each(function () {
                a ? ($(this).prop("checked", !0), $(this).closest("tr").addClass("active")) : ($(this).prop("checked", !1), $(this).closest("tr").removeClass("active"));
            });
        });

        $("#form_add").on("submit", function (event) {
            event.preventDefault();
            var input = $(this).serialize();
            $.ajax({
                type: "POST",
                url: "<?= site_url('m_lks/submit_rak'); ?>",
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
                                table_rak.ajax.reload();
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
    function edit_rak(id, nm){
        $("#id").val(id);
        $("#nm").val(nm);
    }
    
    function delete_rak(id) {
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
                    url: "<?= site_url('m_lks/submit_rak'); ?>",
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
                                    table_rak.ajax.reload();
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