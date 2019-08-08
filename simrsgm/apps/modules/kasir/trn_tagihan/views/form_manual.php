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
                    ?>
                    <div class="row">        
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-12">
                                    <table class="table m-table table-sm">
                                        <tr>
                                            <td style="width: 5%;">No. RM</td>
                                            <td style="width: 45%;">
                                                <?php
                                                    echo form_dropdown($form['trn_hd_id']['name']
                                                            , $form['trn_hd_id']['data']
                                                            , $form['trn_hd_id']['value']
                                                            , $form['trn_hd_id']['attr']);
                                                ?>
                                            </td>
                                            <td style="width: 5%;">Nama Dokter</td>
                                            <td style="width: 45%;"><span id="nm_peg"></span></td>
                                        </tr>
                                        <tr>
                                            <td>Nama Pasien</td>
                                            <td><span id="nm_psn"></span></td>
                                            <td>Tanggal</td>
                                            <td><span id="tgl_trn"></span></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="m-divider">
                                <span></span>
                                <span>Detail Tagihan</span>
                                <span></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group row">
                                <?php
                                echo form_label($form['bank_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo form_dropdown($form['bank_id']['name'], $form['bank_id']['data']
                                        , $form['bank_id']['value'], $form['bank_id']['attr']);
                                echo form_error('bank_id', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group row">
                                <?php
                                echo form_label($form['item_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo form_dropdown($form['item_id']['name'], $form['item_id']['data']
                                        , $form['item_id']['value'], $form['item_id']['attr']);
                                
                                echo form_input($form['item_nm']);
                                echo form_error('item_id', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group row">
                                <?php
                                echo form_label($form['qty']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo form_input($form['qty']);
                                echo form_error('qty', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">         
                            <div class="form-group">
                                <?php
                                echo form_label($form['hrg_sat']['placeholder']
                                        , 'hrg_sat', array('class' => 'col-form-label',));
                                echo '<div class="input-group input-group-sm">';
                                echo form_input($form['hrg_sat']);
                                echo '<span class="input-group-append ">';
                                echo form_button(array('name' => 'btn-tambah-item',
                                    'id' => 'btn-tambah-item',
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
                                            <th style="width: 80px;text-align: center;">Kode Jenis</th>
                                            <th style="text-align: center;">Nama Item</th>
                                            <th style="width: 80px;text-align: center;">Qty</th>
                                            <th style="width: 80px;text-align: center;">Hrg. Satuan</th>
                                            <th style="width: 10px;text-align: center;">Subtotal</th>
                                            <th style="width: 80px;text-align: center;">
                                                <i class="fa fa-th"></i>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="5" style="text-align: right !important;">Total</th>
                                            <th>Subtotal</th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table> 
                            </div>                   
                            <hr>
                        </div>
                    </div> 


                    <div class="row">
                        <div class="col-lg-5">
                            <div class="card text-left" style="min-height: 100px;margin: 15px 0px;">
                                <div class="card-body">
                                    <label class="lbl-bersih">Total Pembelian :</label>
                                    <br>
                                    <label class="m-xs ttl-bersih m--font-brand m--font-boldest" style="font-size: 24px;"></label>
                                    <hr>
                                    <label style="margin-top: 10px;">Terbilang :</label>
                                    <br>
                                    <label class="no-margins terbilang m--font-brand m--font-boldest" style="font-size: 24px;"></label><hr>
                                    <label style="margin-top: 10px;">Saldo Deposit :</label>
                                    <br>
                                    <label class="no-margins saldo-deposit m--font-brand m--font-boldest" style="font-size: 24px;">Rp. 0,-</label>
                                </div>
                            </div>                          
                        </div>
                        <div class="col-lg-7">
                            <div class="form-group" style="display: none;">
                                <?=
                                form_label($form['ttl_ktr']['placeholder']
                                        , 'ttl_ktr', array('class' => 'col-form-label',));
                                ?>
                                <div class="input-group ">
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            Rp.
                                        </span>
                                    </div>
                                    <?php
                                    echo form_input($form['ttl_ktr']);
                                    echo form_error('ttl_ktr', '<div class="note">', '</div>');
                                    ?>
                                </div>

                            </div>

                            <div class="row" style="display: none;">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-label">Diskon (Rupiah)</label>
                                        <div class="input-group ">
                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <input type="checkbox" value="1" id="chk_disc_rp" name="chk_disc_rp"> Rp.
                                                </span>
                                            </div>
                                            <?php
                                            echo form_input($form['t_disc_rp']);
                                            echo form_error('t_disc_rp', '<div class="note">', '</div>');
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-label">Diskon (Persen)</label>
                                        <div class="input-group ">
                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <input type="checkbox" value="1" id="chk_disc_ps" name="chk_disc_ps"> %
                                                </span>
                                            </div>
                                            <?php
                                            echo form_input($form['t_disc_ps']);
                                            echo form_error('t_disc_ps', '<div class="note">', '</div>');
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" style="display: none;">
                                <label class="form-label">PPn <small>Centang jika ada PPn 10%</small></label>
                                <div class="input-group ">
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <input type="checkbox" value="10" id="chk_ppn" name="chk_ppn"> Ya
                                        </span>
                                    </div>
                                    <?php
                                    echo form_input($form['t_ppn_ps']);
                                    echo form_error('t_ppn_ps', '<div class="note">', '</div>');
                                    ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Total Bersih</label>
                                <div class="input-group ">
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            Rp.
                                        </span>
                                    </div>
                                    <?php
                                    echo form_input($form['ttl']);
                                    echo form_error('ttl', '<div class="note">', '</div>');
                                    ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Pembulatan</label>
                                <div class="input-group ">
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            Rp.
                                        </span>
                                    </div>
                                    <?php
                                    echo form_input($form['pmb']);
                                    echo form_error('pmb', '<div class="note">', '</div>');
                                    ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Pembayaran</label>
                                <div class="input-group ">
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            Rp.
                                        </span>
                                    </div>
                                    <?php
                                    echo form_input($form['byr']);
                                    echo form_error('byr', '<div class="note">', '</div>');
                                    ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Kembali</label>
                                <div class="input-group ">
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            Rp.
                                        </span>
                                    </div>
                                    <?php
                                    echo form_input($form['kbl']);
                                    echo form_error('kbl', '<div class="note">', '</div>');
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <button type="button" class="btn btn-outline-danger btn-sm m-btn--pill btn-batal">
                                <i class="fa fa-times-circle"></i>
                                Batalkan Transaksi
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
        $("#trn_hd_id").select2({
            ajax: {
                url: "<?= site_url('trn_tagihan/get_daftar_pasien_dgm'); ?>",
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
            placeholder: 'Pilih nomor RM ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_pendaftaran, // omitted for brevity, see the source of this page
            templateSelection: format_pendaftaran_terpilih // omitted for brevity, see the source of this page
        })
            .on('select2:select', function (e) {
            var header = $(this).select2('data');
            console.log(header);
            $("#nm_peg").html(header[0]['nm_peg']);
            $("#nm_psn").html(header[0]['nm_psn']);
            $("#tgl_trn").html(header[0]['tgl_trn']);
            var bank_id = $("#bank_id").val();
            if(bank_id==="DPS"){
                $(".saldo-deposit").html('Rp.' + money_id(header[0]['saldo']));
            }
            table.ajax.reload();
        });
        
        $("#item_id").select2({
            ajax: {
                url: "<?= site_url('trn_tagihan/get_item'); ?>",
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
            placeholder: 'Pilih Item ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_item, // omitted for brevity, see the source of this page
            templateSelection: format_item_terpilih // omitted for brevity, see the source of this page
        })
            .on('select2:select', function (e) {
            var item = $(this).select2('data');
            if(item[0]['item_jns']==="LDT" && item[0]['id']==="1"){
                $("#item_nm").show("fast").focus();
            }else{
                $("#item_nm").hide();
            }
            $("#hrg_sat").val(numeral(item[0]['hrg_sat']).format('0,0'));
        });
        
        $("#btn-tambah-item").click(function () {
            update_list();
        });
        
        $(".btn-batal").click(function () {
            load_url('<?= $reload; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>');
        });

        $(".btn-submit").click(function () {
            simpan_transaksi();
        });

        var column_list = [
            {"data": "no",
                render: $.fn.dataTable.render.text()
            },
            {"data": "item_jns",
                render: $.fn.dataTable.render.text()
            },
            {"data": "item_nm",
                render: function (data, type, row) {
                    return "<b>" + data + "</b>";
                }
            },
            {"data": "qty",
                render: function (data, type, row) {
                    return row.qty + " " + row.kd_sat;
                },
                "className": "text-center"
            },
            {"data": "hrg_sat",
                render: function (data, type, row) {
                    return type === 'export' ? data : money_id(data);
                },
                "className": "text-right"
            },
            {"data": "sub_ttl",
                render: function (data, type, row) {
                    return type === 'export' ? data : money_id(data);
                },
                "className": "text-right"
            },
            {"data": "trn_dt_id",
                render: function (data, type, row) {
                    if (row.item_jns !== "DSJ") {
                        var btn = '<center>' +
                                '<a class="m-portlet__nav-link  btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                                ' onclick="hapus_list(\'' + data + '\');"' +
                                ' href="javascript:void(0);">' +
                                '<i class="fa fa-trash"></i>' +
                                '</a>' +
                                '</center>';
                        return btn;
                    } else {
                        return "";
                    }
                }
            }
        ];

        table = $('.dataTable').DataTable({
            "bProcessing": true,
            "responsive": !0,
            "bServerSide": true,
            "lengthMenu": [[-1], ["All"]],
            "columns": column_list,
            "ordering": false,
            "fnServerParams": function (aoData) {
                aoData.push({"name": "id", "value": $("#trn_hd_id").val()});
                aoData.push({"name": $('meta[name=csrf]').attr("id")
                    , "value": $('meta[name=csrf]').attr("content")});
            },
            "fnServerData": function (sSource, aoData, fnCallback) {
                $.ajax({
                    "dataType": 'json',
                    "type": "POST",
                    "url": sSource,
                    "data": aoData,
                    "beforeSend": function () {
                    },
                    "success": function (resp) {
                        update_csrf(resp);
                        fnCallback(resp);
                    },
                    "error": function (event, textStatus, errorThrown) {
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
            "footerCallback": function (row, data, start, end, display) {
                var api = this.api(), data;

                // Remove the formatting to get integer data for summation
                var intVal = function (i) {
                    return typeof i === 'string' ?
                            i.replace(/[\$,]/g, '') * 1 :
                            typeof i === 'number' ?
                            i : 0;
                };

                // Total over all pages
                total = api
                        .column(5)
                        .data()
                        .reduce(function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                // Update footer
                $(api.column(5).footer()).html(
                        numeral(total).format('0,0')
                        );
                $("#ttl_ktr").val(numeral(total).format('0,0'));
                hitung_total();
            },
            "sAjaxSource": "<?= site_url('trn_tagihan/json_dgview_tagihan_manual'); ?>",
            "sDom": "<'row'<'col-sm-6' i><'col-sm-6 text-right' > r> t <'row'<'col-sm-6'><'col-sm-6 text-right'>> ",
            "oLanguage": {
                "sLengthMenu": "_MENU_",
                "sZeroRecords": "-",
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

        $("#chk_disc_rp").on("click", function (e) {
//            console.log(e);
            if (!$("#chk_disc_rp").prop("checked")) {
                $("#t_disc_rp").val('0')
                        .attr('readonly', true);
            } else {
                if ($("#chk_disc_ps").prop("checked")) {
                    $("#chk_disc_ps").prop("checked", false);
                }
                $("#t_disc_ps").val('0');
                $("#t_disc_ps").attr('readonly', true);
                $("#t_disc_rp").val('')
                        .attr('readonly', false)
                        .focus();
            }
            hitung_total();
        });

        $("#chk_disc_ps").on("click", function (e) {
            if (!$("#chk_disc_ps").prop("checked")) {
                $("#t_disc_ps").val('0')
                        .attr('readonly', true);
            } else {
                if ($("#chk_disc_rp").prop("checked")) {
                    $("#chk_disc_rp").prop("checked", false);
                }
                $("#t_disc_rp").val('0');
                $("#t_disc_rp").attr('readonly', true);
                $("#t_disc_ps").val('')
                        .attr('readonly', false)
                        .focus();
            }
            hitung_total();
        });

        $("#chk_ppn").on("click", function (e) {
            hitung_total();
        });

        $("#t_disc_rp").on("keyup", function (e) {
            hitung_total();
        });

        $("#t_disc_ps").on("keyup", function (e) {
            hitung_total();
        });

        $("#pmb").on("keyup", function (e) {
            hitung_pembayaran();
        });

        $("#byr").on("keyup", function (e) {
            hitung_pembayaran();
        });

        $("#bank_id").on("change", function (e) {
            var bank_id = $(this).val();
            if(bank_id==="DPS"){
                var header = $("#trn_hd_id").select2('data');
                $("#nm_peg").html(header[0]['nm_peg']);
                $("#nm_psn").html(header[0]['nm_psn']);
                $("#tgl_trn").html(header[0]['tgl_trn']);
                $(".saldo-deposit").html('Rp.' + money_id(header[0]['saldo']));
                hitung_total();
            }else {
                $("#byr").val(0);
                $(".saldo-deposit").html('Rp. 0,-');
                hitung_total();
            }
        });
    });

    function hitung_total() {
        var header = $("#trn_hd_id").select2('data');
        var ttl_ktr = numeral($("#ttl_ktr").val()).value();
        var t_disc_rp = numeral($("#t_disc_rp").val()).value();
        var d_persen = $("#t_disc_ps").val();
        var t_disc_ps = (Number(d_persen) / 100) * Number(ttl_ktr);

        var total_sebelum_pajak = Number(ttl_ktr) - (Number(t_disc_rp) + Number(t_disc_ps));
//        console.log(total_sebelum_pajak);
        var t_ppn_ps = 0;
        if ($("#chk_ppn").prop("checked")) {
            t_ppn_ps = (10 / 100) * Number(total_sebelum_pajak);
        } else {
            t_ppn_ps = 0;
        }
        $("#ppn_ps").val(numeral(t_ppn_ps).format('0,0'));

        var total_bersih = Number(total_sebelum_pajak) + Number(t_ppn_ps);
//        console.log(total_sebelum_pajak);
        $("#ttl").val(numeral(total_bersih).format('0,0'));
        $("#pmb").val(numeral(total_bersih).format('0,0'));
        $(".lbl-bersih").html("Total Pembelian :");
        $(".ttl-bersih").html('Rp. ' + numeral(total_bersih).format('0,0'));
        $(".terbilang").html(data_terbilang(total_bersih));
        if(header.length>0){
            var bank_id = $("#bank_id").val();
            if(bank_id==="DPS"){
                if(Number(total_bersih) <= Number(header[0]['saldo'])){
                    $("#byr").val(numeral(total_bersih).format('0,0'));
                    hitung_pembayaran();
                }else if(Number(total_bersih) > Number(header[0]['saldo'])){
                    $("#byr").val(numeral(Number(header[0]['saldo'])).format('0,0'));
                    hitung_pembayaran();
                }else{

                }
            }
        }
    }

    function hitung_pembayaran() {
        var pmb = numeral($("#pmb").val()).value();
        var byr = numeral($("#byr").val()).value();
        var kbl = (Number(byr) - Number(pmb));
        if (kbl < 0) {
            $(".lbl-bersih").html("Kembali :");
            $(".ttl-bersih").html('Rp. ' + numeral(0).format('0,0'));
            $(".terbilang").html('<span style="color: #ff0000;font-size: 16px;">Total Pembayaran Kurang '+numeral(Math.abs(kbl.toString())).format('0,0')+'</span>');
        } else {
            $("#kbl").val(numeral(Math.abs(kbl.toString())).format('0,0'));
            $(".lbl-bersih").html("Kembali :");
            $(".ttl-bersih").html('Rp. ' + numeral(Math.abs(kbl.toString())).format('0,0'));
            $(".terbilang").html(data_terbilang(Math.abs(kbl.toString())));
        }

    }

    function update_list() {
        var id = $("#id").val();
        var trn_hd_id = $("#trn_hd_id").val();
        var item_id = $("#item_id").val();
        var data_item = $("#item_id").select2('data');
        var item_jns = data_item[0]['item_jns'];
        var item_nm = data_item[0]['text'];
        var qty = $("#qty").val();
        var hrg_sat = numeral($("#hrg_sat").val()).value();
        
        
        if(data_item[0]['item_jns']==="LDT" && data_item[0]['id']==="1"){
           var item_nm = $("#item_nm").val();
           if(item_nm === ""){
                toast("Peringatan", "Nama tindakan harus dimasukkan!", "error");
                $("#item_nm").focus();
                return false;
           }
        }
        if (trn_hd_id === "" || trn_hd_id === null)
        {
            toast("Peringatan", "ID Pasien!", "error");
            return false;
        } else if (item_id === "" || item_id === null)
        {
            toast("Peringatan", "Item Harus Dipilih!", "error");
            return false;
        } else if (qty === "" || qty === null)
        {
            toast("Peringatan", "Keterangan Item Harus Dipilih!", "error");
            return false;
        }else if (hrg_sat === "" || hrg_sat === null)
        {
            toast("Peringatan", "Harga Satuan Harus Diisi!", "error");
            return false;
        }

        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_tagihan/update_list_manual'); ?>",
            data: {"id": id
                , "trn_hd_id": trn_hd_id
                , "item_id": item_id
                , "item_jns": item_jns
                , "item_nm": item_nm
                , "hrg_sat": hrg_sat
                , "qty": qty
                , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")},
            beforeSend: function () {
                $(".btn").attr('disabled', true);
            },
            success: function (resp) {
                $(".btn").attr('disabled', false);
                var obj = jQuery.parseJSON(resp);
                update_csrf(obj);
                if (obj.state === "1") {
                    toast(obj.msg, "Berhasil ", "success");
                    table.ajax.reload();
                    $("#item_id").val('').trigger('change');
                    $("#qty").val('1');
                    $("#hrg_sat").val('0');          
                } else {
                    toast(obj.msg, "Gagal ", "error");
                }
            },
            error: function (event, textStatus, errorThrown) {
                $(".btn").attr('disabled', false);
                swal("Kesalahan!", 'Error Message: ' + textStatus + ' , HTTP Error: ' + errorThrown, "error");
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
                var submit = "<?= site_url('trn_tagihan/hapus_list'); ?>";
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
                            table.ajax.reload();
                            swal("Terhapus!", "Data berhasil di hapus.", "success");
                        } else {
                            swal("Kesalahan!", "Data gagal di hapus.", "error");
                        }
                    },
                    error: function (event, textStatus, errorThrown) {
                        swal("Kesalahan!", 'Error Message: ' + textStatus + ' , HTTP Error: ' + errorThrown, "error");
                    }
                });
            }
        });
    }

    function simpan_transaksi() {
        var id = $("#id").val();
        var trn_hd_id = $("#trn_hd_id").val();
        var bank_id = $("#bank_id").val();
        var jns = "300";
        var ttl_ktr = numeral($("#ttl_ktr").val()).value();
        var t_disc_rp = numeral($("#t_disc_rp").val()).value();
        var t_disc_ps = numeral($("#t_disc_ps").val()).value();
        var ppn_ps = numeral($("#ppn_ps").val()).value();
        var ttl = numeral($("#ttl").val()).value();
        var pmb = numeral($("#pmb").val()).value();
        var byr = numeral($("#byr").val()).value();
        var kbl = numeral($("#kbl").val()).value();
        if( (Number(pmb) > 0 && Number(byr) === 0) ){
            swal({
                title: "Kesalahan!",
                text: "Silahkan masukkan nominal pembayaran!",
                type: "error"
            }).then((result) => {
                if (result.value) {
                    $("#byr").focus();
                }
            });
            return false;
        }if(Number(pmb) > Number(byr)){
            swal({
                title: "Kesalahan!",
                text: "Nominal pembayaran masih kurang!",
                type: "error"
            }).then((result) => {
                if (result.value) {
                    $("#byr").focus();
                }
            });
            return false;
        }
        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_tagihan/simpan_transaksi_manual'); ?>",
            data: {
                "id": id, "trn_hd_id": trn_hd_id
                , "bank_id": bank_id
                , "ttl_ktr": ttl_ktr, "t_disc_rp": t_disc_rp
                , "t_disc_ps": t_disc_ps, "ppn_ps": ppn_ps
                , "ttl": ttl, "pmb": pmb
                , "byr": byr, "kbl": kbl
                , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")},
            beforeSend: function () {
                $(".btn").attr("disabled", true);
            },
            success: function (resp) {
                $(".btn").attr("disabled", false);
                var obj = jQuery.parseJSON(resp);
                update_csrf(obj);
                if (obj.state === "1") {
                    swal({
                        title: "Data Berhasil Di Simpan",
                        text: "Silahkan Cetak Bukti Pembayaran",
                        type: "info",
                        confirmButtonColor: "#c9302c",
                        confirmButtonText: "Cetak Bukti Pembayaran"
                    }).then((result) => {
                        if (result.value) {
                            window.open("<?= site_url('trn_tagihan_terbayar/cetak_tagihan/'); ?>" + trn_hd_id + "/" + jns);
                            load_url('<?= $reload; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>');
                        }
                    });
                } else {
                    toast(obj.msg, "Gagal ", "error");
                }
            },
            error: function (event, textStatus, errorThrown) {
                $(".btn").attr("disabled", false);
                swal("Kesalahan!", 'Error Message: ' + textStatus + ' , HTTP Error: ' + errorThrown, "error");
            }
        });
    }
    
    function format_pendaftaran_terpilih(repo) {
        return repo.text;
    }

    function format_pendaftaran(repo) {
        if (repo.loading)
            return "Mencari data ... ";


        var markup = "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__meta'>" +
                "<div class='select2-result-repository__title'><b style='font-size: 12px;'>" + repo.text + " - " + repo.nm_psn + "</b></div>";

        markup += "<div class='select2-result-repository__statistics'>" +
                "<div class='select2-result-repository__forks'>Dokter : " + repo.kd_peg + " - " + repo.nm_peg + "</div>" +
                "<div class='select2-result-repository__forks'>Kode Registrasi : " + repo.kd_reg + ", Tgl :" + repo.tgl_trn + " </div>" +
                "</div>" +
                "</div></div>";
        return markup;
    }
    
    function format_item_terpilih(repo) {
        return repo.text;
    }

    function format_item(repo) {
        if (repo.loading)
            return "Mencari data ... ";


        var markup = "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__meta'>" +
                "<div class='select2-result-repository__title'><b style='font-size: 12px;'>" + repo.text + "</b></div>";

        markup += "<div class='select2-result-repository__statistics'>" +
                "<div class='select2-result-repository__forks'>Tarif : Rp. " + numeral(repo.hrg_sat).format('0,0') + "</div>" +
                "<div class='select2-result-repository__forks'>Jenis Item : [" + repo.item_jns + "] " + repo.item_jns_nm + "</div>" +
                "</div>" +
                "</div></div>";
        return markup;
    }
</script>