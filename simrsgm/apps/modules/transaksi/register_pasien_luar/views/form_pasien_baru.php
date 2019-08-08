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
    , 'name' => 'form_add');
echo form_open($submit_baru, $attributes);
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
                    <div class="alert alert-warning">
                        <b><i class="fa fa-warning"></i> Perhatian!</b>
                        Untuk pasien baru, harap diisikan data secara benar dan lengkap!
                    </div>
                    <div class="m-portlet m-portlet--tabs">
                        <div class="m-portlet__head">
                            <div class="m-portlet__head-tools">
                                <ul class="nav nav-tabs m-tabs-line m-tabs-line--primary m-tabs-line--2x" role="tablist">
                                    <li class="nav-item m-tabs__item">
                                        <a class="nav-link m-tabs__link active" data-toggle="tab" href="#m_tabs_1_1" role="tab">
                                            <i class="la la-user"></i>
                                            Data Pribadi Pasien
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="m-portlet__body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="m_tabs_1_1" role="tabpanel">
                                    <!-- Data Pribadi Pasien-->
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group row">
                                                <?php
                                                echo form_input($form['id']);
                                                echo form_label($form['nm']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_input($form['nm']);
                                                echo form_error('nm', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                                <div class="tt-menu tt-pasien" style="position: absolute;z-index: 100; display: none; 
                                                     border-radius: 0px;top: 75px;background-color: #fff;">
                                                    <div class="tt-dataset tt-dataset-states" style="max-height: 400px;overflow-y: auto;">
                                                        <div class="col-lg-12">
                                                            <label class="m--font-boldest">Pasien Yang Terdaftar</label>
                                                            <div class="table-pasien table-responsive" style="min-width: 300px;max-width: 800px;">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-danger btn-sm btn-menu-tutup">Tutup</button>
                                                    </div>
                                                </div>                                                
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['kel_psn_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_dropdown($form['kel_psn_id']['name']
                                                        , $form['kel_psn_id']['data']
                                                        , $form['kel_psn_id']['value']
                                                        , $form['kel_psn_id']['attr']);
                                                echo form_error('kel_psn_id', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['klmn']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_dropdown($form['klmn']['name']
                                                        , $form['klmn']['data']
                                                        , $form['klmn']['value']
                                                        , $form['klmn']['attr']);
                                                echo form_error('klmn', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['tmp_lhr']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_input($form['tmp_lhr']);
                                                echo form_error('tmp_lhr', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <div class="form-group row">
                                                        <?php
                                                        echo form_label($form['tgl_lhr']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                        echo '<div class="col-sm-12">';
                                                        echo form_input($form['tgl_lhr']);
                                                        echo form_error('tgl_lhr', '<div class="note">', '</div>');
                                                        echo '</div>';
                                                        ?>
                                                    </div>
                                                </div>
                                                <div class="col-lg-9">
                                                    <div class="form-group row">
                                                        <?php
                                                        echo form_label("Usia Pasien", '', array('class' => 'col-sm-12 col-form-label',));
                                                        echo '<div class="col-sm-12">';
                                                        echo '<div class="input-group input-group-sm">';
                                                        echo form_input($form['thn_psn']);
                                                        echo '<div class="input-group-append">';
                                                        echo '<span class="input-group-text">Th.</span>';
                                                        echo '</div>';
                                                        echo form_input($form['bln_psn']);
                                                        echo '<div class="input-group-append">';
                                                        echo '<span class="input-group-text">Bln.</span>';
                                                        echo '</div>';
                                                        echo form_input($form['tgl_psn']);
                                                        echo '<div class="input-group-append">';
                                                        echo '<span class="input-group-text">Hari</span>';
                                                        echo '</div>';
                                                        echo form_error('vs_respiration', '<div class="note">', '</div>');
                                                        echo '</div>';
                                                        echo '</div>';
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['telp']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_input($form['telp']);
                                                echo form_error('telp', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['almt']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_textarea($form['almt']);
                                                echo form_error('almt', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['nm_instansi']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_input($form['nm_instansi']);
                                                echo form_error('nm_instansi', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['nm_pengirim']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_input($form['nm_pengirim']);
                                                echo form_error('nm_pengirim', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['poli_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_dropdown($form['poli_id']['name']
                                                        , $form['poli_id']['data']
                                                        , $form['poli_id']['value']
                                                        , $form['poli_id']['attr']);
                                                echo form_error('poli_id', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['poli_center_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_dropdown($form['poli_center_id']['name']
                                                        , $form['poli_center_id']['data']
                                                        , $form['poli_center_id']['value']
                                                        , $form['poli_center_id']['attr']);
                                                echo form_error('poli_center_id', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['poli_dept_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_dropdown($form['poli_dept_id']['name']
                                                        , $form['poli_dept_id']['data']
                                                        , $form['poli_dept_id']['value']
                                                        , $form['poli_dept_id']['attr']);
                                                echo form_error('poli_dept_id', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['bng_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_dropdown($form['bng_id']['name']
                                                        , $form['bng_id']['data']
                                                        , $form['bng_id']['value']
                                                        , $form['bng_id']['attr']);
                                                echo form_error('bng_id', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['peg_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_dropdown($form['peg_id']['name']
                                                        , $form['peg_id']['data']
                                                        , $form['peg_id']['value']
                                                        , $form['peg_id']['attr']);
                                                echo form_error('peg_id', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm btn-batal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-outline-success m-btn--pill btn-sm">
                            Simpan
                        </button>
                    </div>
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
        <!--/.col-->
    </div>
</div>

<!-- Form Modal -->
<div class="modal fade" id="form-modal-pasien" role="dialog" data-backdrop="static" aria-labelledby="form-modal" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" style="font-size: 18px;">
                    PASIEN
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <a href="javascript:void(0);" target="_blank" class="btn btn-block btn-primary btn-radiologi-pasien">
                            <i class="fa fa-file"></i> Cetak Formulir Radiologi
                        </a>
                    </div>
                </div>
                <br>    
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm" data-dismiss="modal" aria-label="Close">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    var ajaxActionPasien;
    $(document).ready(function () {
        $(".btn-batal").click(function () {
            load_url('<?= $reload; ?>', '<?= $msg_main; ?>', '<?= $msg_detail; ?>');
        });

        $('#form-modal-pasien').on('hidden.bs.modal', function (e) {
            load_url('<?= $reload; ?>', '<?= $msg_main; ?>', '<?= $msg_detail; ?>');
        });

        $(".form-jabatan").hide();

        $("#tgl_lhr").inputmask("dd-mm-yyyy", {
            autoUnmask: !0
        });

        $("#poli_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_poli'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        page: params.page,
                        not_in: "2, 5", // Pengecualian data
                        tipe: "semua" // Semua = Akan menampilkan seluruh poli dan instalasi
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
            placeholder: 'Masukkan Poli ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $('#poli_id').on('select2:select', function (e) {
            $('#poli_center_id').val(null).trigger('change');
            $('#poli_dept_id').val(null).trigger('change');
            $('#bng_id').val(null).trigger('change');
//            $('#peg_id').val(null).trigger('change');
            var kel_psn = $("#kel_psn_id option:selected").text();
            var peg_idSelect = $('#peg_id');
            $.ajax({
                url: "<?= site_url('register_pasien/get_m_peg'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    peg_id: "456"
                    , kel_psn: kel_psn
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                peg_idSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                peg_idSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });

        });

        $("#poli_center_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_poli_center'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        poli_id: $("#poli_id").val(),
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
            placeholder: 'Masukkan Poli Center ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $('#poli_center_id').on('select2:select', function (e) {
            $('#poli_dept_id').val(null).trigger('change');
            $('#bng_id').val(null).trigger('change');
//            $('#peg_id').val(null).trigger('change');
        });

        $("#poli_dept_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_poli_dept'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        poli_center_id: $("#poli_center_id").val(),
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
            placeholder: 'Masukkan Poli Departemen ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $("#bng_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_bng'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        poli_id: $("#poli_id").val(),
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
            placeholder: 'Masukkan Bangsal ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $("#peg_id").select2({
            ajax: {
                url: "<?= site_url('register_pasien/get_m_peg'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        poli_id: $("#poli_id").val(),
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
            placeholder: 'Masukkan Nama Dokter ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $("#peg_id").select2({
            ajax: {
                url: "<?= site_url('register_pasien_luar/get_m_peg'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        poli_id: $("#poli_id").val(),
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
            placeholder: 'Masukkan Nama Dokter ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $('#tgl_lhr').on("changeDate", function (e) {
            hitung_usia();
        });

        $('#tgl_lhr').blur(function () {
            hitung_usia();
        });

        $('#thn_psn').keyup(function () {
            hitung_tgl_lhr();
        });

        $('#bln_psn').keyup(function () {
            hitung_tgl_lhr();
        });

        $('#tgl_psn').keyup(function () {
            hitung_tgl_lhr();
        });

        $('#thn_psn').blur(function () {
            hitung_tgl_lhr();
        });

        $('#bln_psn').blur(function () {
            hitung_tgl_lhr();
        });

        $('#tgl_psn').blur(function () {
            hitung_tgl_lhr();
        });

        $("#nm").keyup(function () {
            if ($(this).val() !== "") {
                get_m_psn_terdaftar();
            }
        });

        $("#nm").focus(function () {
            if ($(this).val() !== "") {
                get_m_psn_terdaftar();
            }
        });

        $(".btn-menu-tutup").click(function () {
            $(".tt-pasien").css("display", "none");
        });

        $("#form_add").on("submit", function (event) {
            event.preventDefault();
            var input = $(this).serialize();
            var submit = $(this).attr('action');
            $.ajax({
                type: "POST",
                url: submit,
                data: input,
                success: function (resp) {
                    var obj = jQuery.parseJSON(resp);
                    update_csrf(obj);
                    if (obj.state === "1") {
                        $("#form-modal-pasien").modal({
                            "show": true
                        });
                        $(".btn-radiologi-pasien").attr("href", "<?= site_url("register_pasien_luar/rpt_radiologi_pasien/"); ?>" + obj.reg_id);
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

    function get_m_psn_terdaftar() {
        var nm = $("#nm").val();
        if (nm.length >= 3) {
            if (ajaxActionPasien && ajaxActionPasien.readyState != 4) {
                ajaxActionPasien.abort();
            }
            ajaxActionPasien = $.ajax({
                type: "GET",
                url: "<?= site_url('register_pasien_luar/get_m_psn_terdaftar'); ?>",
                data: {"nm": nm},
                beforeSend: function () {
                    $(".tt-pasien").css("display", "block");
                    $(".table-pasien").html('<i class="fa fa-refresh fa-spin input-loading-namapasien"></i>');
                },
                success: function (resp) {
                    if (resp === '-') {
                        $(".tt-pasien").css("display", "none");
                    } else {
                        $(".tt-pasien").css("display", "block");
                        $(".table-pasien").html(resp);
                    }
                },
                //timeout : 3000,
                error: function (event, textStatus, errorThrown) {
                    if (textStatus !== "abort") {
                        toast('Error Message: ' + textStatus + ' , HTTP Error: ' + errorThrown, 'Error', 'error');
                    }
                }
            });
        } else {
            $(".tt-pasien").css("display", "none");
        }
    }

    function hitung_tgl_lhr() {
        $("#tgl_lhr").val("");
        var tgl_lhr = set_date($('#thn_psn').val(), $('#bln_psn').val(), $('#tgl_psn').val());
        $("#tgl_lhr").val(tgl_lhr);
    }

    function hitung_usia() {
        var tgl_lhr = $("#tgl_lhr").val();
        var dd = tgl_lhr.substring(0, 2);
        var mm = tgl_lhr.substring(2, 4);
        var yyyy = tgl_lhr.substring(4, 8);
        var datepasien = yyyy + '' + mm + '' + dd;

        var today = new Date();
        var tdd = today.getDate();
        var tmm = today.getMonth() + 1; //January is 0!
        var tyyyy = today.getFullYear();
        var vtoday = tyyyy + '' + tmm + '' + tdd;

        if (datepasien >= vtoday) {
            alert("Tanggal Pasien Tidak Valid!");
            $("#tgl_lhr").val("").focus();
            return false;
        }
        $.ajax({
            type: "GET",
            url: "<?= site_url('register_pasien_luar/hitung_usia'); ?>",
            data: {
                "tgl_lhr": format_mask_tgl(tgl_lhr)
            },
            success: function (resp) {
                var obj = jQuery.parseJSON(resp);
                if (obj) {
                    $('#thn_psn').val(obj[0]);
                    $('#bln_psn').val(obj[1]);
                    $('#tgl_psn').val(obj[2]);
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