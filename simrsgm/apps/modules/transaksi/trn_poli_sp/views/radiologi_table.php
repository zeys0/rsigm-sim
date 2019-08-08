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
<div class="table-responsive">
    <table class="table table-sm table-striped- table-bordered table-hover table-checkable table-radiologi">
        <thead>
            <tr>
                <th style="min-width: 10px;width: 10px;text-align: center;">
                    No.
                </th>
                <th style="width: 100px;text-align: center;">Tgl. Rujukan</th>
                <th style="text-align: center;">Diagnosa</th>
                <th style="text-align: center;">Keterangan</th>
                <th style="text-align: center;">Ket. Hasil Rujukan</th>
                <th style="width: 80px;text-align: center;">Elemen Gigi</th>
                <th style="width: 80px;text-align: center;">Dingin</th>
                <th style="width: 80px;text-align: center;">Sondasi</th>
                <th style="width: 80px;text-align: center;">Perkusi</th>
                <th style="width: 80px;text-align: center;">Tekan</th>
                <th style="width: 80px;text-align: center;">Mobility</th>
                <th style="width: 80px;text-align: center;">Jaringan</th>
                <th style="width: 80px;text-align: center;">
                    <i class="la la-cog"></i>
                </th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>ID</th>
                <th>Tgl. Rujukan</th>
                <th>Diagnosa</th>
                <th>Keterangan</th>
                <th>Ket. Hasil Rujukan</th>
                <th>Elemen Gigi</th>
                <th>Dingin</th>
                <th>Sondasi</th>
                <th>Perkusi</th>
                <th>Tekan</th>
                <th>Mobility</th>
                <th>Jaringan</th>
                <th>ID</th>
            </tr>
        </tfoot>
        <tbody></tbody>
    </table> 
