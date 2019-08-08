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
                    <div class="m-portlet__head-tools">
                        <ul class="m-portlet__nav">
                            <li class="m-portlet__nav-item">

                            </li>
                        </ul>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <?php
                    $attributes = array(
                        'role' => 'form'
                        , 'id' => 'form_add'
                        , 'name' => 'form_add');
                    echo form_open($submit, $attributes);
                    ?>
                    <div class="row">        
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['ref_kd']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_input($form['ref_kd']);
                                                echo form_error('ref_kd', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['tgl_trn']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_input($form['tgl_trn']);
                                                echo form_error('tgl_trn', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['krm_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_dropdown($form['krm_id']['name'], $form['krm_id']['data']
                                                        , $form['krm_id']['value'], $form['krm_id']['attr']);
                                                echo form_error('krm_id', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <?php
                                                echo form_label($form['trm_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_dropdown($form['trm_id']['name'], $form['trm_id']['data']
                                                        , $form['trm_id']['value'], $form['trm_id']['attr']);
                                                echo form_error('trm_id', '<div class="note">', '</div>');
                                                echo '</div>';
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group row">
                                        <?php
                                        echo form_label($form['ket']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                        echo '<div class="col-sm-12">';
                                        echo form_textarea($form['ket']);
                                        echo form_error('ket', '<div class="note">', '</div>');
                                        echo '</div>';
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="m-divider">
                                <span></span>
                                <span>-</span>
                                <span></span>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group row">
                                <?php
                                echo form_input($form['id']);
                                echo form_input($form['trn_dt_id']);
                                echo form_label($form['brg_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo form_dropdown($form['brg_id']['name'], $form['brg_id']['data']
                                        , $form['brg_id']['value'], $form['brg_id']['attr']);
                                echo form_error('brg_id', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group row">
                                <?php
                                echo form_label($form['tgl_exp']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo form_input($form['tgl_exp']);
                                echo form_error('tgl_exp', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3" style="display: none;">
                            <div class="form-group row">
                                <?php
                                echo form_label($form['batch']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo form_input($form['batch']);
                                echo form_error('batch', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group row">
                                <?php
                                echo form_label($form['sat_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo form_dropdown($form['sat_id']['name'], $form['sat_id']['data']
                                        , $form['sat_id']['value'], $form['sat_id']['attr']);
                                echo form_error('sat_id', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div>

                        <div class="col-md-3">    
                            <div class="form-group">
                                <?php
                                echo form_label($form['qty']['placeholder']
                                        , 'qty', array('class' => 'col-form-label',));
                                echo '<div class="input-group input-group-sm">';
                                echo form_input($form['qty']);
                                echo '<span class="input-group-append ">';
                                echo form_button(array('name' => 'btn-tambah-barang',
                                    'id' => 'btn-tambah-barang',
                                    'value' => 'add',
                                    'type' => 'button',
                                    'class' => 'btn btn-outline-info',
                                    'content' => '<i class="fa fa-plus"></i>'));
                                echo form_button(array('name' => 'btn-reset-barang',
                                    'id' => 'btn-reset-barang',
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

                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-hover dataTable table-sm">
                                    <thead>
                                        <tr>
                                            <th style="width: 10px;text-align: center;">No.</th>
                                            <th style="width: 10px;text-align: center;">Kode</th>
                                            <th style="text-align: center;">Nama Barang</th>
                                            <th style="width: 10px;text-align: center;">Batch</th>
                                            <th style="width: 80px;text-align: center;">Tgl Exp.</th>
                                            <th style="width: 10px;text-align: center;">Jumlah</th>
                                            <th style="width: 10px;text-align: center;">Satuan</th>
                                            <th style="width: 50px;text-align: center;"><i class="fa fa-th"></i></th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>No.</th>
                                            <th>Kode</th>
                                            <th>Nama Barang</th>
                                            <th>Batch</th>
                                            <th>Tgl Exp.</th>
                                            <th>Jumlah</th>
                                            <th>Satuan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </tfoot>
                                    <tbody></tbody>
                                </table> 
                            </div>                   
                            <hr>
                        </div>

                        <div class="col-lg-12">
                            <button type="button" class="btn btn-outline-primary btn-sm m-btn--pill btn-simpan-transaksi">
                                <i class="fa fa-save"></i>
                                Simpan Transaksi
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm m-btn--pill btn-batal-transaksi">
                                <i class="fa fa-times-circle"></i>
                                Batalkan Transaksi
                            </button>  
                            <a class="btn btn-outline-success btn-sm m-btn--pill" href="#" data-toggle="modal"
                               data-title="Daftar Pembelian" data-post-id=""
                               data-action-url="trn_beli/list_data"
                               data-width="90%"
                               data-target="#form-modal">
                                <i class="fa fa-th-list"></i>
                                Daftar Pembelian
                            </a>   
                        </div>
                    </div> 
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
        <!--/.col-->
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        table_penjualan = $('.dataTable').DataTable({
            "bProcessing": true,
            "bServerSide": false,
            "bPaginate": false,
            "bLengthChange": false,
            "columnDefs": [
                {"orderable": false, "targets": 7}
            ],
            "pagingType": "simple",
            //"sAjaxSource": "",
            "sDom": "<'row'<'col-sm-6'l><'col-sm-6 text-right'>r> t <'row'<'col-sm-6'i><'col-sm-6 text-right'p>> ",
            "oLanguage": {
                "sProcessing": "<i class=\"fa fa-refresh fa-spin\"></i> Silahkan tunggu..."
            }
        });

        $('.dataTable').tooltip({
            selector: "[data-toggle=tooltip]",
            container: "body"
        });

        $('.dataTable tfoot th').each(function () {
            var title = $('.dataTable tfoot th').eq($(this).index()).text();
            if (title !== "Aksi" && title !== "No.") {
                $(this).html('<input type="text" class="form-control form-control-sm " style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
            } else {
                $(this).html('');
            }
        });

        table_penjualan.columns().every(function () {
            var that = this;
            $('input', this.footer()).on('keyup change', function (ev) {
                //if (ev.keyCode == 13) { //only on enter keypress (code 13)
                that
                        .search(this.value)
                        .draw();
                //}
            });
        });

        $("#qty").on("keyup", function (e) {

        });

        $("#btn-tambah-barang").click(function () {
            update_list();
        });

        $("#btn-reset-barang").click(function () {
            reset_form_barang();
        });

        $(".btn-simpan-transaksi").click(function () {
            simpan_transaksi();
        });

        $(".btn-batal-transaksi").click(function () {
            hapus_transaksi();
        });

        cek_transaksi();

        $('#krm_id').select2({
            placeholder: 'Pencarian Lokasi',
            dropdownAutoWidth: false,
            width: 'resolve',
            ajax: {
                url: "<?= site_url('r_data/get_m_lks'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 500,
                data: function (params) {
                    var query = {
                        id: "1",
                        page: params.page
                    };
                    return query;
                },
                processResults: function (data, params) {
                    update_csrf(data);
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
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            minimumResultsForSearch: 10,
            templateResult: format_lokasi, // omitted for brevity, see the source of this page
            templateSelection: format_lokasi_terpilih // omitted for brevity, see the source of this page
        });
        var krm_id_select = $('#krm_id');
        $.ajax({
            url: "<?= site_url('r_data/get_m_lks'); ?>",
            type: 'get',
            dataType: 'json',
            delay: 250,
            data: {
                id: "1"
            }
        }).then(function (data) {
            // create the option and append to Select2
            var option = new Option(data.items[0].text, data.items[0].id, true, true);
            krm_id_select.append(option).trigger('change');

            // manually trigger the `select2:select` event
            krm_id_select.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });

        $('#trm_id').select2({
            placeholder: 'Pencarian Pelanggan',
            dropdownAutoWidth: false,
            width: 'resolve',
            ajax: {
                url: "<?= site_url('r_data/get_m_psn'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 500,
                data: function (params) {
                    var query = {
                        q: params.term,
                        page: params.page
                    };
                    return query;
                },
                processResults: function (data, params) {
                    update_csrf(data);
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
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 3,
            minimumResultsForSearch: 10,
            templateResult: format_pelanggan, // omitted for brevity, see the source of this page
            templateSelection: format_pelanggan_terpilih // omitted for brevity, see the source of this page
        });

        var trm_id_select = $('#trm_id');
        $.ajax({
            url: "<?= site_url('r_data/get_m_psn'); ?>",
            type: 'get',
            dataType: 'json',
            delay: 250,
            data: {
                kd: "18-10-023683"
            }
        }).then(function (data) {
            // create the option and append to Select2
            var option = new Option(data.items[0].text, data.items[0].id, true, true);
            trm_id_select.append(option).trigger('change');

            // manually trigger the `select2:select` event
            trm_id_select.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });

        $("#brg_id").select2({
            placeholder: 'Pencarian Barang',
            dropdownAutoWidth: false,
            width: 'resolve',
            ajax: {
                url: "<?= site_url('r_data/get_m_brg'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 500,
                data: function (params) {
                    var query = {
                        q: params.term,
                        page: params.page || 1,
                        limit: 10
                    };
                    return query;
                },
                processResults: function (data, params) {
                    update_csrf(data);
                    params.page = params.page || 1;

                    return {
                        results: data.items,
                        pagination: {
                            more: (params.page * 5) < data.total_count
                        }
                    };
                },
                cache: true
            },
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_barang, // omitted for brevity, see the source of this page
            templateSelection: format_barang_terpilih // omitted for brevity, see the source of this page
        });

        $("#sat_id").select2({
            placeholder: 'Satuan Barang',
            dropdownAutoWidth: false,
            width: 'resolve',
            ajax: {
                url: "<?= site_url('r_data/get_m_sat_trn'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 500,
                data: function (params) {
                    var query = {
                        q: params.term,
                        brg_id: $("#brg_id").val(),
                        page: params.page || 1,
                        limit: 10
                    };
                    return query;
                },
                processResults: function (data, params) {
                    update_csrf(data);
                    params.page = params.page || 1;

                    return {
                        results: data.items,
                        pagination: {
                            more: (params.page * 5) < data.total_count
                        }
                    };
                },
                cache: true
            },
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0
        });

        $('#brg_id').on('select2:select', function (e) {
            $('#sat_id').val(null).trigger('change');
            cek_exp_date();
            $("#stok").val('');
        });

        $('#sat_id').on('select2:select', function (e) {
            
        });

        $('#sat_id').on('select2:opening', function (e) {
            $('#sat_id').val(null).trigger('change');
        });
    });

    function cek_exp_date() {
        var brg_id = $("#brg_id").val();
        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_jual/cek_exp_date'); ?>",
            data: {
                "brg_id": brg_id
                , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
            },
            success: function (resp) {
                var obj = jQuery.parseJSON(resp);
                update_csrf(obj);
                if (obj.data) {
                    $("#tgl_exp").val(obj.data.tgl_exp);
                }
            },
            error: function (event, textStatus, errorThrown) {
                swal({
                    title: "Kesalahan!",
                    html: 'Pesan: Tidak dapat menerima token, halaman akan di reload',
                    type: "info"
                }).then((result) => {
                    if (result.value) {

                    }
                });
            }
        });
    }


    function cek_transaksi() {
        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_jual/cek_transaksi'); ?>",
            data: {
                "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
            },
            success: function (resp) {
                var obj = jQuery.parseJSON(resp);
                update_csrf(obj);
                if (obj.data) {
                    var krm_id = "";
                    var trm_id = "";
                    $.each(obj.data, function (key, value) {
                        $("#id").val(value.id);
                        $("#ref_kd").val(value.ref_kd);
                        $("#tgl_trn").val(value.tgl_trn);
                        $("#ket").val(value.ket);
                        trm_id = value.trm_id;
                        krm_id = value.krm_id;
                    });

                    var trm_id_select = $('#trm_id');
                    $.ajax({
                        url: "<?= site_url('r_data/get_m_psn'); ?>",
                        type: 'get',
                        dataType: 'json',
                        delay: 250,
                        data: {
                            id: trm_id
                        }
                    }).then(function (data) {
                        // create the option and append to Select2
                        var option = new Option(data.items[0].text, data.items[0].id, true, true);
                        trm_id_select.append(option).trigger('change');

                        // manually trigger the `select2:select` event
                        trm_id_select.trigger({
                            type: 'change.select2',
                            params: {
                                data: data
                            }
                        });
                    });

                    var krm_id_select = $('#krm_id');
                    $.ajax({
                        url: "<?= site_url('r_data/get_m_lks'); ?>",
                        type: 'get',
                        dataType: 'json',
                        delay: 250,
                        data: {
                            id: krm_id
                        }
                    }).then(function (data) {
                        // create the option and append to Select2
                        var option = new Option(data.items[0].text, data.items[0].id, true, true);
                        krm_id_select.append(option).trigger('change');

                        // manually trigger the `select2:select` event
                        krm_id_select.trigger({
                            type: 'change.select2',
                            params: {
                                data: data
                            }
                        });
                    });
                }
                cek_list();
            },
            error: function (event, textStatus, errorThrown) {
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
    }

    function cek_list() {
        var id = $("#id").val();
        if (id) {
            $.ajax({
                type: "POST",
                url: "<?= site_url('trn_jual/cek_list'); ?>",
                data: {
                    "id": id,
                    "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
                },
                beforeSend: function () {
                    table_penjualan.clear().draw();
                },
                success: function (resp) {
                    if (resp) {
                        var obj = jQuery.parseJSON(resp);
                        update_csrf(obj);
                        if (obj.data) {
                            var counter = 1;
                            table_penjualan.clear().draw();
                            $.each(obj.data, function (key, value) {
                                table_penjualan.row.add([
                                    counter,
                                    value.kd,
                                    value.nm,
                                    value.batch,
                                    value.tgl_exp,
                                    value.qty,
                                    value.kd_sat,
                                    button_hapus(value.trn_dt_id)
                                ]).draw(false);
                                counter++;
                            });
                        }
                    }
                },
                error: function (event, textStatus, errorThrown) {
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
        }
    }

    function button_hapus(trn_dt_id) {
        return '<button type="button" class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm" onclick="hapus_list(\'' + trn_dt_id + '\')"><i class="fa fa-trash"></i></button>';
    }

    function hapus_list(trn_dt_id) {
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
                var submit = "<?= site_url('trn_jual/hapus_list'); ?>";
                $.ajax({
                    type: "POST",
                    url: submit,
                    data: {"trn_dt_id": trn_dt_id,
                        "stat": "delete",
                        "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
                    },
                    success: function (resp) {
                        var obj = jQuery.parseJSON(resp);
                        update_csrf(obj);
                        if (obj.state === "1") {
                            swal("Terhapus!", "Data berhasil di hapus.", "success");
                            cek_list();
                        } else {
                            swal("Terhapus!", "Data gagal di hapus.", "error");
                        }
                    },
                    error: function (event, textStatus, errorThrown) {
                        swal("Kesalahan!", 'Error Message: ' + textStatus + ' , HTTP Error: ' + errorThrown, "error");
                    }
                });
            }
        });
    }

    function update_list() {
        var trn_dt_id = $("#trn_dt_id").val();
        var id = $("#id").val();

        var ref_kd = $("#ref_kd").val();
        var tgl_trn = $("#tgl_trn").val();
        var trm_id = $("#trm_id").val();
        var krm_id = $("#krm_id").val();
        var ket = $("#ket").val();

        var batch = $("#batch").val();
        var brg_id = $("#brg_id").val();
        var tgl_exp = $("#tgl_exp").val();

        var sat_id = $("#sat_id").val();
        var qty = $("#qty").val();
        
        if (tgl_trn === "" || tgl_trn === null)
        {
            toast("Peringatan", "Tanggal harus diisi!", "error");
            return false;
        } else if (trm_id === "" || trm_id === null)
        {
            toast("Peringatan", "Lokasi harus diisi!", "error");
            return false;
        } else if (krm_id === "" || krm_id === null)
        {
            toast("Peringatan", "Pelanggan harus diisi!", "error");
            return false;
        } else if (brg_id === "" || brg_id === null)
        {
            toast("Peringatan", "Data barang harus diisi!", "error");
            return false;
        } else if (qty === "" || qty === null)
        {
            toast("Peringatan", "Qty harus diisi!", "error");
            return false;
        }

        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_jual/update_list'); ?>",
            data: {"trn_dt_id": trn_dt_id, "id": id
                , "ref_kd": ref_kd, "tgl_trn": tgl_trn
                , "trm_id": trm_id, "krm_id": krm_id
                , "ket": ket, "brg_id": brg_id
                , "tgl_exp": tgl_exp, "batch": batch
                , "sat_id": sat_id, "qty": numeral(qty).value()
                , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")},
            beforeSend: function () {

            },
            success: function (resp) {
                var obj = jQuery.parseJSON(resp);
                update_csrf(obj);
                if (obj.state === "1") {
                    toast(obj.msg, "Berhasil ", "success");
                    $.each(obj.header, function (key, value) {
//                        console.log(value);
                        $('#id').val(value.id);
                    });
                    cek_transaksi();
                    reset_form_barang();
                } else {
                    toast(obj.msg, "Gagal ", "error");
                }
                $("#btn-tambah-barang").html('<i class="fa fa-plus"></i>');
            },
            error: function (event, textStatus, errorThrown) {
                swal("Kesalahan!", 'Error Message: ' + textStatus + ' , HTTP Error: ' + errorThrown, "error");
                $("#btn-tambah-barang").html('<i class="fa fa-plus"></i>');
                //$(".form-control").attr('disabled',false);
            }
        });
    }

    function reset_form_header() {
        $("input").val('');
        $("textarea").val('');
        table_penjualan.clear().draw();
    }

    function reset_form_barang() {
        $("#trn_dt_id").val('');
        $('#brg_id').val('').trigger('change');
        $("#tgl_exp").val('');
        $("#batch").val('');
        $('#sat_id').val('').trigger('change');
        $("#qty").val('0');

    }

    function simpan_transaksi() {
        var id = $("#id").val();

        var ref_kd = $("#ref_kd").val();
        var tgl_trn = $("#tgl_trn").val();
        var trm_id = $("#trm_id").val();
        var krm_id = $("#krm_id").val();
        var ket = $("#ket").val();

        if (tgl_trn === "") {
            toast("Peringatan", "Tanggal harus diisi!", "error");
            return false;
        } else if (trm_id === "") {
            toast("Peringatan", "Lokasi harus diisi!", "error");
            return false;
        } else if (krm_id === "") {
            toast("Peringatan", "Pelanggan harus diisi!", "error");
            return false;
        }


        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_jual/simpan_transaksi'); ?>",
            data: {"id": id, "ref_kd": ref_kd
                , "tgl_trn": tgl_trn, "trm_id": trm_id
                , "krm_id": krm_id
                , "ket": ket
                , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")},
            beforeSend: function () {
                $(".btn-simpan-transaksi").html('<i class="fa fa-spin fa-refresh"></i> Sedang Menyimpan');
                //$(".form-control").attr('disabled',true);
                $(".btn").attr('disabled', true);
            },
            success: function (resp) {
                var obj = jQuery.parseJSON(resp);
                update_csrf(obj);
                if (obj.state === "1") {
                    toast(obj.msg, "Berhasil ", "success");
                    reset_form_header();
                    cek_transaksi();
                } else {
                    toast(obj.msg, "Gagal ", "error");
                }
                $(".btn-simpan-transaksi").html('<i class="fa fa-save"></i> Simpan Transaksi');
                $(".btn").attr('disabled', false);
            },
            error: function (event, textStatus, errorThrown) {
                swal("Kesalahan!", 'Error Message: ' + textStatus + ' , HTTP Error: ' + errorThrown, "error");
            }
        });
    }

    function hapus_transaksi() {
        var id = $("#id").val();
        if (id === "") {
            toast("Peringatan", "Transaksi belum tersimpan!", "error");
            return false;
        }

        swal({
            title: "Lanjutkan membatalkan transaksi ?",
            text: "Data yang dibatalkan tidak dapat dikembalikan lagi!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Lanjutkan!",
            cancelButtonText: "Tidak, Batalkan Saja!",
            closeOnConfirm: false
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    type: "POST",
                    url: "<?= site_url('trn_jual/hapus_transaksi'); ?>",
                    data: {"id": id
                        , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")},
                    beforeSend: function () {
                        $(".btn-simpan-transaksi").html('<i class="fa fa-spin fa-refresh"></i> Sedang Menyimpan');
                        //$(".form-control").attr('disabled',true);
                        $(".btn").attr('disabled', true);
                    },
                    success: function (resp) {
                        var obj = jQuery.parseJSON(resp);
                        update_csrf(obj);
                        if (obj.state === "1") {
                            swal("Dibatalkan!", "Data berhasil dibatalkan.", "success");
                            reset_form_header();
                            cek_transaksi();
                        } else {
                            swal("Dibatalkan!", obj.msg, "error");
                        }
                        $(".btn-simpan-transaksi").html('<i class="fa fa-save"></i>Simpan Transaksi');
                        //$(".form-control").attr('disabled',false);
                        $(".btn").attr('disabled', false);
                    },
                    error: function (event, textStatus, errorThrown) {
                        swal("Kesalahan!", 'Error Message: ' + textStatus + ' , HTTP Error: ' + errorThrown, "error");
                    }
                });
            }
        });
    }

    function format_barang_terpilih(repo) {
        return repo.text;
    }

    function format_barang(repo) {
        if (repo.loading)
            return "Mencari data ... ";


        var markup = "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__meta'>" +
                "<div class='select2-result-repository__title'><b style='font-size: 12px;'>" + repo.text + "</b></div>";

        markup += "<div class='select2-result-repository__statistics'>" +
                "<div class='select2-result-repository__stargazers'> <i class='fa fa-barcode'></i> " + repo.kd + " </div>" +
                "<div class='select2-result-repository__forks'> <i class='fa fa-tag'></i> " + repo.nm_ktg + " | <i class='fa fa-star'></i> " + repo.nm_jns + " </div>" +
                "</div>" +
                "</div></div>";
        return markup;
    }

    function format_lokasi_terpilih(repo) {
        return repo.text;
    }

    function format_lokasi(repo) {
        if (repo.loading)
            return "Mencari data ... ";


        var markup = "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__meta'>" +
                "<div class='select2-result-repository__title'><b style='font-size: 12px;'>" + repo.text + "</b></div>";

        markup += "<div class='select2-result-repository__statistics'>" +
                "</div>" +
                "</div></div>";
        return markup;
    }

    function format_pelanggan_terpilih(repo) {
        return repo.text;
    }

    function format_pelanggan(repo) {
        if (repo.loading)
            return "Mencari data ... ";


        var markup = "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__meta'>" +
                "<div class='select2-result-repository__title'><b style='font-size: 12px;'>" + repo.text + "</b></div>";

        markup += "<div class='select2-result-repository__statistics'>" +
                "<div class='select2-result-repository__stargazers'> <i class='fa fa-map-marker'></i> " + repo.almt + " </div>" +
                "</div>" +
                "</div></div>";
        return markup;
    }
</script>