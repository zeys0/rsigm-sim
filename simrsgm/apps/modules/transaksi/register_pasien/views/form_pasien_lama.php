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
echo form_open($submit_lama, $attributes);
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
                    <div class="alert alert-info">
                        <b><i class="fa fa-warning"></i> Perhatian!</b>
                        Untuk pencarian pasien lama, silahkan masukkan Nomor RM atau Nama Pasien
                    </div>
                    <div class="m-portlet m-portlet--tabs">
                        <div class="m-portlet__head">
                            <div class="m-portlet__head-tools">
                                <ul class="nav nav-tabs m-tabs-line m-tabs-line--primary m-tabs-line--2x" role="tablist">
                                    <li class="nav-item m-tabs__item">
                                        <a class="nav-link m-tabs__link active" data-toggle="tab" href="#m_tabs_1_4" role="tab">
                                            <i class="la la-medkit"></i>
                                            Pelayanan Pasien
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="m-portlet__body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="m_tabs_1_4" role="tabpanel">
                                    <!-- Data Pelayanan Pasien-->
                                    <div class="row">              
                                        <div class="col-lg-8">
                                            <div class="form-group row">
                                                <?php
                                                echo form_input($form['id']);
                                                echo form_input($form['kd']);
                                                echo form_label($form['psn_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_dropdown($form['psn_id']['name']
                                                        , $form['psn_id']['data']
                                                        , $form['psn_id']['value']
                                                        , $form['psn_id']['attr']);
                                                echo form_error('psn_id', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>              
                                        <div class="col-lg-4">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['stat_tracer']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_dropdown($form['stat_tracer']['name']
                                                        , $form['stat_tracer']['data']
                                                        , $form['stat_tracer']['value']
                                                        , $form['stat_tracer']['attr']);
                                                echo form_error('stat_tracer', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>       
                                        <div class="col-lg-12">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['askes_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_dropdown($form['askes_id']['name']
                                                        , $form['askes_id']['data']
                                                        , $form['askes_id']['value']
                                                        , $form['askes_id']['attr']);
                                                echo form_error('askes_id', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>       
                                        <div class="col-lg-12">
                                            <div class="form-group row no-askes">
                                                <?php
                                                echo form_label($form['no_askes']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_input($form['no_askes']);
                                                echo form_error('no_askes', '<div class="note">', '</div>');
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
                    <div class="col-md-4">
                        <a href="javascript:void(0);" target="_blank" class="btn btn-block btn-primary btn-fd-pasien">
                            <i class="fa fa-file"></i> Form Pendaftaran Pasien
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="javascript:void(0);" target="_blank" target="_blank" class="btn btn-block btn-success btn-kartu-pasien">
                            <i class="fa fa-credit-card"></i> Kartu Pasien
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="javascript:void(0);" target="_blank" class="btn btn-block btn-secondary btn-lbl-pasien">
                            <i class="fa fa-tags"></i> Label Pasien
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
    $(document).ready(function () {
        $(".btn-batal").click(function () {
            load_url('<?= $reload; ?>', '<?= $msg_main; ?>', '<?= $msg_detail; ?>');
        });

        $('#form-modal-pasien').on('hidden.bs.modal', function (e) {
            load_url('<?= $reload; ?>', '<?= $msg_main; ?>', '<?= $msg_detail; ?>');
        });

        $("#psn_id").select2({
            ajax: {
                url: "<?= site_url('register_pasien/get_m_psn'); ?>",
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
            placeholder: 'Masukkan No. RM / Nama Pasien ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 3,
            templateResult: format_nama_pasien, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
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
                        not_in: "2" // Pengecualian data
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
            $('#peg_id').val(null).trigger('change');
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
            $('#peg_id').val(null).trigger('change');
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

        var psn_id = "<?= @$val['psn_id']; ?>";
        var poli_id = "<?= @$val['poli_id']; ?>";
        var poli_center_id = "<?= @$val['poli_center_id']; ?>";
        var poli_dept_id = "<?= @$val['poli_dept_id']; ?>";
        var bng_id = "<?= @$val['bng_id']; ?>";
        var peg_id = "<?= @$val['peg_id']; ?>";
        if(!psn_id){
            psn_id = "<?=@$id_pasien_lama?>";
        }
        
        if (psn_id) {
            var psn_idSelect = $('#psn_id');
            $.ajax({
                url: "<?= site_url('register_pasien/get_m_psn'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    psn_id: psn_id
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                psn_idSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                psn_idSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }

        if (poli_id) {
            var poli_idSelect = $('#poli_id');
            $.ajax({
                url: "<?= site_url('r_data/get_m_poli'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    poli_id: poli_id
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                poli_idSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                poli_idSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }

        if (poli_center_id) {
            var poli_center_idSelect = $('#poli_center_id');
            $.ajax({
                url: "<?= site_url('r_data/get_m_poli_center'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    poli_id: poli_id,
                    poli_center_id: poli_center_id
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                poli_center_idSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                poli_center_idSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }

        if (poli_dept_id) {
            var poli_dept_idSelect = $('#poli_dept_id');
            $.ajax({
                url: "<?= site_url('r_data/get_m_poli_dept'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    poli_dept_id: poli_dept_id,
                    poli_center_id: poli_center_id
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                poli_dept_idSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                poli_dept_idSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }

        if (bng_id) {
            var bng_idSelect = $('#bng_id');
            $.ajax({
                url: "<?= site_url('r_data/get_m_bng'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    bng_id: bng_id,
                    poli_id: poli_id
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                bng_idSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                bng_idSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }

        if (peg_id) {
            var peg_idSelect = $('#peg_id');
            $.ajax({
                url: "<?= site_url('register_pasien/get_m_peg'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    peg_id: peg_id,
                    poli_id: poli_id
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
        }

        $(".pj-lain").hide();
        $(".no-askes").hide();

        $("#askes_id").change(function () {
            if ($(this).val() !== "1") {
                $(".no-askes").show('fast');
                $(".no-askes").attr('required', 'required');
            } else {
                $(".no-askes").hide('fast');
                $(".no-askes").attr('required', 'required');
            }
        });

        if ($("#askes_id").val() !== "1") {
            $(".no-askes").show('fast');
            $(".no-askes").attr('required', 'required');
        } else {
            $(".no-askes").hide('fast');
            $(".no-askes").attr('required', 'required');
        }

        $("#pj_stat").change(function () {
            if ($(this).val() === "Lainnya") {
                $(".pj-lain").show('fast');
                $(".pj-lain").attr('required', 'required');
            } else {
                $(".pj-lain").hide('fast');
                $(".pj-lain").attr('required', 'required');
            }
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
                        $(".btn-fd-pasien").attr("href", "<?= site_url("register_pasien/rpt_fd_pasien/"); ?>" + obj.reg_id);
                        $(".btn-kartu-pasien").attr("href", "<?= site_url("register_pasien/rpt_kartu_pasien/"); ?>" + obj.reg_id);
                        $(".btn-lbl-pasien").attr("href", "<?= site_url("register_pasien/rpt_lbl_pasien/"); ?>" + obj.reg_id);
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



    function format_nama_pasien(repo) {
        if (repo.loading)
            return "Mencari data ... ";


        var markup = "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__meta'>" +
                "<div class='select2-result-repository__title'><b style='font-size: 14px;'>" + repo.text + "</b></div>";

        if (repo.almt) {
            markup += "<div class='select2-result-repository__description'> <i class=\"fa fa-file\"></i> " + repo.kd + " | <i class=\"fa fa-map-marker\"></i> " + repo.almt + "</div>";
        }

        markup += "<div class='select2-result-repository__statistics'>" +
                "<div class='select2-result-repository__forks'><i class=\"fa fa-tag\"></i> " + repo.tmp_lhr + " | <i class=\"fa fa-calendar\"></i> " + repo.tgl_lhr + "</div>" +
                "</div>" +
                "</div>" +
                "</div>";
        return markup;
    }
</script>