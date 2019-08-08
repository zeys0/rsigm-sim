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
                                                echo form_label($form['trm_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                                echo '<div class="col-sm-12">';
                                                echo form_dropdown($form['trm_id']['name'], $form['trm_id']['data']
                                                        , $form['trm_id']['value'], $form['trm_id']['attr']);
                                                echo form_error('trm_id', '<div class="note">', '</div>');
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
                                echo form_label($form['rak_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo form_dropdown($form['rak_id']['name'], $form['rak_id']['data']
                                        , $form['rak_id']['value'], $form['rak_id']['attr']);
                                echo form_error('rak_id', '<div class="note">', '</div>');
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

                        <div class="col-md-3">
                            <div class="form-group row">
                                <?php
                                echo form_label($form['hrg_sat']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo form_input($form['hrg_sat']);
                                echo form_error('hrg_sat', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group row">
                                        <?php
                                        echo form_label($form['disc_ps']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                        echo '<div class="col-sm-12">';
                                        echo form_input($form['disc_ps']);
                                        echo form_error('disc_ps', '<div class="note">', '</div>');
                                        echo '</div>';
                                        ?>
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <div class="form-group row">
                                        <?php
                                        echo form_label($form['ppn']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                        echo '<div class="col-sm-12">';
                                        echo '<div class="input-group input-group-sm">';
                                        echo '<div class="input-group-append">';
                                        echo '<span class="input-group-text">';
                                        echo '<input type="checkbox" value="10" id="chk_ppn_dt" checked="" name="chk_ppn_dt"> Ya';
                                        echo '</span>';
                                        echo '</div>';
                                        echo form_input($form['ppn']);
                                        echo '</div>';
                                        echo form_error('ppn', '<div class="note">', '</div>');
                                        echo '</div>';
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">         
                            <div class="form-group">
                                <?php
                                echo form_label($form['sub_ttl']['placeholder']
                                        , 'qty', array('class' => 'col-form-label',));
                                echo '<div class="input-group input-group-sm">';
                                echo form_input($form['sub_ttl']);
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
                                            <th style="width: 10px;text-align: center;">Harga</th>
                                            <th style="width: 10px;text-align: center;">Diskon (%)</th>
                                            <th style="width: 10px;text-align: center;">PPn (10%)</th>
                                            <th style="width: 100px;text-align: center;">Sub Total</th>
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
                                            <th>Harga</th>
                                            <th>Diskon (%)</th>
                                            <th>PPn (10%)</th>
                                            <th>Sub Total</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </tfoot>
                                    <tbody></tbody>
                                </table> 
                            </div>                   
                            <hr>
                        </div>
                    </div> 
                    <?php echo form_close(); ?>


                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card text-left" style="min-height: 100px;margin: 15px 0px;">
                                <div class="card-body">
                                    <label>Total Pembelian :</label>
                                    <br>
                                    <label class="m-xs ttl-bersih m--font-brand m--font-boldest"></label>
                                    <hr>
                                    <label style="margin-top: 10px;">Terbilang :</label>
                                    <br>
                                    <label class="no-margins terbilang m--font-brand m--font-boldest"></label>
                                </div>
                            </div>                          
                        </div>
                        <div class="col-lg-7"  style="display: none;">
                            <div class="form-group">
                                <?=
                                form_label($form['ttl_ktr']['placeholder']
                                        , 'ttl_ktr', array('class' => 'col-form-label',));
                                ?>
                                <div class="input-group input-group-sm">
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

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-label">Diskon (Rupiah)</label>
                                        <div class="input-group input-group-sm">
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
                                        <div class="input-group input-group-sm">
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

                            <div class="form-group">
                                <label class="form-label">PPn <small>Centang jika ada PPn 10%</small></label>
                                <div class="input-group input-group-sm">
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
                                <div class="input-group input-group-sm">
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
                </div>
            </div>
        </div>
        <!--/.col-->
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        table_pembelian = $('.dataTable').DataTable({
            "bProcessing": true,
            "bServerSide": false,
            "bPaginate": false,
            "bLengthChange": false,
            "columnDefs": [
                {"orderable": false, "targets": 10}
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

        table_pembelian.columns().every(function () {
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
            hitung_sub_total();
        });

        $("#hrg_sat").on("keyup", function (e) {
            hitung_sub_total();
        });

        $("#disc_ps").on("keyup", function (e) {
            hitung_sub_total();
        });

        $("#chk_ppn_dt").on("click", function (e) {
            hitung_sub_total();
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

        $('#trm_id').select2({
            placeholder: 'Pencarian Penerima',
            dropdownAutoWidth: false,
            width: 'resolve',
            ajax: {
                url: "<?= site_url('r_data/get_m_lks'); ?>",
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
            minimumInputLength: 0,
            minimumResultsForSearch: 10,
            templateResult: format_penerima, // omitted for brevity, see the source of this page
            templateSelection: format_penerima_terpilih // omitted for brevity, see the source of this page
        });

        $('#krm_id').select2({
            placeholder: 'Pencarian Suplier',
            dropdownAutoWidth: false,
            width: 'resolve',
            ajax: {
                url: "<?= site_url('r_data/get_m_sup'); ?>",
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
            minimumInputLength: 0,
            minimumResultsForSearch: 10,
            templateResult: format_suplier, // omitted for brevity, see the source of this page
            templateSelection: format_suplier_terpilih // omitted for brevity, see the source of this page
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

        $("#rak_id").select2({
            placeholder: 'Rak Barang',
            dropdownAutoWidth: false,
            width: 'resolve',
            ajax: {
                url: "<?= site_url('r_data/get_m_rak_trn'); ?>",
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
        
        $('#sat_id').on('select2:select', function (e) {
            hitung_sub_total();
        });
        $('#brg_id').on('select2:select', function (e) {
            var brg_id = $(this).val();
//            var sat_id_select = $('#sat_id');
//            $.ajax({
//                url: "<?= site_url('r_data/get_m_sat_trn'); ?>",
//                type: 'get',
//                dataType: 'json',
//                delay: 250,
//                data: {
//                    brg_id: brg_id
//                }
//            }).then(function (data) {
//                // create the option and append to Select2
//                var option = new Option(data.items[0].text, data.items[0].id, true, true);
//                sat_id_select.append(option).trigger('change');
//                
//                
//                // manually trigger the `select2:select` event
//                sat_id_select.trigger({
//                    type: 'change.select2',
//                    params: {
//                        data: data
//                    }
//                });
//            });
            
            var rak_id_select = $('#rak_id');
            $.ajax({
                url: "<?= site_url('r_data/get_m_rak_trn'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    brg_id: brg_id
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                rak_id_select.append(option).trigger('change');

                // manually trigger the `select2:select` event
                rak_id_select.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        });
    });

    function hitung_sub_total() {
//        // Rumus Menghitung Subtotal Lama
//        var qty = numeral($("#qty").val()).value();
//        var hrg_sat = numeral($("#hrg_sat").val()).value();
//        var disc_ps = $("#disc_ps").val();
//        
//        var sub_ttl_k = Number(qty) * Number(hrg_sat);
//        var sub_ttl_dsc = Number(sub_ttl_k) - (Number(disc_ps)/100) * Number(sub_ttl_k);
//        
//        var ppn = 0;
//        if ($("#chk_ppn_dt").prop("checked")) {
//            ppn = (10 / 100) * Number(sub_ttl_dsc);
//        } else {
//            ppn = 0;
//        }
//        $("#ppn").val(numeral(ppn).format('0,0'));
//        
//        var sub_ttl_ppn = Number(sub_ttl_dsc) + (Number(numeral(ppn).value()));
//        
//        $("#sub_ttl").val(numeral(sub_ttl_ppn).format('0,0'));

        // Rumus Menghitung Subtotal Baru
        var jml_satuan = $("#sat_id").select2('data');
//        console.log(jml_satuan);
        // Number(brg[0]["qty"])
        var qty = numeral($("#qty").val()).value();
        var hrg_sat = numeral($("#hrg_sat").val()).value();
        var disc_ps = $("#disc_ps").val();

        var sub_ttl_k = Number(qty) * Number(hrg_sat);
        var sub_ttl_dsc = Number(sub_ttl_k) - (Number(disc_ps) / 100) * Number(sub_ttl_k);

        var ppn = 0;
        if ($("#chk_ppn_dt").prop("checked")) {
            ppn = Math.round((10 / 100) * (Number(hrg_sat) / Number(jml_satuan[0]["jml"])));
        } else {
            ppn = 0;
        }
        $("#ppn").val(numeral((ppn * (qty * Number(jml_satuan[0]["jml"])))).format('0,0'));

        var sub_ttl_ppn = Number(sub_ttl_dsc) + (Number(numeral((ppn * (qty * Number(jml_satuan[0]["jml"])))).value()));

        $("#sub_ttl").val(numeral(sub_ttl_ppn).format('0,0'));
    }

    function hitung_total() {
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
        $(".ttl-bersih").html('Rp. ' + numeral(total_bersih).format('0,0'));
        $(".terbilang").html(data_terbilang(total_bersih));
    }

    function cek_transaksi() {
        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_beli/cek_transaksi'); ?>",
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
                        url: "<?= site_url('r_data/get_m_lks'); ?>",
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
                        url: "<?= site_url('r_data/get_m_sup'); ?>",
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
                url: "<?= site_url('trn_beli/cek_list'); ?>",
                data: {
                    "id": id,
                    "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
                },
                beforeSend: function () {
                    table_pembelian.clear().draw();
                    hitung_total();
                },
                success: function (resp) {
                    if (resp) {
                        var obj = jQuery.parseJSON(resp);
                        update_csrf(obj);
                        if (obj.data) {
                            var counter = 1;
                            table_pembelian.clear().draw();
                            var ttl_ktr = 0;
                            $.each(obj.data, function (key, value) {
                                table_pembelian.row.add([
                                    counter,
                                    value.kd,
                                    value.nm,
                                    value.batch,
                                    value.tgl_exp,
                                    value.qty,
                                    value.kd_sat,
                                    numeral(value.hrg_sat).format('0,0'),
                                    value.disc_ps,
                                    numeral(value.ppn).format('0,0'),
                                    numeral(value.sub_ttl).format('0,0'),
                                    button_edit(value.trn_dt_id) +
                                    '&nbsp;' +
                                    button_hapus(value.trn_dt_id)
                                ]).draw(false);
                                counter++;
                                ttl_ktr = Number(ttl_ktr) + Number(value.sub_ttl);
                            });
                            $("#ttl_ktr").val(numeral(ttl_ktr).format('0,0'));
                            hitung_total();
                            cek_footer(obj);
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

    function cek_footer(obj) {
        if (obj.footer) {
            $.each(obj.footer, function (key, value) {
                $("#ttl_ktr").val(numeral(value.ttl_ktr).format('0,0'));
                if (Number(value.t_disc_rp) > 0) {
                    $("#chk_disc_rp").attr("checked", true);
                    $("#t_disc_rp").attr("readonly", false).val(numeral(value.t_disc_rp).format('0,0'));
                }
                if (Number(value.t_disc_ps) > 0) {
                    $("#chk_disc_ps").attr("checked", true);
                    $("#t_disc_ps").attr("readonly", false).val(numeral(value.t_disc_ps).format('0,0'));
                }
                if (Number(value.t_ppn_ps) > 0) {
                    $("#chk_ppn").attr("checked", true);
                    $("#t_ppn_ps").val(numeral(value.t_ppn_ps).format('0,0'));
                }
                $("#ttl").val(numeral(value.ttl).format('0,0'));
            });
        }
    }

    function button_hapus(trn_dt_id) {
        return '<button type="button" class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm" onclick="hapus_list(\'' + trn_dt_id + '\')"><i class="fa fa-trash"></i></button>';
    }

    function button_edit(trn_dt_id) {
        return '<button type="button" class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm" onclick="edit_list(\'' + trn_dt_id + '\')"><i class="fa fa-pencil-alt"></i></button>';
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
                var submit = "<?= site_url('trn_beli/hapus_list'); ?>";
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

    function edit_list(trn_dt_id) {
        var submit = "<?= site_url('trn_beli/edit_list'); ?>";
        $.ajax({
            type: "POST",
            url: submit,
            data: {"trn_dt_id": trn_dt_id,
                "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
            },
            beforeSend: function () {
                $(".btn-edit").html('<i class="fa fa-spin fa-refresh"></i>')
                        .attr('disabled', true);
            },
            success: function (resp) {
                var obj = jQuery.parseJSON(resp);
                update_csrf(obj);
                if (obj.data) {
                    var brg_id = "";
                    var sat_id = "";
                    $.each(obj.data, function (key, value) {
                        $("#trn_dt_id").val(value.id);
                        $("#batch").val(value.batch);
                        $("#tgl_exp").val(value.tgl_exp);
                        $("#qty").val(numeral(value.qty).format('0,0'));
                        brg_id = value.brg_id;
                        sat_id = value.sat_id;
                        $("#ppn").val(numeral(value.ppn).format('0,0'));
                        $("#disc_ps").val(value.disc_ps);
                        $("#hrg_sat").val(numeral(value.hrg_sat).format('0,0'));
                    });

                    var brg_id_select = $('#brg_id');
                    $.ajax({
                        url: "<?= site_url('r_data/get_m_brg'); ?>",
                        type: 'get',
                        dataType: 'json',
                        delay: 250,
                        data: {
                            id: brg_id
                        }
                    }).then(function (data) {
                        // create the option and append to Select2
                        var option = new Option(data.items[0].text, data.items[0].id, true, true);
                        brg_id_select.append(option).trigger('change');

                        // manually trigger the `select2:select` event
                        brg_id_select.trigger({
                            type: 'change.select2',
                            params: {
                                data: data
                            }
                        });
                    });

//                    var sat_id_select = $('#sat_id');
//                    $.ajax({
//                        url: "<?= site_url('r_data/get_m_sat_trn'); ?>",
//                        type: 'get',
//                        dataType: 'json',
//                        delay: 250,
//                        data: {
//                            id: sat_id
//                            , brg_id: brg_id
//                        }
//                    }).then(function (data) {
//                        // create the option and append to Select2
//                        var option = new Option(data.items[0].text, data.items[0].id, true, true);
//                        sat_id_select.append(option).trigger('change');
//
//                        // manually trigger the `select2:select` event
//                        sat_id_select.trigger({
//                            type: 'change.select2',
//                            params: {
//                                data: data
//                            }
//                        });
//                    });
                    hitung_sub_total();
                }
                $(".btn-edit").html('<i class="fa fa-pencil-alt"></i>')
                        .attr('disabled', false);
            },
            error: function (event, textStatus, errorThrown) {
                swal("Kesalahan!", 'Error Message: ' + textStatus + ' , HTTP Error: ' + errorThrown, "error");
                $(".btn-edit").html('<i class="fa fa-pencil-alt"></i>')
                        .attr('disabled', false);
                //$(".form-control").attr('disabled',false);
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

        var brg_id = $("#brg_id").val();
        var tgl_exp = $("#tgl_exp").val();
        var batch = $("#batch").val();

        var rak_id = $("#rak_id").val();
        var sat_id = $("#sat_id").val();
        var qty = numeral($("#qty").val()).value();
        var hrg_sat = numeral($("#hrg_sat").val()).value();
        var disc_ps = numeral($("#disc_ps").val()).value();
        var ppn = numeral($("#ppn").val()).value();
        var sub_ttl = numeral($("#sub_ttl").val()).value();

        var ttl_ktr = numeral($("#ttl_ktr").val());
        var t_disc_ps = $("#t_disc_ps").val();
        var t_disc_rp = numeral($("#t_disc_rp").val());
        var t_ppn_ps = numeral($("#t_ppn_ps").val());
        var ttl = numeral($("#ttl").val());

        if (tgl_trn === "" || tgl_trn === null)
        {
            toast("Peringatan", "Tanggal harus diisi!", "error");
            return false;
        } else if (trm_id === "" || trm_id === null)
        {
            toast("Peringatan", "Penerima harus diisi!", "error");
            return false;
        } else if (krm_id === "" || krm_id === null)
        {
            toast("Peringatan", "Suplier harus diisi!", "error");
            return false;
        } else if (brg_id === "" || brg_id === null)
        {
            toast("Peringatan", "Data barang harus diisi!", "error");
            return false;
        } else if (qty === "" || qty === null)
        {
            toast("Peringatan", "Qty harus diisi!", "error");
            return false;
        } else if (hrg_sat === "" || hrg_sat === null) {
            toast("Peringatan", "Harga satuan harus diisi!", "error");
            return false;
        } else if (rak_id === "" || rak_id === null) {
            toast("Peringatan", "Rak barang harus diisi!", "error");
            return false;
        } else if (isNaN(qty) === true) {
            toast("Peringatan", "Qty harus angka!", "error");
            return false;
        } else if (isNaN(hrg_sat) === true)
        {
            toast("Peringatan", "Harga satuan harus angka!", "error");
            return false;
        }

        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_beli/update_list'); ?>",
            data: {"trn_dt_id": trn_dt_id, "id": id
                , "ref_kd": ref_kd, "tgl_trn": tgl_trn
                , "trm_id": trm_id, "krm_id": krm_id
                , "ket": ket, "brg_id": brg_id
                , "tgl_exp": tgl_exp, "batch": batch
                , "sat_id": sat_id, "rak_id":rak_id
                , "qty": numeral(qty).value()
                , "hrg_sat": numeral(hrg_sat).value(), "disc_ps": disc_ps
                , "ppn": numeral(ppn).value(), "sub_ttl": numeral(sub_ttl).value()
                , "ttl_ktr": ttl_ktr.value(), "t_disc_ps": t_disc_ps
                , "t_disc_rp": t_disc_rp.value(), "t_ppn_ps": t_ppn_ps.value(), "ttl": ttl.value()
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
//        $("select").val('');
        $("textarea").val('');
        $('#krm_id').val('').trigger('change');
        table_pembelian.clear().draw();
        $("#t_disc_rp").val('0');
        $("#t_disc_ps").val('0');
        $('.ttl-bersih').html('');
        $('.terbilang').html('');

    }

    function reset_form_barang() {
        $("#trn_dt_id").val('');
        $('#brg_id').val('').trigger('change');
        $("#tgl_exp").val('');
        $("#batch").val('');
        $('#sat_id').val('').trigger('change');
        $("#qty").val('0');

        $("#hrg_sat").val('0');
        $("#disc_ps").val('0');
        $("#ppn").val('0');
        $("#sub_ttl").val('0');

    }

    function simpan_transaksi() {
        var id = $("#id").val();

        var ref_kd = $("#ref_kd").val();
        var tgl_trn = $("#tgl_trn").val();
        var trm_id = $("#trm_id").val();
        var krm_id = $("#krm_id").val();
        var ket = $("#ket").val();

        var ttl_ktr = numeral($("#ttl_ktr").val());
        var t_disc_ps = $("#t_disc_ps").val();
        var t_disc_rp = numeral($("#t_disc_rp").val());
        var t_ppn_ps = numeral($("#t_ppn_ps").val());
        var ttl = numeral($("#ttl").val());

        if (tgl_trn === "") {
            toast("Peringatan", "Tanggal harus diisi!", "error");
            return false;
        } else if (trm_id === "") {
            toast("Peringatan", "Penerima harus diisi!", "error");
            return false;
        } else if (krm_id === "") {
            toast("Peringatan", "Suplier harus diisi!", "error");
            return false;
        }


        $.ajax({
            type: "POST",
            url: "<?= site_url('trn_beli/simpan_transaksi'); ?>",
            data: {"id": id, "ref_kd": ref_kd
                , "tgl_trn": tgl_trn, "trm_id": trm_id
                , "krm_id": krm_id
                , "ket": ket, "ttl_ktr": ttl_ktr.value()
                , "t_disc_ps": t_disc_ps, "t_disc_rp": t_disc_rp.value()
                , "t_ppn_ps": t_ppn_ps.value(), "ttl": ttl.value()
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
                    // console.log(obj.msg);
                    toast(obj.msg, "Gagal ", "error");
                }
                $(".btn-simpan-transaksi").html('<i class="fa fa-save"></i> Simpan Transaksi');
                //$(".form-control").attr('disabled',false);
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
                    url: "<?= site_url('trn_beli/hapus_transaksi'); ?>",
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

    function format_penerima_terpilih(repo) {
        return repo.text;
    }

    function format_penerima(repo) {
        if (repo.loading)
            return "Mencari data ... ";


        var markup = "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__meta'>" +
                "<div class='select2-result-repository__title'><b style='font-size: 12px;'>" + repo.text + "</b></div>";

        markup += "<div class='select2-result-repository__statistics'>" +
                // "<div class='select2-result-repository__forks'>Alamat : " + repo.almt + "</div>" +
                // "<div class='select2-result-repository__forks'>Pemilik : " + repo.pml + " | <i class='fa fa-phone'></i> : " + repo.telp + " | <i class='fa fa-mobile'></i> : " + repo.hp + " </div>" +
                "</div>" +
                "</div></div>";
        return markup;
    }

    function format_suplier_terpilih(repo) {
        return repo.text;
    }

    function format_suplier(repo) {
        if (repo.loading)
            return "Mencari data ... ";


        var markup = "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__meta'>" +
                "<div class='select2-result-repository__title'><b style='font-size: 12px;'>" + repo.text + "</b></div>";

        markup += "<div class='select2-result-repository__statistics'>" +
                "<div class='select2-result-repository__forks'>Alamat : " + repo.almt + "</div>" +
                "<div class='select2-result-repository__forks'>Pemilik : " + repo.pml + " | <i class='fa fa-phone'></i> : " + repo.telp + " | <i class='fa fa-mobile'></i> : " + repo.hp + " </div>" +
                "</div>" +
                "</div></div>";
        return markup;
    }
</script>