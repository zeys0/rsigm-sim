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
                    echo form_input($form['id']);
                    echo form_input($form['psn_luar_id']);
                    ?>
                    <div class="row">
                        <div class="col-lg-12">
                            <table class="table table-hover table-bordered">
                                <tr>
                                    <td style="width: 140px;">Kode Pasien</td>
                                    <td><?= $header->kd_psn; ?></td>
                                    <td style="width: 140px;">Tanggal</td>
                                    <td><?= datetime_id($header->tgl_add); ?></td>
                                </tr>
                                <tr>
                                    <td style="width: 140px;">Nama Pasien</td>
                                    <td><?= $header->nm_psn; ?></td>
                                    <td style="width: 140px;">Umur</td>
                                    <td><?= hitung_umur($header->tgl_lhr_psn); ?></td>
                                </tr>
                                <tr>
                                    <td style="width: 140px;">Alamat</td>
                                    <td><?= $header->almt_psn; ?></td>
                                    <td style="width: 140px;">Jenis Kelamin</td>
                                    <td><?= ($header->klmn_psn); ?></td>
                                </tr>
                            </table>
                        </div>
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
                        <div class="col-lg-12">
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
                        </div>
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group row">
                                        <?php
                                        echo form_label($form['jenis_hrg_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                        echo '<div class="col-sm-12">';
                                        echo form_dropdown($form['jenis_hrg_id']['name'], $form['jenis_hrg_id']['data']
                                                , $form['jenis_hrg_id']['value'], $form['jenis_hrg_id']['attr']);
                                        echo form_error('jenis_hrg_id', '<div class="note">', '</div>');
                                        echo '</div>';
                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-3">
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
                                
                                <div class="col-md-4">
                                    <div class="form-group row">
                                        <?php
                                        echo form_label($form['ket']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                        echo '<div class="col-sm-12">';
                                        echo form_input($form['ket']);
                                        echo form_error('ket', '<div class="note">', '</div>');
                                        echo '</div>';
                                        ?>
                                    </div>
                                </div>

                                <div class="col-md-2">         
                                    <div class="form-group">
                                        <?php
                                        echo form_label($form['dosis']['placeholder']
                                                , 'dosis', array('class' => 'col-form-label',));
                                        echo '<div class="input-group input-group-sm">';
                                        echo form_input($form['dosis']);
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
                        </div>
                        <div class="col-lg-12">
                            <table class="table table-sm table-striped- table-bordered table-hover table-checkable table-detail-radiologi">
                                <thead>
                                    <tr>
                                        <th style="width: 10px;text-align: center;">No.</th>
                                        <th style="width: 10px;text-align: center;">
                                            ID
                                        </th>
                                        <th style="text-align: center;">Jenis Radiografis</th>
                                        <th style="text-align: center;">Keterangan</th>
                                        <th style="width: 70px;text-align: center;">Dosis</th>
                                        <th style="width: 70px;text-align: center;">
                                            <i class="la la-cog"></i>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table> 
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
                        <div class="col-lg-12">
                            <hr>
                            <button type="button" class="btn btn-outline-danger btn-sm m-btn--pill btn-batal">
                                <i class="fa fa-times-circle"></i>
                                Tutup
                            </button> 
                            <button type="button" class="btn btn-outline-primary btn-sm m-btn--pill btn-submit">
                                <i class="fa fa-save"></i>
                                Simpan Transaksi
                            </button> 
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
            {"data": "dosis",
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

        table_detail_radiologi.on('order.dt search.dt', function () {
            table_detail_radiologi.column(0, {search: 'applied', order: 'applied'}).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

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
                table_detail_radiologi.ajax.reload();
            });
        }

        $("#peg_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_ref_dokter'); ?>",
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
            placeholder: 'Pilih Dokter Pembaca Radiologi ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        var peg_id = "426";
        if (peg_id) {
            var peg_idSelect = $('#peg_id');
            $.ajax({
                url: "<?= site_url('r_data/get_ref_dokter'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    id: peg_id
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

        $(".btn-refersh").click(function () {
            get_data_table();
        });

        $(".btn-batal").click(function () {
            load_url('<?= $reload; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>');
        });

        $(".btn-submit").click(function () {
            submit_rujukan();
        });

        $(".btn-tambah-radiologi").click(function () {
            add_item_radiologi();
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
        if(ket===""){
            alert("Dosis Harus Diisi!");
            return false;
        }
        var dosis = $("#dosis").val();
        if(dosis===""){
            alert("Dosis Harus Diisi!");
            return false;
        }
        table_detail_radiologi.row.add({
            "radiografis_id": radiografis_id,
            "nm": nm[0].text,
            "ket": ket,
            "dosis": dosis
        }).draw();
        $("#ket").val('');
        $("#dosis").val('');
        $('#radiografis_id').val('').trigger('change');
    }

    function submit_rujukan() {
        var id = $("#id").val();
        var psn_luar_id = $("#psn_luar_id").val();
        var peg_id = $("#peg_id").val();
        var jenis_hrg_id = $("#jenis_hrg_id").val();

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
        swal({
            title: "Konfirmasi Simpan",
            html: "Masukkan Keterangan Hasil Rujukan terlebih dahulu!",
            type: "info",
            input: "textarea",
            inputPlaceholder: "Masukkan Keterangan",
            inputValidator: (value) => {
                return !value && 'Keterangan Wajib Diisi!';
            },
            showCancelButton: true,
            confirmButtonColor: "#c9302c",
            confirmButtonText: "Ya, Lanjutkan",
            cancelButtonText: "Tidak, Batalkan"
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    type: "POST",
                    url: "<?= site_url('trn_radiologi/submit_rujukan') ?>",
                    data: {                
                        "psn_luar_id": psn_luar_id
                        , "peg_id": peg_id
                        , "id": id
                        , "jenis_hrg_id": jenis_hrg_id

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
                        , "hasil_ket": result.value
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
                                    load_url('<?= $reload; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>');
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