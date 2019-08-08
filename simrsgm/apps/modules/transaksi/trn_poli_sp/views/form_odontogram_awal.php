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
);
    //var_dump($psn);
    echo form_open($submit, $attributes);
    echo form_input($form['id']);
    echo form_input($form['daftar_id']);
    echo form_input($form['psn_id']);
?>
<svg height="5" width="5" xmlns="http://www.w3.org/2000/svg" version="1.1">
    <defs>
        <pattern id="cof-green" patternUnits="userSpaceOnUse" width="5" height="5">
            <image xlink:href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0naHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmcnIHdpZHRoPScxMCcgaGVpZ2h0PScxMCc+DQogIDxyZWN0IHdpZHRoPScxMCcgaGVpZ2h0PScxMCcgZmlsbD0nZ3JlZW4nLz4NCiAgPHBhdGggZD0nTS0xLDEgbDIsLTINCiAgICAgICAgICAgTTAsMTAgbDEwLC0xMA0KICAgICAgICAgICBNOSwxMSBsMiwtMicgc3Ryb2tlPScjMDAwMDAwJyBzdHJva2Utd2lkdGg9JzEnLz4NCjwvc3ZnPg0K"
                   x="0" y="0" width="5" height="5">
            </image>
        </pattern>
    </defs>

    <defs>
        <pattern id="cof-white" patternUnits="userSpaceOnUse" width="5" height="5">
            <image xlink:href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0naHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmcnIHdpZHRoPSc1JyBoZWlnaHQ9JzUnPg0KICA8cmVjdCB3aWR0aD0nNScgaGVpZ2h0PSc1JyBmaWxsPSd3aGl0ZScvPg0KICA8cGF0aCBkPSdNMCA1TDUgMFpNNiA0TDQgNlpNLTEgMUwxIC0xWicgc3Ryb2tlPScjODg4JyBzdHJva2Utd2lkdGg9JzEnLz4NCjwvc3ZnPg=="
                   x="0" y="0" width="5" height="5">
        </pattern>
    </defs>

    <defs>
        <pattern id="fis" patternUnits="userSpaceOnUse" width="5" height="5">
            <image xlink:href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0naHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmcnIHdpZHRoPScxMCcgaGVpZ2h0PScxMCc+DQogIDxyZWN0IHdpZHRoPScxMCcgaGVpZ2h0PScxMCcgZmlsbD0nIzkwMzkzOScvPg0KICA8cGF0aCBkPSdNLTEsMSBsMiwtMg0KICAgICAgICAgICBNMCwxMCBsMTAsLTEwDQogICAgICAgICAgIE05LDExIGwyLC0yJyBzdHJva2U9JyMwMDAwMDAnIHN0cm9rZS13aWR0aD0nMScvPg0KPC9zdmc+DQo="
                   x="0" y="0" width="5" height="5">
            </image>
        </pattern>
    </defs>

    <defs>
        <pattern id="poc" patternUnits="userSpaceOnUse" width="5" height="5">
            <image xlink:href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0naHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmcnIHdpZHRoPSc2JyBoZWlnaHQ9JzQ5Jz4NCiAgPHJlY3Qgd2lkdGg9JzMnIGhlaWdodD0nNTAnIGZpbGw9JyNmZmYnLz4NCiAgPHJlY3QgeD0nMycgd2lkdGg9JzEnIGhlaWdodD0nNTAnIGZpbGw9JyNjY2MnLz4NCjwvc3ZnPg0K"
                   x="0" y="0" width="5" height="5">
            </image>
        </pattern>
    </defs>
</svg>

<div class="m-alert m-alert--square alert alert-success alert-dismissible fade show" >
    NAMA PASIEN : <b><?= ucwords($psn[0]['nm_psn']); ?></b> / <?= strtoupper($psn[0]['klmn']); ?> / <?= hitung_umur($psn[0]['tgl_lhr']); ?> 				  	
</div>

