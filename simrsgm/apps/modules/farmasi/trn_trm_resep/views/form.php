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
                    echo form_input($form['resep_id']);
                    echo form_input($form['trn_hd_id']);
                    ?>
                    <div class="row">        
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-6">
                                    <table class="table m-table table-sm">
                                        <tr>
                                            <td>Kode</td>
                                            <td><?= $rsp->kd; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Nama Pasien</td>
                                            <td><?= $rsp->nm_psn; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Nama Dokter</td>
                                            <td><?= $rsp->nm_dokter; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Keterangan Resep</td>
                                            <td><?= $rsp->ket; ?></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-6">
                                    <h3>Informasi Penting</h3>
                                    <ol>
                                        <li>Ambil obat sesuai dengan <b>daftar tabel</b> di bawah.</li>
                                        <li>Perhatikan <b>tanggal kadaluarsa</b> obat yang diambil.</li>
                                        <li>Setelah selesai, tekan <b>simpan</b>.</li>
                                    </ol>
                                </div>
                            </div>
                            <div class="m-divider">
                                <span></span>
                                <span>Detail Resep</span>
                                <span></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <?php
                                echo form_label($form['brg_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo form_dropdown($form['brg_id']['name'], $form['brg_id']['data']
                                        , $form['brg_id']['value'], $form['brg_id']['attr']);
                                echo form_error('brg_id', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div>

                        <div class="col-md-6">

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
                                echo form_error('qty', '<div class="note">', '</div>');
                                ?>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-hover dataTable table-sm">
                                    <thead>
                                        <tr>
                                            <th style="width: 10px;text-align: center;">No.</th>
                                            <th style="width: 80px;text-align: center;">Kode</th>
                                            <th style="text-align: center;">Nama Barang</th>
                                            <th style="width: 80px;text-align: center;">Tgl Exp.</th>
                                            <th style="width: 10px;text-align: center;">Jumlah</th>
                                            <th style="width: 10px;text-align: center;">Satuan</th>
                                            <th style="width: 80px;text-align: center;">
                                                <i class="fa fa-th"></i>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>No.</th>
                                            <th>Kode</th>
                                            <th>Nama Barang</th>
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
                    </div> 

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm btn-batal">
                            Tutup
                        </button>
                        <button type="button" class="btn btn-outline-primary m-btn--pill btn-sm btn-submit">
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

<script type="text/javascript">
    $(document).ready(function () {
        $(".btn-batal").click(function () {
            load_url('<?= $reload; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>');
        });
        $("#btn-tambah-barang").click(function () {
            update_list();
        });
        $(".btn-submit").click(function () {
            simpan_transaksi();
        });

        glob_where_datatable = "";
        var column_list = [
            {"data": "no",
                render: $.fn.dataTable.render.text()
            },
            {"data": "uq_kd",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm",
                render: $.fn.dataTable.render.text()
            },
            {"data": "tgl_exp",
                render: function (data, type, row) {
                    return "<b>" + data + "</b>";
                }
            },
            {"data": "qty",
                render: $.fn.dataTable.render.text(),
                "className": "text-right"
            },
            {"data": "sat_kd",
                render: $.fn.dataTable.render.text()
            },
            {"data": "id",
                render: function (data, type, row) {
                    var btn = '<center>' +
                            '<a class="m-portlet__nav-link  btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                            ' onclick="hapus_list(\'' + data + '\');"' +
                            ' href="javascript:void(0);">' +
                            '<i class="fa fa-trash"></i>' +
                            '</a>' +
                            '</center>';
                    return btn;
                }
            }
        ];

        var column_def = [
            {
                "orderable": true,
                "targets": 0,
                "width": "10px"
            }
        ];

        set_datatable('dataTable'
                , "<?= site_url('trn_trm_resep/json_dgview_resep'); ?>"
                , column_list
                , column_def
                , glob_where_datatable
                , null
                , null
                , null
                , null
                , null
                , null
                , false
                );

        get_data_table();

        function get_data_table() {
            glob_where_datatable = [
                {"name": "trn_hd_id", "value": $("#trn_hd_id").val()}
            ];
            table.ajax.reload();
        }

        $("#brg_id").select2({
            placeholder: 'Pencarian Barang',
            dropdownAutoWidth: false,
            width: 'resolve',
            ajax: {
                url: "<?= site_url('r_data/get_m_brg_stok_tgl'); ?>",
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
    });

    function update_list() {
        var trn_hd_id = $("#trn_hd_id").val();
        var brg_id = $("#brg_id").val();
        var brg_dt = $("#brg_id").select2("data");
        var qty = $("#qty").val();

        if (brg_id === "" || brg_id === null)
        {
            toast("Peringatan", "Data barang harus diisi!", "error");
            return false;
        } else if (brg_dt[0]['tgl_exp'] === "" || brg_dt[0]['tgl_exp'] === null || !(brg_dt[0]['tgl_exp']))
        {
            toast("Peringatan", "Tanggal Expired harus diisi!", "error");
            return false;
        } else if (qty === "" || qty === null)
        {
            toast("Peringatan", "Qty harus diisi!", "error");
            return false;
        } else if (Number(qty) > Number(brg_dt[0]['qty']))
        {
            toast("Peringatan", "Stok obat tidak cukup!", "error");
            return false;
        }

        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_trm_resep/update_list'); ?>",
            data: {
                "trn_hd_id": trn_hd_id
                , "brg_id": brg_id
                , "qty": qty
                , "sat_id": brg_dt[0]['sat_id']
                , "batch": brg_dt[0]['batch']
                , "tgl_exp": brg_dt[0]['tgl_exp']
                , "hrg_sat": brg_dt[0]['hrg_sat']
                , "uq_kd": brg_dt[0]['uq_kd']
                , "rak_id": brg_dt[0]['rak_id']
                , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")},
            beforeSend: function () {

            },
            success: function (resp) {
                var obj = jQuery.parseJSON(resp);
                update_csrf(obj);
                if (obj.state === "1") {
                    toast(obj.msg, "Berhasil ", "success");
                    reset_form();
                    table.ajax.reload();
                } else {
                    toast(obj.msg, "Gagal ", "error");
                }

            },
            error: function (event, textStatus, errorThrown) {
                swal("Kesalahan!", 'Error Message: ' + textStatus + ' , HTTP Error: ' + errorThrown, "error");
            }
        });
    }

    function simpan_transaksi() {
        var id = $("#trn_hd_id").val();
        var resep_id = $("#resep_id").val();

        if (id === "" || id === null)
        {
            toast("Peringatan", "ID transaksi kosong!", "error");
            return false;
        }

        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_trm_resep/simpan_transaksi'); ?>",
            data: {
                "id": id
                , "resep_id": resep_id
                , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")},
            beforeSend: function () {
                $("#btn-tambah-barang").html('<i class="fa fa-spin fa-refresh"></i>');
            },
            success: function (resp) {
                var obj = jQuery.parseJSON(resp);
                update_csrf(obj);
                if (obj.state === "1") {
                    swal({
                        title: "Data Berhasil Di Proses",
                        text: "Silahkan Cetak Label Obat",
                        type: "info",
                        confirmButtonColor: "#c9302c",
                        confirmButtonText: "Cetak Label Obat"
                    }).then((result) => {
                        if (result.value) {
                            reset_form();
                            table.ajax.reload();
                            window.open("<?= site_url('trn_trm_resep/rpt_label/?id='); ?>" + resep_id);
                            load_url('<?= $reload; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>');
                        }
                    });

                } else {
                    toast(obj.msg, "Gagal ", "error");
                }
                $("#btn-tambah-barang").html('<i class="fa fa-plus"></i>');
            },
            error: function (event, textStatus, errorThrown) {
                swal("Kesalahan!", 'Error Message: ' + textStatus + ' , HTTP Error: ' + errorThrown, "error");
                $("#btn-tambah-barang").html('<i class="fa fa-plus"></i>');
            }
        });
    }

    function hapus_list(trn_dt_id) {
        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_trm_resep/hapus_list'); ?>",
            data: {
                "trn_dt_id": trn_dt_id
                , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")},
            beforeSend: function () {
                $("#btn-tambah-barang").html('<i class="fa fa-spin fa-refresh"></i>');
            },
            success: function (resp) {
                var obj = jQuery.parseJSON(resp);
                update_csrf(obj);
                if (obj.state === "1") {
                    toast(obj.msg, "Berhasil ", "success");
                    reset_form();
                    table.ajax.reload();
                } else {
                    toast(obj.msg, "Gagal ", "error");
                }
                $("#btn-tambah-barang").html('<i class="fa fa-plus"></i>');
            },
            error: function (event, textStatus, errorThrown) {
                swal("Kesalahan!", 'Error Message: ' + textStatus + ' , HTTP Error: ' + errorThrown, "error");
                $("#btn-tambah-barang").html('<i class="fa fa-plus"></i>');
            }
        });
    }

    function reset_form() {
        $('#brg_id').val('').trigger('change');
        $('#qty').val('');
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
                "<div class='select2-result-repository__forks'> Stok : " + repo.qty + " " + repo.sat_kd + " | Exp : " + tgl_id_short(repo.tgl_exp) + " </div>" +
                "</div>" +
                "</div></div>";
        return markup;
    }
</script>