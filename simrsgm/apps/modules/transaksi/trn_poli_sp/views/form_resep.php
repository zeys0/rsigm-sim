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
//var_dump($psn);
echo form_open(site_url("trn_poli_sp/submit_resep"), $attributes);
echo form_input($form['id']);
echo form_input($form['psn_id']);
echo form_input($form['daftar_id']);
echo form_input($form['trn_dt_id']);
echo form_input($form['ref_kd']);
?>
<div class="m-alert m-alert--square alert alert-success alert-dismissible fade show" >
    NAMA PASIEN : <b><?= ucwords($psn[0]['nm_psn']); ?></b> / <?= strtoupper($psn[0]['klmn']); ?> / <?= hitung_umur($psn[0]['tgl_lhr']); ?> 				  	
</div>

<div class="m-portlet m-portlet--tabs">
    <div class="m-portlet__head">
        <div class="m-portlet__head-tools">
            <ul class="nav nav-tabs m-tabs-line m-tabs-line--primary m-tabs-line--2x" role="tablist">
                <li class="nav-item m-tabs__item">
                    <a class="nav-link m-tabs__link" href="javascript:void(0)" role="tab" 
                       onclick="load_url('<?= $show_odontogram_awal . "?id=" . $form['daftar_id']['value']; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>')">
                        <i class="la la-cog"></i>
                        Odontogram Awal
                    </a>
                </li>
                <li class="nav-item m-tabs__item">
                    <a class="nav-link m-tabs__link" href="javascript:void(0)" role="tab" 
                       onclick="load_url('<?= $show_form . "?id=" . $form['daftar_id']['value']; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>')">
                        <i class="la la-briefcase"></i>
                        Tindakan Medis
                    </a>
                </li>
                <li class="nav-item m-tabs__item">
                    <a class="nav-link m-tabs__link  active show" href="javascript:void(0)" role="tab">
                        <i class="la la-medkit"></i>
                        Resep Obat
                    </a>
                </li>
                <li class="nav-item m-tabs__item">
                    <a class="nav-link m-tabs__link" href="javascript:void(0)" role="tab" 
                       onclick="load_url('<?= $show_rujukan . "?id=" . $form['daftar_id']['value']; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>')">
                        <i class="la la-paperclip"></i>
                        Rujukan
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="m-portlet__body">
        <div class="tab-content">
            <div class="tab-pane  active show" id="m_tabs_1_1" role="tabpanel">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['brg_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_dropdown($form['brg_id']['name']
                                    , $form['brg_id']['data']
                                    , $form['brg_id']['value']
                                    , $form['brg_id']['attr']);
                            echo form_error('brg_id', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div> 
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['qty']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo '<div class="input-group input-group-sm">';
                            echo form_input($form['qty']);
                            echo form_error('qty', '<div class="note">', '</div>');
                            echo '<div class="input-group-append">';
                            echo '<span class="input-group-text lbl-satuan">-</span>';
                            echo '</div>';
                            echo form_error('qty', '<div class="note">', '</div>');
                            echo '</div>';
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['aturan']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo '<div class="m-typeahead">';
                            echo form_input($form['aturan']);
                            echo '</div>';
                            echo form_error('aturan', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['dosis']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-8">';
                            echo '<div class="m-typeahead">';
                            echo form_input($form['dosis']);
                            echo '</div>';
                            echo form_error('dosis', '<div class="note">', '</div>');
                            echo '</div>';

                            echo '<div class="col-sm-4">';
                            echo '<div class="btn-group m-btn-group">';
                            echo form_button(array('name' => 'btn-tambah-resep',
                                'id' => 'btn-tambah-resep',
                                'value' => 'add',
                                'type' => 'button',
                                'class' => 'btn btn-outline-info  btn-sm',
                                'content' => '<i class="fa fa-plus"></i>'));
                            echo form_button(array('name' => 'btn-reset-resep',
                                'id' => 'btn-reset-resep',
                                'value' => 'reset',
                                'type' => 'button',
                                'class' => 'btn btn-outline-secondary btn-sm',
                                'content' => 'Reset'));
                            echo '</div>';
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped- table-bordered table-hover table-checkable table-resep">
                                <thead>
                                    <tr>
                                        <th style="width: 10px;text-align: center;">
                                            No
                                        </th>
                                        <th style="text-align: center;">Nama Obat</th>
                                        <th style="width: 80px;text-align: center;">Jumlah</th>
                                        <th style="width: 80px;text-align: center;">Satuan</th>
                                        <th style="text-align: center;">Aturan Minum</th>
                                        <th style="text-align: center;">Dosis Obat</th>
                                        <th style="width: 80px;text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Obat</th>
                                        <th>Jumlah</th>
                                        <th>Satuan</th>
                                        <th>Aturan Minum</th>
                                        <th>Dosis Obat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </tfoot>
                                <tbody></tbody>
                            </table> 
                        </div>   
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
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
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm btn-batal">
                Selesai Tindakan
            </button>
            <button type="submit" class="btn btn-outline-primary m-btn--pill btn-sm btn-submit">
                Simpan
            </button>
        </div>
    </div>
</div>
<?php
echo form_close();
?>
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
        
        $("#btn-tambah-resep").click(function () {
            update_list();
        });
        
        $("#btn-reset-resep").click(function () {
            reset_form_resep();
        });
        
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
            placeholder: 'Pilih Dokter Penanggung Jawab Pasien ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        var peg_id = "<?= @$tindakan['id_dpjp']; ?>";
        if (!peg_id) {
            peg_id = "<?= @$val['peg_id']; ?>";
        }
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

        $("#brg_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_brg_stok'); ?>",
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
            placeholder: 'Pilih Obat ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_barang, // omitted for brevity, see the source of this page
            templateSelection: format_barang_terpilih // omitted for brevity, see the source of this page
        });
        
        $('#brg_id').on('select2:select', function (e) {
            var data = e.params.data;
            $(".lbl-satuan").html(data.sat_kd);
            $("#qty").focus();
        });
        
        var substringMatcher = function (strs) {
            return function findMatches(q, cb) {
                var matches, substringRegex;

                // an array that will be populated with substring matches
                matches = [];

                // regex used to determine if a string contains the substring `q`
                substrRegex = new RegExp(q, 'i');

                // iterate through the pool of strings and for any string that
                // contains the substring `q`, add it to the `matches` array
                $.each(strs, function (i, str) {
                    if (substrRegex.test(str)) {
                        matches.push(str);
                    }
                });

                cb(matches);
            };
        };

        var aturan_minum = ['Sebelum Makan'
                    , '1 Jam Sebelum Makan'
                    , '2 Jam Sebelum Makan'
                    , 'Sesudah makan'
                    , '1 Jam Sesudah makan'
                    , '2 Jam Sesudah makan'
                    , 'Pagi Hari'
                    , 'Siang Hari'
                    , 'Sore Hari'
                    , 'Malam Hari'
        ];

        $('#aturan').typeahead({
            hint: true,
            highlight: true,
            minLength: 1
        },{
                    name: 'aturan_minum',
                    source: substringMatcher(aturan_minum)
        });

        var dosis_minum = ['1 X 1 Hari'
                    , '2 X 1 Hari'
                    , '3 X 1 Hari'
                    , '4 Jam Sekali'
                    , 'Bila Nyeri'
                    , 'Bila Demam'
        ];

        $('#dosis').typeahead({
            hint: true,
            highlight: true,
            minLength: 1
        },{
            name: 'dosis_minum',
            source: substringMatcher(dosis_minum)
        });

        // Tabel odontogram tindakan Start
        var column_list_table_resep = [
            {"data": null
            },
            {"data": "nm_obat",
                render: $.fn.dataTable.render.text()
            },
            {"data": "qty",
                render: $.fn.dataTable.render.text()
            },
            {"data": "kd_sat",
                render: $.fn.dataTable.render.text()
            },
            {"data": "aturan",
                render: $.fn.dataTable.render.text()
            },
            {"data": "dosis",
                render: $.fn.dataTable.render.text()
            },
            {"data": "trn_rsp_dt_id",
                render: function (data, type, row) {
                    var btn = '<center>' +
                            '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                            ' href="javascript:void(0);" onclick="hapus_list(\''+data+'\')">' +
                            '<i class="fa fa-trash"></i>' +
                            '</a>' +
                            '</center>';
                    return btn;
                }
            }
        ];

        var column_def_table_resep = [
            {
                "orderable": false,
                "targets": 0,
                "width": "10px",
                "class": "text-center",
            }
        ];

        table_resep = $('.table-resep').DataTable({
            "bProcessing": false,
            "bServerSide": false,
            "lengthMenu": [[-1], ["All"]],
            "columnDefs": column_def_table_resep,
            "columns": column_list_table_resep,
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

        $('.table-resep').tooltip({
            selector: "[data-toggle=tooltip]",
            container: "body"
        });

        $('.table-resep tfoot th').each(function () {
            var title = $('.table-resep tfoot th').eq($(this).index()).text();
            if (title !== "Aksi" && title !== "No") {
                $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
            } else {
                $(this).html('');
            }
        });

        table_resep.columns().every(function () {
            var that = this;
            $('input', this.footer()).on('keyup change', function (ev) {
                that
                        .search(this.value)
                        .draw();
            });
        });
        
        table_resep.on('order.dt search.dt', function () {
            table_resep.column(0, {search: 'applied', order: 'applied'}).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();
        // Tabel odontogram tindakan End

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
                        swal({
                            title: obj.title,
                            html: obj.msg,
                            type: "success"
                        }).then((result) => {
                            if (result.value) {
                            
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
        
        cek_transaksi();
    });
    
    function cek_transaksi() {
        var daftar_id = $("#daftar_id").val();
        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_poli_sp/cek_transaksi'); ?>",
            data: {
                "daftar_id": daftar_id
                , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
            },
            success: function (resp) {
                var obj = jQuery.parseJSON(resp);
                update_csrf(obj);
                if (obj.data) {
                    var peg_id = "";
                    $.each(obj.data, function (key, value) {
                        $("#id").val(value.id);
                        $("#ref_kd").val(value.ref_kd);
                        $("#psn_id").val(value.psn_id);
                        $("#ket").val(value.ket);
                        peg_id = value.peg_id;
                    });

                    var peg_id_select = $('#peg_id');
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
                        peg_id_select.append(option).trigger('change');

                        // manually trigger the `select2:select` event
                        peg_id_select.trigger({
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
                url: "<?= site_url('trn_poli_sp/cek_list'); ?>",
                data: {
                    "id": id,
                    "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
                },
                beforeSend: function () {
                    table_resep.clear().draw();
                },
                success: function (resp) {
                    if (resp) {
                        var obj = jQuery.parseJSON(resp);
                        update_csrf(obj);
                        if (obj.data) {
//                            console.log(obj.data);
                            table_resep.clear().draw();
                            table_resep.rows.add(obj.data).draw();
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
    
    function update_list(){
        var id = $("#id").val();
        var daftar_id = $("#daftar_id").val();
        var psn_id = $("#psn_id").val();
        var peg_id = $("#peg_id").val();
        var ket = $("#ket").val();
        
        var trn_dt_id = $("#trn_dt_id").val();
        var brg = $("#brg_id").select2('data');
        var qty = $("#qty").val();
        var aturan = $("#aturan").val();
        var dosis = $("#dosis").val();
        if(isNaN(qty)){
            swal({
                title: "Kesalahan!",
                html: "Jumlah Harus Angka!",
                type: "error"
            }).then((result) => {
                if (result.value) {
                    $("#qty").focus();
                }
            });
            return false;
        }
        if(aturan===""){
            swal({
                title: "Kesalahan!",
                html: "Aturan minum harus diisi!",
                type: "error"
            }).then((result) => {
                if (result.value) {
                    $("#aturan").focus();
                }
            });
            return false;
        }
        if(dosis===""){
            swal({
                title: "Kesalahan!",
                html: "Dosis harus diisi!",
                type: "error"
            }).then((result) => {
                if (result.value) {
                    $("#dosis").focus();
                }
            });
            return false;
        }
        if(Number(qty) > Number(brg[0]["qty"])){
            swal({
                title: "Kesalahan!",
                html: "Stok obat tidak mencukupi, hanya tersisa " + brg[0]["qty"] +" "+ brg[0]['sat_kd'],
                type: "error"
            }).then((result) => {
                if (result.value) {
                    $("#qty").focus();
                }
            });
            return false;
        }
        
        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_poli_sp/update_list'); ?>",
            data: {"id": id, "daftar_id": daftar_id
                , "psn_id": psn_id, "peg_id": peg_id
                , "ket": ket, "trn_dt_id": trn_dt_id
                , "brg_id": brg[0]['id'], "qty": qty
                , "sat_id": brg[0]['sat_id']
                , "aturan": aturan, "dosis": dosis
                , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")},
            beforeSend: function () {
                $("#btn-tambah-barang").html('<i class="fa fa-spin fa-refresh"></i>');
            },
            success: function (resp) {
                var obj = jQuery.parseJSON(resp);
                update_csrf(obj);
                if (obj.state === "1") {
                    toast(obj.msg, "Berhasil ", "success");
                    $.each(obj.header, function (key, value) {
                        $('#id').val(value.id);
                    });
                    cek_transaksi();
                    reset_form_resep();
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
                var submit = "<?= site_url('trn_poli_sp/hapus_list'); ?>";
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
    
    function reset_form_resep(){
        $('#brg_id').val('').trigger('change');
        $("#qty").val("");
        $("#aturan").val("");
        $("#dosis").val("");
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
                "<div class='select2-result-repository__forks'> Stok : " + repo.qty + " " + repo.sat_kd + " | <i class='fa fa-star'></i> " + repo.nm_jns + " </div>" +
                "</div>" +
                "</div></div>";
        return markup;
    }
</script>