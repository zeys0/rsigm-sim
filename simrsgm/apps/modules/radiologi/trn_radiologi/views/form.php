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
                    echo form_input($form['psn_id']);
                    ?>
                    <div class="row">
                        <div class="col-lg-12">
                            <table class="table table-hover table-bordered">
                                <tr>
                                    <td style="width: 140px;">No. RM</td>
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
                        <div class="col-lg-12">
                            <table class="table table-hover table-bordered">
                                <tr>
                                    <td>
                                        <b>Keterangan Klinis : </b>
                                        <br>
                                        <?= $header->rujukan_ket; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-lg-12">
                            <table class="table table-bordered">
                                <tr>
                                    <td colspan="8">
                                        <b>Pemeriksaan Objektif : </b>
                                    </td>
                                </tr>
                                <tr>
                                    <td rowspan="2" style="width: 150px;vertical-align: middle;text-align: center;font-weight: bold;">
                                        Keterangan Tes Gigi
                                    </td>
                                    <td style="text-align: center;font-weight: bold;">
                                        Elemen Gigi
                                    </td>
                                    <td style="text-align: center;font-weight: bold;">
                                        Dingin
                                    </td>
                                    <td style="text-align: center;font-weight: bold;">
                                        Sondasi
                                    </td>
                                    <td style="text-align: center;font-weight: bold;">
                                        Perkusi
                                    </td>
                                    <td style="text-align: center;font-weight: bold;">
                                        Tekan
                                    </td>
                                    <td style="text-align: center;font-weight: bold;">
                                        Mobility
                                    </td>
                                    <td style="text-align: center;font-weight: bold;">
                                        Jaringan Sekitar
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">
                                        <?= $header->elemen_gigi; ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <?= $header->dingin; ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <?= $header->sondasi; ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <?= $header->perkusi; ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <?= $header->tekan; ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <?= $header->mobility; ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <?= $header->jaringan; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-lg-12">
                            <table class="table table-sm table-striped- table-bordered table-hover table-checkable dataTable">
                                <thead>
                                    <tr>
                                        <th style="width: 10px;text-align: center;">No.</th>
                                        <th style="width: 150px;text-align: center;">Tanggal</th>
                                        <th style="text-align: center;">Jenis Radiografis</th>
                                        <th style="text-align: center;">Keterangan</th>
                                        <th style="width: 70px;text-align: center;">Dosis</th>
                                        <th style="width: 70px;text-align: center;">
                                            <i class="icon-line-grid"></i>
                                        </th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>ID</th>
                                        <th>Tanggal</th>
                                        <th>Jenis Radiografis</th>
                                        <th>Keterangan</th>
                                        <th>Dosis</th>
                                        <th>ID</th>
                                    </tr>
                                </tfoot>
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
        var column_list = [
            {"data": null
            },
            {"data": "tgl_add",
                render: function (data, type, row) {
                    return type === 'export' ? data : tgl_id_short(data);
                }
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
            {"data": "id",
                render: function (data, type, row) {
                    var btn = '<center>' +
                            '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                            'href="javascript:void(0);" onclick="submit_radiologi(\'' + data + '\');">' +
                            '<i class="fa fa-pencil-alt"></i>' +
                            '</a>' +
                            '</center>';
                    return btn;
                }
            }
        ];

        var column_def = [
            {
                "orderable": false,
                "targets": 0,
                "width": "10px"
            }
        ];

        table = $('.dataTable').DataTable({
            "bProcessing": true,
            "bServerSide": true,
            "lengthMenu": [[-1], ["All"]],
            "columnDefs": column_def,
            "columns": column_list,
            "order": [[1, "desc"]],
            "fnServerParams": function (aoData) {
                aoData.push({"name": $('meta[name=csrf]').attr("id")
                    , "value": $('meta[name=csrf]').attr("content")});
                aoData.push({"name": 'id'
                    , "value": $('#id').val()});
                aoData.push({"name": 'psn_id'
                    , "value": $('#psn_id').val()});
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

            },
            "sAjaxSource": "<?= site_url('trn_radiologi/json_dgview_detail'); ?>",
            "sDom": "<'row'<'col-sm-6' ><'col-sm-6 text-right'> r> t <'row'<'col-sm-6' i><'col-sm-6 text-right'>> ",
            "oLanguage": {
                "sLengthMenu": "_MENU_",
                "sZeroRecords": "Tidak Ada Data",
                "sProcessing": "<i class=\"m-loader m-loader--brand\"></i> <span style=\"padding-left: 15px;\">Silahkan Tunggu</span>",
                "sInfo": "_START_ - _END_ / _TOTAL_",
                "sInfoEmpty": "0 - 0 / 0",
                "infoFiltered": "(_MAX_)",
                "oPaginate": {
                    "sPrevious": "<i class='icon-double-angle-left'></i>",
                    "sNext": "<i class='icon-double-angle-right'></i>"
                }
            }
        });

        $('.dataTable').tooltip({
            selector: "[data-toggle=tooltip]",
            container: "body"
        });

        $('.dataTable tfoot th').each(function () {
            var title = $('.dataTable tfoot th').eq($(this).index()).text();
            if (title !== "Aksi" && title !== "ID") {
                $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="" />');
            } else {
                $(this).html('');
            }
        });

        table.columns().every(function () {
            var that = this;
            $('input', this.footer()).on('keyup change', function (ev) {
                that.search(this.value).draw();
            });
        });

        table.on('order.dt search.dt', function () {
            table.column(0, {search: 'applied', order: 'applied'}).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        $(".btn-refersh").click(function () {
            get_data_table();
        });

        $(".btn-batal").click(function () {
            load_url('<?= $reload; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>');
        });

        $(".btn-submit").click(function () {
            submit();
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
    });
    function submit_radiologi(id) {
        var psn_id = $("#psn_id").val();
        swal({
            title: "Konfirmasi Simpan",
            html: "Masukkan dosis radiografis terlebih dahulu!<br><b>Tanda koma gunakan simbol <u>titik</u></b>",
            type: "info",
            input: "text",
            inputPlaceholder: "Masukkan dosis radiografis",
            inputValidator: (value) => {
                return !value && 'Dosis Wajib Diisi!';
            },
            showCancelButton: true,
            confirmButtonColor: "#c9302c",
            confirmButtonText: "Ya, Lanjutkan",
            cancelButtonText: "Tidak, Batalkan"
        }).then(
            (result) => {
            if (result.value) {
                $.ajax({
                    type: "POST",
                    url: "<?= site_url('trn_radiologi/submit_radiologi') ?>",
                    data: {"id": id
                        , "psn_id": psn_id
                        , "dosis": result.value
                        , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
                    },
                    success: function (resp) {
                        var obj = jQuery.parseJSON(resp);
                        update_csrf(obj);
                        if (obj.state === "1") {
                            table.ajax.reload();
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
            }
        });
    }

    function submit() {
        var id = $("#id").val();
        var psn_id = $("#psn_id").val();
        var peg_id = $("#peg_id").val();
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
                    url: "<?= site_url('trn_radiologi/submit') ?>",
                    data: {"id": id
                        , "psn_id": psn_id
                        , "peg_id": peg_id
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