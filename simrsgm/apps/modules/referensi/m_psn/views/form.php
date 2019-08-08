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
    , 'class' => 'form-horizontal'
    , 'name' => 'form_add');
echo form_open($submit, $attributes);
//var_dump($psn);
?> 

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
                <li class="nav-item m-tabs__item">
                    <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_1_2" role="tab">
                        <i class="la la-map-marker"></i>
                        Alamat Pasien
                    </a>
                </li>
                <li class="nav-item m-tabs__item">
                    <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_1_3" role="tab">
                        <i class="la la-users"></i>
                        Penanggung Jawab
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
                            echo '<div class="col-sm-6">';
                            echo '<label class="m-checkbox  m-checkbox--focus">';
                            echo form_input($form['is_yayasan']);
                            echo $form['is_yayasan']['placeholder'];
                            echo '<span></span>';
                            echo '</label>';
                            echo form_error('active', '<div class="note">', '</div>');
                            echo '</div>';

                            echo '<div class="col-sm-6">';
                            echo '<label class="m-checkbox  m-checkbox--focus">';
                            echo form_input($form['is_yayasan_kel']);
                            echo $form['is_yayasan_kel']['placeholder'];
                            echo '<span></span>';
                            echo '</label>';
                            echo form_error('active', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-12 form-jabatan">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['jabatan']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_input($form['jabatan']);
                            echo form_error('jabatan', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['psn_gol_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_dropdown($form['psn_gol_id']['name']
                                    , $form['psn_gol_id']['data']
                                    , $form['psn_gol_id']['value']
                                    , $form['psn_gol_id']['attr']);
                            echo form_error('psn_gol_id', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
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
                            echo form_label($form['jn_idn']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_dropdown($form['jn_idn']['name']
                                    , $form['jn_idn']['data']
                                    , $form['jn_idn']['value']
                                    , $form['jn_idn']['attr']);
                            echo form_error('jn_idn', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['no_idn']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_input($form['no_idn']);
                            echo form_error('no_idn', '<div class="note">', '</div>');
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
                            echo form_label($form['stat_nkh']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_dropdown($form['stat_nkh']['name']
                                    , $form['stat_nkh']['data']
                                    , $form['stat_nkh']['value']
                                    , $form['stat_nkh']['attr']);
                            echo form_error('stat_nkh', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['kerja']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_dropdown($form['kerja']['name']
                                    , $form['kerja']['data']
                                    , $form['kerja']['value']
                                    , $form['kerja']['attr']);
                            echo form_error('kerja', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['agama']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_dropdown($form['agama']['name']
                                    , $form['agama']['data']
                                    , $form['agama']['value']
                                    , $form['agama']['attr']);
                            echo form_error('agama', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['gol_drh']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_dropdown($form['gol_drh']['name']
                                    , $form['gol_drh']['data']
                                    , $form['gol_drh']['value']
                                    , $form['gol_drh']['attr']);
                            echo form_error('gol_drh', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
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
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['pend']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_dropdown($form['pend']['name']
                                    , $form['pend']['data']
                                    , $form['pend']['value']
                                    , $form['pend']['attr']);
                            echo form_error('pend', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['stat_wn']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_dropdown($form['stat_wn']['name']
                                    , $form['stat_wn']['data']
                                    , $form['stat_wn']['value']
                                    , $form['stat_wn']['attr']);
                            echo form_error('stat_wn', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="m_tabs_1_2" role="tabpanel">
                <!-- Data Alamat Pasien-->
                <div class="row">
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
                            echo form_label($form['id_prov']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_dropdown($form['id_prov']['name']
                                    , $form['id_prov']['data']
                                    , $form['id_prov']['value']
                                    , $form['id_prov']['attr']);
                            echo form_error('id_prov', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['id_kab']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_dropdown($form['id_kab']['name']
                                    , $form['id_kab']['data']
                                    , $form['id_kab']['value']
                                    , $form['id_kab']['attr']);
                            echo form_error('id_kab', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['id_kec']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_dropdown($form['id_kec']['name']
                                    , $form['id_kec']['data']
                                    , $form['id_kec']['value']
                                    , $form['id_kec']['attr']);
                            echo form_error('id_kec', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['id_kel']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_dropdown($form['id_kel']['name']
                                    , $form['id_kel']['data']
                                    , $form['id_kel']['value']
                                    , $form['id_kel']['attr']);
                            echo form_error('id_kel', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['ngr']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_input($form['ngr']);
                            echo form_error('ngr', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['kdps']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_input($form['kdps']);
                            echo form_error('kdps', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="m_tabs_1_3" role="tabpanel">
                <!-- Data Penanggung Jawab-->
                <div class="row">                
                    <div class="col-lg-12">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['pj_nm']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_input($form['pj_nm']);
                            echo form_error('pj_nm', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>    
                    <div class="col-lg-12">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['pj_stat']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_dropdown($form['pj_stat']['name']
                                    , $form['pj_stat']['data']
                                    , $form['pj_stat']['value']
                                    , $form['pj_stat']['attr']);
                            echo form_error('pj_stat', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                        <div class="form-group row pj-lain">
                            <?php
                            echo '<div class="col-sm-12">';
                            echo form_input($form['pj_lain']);
                            echo form_error('pj_lain', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>                 
                    <div class="col-lg-12">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['pj_almt']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_textarea($form['pj_almt']);
                            echo form_error('pj_almt', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['pj_telp']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_input($form['pj_telp']);
                            echo form_error('pj_telp', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['pj_kerja']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_dropdown($form['pj_kerja']['name']
                                    , $form['pj_kerja']['data']
                                    , $form['pj_kerja']['value']
                                    , $form['pj_kerja']['attr']);
                            echo form_error('pj_kerja', '<div class="note">', '</div>');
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
    <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm" data-dismiss="modal" aria-label="Close">
        Batal
    </button>
    <button type="submit" class="btn btn-outline-primary m-btn--pill btn-sm">
        Simpan
    </button>
</div>
<?php echo form_close(); ?>

<script type="text/javascript">
    $(document).ready(function () {
        $(".form-jabatan").hide();
        var is_yayasan_kel = "<?=$psn['is_yayasan_kel'];?>";
        if(is_yayasan_kel==="t"){
            $("#is_yayasan_kel").attr("checked", true);
        }else{
             $("#is_yayasan_kel").attr("checked", false);
        }
        
        var is_yayasan = "<?=$psn['is_yayasan'];?>";
        if(is_yayasan==="t"){
            $("#is_yayasan").attr("checked", true);
            var checked = $("#is_yayasan").prop("checked");
            cek_yayasan(checked);
        }else{
             $("#is_yayasan").attr("checked", false);
            var checked = $("#is_yayasan").prop("checked");
            cek_yayasan(checked);
        }
        $("#is_yayasan").click(function (e) {
            var checked = $(this).prop("checked");
            cek_yayasan(checked);
        });

        $("#tgl_lhr").inputmask("dd-mm-yyyy", {
            autoUnmask: !0
        });

        $("#psn_gol_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_psn_gol'); ?>",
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
            placeholder: 'Pilih golongan pasien ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_golongan_pasien, // omitted for brevity, see the source of this page
            templateSelection: format_golongan_pasien_terpilih // omitted for brevity, see the source of this page
        });


        var psn_gol_id = "<?= @$psn['psn_gol_id']; ?>";
        var psn_gol_idSelect = $('#psn_gol_id');
        $.ajax({
            url: "<?= site_url('r_data/get_m_psn_gol'); ?>",
            type: 'get',
            dataType: 'json',
            delay: 250,
            data: {
                id: psn_gol_id
            }
        }).then(function (data) {
            // create the option and append to Select2
            var option = new Option(data.items[0].text, data.items[0].id, true, true);
            psn_gol_idSelect.append(option).trigger('change');

            // manually trigger the `select2:select` event
            psn_gol_idSelect.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });

        $("#id_prov").select2({
            ajax: {
                url: "<?= site_url('r_data/get_prov'); ?>",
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
            placeholder: 'Masukkan Provinsi ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $('#id_prov').on('select2:select', function (e) {
            $('#id_kab').val(null).trigger('change');
            $('#id_kec').val(null).trigger('change');
            $('#id_kel').val(null).trigger('change');
        });

        var id_prov = "<?= @$psn['id_prov']; ?>";
        var id_kab = "<?= @$psn['id_kab']; ?>";
        var id_kec = "<?= @$psn['id_kec']; ?>";
        var id_kel = "<?= @$psn['id_kel']; ?>";

        if (id_prov) {
            var id_provSelect = $('#id_prov');
            $.ajax({
                url: "<?= site_url('r_data/get_prov'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    id_prov: id_prov
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                id_provSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                id_provSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }

        $("#id_kab").select2({
            ajax: {
                url: "<?= site_url('r_data/get_kab'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        id_prov: $("#id_prov").val(),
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
            placeholder: 'Masukkan Kabupaten ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $('#id_kab').on('select2:select', function (e) {
            $('#id_kec').val(null).trigger('change');
            $('#id_kel').val(null).trigger('change');
        });

        if (id_kab) {
            var id_kabSelect = $('#id_kab');
            $.ajax({
                url: "<?= site_url('r_data/get_kab'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    id_prov: id_prov,
                    id_kab: id_kab
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                id_kabSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                id_kabSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }

        $("#id_kec").select2({
            ajax: {
                url: "<?= site_url('r_data/get_kec'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        id_kab: $("#id_kab").val(),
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
            placeholder: 'Masukkan Kecamatan ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $('#id_kec').on('select2:select', function (e) {
            $('#id_kel').val(null).trigger('change');
        });

        if (id_kec) {
            var id_kecSelect = $('#id_kec');
            $.ajax({
                url: "<?= site_url('r_data/get_kec'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    id_kec: id_kec,
                    id_kab: id_kab
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                id_kecSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                id_kecSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }

        $("#id_kel").select2({
            ajax: {
                url: "<?= site_url('r_data/get_kel'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        id_kec: $("#id_kec").val(),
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
            placeholder: 'Masukkan Kecamatan ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        if (id_kel) {
            var id_kelSelect = $('#id_kel');
            $.ajax({
                url: "<?= site_url('r_data/get_kel'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    id_kec: id_kec,
                    id_kel: id_kel
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                id_kelSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                id_kelSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }

        $(".pj-lain").hide();
        $("#pj_stat").change(function () {
            cek_pj($(this).val());
        });
        var pj_stat = $("#pj_stat").val();
        cek_pj(pj_stat);
        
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

        hitung_usia();
        $("#form_add").on("submit", function (event) {
            event.preventDefault();
            var input = $(this).serialize();
            var submit = "<?php echo $submit; ?>";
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
                                table.ajax.reload();
                                $('#form-modal').modal("hide");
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
    });

    function cek_yayasan(checked){
        if (checked === true) {
            $(".form-jabatan").show();
            $("#jabatan").focus();
        } else {
            $(".form-jabatan").hide("fast");
        }
    }

    function cek_pj(stat){
        if (stat === "Lainnya") {
            $(".pj-lain").show('fast');
            $(".pj-lain").attr('required', 'required');
        } else {
            $(".pj-lain").hide('fast');
            $(".pj-lain").attr('required', 'required');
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
            url: "<?= site_url('register_pasien/hitung_usia'); ?>",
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

    function format_golongan_pasien_terpilih(repo) {
        return repo.text;
    }

    function format_golongan_pasien(repo) {
        if (repo.loading)
            return "Mencari data ... ";


        var markup = "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__meta'>" +
                "<div class='select2-result-repository__title'><b style='font-size: 12px;'>" + repo.text + "</b></div>";

        markup += "<div class='select2-result-repository__statistics'>" +
                "<div class='select2-result-repository__forks'>Deskripsi : " + repo.ket + "</div>" +
                "<div class='select2-result-repository__forks'>Jenis Kartu : " + repo.jns_kartu + " </div>" +
                "</div>" +
                "</div></div>";
        return markup;
    }
</script>