<div class="m-portlet m-portlet--tabs">
    <div class="m-portlet__head">
        <div class="m-portlet__head-tools">
            <ul class="nav nav-tabs m-tabs-line m-tabs-line--primary m-tabs-line--2x" role="tablist">
                <li class="nav-item m-tabs__item">
                    <a class="nav-link m-tabs__link active show" data-toggle="tab" href="#m_tabs_1_1" role="tab" aria-selected="true">
                        <i class="la la-cog"></i>
                        Odontogram Awal
                    </a>
                </li>
                <li class="nav-item m-tabs__item">
                    <a class="nav-link m-tabs__link" href="javascript:void(0)" role="tab" 
                       onclick="load_url('<?= $show_form."?id=".$form['daftar_id']['value']; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>')">
                        <i class="la la-briefcase"></i>
                        Tindakan Medis
                    </a>
                </li>
                <li class="nav-item m-tabs__item">
                    <a class="nav-link m-tabs__link" href="javascript:void(0)" role="tab" 
                       onclick="load_url('<?= $show_resep."?id=".$form['daftar_id']['value']; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>')">
                        <i class="la la-medkit"></i>
                        Resep Obat
                    </a>
                </li>
                <li class="nav-item m-tabs__item">
                    <a class="nav-link m-tabs__link" href="javascript:void(0)" role="tab" 
                       onclick="load_url('<?= $show_rujukan."?id=".$form['daftar_id']['value']; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>')">
                        <i class="la la-paperclip"></i>
                        Rujukan
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="m-portlet__body">
        <div class="tab-content">
            <div class="tab-pane active show" id="m_tabs_1_1" role="tabpanel">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> Info!
                            Pilih Sisi gigi, Diagnosa dan Terapi selanjutnya pilih elemen gigi pada odontogram
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group row">
                                    <?php
                                    echo form_label($form['oa_sisi_gigi']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                    echo '<div class="col-sm-12">';
                                    echo form_dropdown($form['oa_sisi_gigi']['name']
                                            , $form['oa_sisi_gigi']['data']
                                            , $form['oa_sisi_gigi']['value']
                                            , $form['oa_sisi_gigi']['attr']);
                                    echo form_error('oa_sisi_gigi', '<div class="note">', '</div>');
                                    echo '</div>';
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group row">
                                    <?php
                                    echo form_label($form['oa_diag_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                    echo '<div class="col-sm-12">';
                                    echo form_dropdown($form['oa_diag_id']['name']
                                            , $form['oa_diag_id']['data']
                                            , $form['oa_diag_id']['value']
                                            , $form['oa_diag_id']['attr']);
                                    echo form_error('oa_diag_id', '<div class="note">', '</div>');
                                    echo '</div>';
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group row">
                                    <?php
                                    echo form_label($form['oa_trp_gigi_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                    echo '<div class="col-sm-12">';
                                    echo form_dropdown($form['oa_trp_gigi_id']['name']
                                            , $form['oa_trp_gigi_id']['data']
                                            , $form['oa_trp_gigi_id']['value']
                                            , $form['oa_trp_gigi_id']['attr']);
                                    echo form_error('oa_trp_gigi_id', '<div class="note">', '</div>');
                                    echo '</div>';
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <center>
                            <div id="odontogram-awal"></div>
                            <hr>
                                <button type="button" class="btn btn-outline-primary m-btn--pill btn-sm btn-all-element">
                                    Semua Elemen Gigi
                                </button>
                        </center>
                    </div>
                    <div class="col-lg-12">
                        <table class="table table-sm table-striped- table-bordered table-hover table-checkable table-odon-awal">
                            <thead>
                                <tr>
                                    <th style="min-width: 10px;width: 10px;text-align: center;">
                                        No.
                                    </th>
                                    <th style="width: 100px;text-align: center;">Elemen Gigi</th>
                                    <th style="width: 100px;text-align: center;">Sisi Gigi</th>
                                    <th style="width: 120px;text-align: center;">Diagnosa</th>
                                    <th style="text-align: center;">Terapi</th>
                                    <th style="width: 80px;text-align: center;">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>ID</th>
                                    <th>Elemen Gigi</th>
                                    <th>Sisi Gigi</th>
                                    <th>Diagnosa</th>
                                    <th>Terapi</th>
                                    <th>ID</th>
                                </tr>
                            </tfoot>
                            <tbody></tbody>
                        </table> 
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm btn-batal">
                Selesai Tindakan
            </button>
        </div>
    </div>
</div>
<?php
    echo form_close();
?>
<script defer src="<?= base_url('assets/custom/odontogram/knockout-2.0.0.js'); ?>"></script>
<script defer src="<?= base_url('assets/custom/odontogram/jquery.svg.min.js'); ?>"></script>
<script defer src="<?= base_url('assets/custom/odontogram/jquery.svggraph.min.js'); ?>"></script> 
<script defer src="<?= base_url('assets/custom/odontogram/odontogram-awal.js?ver=1.1'); ?>"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $(".btn-batal").click(function () {
            swal({
                title: "Konfirmasi Selesai Tindakan",
                text: "Apakah tindakan terhadap pasien sudah selesai ?",
                type: "info",
                showCancelButton: true,
                confirmButtonColor: "#c9302c",
                confirmButtonText: "Ya, Lanjutkan",
                cancelButtonText: "Tidak, Batalkan"
            }).then(
                    (result) => {
                if (result.value) {
                    var daftar_id = $("#daftar_id").val();
                    $.ajax({
                        type: "POST",
                        url: "<?= site_url('trn_poli_sp/submit_selesai_tindakan'); ?>",
                        data: {
                            "id": daftar_id
                            , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
                        },
                        success: function (resp) {
                            var obj = jQuery.parseJSON(resp);
                            update_csrf(obj);
                            if (obj.state === "1") {
                                load_url('<?= $reload; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>');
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
        });

        $('#odontogram-awal').svg({
            settings: {width: '620px', height: '280px'}
        });

        renderSvgOdonAwal();

        $("#oa_sisi_gigi").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_sisi_gigi'); ?>",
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
            placeholder: 'Pilih Sisi Gigi ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $("#oa_diag_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_diag'); ?>",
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
            placeholder: 'Pilih Diagnosis ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $("#oa_trp_gigi_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_trp_gigi'); ?>",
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
            placeholder: 'Pilih Terapi Gigi ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $(".btn-all-element").click(function () {
            submit_odon_awal('ALL', '-', 0, 0);
        });
        // Tabel odontogram awal Start

        var column_list_odon_awal = [
            {"data": "urut",
                render: $.fn.dataTable.render.text()
            },
            {"data": "elemen_gigi",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_sisi_gigi",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_diag",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_trp_gigi",
                render: $.fn.dataTable.render.text()
            },
            {"data": "id",
                render: function (data, type, row) {
                    var btn = '<center>' +
                            '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                            ' href="javascript:void(0);" onclick="delete_odontogram_awal(' + data + ');">' +
                            '<i class="fa fa-trash"></i>' +
                            '</a>' +
                            '</center>';
                    return btn;
                }
            }
        ];

        var column_def_odon_awal = [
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

        table_odon_awal = $('.table-odon-awal').DataTable({
            "bProcessing": true,
            "bServerSide": true,
            "lengthMenu": [[5, 10, -1], [5, 10, "All"]],
            "columnDefs": column_def_odon_awal,
            "columns": column_list_odon_awal,
            "ordering": false,
            "fnServerParams": function (aoData) {
                aoData.push({"name": $('meta[name=csrf]').attr("id")
                    , "value": $('meta[name=csrf]').attr("content")});
                aoData.push({"name": "psn_id"
                    , "value": "<?= @$psn[0]['psn_id']; ?>"});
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
                if (aData.debet !== aData.kredit)
                {
                    $('td', nRow).css('background-color', '#f4516c');
                    $('td', nRow).css('font-weight', 'bold');
                }
            },
            "sAjaxSource": "<?= site_url('trn_poli_sp/json_odon_awal'); ?>",
            "sDom": "<'row'<'col-sm-6' l><'col-sm-6 text-right'> r> t <'row'<'col-sm-6' i><'col-sm-6 text-right'>> ",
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

        $('.table-odon-awal').tooltip({
            selector: "[data-toggle=tooltip]",
            container: "body"
        });

        $('.table-odon-awal tfoot th').each(function () {
            var title = $('.table-odon-awal tfoot th').eq($(this).index()).text();
            if (title !== "Aksi" && title !== "ID") {
                $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
            } else {
                $(this).html('');
            }
        });

        table_odon_awal.columns().every(function () {
            var that = this;
            $('input', this.footer()).on('keyup change', function (ev) {
                that
                        .search(this.value)
                        .draw();
            });
        });
        // Tabel odontogram awal End
    });

    // Fungsi odontogram awal Start
    function submit_odon_awal(elemen_gigi, posisi, x, y) {
        var sisi_gigi = $("#oa_sisi_gigi").val();
        var diag_id = $("#oa_diag_id").val();
        var trp_gigi_id = $("#oa_trp_gigi_id").val();
        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_poli_sp/submit_odon_awal'); ?>",
            data: {
                "psn_id": "<?= @$psn[0]['psn_id']; ?>"
                , "diag_id": diag_id
                , "sisi_gigi": sisi_gigi
                , "trp_gigi_id": trp_gigi_id
                , "elemen_gigi": elemen_gigi
                , "posisi": posisi
                , "x": x
                , "y": y
                , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
            },
            success: function (resp) {
                var obj = jQuery.parseJSON(resp);
                update_csrf(obj);
                if (obj.state === "1") {
                    $('#oa_sisi_gigi').val(null).trigger('change');
                    $('#oa_diag_id').val(null).trigger('change');
                    $('#oa_trp_gigi_id').val(null).trigger('change');
                    renderSvgOdonAwal();
                    table_odon_awal.ajax.reload();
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

    function delete_odontogram_awal(id) {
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
                    url: "<?= site_url('trn_poli_sp/delete_odontogram_awal'); ?>",
                    data: {
                        "id": id
                        , "stat": "delete"
                        , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
                    },
                    success: function (resp) {
                        var obj = jQuery.parseJSON(resp);
                        update_csrf(obj);
                        if (obj.state === "1") {
                            $('#oa_sisi_gigi').val(null).trigger('change');
                            $('#oa_diag_id').val(null).trigger('change');
                            $('#oa_trp_gigi_id').val(null).trigger('change');
                            renderSvgOdonAwal();
                            table_odon_awal.ajax.reload();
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
    // Fungsi odontogram awal End

</script>