</div>
<!-- Form Modal -->
<div class="modal fade" id="form-modal-radiologi" role="dialog" data-backdrop="static" aria-labelledby="form-modal" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="max-width: 80%;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="form-modal-title" style="font-size: 18px;">
                    <i class="la la-exclamation-triangle"></i> Lembar Konsul Foto Radiografis
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="form-modal-content">
                    <div class="m-alert m-alert--square alert alert-info alert-dismissible fade show" >
                        NAMA PASIEN : <b><?= ucwords($psn[0]['nm_psn']); ?></b> 
                        / <?= strtoupper($psn[0]['klmn']); ?> 
                        / <?= hitung_umur($psn[0]['tgl_lhr']); ?> 				  	
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group row">
                                <?php
                                echo form_label($form['diag_ket']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo form_textarea($form['diag_ket']);
                                echo form_error('diag_ket', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div> 
                        <div class="col-lg-6">
                            <div class="form-group row">
                                <?php
                                echo form_label($form['rujukan_ket']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo form_textarea($form['rujukan_ket']);
                                echo form_error('rujukan_ket', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div> 
                    </div>
                    <table class="table table-bordered">
                        <tr>
                            <td colspan="7" style="width: 155px;text-align: center;font-weight: bold;">
                                Keterangan Tes Gigi
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align: center;font-weight: bold;">Elemen Gigi</td>
                            <td style="text-align: center;font-weight: bold;">Dingin</td>
                            <td style="text-align: center;font-weight: bold;">Sondasi</td>
                            <td style="text-align: center;font-weight: bold;">Perkusi</td>
                            <td style="text-align: center;font-weight: bold;">Tekan</td>
                            <td style="text-align: center;font-weight: bold;">Mobility</td>
                            <td style="text-align: center;font-weight: bold;">Jaringan Sekitar</td>
                        </tr>
                        <tr>
                            <td><?=
                                form_dropdown($form['elemen_gigi']['name'], $form['elemen_gigi']['data']
                                        , $form['elemen_gigi']['value'], $form['elemen_gigi']['attr']);
                                ?></td>
                            <td><?= form_input($form['dingin']); ?></td>
                            <td><?= form_input($form['sondasi']); ?></td>
                            <td><?= form_input($form['perkusi']); ?></td>
                            <td><?= form_input($form['tekan']); ?></td>
                            <td><?= form_input($form['mobility']); ?></td>
                            <td><?= form_input($form['jaringan']); ?></td>
                        </tr>
                    </table>

                    <div class="row">
                        <div class="col-md-5">
                            <div class="form-group row">
                                <?php
                                echo form_label($form['radiografis_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo form_dropdown($form['radiografis_id']['name'], $form['radiografis_id']['data']
                                        , $form['radiografis_id']['value'], $form['radiografis_id']['attr']);
                                echo form_error('radiografis_id', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div>

                        <div class="col-md-7">         
                            <div class="form-group">
                                <?php
                                echo form_label($form['ket']['placeholder']
                                        , 'hrg_sat', array('class' => 'col-form-label',));
                                echo '<div class="input-group input-group-sm">';
                                echo form_input($form['ket']);
                                echo '<span class="input-group-append ">';
                                echo form_button(array('name' => 'btn-tambah-radiologi',
                                    'id' => 'btn-tambah-radiologi',
                                    'value' => 'add',
                                    'type' => 'button',
                                    'class' => 'btn btn-outline-info btn-tambah-radiologi',
                                    'content' => '<i class="fa fa-plus"></i>'));
                                echo form_button(array('name' => 'btn-reset',
                                    'id' => 'btn-reset',
                                    'value' => 'reset',
                                    'type' => 'button',
                                    'class' => 'btn btn-outline-secondary',
                                    'content' => 'Reset'));
                                echo '</span>';
                                echo '</div>';
                                echo form_error('sub_ttl', '<div class="note">', '</div>');
                                ?>
                            </div>
                        </div>                        
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover table-detail-radiologi">
                            <thead>
                                <tr>
                                    <th style="max-width: 10px !important;text-align: center;">
                                        No.
                                    </th>
                                    <th style="width: 10px;text-align: center;">
                                        ID
                                    </th>
                                    <th style="text-align: center;">Jenis Teknik Radiografis</th>
                                    <th style="text-align: center;">Keterangan</th>
                                    <th style="max-width: 80px !important;text-align: center;">
                                        <i class="la la-cog"></i>
                                    </th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary m-btn--pill" data-dismiss="modal" aria-label="Close">
                    Tutup
                </button>
                <button type="button" class="btn btn-outline-primary m-btn--pill btn-simpan">
                    Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        // Begin table radiologi
        var column_list_radiologi = [
            {"data": "urut",
                render: $.fn.dataTable.render.text()
            },
            {"data": "tgl_add",
                render: function (data, type, row) {
                    return type === 'export' ? data : tgl_id_short(data);
                }
            },
            {"data": "diag_ket",
                render: $.fn.dataTable.render.text()
            },
            {"data": "rujukan_ket",
                render: $.fn.dataTable.render.text()
            },
            {"data": "hasil_ket",
                render: $.fn.dataTable.render.text()
            },
            {"data": "elemen_gigi",
                render: $.fn.dataTable.render.text()
            },
            {"data": "dingin",
                render: $.fn.dataTable.render.text()
            },
            {"data": "sondasi",
                render: $.fn.dataTable.render.text()
            },
            {"data": "perkusi",
                render: $.fn.dataTable.render.text()
            },
            {"data": "tekan",
                render: $.fn.dataTable.render.text()
            },
            {"data": "mobility",
                render: $.fn.dataTable.render.text()
            },
            {"data": "jaringan",
                render: $.fn.dataTable.render.text()
            },
            {"data": "id",
                render: function (data, type, row) {
                    var btn = "";
                    if (row.stat === "1") {
                        btn = '<center>' +
                                '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                                ' href="javascript:void(0);" onclick="edit_radiologi(\'' + data + '\')">' +
                                '<i class="fa fa-pencil-alt"></i>' +
                                '</a>' +
                                '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                                ' href="javascript:void(0);" onclick="delete_radiologi(\'' + data + '\')">' +
                                '<i class="fa fa-trash"></i>' +
                                '</a>' +
                                '</center>';
                    } else {
                        btn = '<center>' +
                                '<a class="btn m-btn btn-outline-danger m-btn--icon m-btn--icon-only m-btn--pill"' +
                                ' href="javascript:void(0);">' +
                                '<i class="fa fa-lock"></i>' +
                                '</a>' +
                                '</center>';
                    }
                    return btn;
                }
            }
        ];

        var column_def_radiologi = [
            {
                "orderable": false,
                "targets": 0,
                "width": "10px",
                "class": "text-center",
            },
            {
                "orderable": true,
                "targets": 1,
                "class": "text-center",
            }
        ];

        table_radiologi = $('.table-radiologi').DataTable({
            "bProcessing": true,
            "bServerSide": true,
            "lengthMenu": [[5, 10, -1], [5, 10, "All"]],
            "columnDefs": column_def_radiologi,
            "columns": column_list_radiologi,
            "ordering": false,
            "fnServerParams": function (aoData) {
                aoData.push({"name": $('meta[name=csrf]').attr("id")
                    , "value": $('meta[name=csrf]').attr("content")});
                aoData.push({"name": "psn_id"
                    , "value": "<?= @$psn[0]['psn_id']; ?>"});
            },
            buttons: [
                {
                    text: '<i class="flaticon-folder-1"></i> Tambah Rujukan Radiologi',
                    className: 'btn btn-outline-secondary m--font-success btn-sm',
                    action: function (e, dt, node, config) {
                        $("#form-modal-radiologi").modal({
                            show: true
                        });
                    }
                },
                {
                    text: '<i class="flaticon-refresh"></i>',
                    className: 'btn btn-outline-secondary btn-sm',
                    action: function (e, dt, node, config) {
                        table_radiologi.ajax.reload();
                    }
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
            "sAjaxSource": "<?= site_url('trn_poli_sp/json_radiologi'); ?>",
            "sDom": "<'row'<'col-sm-6' B><'col-sm-6 text-right' l> r> t <'row'<'col-sm-6' i><'col-sm-6 text-right'>> ",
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

        $('.table-radiologi').tooltip({
            selector: "[data-toggle=tooltip]",
            container: "body"
        });

        $('.table-radiologi tfoot th').each(function () {
            var title = $('.table-radiologi tfoot th').eq($(this).index()).text();
            if (title !== "Aksi" && title !== "ID") {
                $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
            } else {
                $(this).html('');
            }
        });

        table_radiologi.columns().every(function () {
            var that = this;
            $('input', this.footer()).on('keyup change', function (ev) {
                that
                        .search(this.value)
                        .draw();
            });
        });
        // End table radiologi

        // Begin table detail radiologi

        $("#radiografis_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_radiografis_poli'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        page: params.page,
                        jenis_hrg_id: $("#jenis_hrg_id").val()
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
                url: "<?= site_url('r_data/get_m_radiografis_poli'); ?>",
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

        var column_list_detail_radiologi = [
            {"data": null
            },
            {"data": "radiografis_id",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm",
                render: $.fn.dataTable.render.text()
            },
            {"data": "ket",
                render: $.fn.dataTable.render.text()
            },
            {"data": null,
                render: function (data, type, row) {
                    var btn = '<center>' +
                            '<div class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm">' +
                            '<i class="fa fa-trash"></i>' +
                            '</div>' +
                            '</center>';
                    return btn;
                }
            }
        ];

        var column_def_detail_radiologi = [
            {
                "orderable": false,
                "targets": 0,
                "class": "text-center",
            },
            {
                "visible": false,
                "targets": 1,
            }
        ];

        table_detail_radiologi = $('.table-detail-radiologi').DataTable({
            "bProcessing": false,
            "bServerSide": false,
            "lengthMenu": [[-1], ["All"]],
            "columnDefs": column_def_detail_radiologi,
            "columns": column_list_detail_radiologi,
            "ordering": false,
            "sDom": "<'row'<'col-sm-6'><'col-sm-6 text-right'> r> t <'row'<'col-sm-6'><'col-sm-6 text-right'>> ",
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

        $('.table-detail-radiologi').on('click', 'i.fa-trash', function () {
            table_detail_radiologi
                    .row($(this).parents('tr'))
                    .remove()
                    .draw();
        });

        table_detail_radiologi.on('order.dt search.dt', function () {
            table_detail_radiologi.column(0, {search: 'applied', order: 'applied'}).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();
        // End table detail radiologi

        $(".btn-tambah-radiologi").click(function () {
            add_item_radiologi();
        });

        $(".btn-simpan").click(function () {
            submit_radiologi();
        });
    });

    function add_item_radiologi() {
        var radiografis_id = $("#radiografis_id").val();
        var nm = $('#radiografis_id').select2('data');
        if (nm.length === 0) {
            alert("Terapi belum dipilih!");
            return false;
        }
        var ket = $("#ket").val();

        table_detail_radiologi.row.add({
            "radiografis_id": radiografis_id,
            "nm": nm[0].text,
            "ket": ket
        }).draw();
        $("#ket").val('');
        $('#radiografis_id').val('').trigger('change');
    }

    function reset_all() {
        $("#id").val('');
        $("#diag_ket").val('');
        $("#rujukan_ket").val('');
        $("#elemen_gigi").val('');
        $("#dingin").val('');
        $("#sondasi").val('');
        $("#perkusi").val('');
        $("#tekan").val('');
        $("#mobility").val('');
        $("#jaringan").val('');
        table_detail_radiologi.clear().draw();
    }

    function edit_radiologi(id) {
        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_poli_sp/edit_radiologi'); ?>",
            data: {
                "id": id
                , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
            },
            success: function (resp) {
                var obj = jQuery.parseJSON(resp);
                update_csrf(obj);
                if (obj.state === "1") {
                    $("#form-modal-radiologi").modal({
                        show: true
                    });
                    $('#form-modal-radiologi').on('shown.bs.modal', function (e) {
                        $.each(obj.rujukan, function (key, value) {
                            $("#id").val(value.id);
                            $("#diag_ket").val(value.diag_ket);
                            $("#rujukan_ket").val(value.rujukan_ket);
                            $("#elemen_gigi").val(value.elemen_gigi);
                            $("#dingin").val(value.dingin);
                            $("#sondasi").val(value.sondasi);
                            $("#perkusi").val(value.perkusi);
                            $("#tekan").val(value.tekan);
                            $("#mobility").val(value.mobility);
                            $("#jaringan").val(value.jaringan);
                        });
                        table_detail_radiologi.clear().draw();
                        table_detail_radiologi.rows.add(obj.rujukan_radiologi).draw(false);
                        $("#diag_ket").focus();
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

    function submit_radiologi() {
        var id = $("#id").val();
        var psn_id = $("#psn_id").val();
        var daftar_id = $("#daftar_id").val();
        var jenis_hrg_id = $("#jenis_hrg_id").val();
        var poli_asal_id = $("#poli_asal_id").val();

        var diag_ket = $("#diag_ket").val();
        var rujukan_ket = $("#rujukan_ket").val();
        var elemen_gigi = $("#elemen_gigi").val();
        var dingin = $("#dingin").val();
        var sondasi = $("#sondasi").val();
        var perkusi = $("#perkusi").val();
        var tekan = $("#tekan").val();
        var mobility = $("#mobility").val();
        var jaringan = $("#jaringan").val();
        var data = table_detail_radiologi.rows().data();
        var table = [];
        $.each(data, function (key, value) {
            table.push(value);
        });
        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_poli_sp/submit_radiologi'); ?>",
            data: {
                "psn_id": psn_id
                , "id": id
                , "daftar_id": daftar_id
                , "jenis_hrg_id": jenis_hrg_id
                , "poli_asal_id": poli_asal_id

                , "diag_ket": diag_ket
                , "rujukan_ket": rujukan_ket

                , "elemen_gigi": elemen_gigi
                , "dingin": dingin
                , "sondasi": sondasi
                , "perkusi": perkusi
                , "tekan": tekan
                , "mobility": mobility
                , "jaringan": jaringan

                , "table": table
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
                            $("#form-modal-radiologi").modal("hide");
                            table_radiologi.ajax.reload();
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

    function delete_radiologi(id) {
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
                    url: "<?= site_url('trn_poli_sp/submit_radiologi'); ?>",
                    data: {
                        "id": id
                        , "stat": "delete"
                        , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
                    },
                    success: function (resp) {
                        var obj = jQuery.parseJSON(resp);
                        update_csrf(obj);
                        if (obj.state === "1") {
                            table_radiologi.ajax.reload();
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