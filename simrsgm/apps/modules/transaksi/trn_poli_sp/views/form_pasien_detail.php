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
echo form_open($submit, $attributes);
    echo form_input($form['id']);
    echo form_input($form['daftar_id']);
    echo form_input($form['psn_id']);
?>
<svg height="5" width="5" xmlns="http://www.w3.org/2000/svg" version="1.1">
    <defs>
        <pattern id="cof-green" patternUnits="userSpaceOnUse" width="5" height="5">
            <image xlink:href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0naHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmcnIHdpZHRoPScxMCcgaGVpZ2h0PScxMCc+DQogIDxyZWN0IHdpZHRoPScxMCcgaGVpZ2h0PScxMCcgZmlsbD0nZ3JlZW4nLz4NCiAgPHBhdGggZD0nTS0xLDEgbDIsLTINCiAgICAgICAgICAgTTAsMTAgbDEwLC0xMA0KICAgICAgICAgICBNOSwxMSBsMiwtMicgc3Ryb2tlPScjMDAwMDAwJyBzdHJva2Utd2lkdGg9JzEnLz4NCjwvc3ZnPg0K"
                   x="0" y="0" width="5" height="5">
            </image>
        </pattern>
    </defs>

    <defs>
        <pattern id="cof-white" patternUnits="userSpaceOnUse" width="5" height="5">
            <image xlink:href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0naHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmcnIHdpZHRoPSc1JyBoZWlnaHQ9JzUnPg0KICA8cmVjdCB3aWR0aD0nNScgaGVpZ2h0PSc1JyBmaWxsPSd3aGl0ZScvPg0KICA8cGF0aCBkPSdNMCA1TDUgMFpNNiA0TDQgNlpNLTEgMUwxIC0xWicgc3Ryb2tlPScjODg4JyBzdHJva2Utd2lkdGg9JzEnLz4NCjwvc3ZnPg=="
                   x="0" y="0" width="5" height="5">
        </pattern>
    </defs>

    <defs>
        <pattern id="fis" patternUnits="userSpaceOnUse" width="5" height="5">
            <image xlink:href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0naHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmcnIHdpZHRoPScxMCcgaGVpZ2h0PScxMCc+DQogIDxyZWN0IHdpZHRoPScxMCcgaGVpZ2h0PScxMCcgZmlsbD0nIzkwMzkzOScvPg0KICA8cGF0aCBkPSdNLTEsMSBsMiwtMg0KICAgICAgICAgICBNMCwxMCBsMTAsLTEwDQogICAgICAgICAgIE05LDExIGwyLC0yJyBzdHJva2U9JyMwMDAwMDAnIHN0cm9rZS13aWR0aD0nMScvPg0KPC9zdmc+DQo="
                   x="0" y="0" width="5" height="5">
            </image>
        </pattern>
    </defs>

    <defs>
        <pattern id="poc" patternUnits="userSpaceOnUse" width="5" height="5">
            <image xlink:href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0naHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmcnIHdpZHRoPSc2JyBoZWlnaHQ9JzQ5Jz4NCiAgPHJlY3Qgd2lkdGg9JzMnIGhlaWdodD0nNTAnIGZpbGw9JyNmZmYnLz4NCiAgPHJlY3QgeD0nMycgd2lkdGg9JzEnIGhlaWdodD0nNTAnIGZpbGw9JyNjY2MnLz4NCjwvc3ZnPg0K"
                   x="0" y="0" width="5" height="5">
            </image>
        </pattern>
    </defs>
</svg>

<div class="m-alert m-alert--square alert alert-success alert-dismissible fade show" >
    NAMA PASIEN : <b><?= ucwords($psn[0]['nm_psn']); ?></b> / <?= strtoupper($psn[0]['klmn']); ?> / <?= hitung_umur($psn[0]['tgl_lhr']); ?> 				  	
</div>

<div class="m-portlet m-portlet--tabs">
    <div class="m-portlet__head">
        <div class="m-portlet__head-tools">
            <ul class="nav nav-tabs m-tabs-line m-tabs-line--primary m-tabs-line--2x" role="tablist">
                <li class="nav-item m-tabs__item">
                    <a class="nav-link m-tabs__link" href="javascript:void(0)" role="tab" 
                       onclick="load_url('<?= $show_odontogram_awal."?id=".$form['daftar_id']['value']; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>')">
                        <i class="la la-cog"></i>
                        Odontogram Awal
                    </a>
                </li>
                <li class="nav-item m-tabs__item">
                    <a class="nav-link m-tabs__link  active show" data-toggle="tab" href="#m_tabs_1_1" role="tab" aria-selected="false">
                        <i class="la la-briefcase"></i>
                        Tindakan Medis
                    </a>
                </li>
                <li class="nav-item m-tabs__item">
                    <a class="nav-link m-tabs__link" href="javascript:void(0)" role="tab" 
                       onclick="load_url('<?= $show_resep."?id=".$form['daftar_id']['value']; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>')">
                        <i class="la la-medkit"></i>
                        Resep Obat
                    </a>
                </li>
                <li class="nav-item m-tabs__item">
                    <a class="nav-link m-tabs__link" href="javascript:void(0)" role="tab" 
                       onclick="load_url('<?= $show_rujukan."?id=".$form['daftar_id']['value']; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>')">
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
                    <div class="col-lg-12">
                        <center>
                            <h3>Penilaian Medis Pasien Rawat Jalan</h3>
                        </center>
                    </div>
                    <div class="col-lg-5">
                        Nama Pasien : <b><?= ucwords($psn[0]['nm_psn']); ?></b>
                    </div>
                    <div class="col-lg-3 text-left">
                        No. RM : <b><?= ucwords($psn[0]['kd_psn']); ?></b>
                    </div>
                    <div class="col-lg-4 text-left">
                        Tanggal Kunjungan : <b><?= ucwords($psn[0]['tgl_trn']); ?></b>
                    </div>

                    <div class="col-lg-12">
                        <hr>
                            <h3>A. Pengkajian Keperawatan</h3>
                            <b>Data Antropometri</b>

                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group row">
                            <?php
                            echo form_label($form['tinggi_badan']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
                            echo '<div class="col-sm-9">';
                            echo '<div class="input-group input-group-sm">';
                            echo form_input($form['tinggi_badan']);
                            echo '<div class="input-group-append">';
                            echo '<span class="input-group-text">cm</span>';
                            echo '</div>';
                            echo form_error('oa_sisi_gigi', '<div class="note">', '</div>');
                            echo '</div>';
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['berat_badan']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
                            echo '<div class="col-sm-9">';
                            echo '<div class="input-group input-group-sm">';
                            echo form_input($form['berat_badan']);
                            echo '<div class="input-group-append">';
                            echo '<span class="input-group-text">Kg</span>';
                            echo '</div>';
                            echo form_error('oa_sisi_gigi', '<div class="note">', '</div>');
                            echo '</div>';
                            echo '</div>';
                            ?>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <b>Tanda Vital</b>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label("Tekanan Darah", '', array('class' => 'col-sm-3 col-form-label',));
                            echo '<div class="col-sm-9">';
                            echo '<div class="input-group input-group-sm">';
                            echo form_input($form['darah_sistolik']);
                            echo '<div class="input-group-append">';
                            echo '<span class="input-group-text">mm</span>';
                            echo '</div>';
                            echo form_input($form['darah_diastolik']);
                            echo '<div class="input-group-append">';
                            echo '<span class="input-group-text">hg</span>';
                            echo '</div>';
                            echo form_dropdown($form['tipe_tekanan_darah']['name']
                                    , $form['tipe_tekanan_darah']['data']
                                    , $form['tipe_tekanan_darah']['value']
                                    , $form['tipe_tekanan_darah']['attr']);
                            echo '</div>';
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['vs_nadi']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
                            echo '<div class="col-sm-9">';
                            echo '<div class="input-group input-group-sm">';
                            echo form_input($form['vs_nadi']);
                            echo '<div class="input-group-append">';
                            echo '<span class="input-group-text">x/menit</span>';
                            echo '</div>';
                            echo form_error('vs_nadi', '<div class="note">', '</div>');
                            echo '</div>';
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['vs_temperature']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
                            echo '<div class="col-sm-9">';
                            echo '<div class="input-group input-group-sm">';
                            echo form_input($form['vs_temperature']);
                            echo '<div class="input-group-append">';
                            echo '<span class="input-group-text"><sup>o</sup>C</span>';
                            echo '</div>';
                            echo form_error('vs_temperature', '<div class="note">', '</div>');
                            echo '</div>';
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                                echo form_label($form['vs_respiration']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
                                echo '<div class="col-sm-9">';
                                echo '<div class="input-group input-group-sm">';
                                echo form_input($form['vs_respiration']);
                                echo '<div class="input-group-append">';
                                echo '<span class="input-group-text">x/menit</span>';
                                echo '</div>';
                                echo form_error('vs_respiration', '<div class="note">', '</div>');
                                echo '</div>';
                                echo '</div>';
                            ?>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <b>Fungsional</b>
                    </div>
                    <div class="col-lg-6">
                        <div class="m-form__group form-group row">
                            <?php
                            echo form_label("Alat Bantu", '', array('class' => 'col-sm-3 col-form-label',));
                            echo '<div class="col-sm-9">';
                            echo '<div class="m-radio-inline">';
                            echo '<label class="m-radio">';
                            echo form_radio($form['alat_bantu_ya'],"Ya" ,(@$tindakan['alat_bantu'] === "Ya") ? true : false);
                            echo $form['alat_bantu_ya']['placeholder'];
                            echo '<span></span>';
                            echo '</label>';
                            echo '<label class="m-radio">';
                            echo form_radio($form['alat_bantu_tidak'],"Tidak" ,(@$tindakan['alat_bantu'] === "Tidak") ? true : false);
                            echo $form['alat_bantu_tidak']['placeholder'];
                            echo '<span></span>';
                            echo '</label>';
                            echo form_error('active', '<div class="note">', '</div>');
                            echo '</div>';
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['resiko_jatuh']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
                            echo '<div class="col-sm-9">';
                            echo form_dropdown($form['resiko_jatuh']['name']
                                    , $form['resiko_jatuh']['data']
                                    , $form['resiko_jatuh']['value']
                                    , $form['resiko_jatuh']['attr']);
                            echo form_error('resiko_jatuh', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['adl']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
                            echo '<div class="col-sm-9">';
                            echo form_dropdown($form['adl']['name']
                                    , $form['adl']['data']
                                    , $form['adl']['value']
                                    , $form['adl']['attr']);
                            echo form_error('adl', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['skala_nyeri']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
                            echo '<div class="col-sm-9">';
                            echo '<div class="input-group input-group-sm">';
                            echo form_dropdown($form['skala_nyeri']['name']
                                    , $form['skala_nyeri']['data']
                                    , $form['skala_nyeri']['value']
                                    , $form['skala_nyeri']['attr']);
                            echo form_error('skala_nyeri', '<div class="note">', '</div>');
                            echo '<div class="input-group-append">';
                            echo '<span class="input-group-text lbl-skala-nyeri">Tidak Nyeri</span>';
                            echo '</div>';
                            echo form_error('skala_nyeri', '<div class="note">', '</div>');
                            echo '</div>';
                            echo '</div>';
                            ?>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <b>Pengkajian Nutrisi & Riwayat Alergi Obat dan Makanan</b>
                    </div>
                    <div class="col-lg-6">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group row">
                                    <?php
                                    echo form_label($form['pengkajian_nutrisi']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
                                    echo '<div class="col-sm-9">';
                                    echo form_dropdown($form['pengkajian_nutrisi']['name']
                                            , $form['pengkajian_nutrisi']['data']
                                            , $form['pengkajian_nutrisi']['value']
                                            , $form['pengkajian_nutrisi']['attr']);
                                    echo form_error('pengkajian_nutrisi', '<div class="note">', '</div>');
                                    echo '</div>';
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <b>Edukasi</b>
                            </div>
                            <div class="col-lg-12">

                                <?php
                                if(isset($tindakan['edukasi']) && !empty($tindakan['edukasi'])){
                                    $dt_edukasi = explode(",", $tindakan['edukasi']);
                                }else{
                                    $dt_edukasi = array();
                                }
                                $edu_a = "";
                                $edu_b = "";
                                foreach ($edukasi as $value) {
                                    $data = array(
                                        'name' => 'edukasi[]',
                                        'id' => 'edukasi',
                                        'value' => $value['id'],
                                        'checked' => FALSE
                                    );
                                    foreach ($dt_edukasi as $dt_edu) {
                                        if ($dt_edu == $value['id']) {
                                            $data = array(
                                                'name' => 'edukasi[]',
                                                'id' => 'edukasi',
                                                'value' => $value['id'],
                                                'checked' => TRUE
                                            );
                                        }
                                    }

                                    if ($value['id'] & 1) {
                                        $edu_a .= '<div class="checkbox"><label class="m-checkbox  m-checkbox--focus">'
                                                . form_checkbox($data)
                                                . $value['nm']
                                                . '<span></span></label></div>';
                                    } else {
                                        $edu_b .= '<div class="checkbox"><label class="m-checkbox  m-checkbox--focus">'
                                                . form_checkbox($data)
                                                . $value['nm']
                                                . '<span></span></label></div>';
                                    }
                                }
                                ?> 
                                <div class="row">
                                    <div class="col-sm-6">
                                        <?= $edu_a; ?>
                                    </div>
                                    <div class="col-sm-6">
                                        <?= $edu_b; ?>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="row">
                            <div class="col-lg-12">
                                <b>Hambatan Komunikasi</b>
                            </div>
                            <div class="col-lg-12">
                                <div class="m-form__group form-group row">
                                    <?php
                                    echo form_label("Alergi Obat dan Makanan", '', array('class' => 'col-sm-3 col-form-label',));
                                    echo '<div class="col-sm-9">';
                                    echo '<div class="m-radio-inline">';
                                    echo '<label class="m-radio">';
                                    echo form_radio($form['riwayat_alergi_ya'],"1",(@$tindakan['riwayat_alergi'] === "1") ? true : false);
                                    echo $form['riwayat_alergi_ya']['placeholder'];
                                    echo '<span></span>';
                                    echo '</label>';
                                    echo '<label class="m-radio">';
                                    echo form_radio($form['riwayat_alergi_tidak'],"0",(@$tindakan['riwayat_alergi'] === "0") ? true : false);
                                    echo $form['riwayat_alergi_tidak']['placeholder'];
                                    echo '<span></span>';
                                    echo '</label>';
                                    echo form_error('active', '<div class="note">', '</div>');
                                    echo '</div>';
                                    echo '</div>';
                                    ?>
                                </div>

                                <div class="form-group row ket-riwayat-alergi" style="display: none;">
                                    <?php
                                    echo form_label("Jika ada sebutkan", '', array('class' => 'col-sm-12 col-form-label',));
                                    echo '<div class="col-sm-12">';
                                    echo form_textarea($form['ket_riwayat_alergi']);
                                    echo form_error('ket_riwayat_alergi', '<div class="note">', '</div>');
                                    echo '</div>';
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="m-form__group form-group row">
                                    <?php
                                    echo form_label("Hambatan Komunikasi", '', array('class' => 'col-sm-3 col-form-label',));
                                    echo '<div class="col-sm-9">';
                                    echo '<div class="m-radio-inline">';
                                    echo '<label class="m-radio">';
                                    echo form_radio($form['hambatan_komunikasi_ya'],"1",(@$tindakan['hambatan_komunikasi'] === "1") ? true : false);
                                    echo $form['hambatan_komunikasi_ya']['placeholder'];
                                    echo '<span></span>';
                                    echo '</label>';
                                    echo '<label class="m-radio">';
                                    echo form_radio($form['hambatan_komunikasi_tidak'],"0",(@$tindakan['hambatan_komunikasi'] === "0") ? true : false);
                                    echo $form['hambatan_komunikasi_tidak']['placeholder'];
                                    echo '<span></span>';
                                    echo '</label>';
                                    echo form_error('active', '<div class="note">', '</div>');
                                    echo '</div>';
                                    echo '</div>';
                                    ?>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="form-group row">
                                    <?php
                                    echo form_label($form['id_perawat']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
                                    echo '<div class="col-sm-9">';
                                    echo form_dropdown($form['id_perawat']['name']
                                            , $form['id_perawat']['data']
                                            , $form['id_perawat']['value']
                                            , $form['id_perawat']['attr']);
                                    echo form_error('id_perawat', '<div class="note">', '</div>');
                                    echo '</div>';
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-lg-12">
                        <hr>
                            <h3>B. Pengkajian Medis</h3>
                    </div>
                    
                    
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['keluhan_utama']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_textarea($form['keluhan_utama']);
                            echo form_error('keluhan_utama', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['anamnesa']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_textarea($form['anamnesa']);
                            echo form_error('anamnesa', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['pemeriksaan_objektif']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_textarea($form['pemeriksaan_objektif']);
                            echo form_error('pemeriksaan_objektif', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['pemeriksaan_penunjang']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_textarea($form['pemeriksaan_penunjang']);
                            echo form_error('pemeriksaan_penunjang', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group row">
                                    <?php
                                    echo form_label($form['oa_sisi_gigi']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                    echo '<div class="col-sm-12">';
                                    echo form_dropdown($form['oa_sisi_gigi']['name']
                                            , $form['oa_sisi_gigi']['data']
                                            , $form['oa_sisi_gigi']['value']
                                            , $form['oa_sisi_gigi']['attr']);
                                    echo form_error('oa_sisi_gigi', '<div class="note">', '</div>');
                                    echo '</div>';
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group row">
                                    <?php
                                    echo form_label($form['oa_diag_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                    echo '<div class="col-sm-12">';
                                    echo form_dropdown($form['oa_diag_id']['name']
                                            , $form['oa_diag_id']['data']
                                            , $form['oa_diag_id']['value']
                                            , $form['oa_diag_id']['attr']);
                                    echo form_error('oa_diag_id', '<div class="note">', '</div>');
                                    echo '</div>';
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group row">
                                    <?php
                                    echo form_label($form['oa_trp_gigi_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                    echo '<div class="col-sm-12">';
                                    echo form_dropdown($form['oa_trp_gigi_id']['name']
                                            , $form['oa_trp_gigi_id']['data']
                                            , $form['oa_trp_gigi_id']['value']
                                            , $form['oa_trp_gigi_id']['attr']);
                                    echo form_error('oa_trp_gigi_id', '<div class="note">', '</div>');
                                    echo '</div>';
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-8">
                        <center>
                            <div id="odontogram-tindakan"></div>
                            <hr>
                                <button type="button" class="btn btn-outline-primary m-btn--pill btn-sm btn-all-element">
                                    Semua Elemen Gigi
                                </button>
                        </center>
                    </div>
                    
                    <div class="col-lg-12">
                        <table class="table table-sm table-striped- table-bordered table-hover table-checkable table-odon-tindak">
                            <thead>
                                <tr>
                                    <th style="min-width: 10px;width: 10px;text-align: center;">
                                        No.
                                    </th>
                                    <th style="width: 100px;text-align: center;">Elemen Gigi</th>
                                    <th style="width: 100px;text-align: center;">Sisi Gigi</th>
                                    <th style="width: 120px;text-align: center;">Diagnosa</th>
                                    <th style="text-align: center;">Terapi</th>
                                    <th style="text-align: center;">Sisi Gigi</th>
                                    <th style="text-align: center;">Diagnosa ID</th>
                                    <th style="text-align: center;">Terapi Gigi ID</th>
                                    <th style="text-align: center;">Posisi</th>
                                    <th style="text-align: center;">X</th>
                                    <th style="text-align: center;">Y</th>
                                    <th style="width: 80px;text-align: center;">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>ID</th>
                                    <th>Elemen Gigi</th>
                                    <th>Sisi Gigi</th>
                                    <th>Diagnosa</th>
                                    <th>Terapi</th>
                                    <th>Sisi Gigi</th>
                                    <th>Diagnosa ID</th>
                                    <th>Terapi Gigi ID</th>
                                    <th>Posisi</th>
                                    <th>X</th>
                                    <th>Y</th>
                                    <th>ID</th>
                                </tr>
                            </tfoot>
                            <tbody></tbody>
                        </table> 
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['anjuran']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_textarea($form['anjuran']);
                            echo form_error('anjuran', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['tindakan']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_textarea($form['tindakan']);
                            echo form_error('tindakan', '<div class="note">', '</div>');
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    
                    <div class="col-lg-12">
                        <div class="form-group row">
                            <?php
                            echo form_label($form['id_dpjp']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                            echo '<div class="col-sm-12">';
                            echo form_dropdown($form['id_dpjp']['name']
                                    , $form['id_dpjp']['data']
                                    , $form['id_dpjp']['value']
                                    , $form['id_dpjp']['attr']);
                            echo form_error('id_dpjp', '<div class="note">', '</div>');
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
<script defer src="<?= base_url('assets/custom/odontogram/knockout-2.0.0.js'); ?>"></script>
<script defer src="<?= base_url('assets/custom/odontogram/jquery.svg.min.js'); ?>"></script>
<script defer src="<?= base_url('assets/custom/odontogram/jquery.svggraph.min.js'); ?>"></script> 
<script defer src="<?= base_url('assets/custom/odontogram/odontogram-tindakan.js?ver=1.1'); ?>"></script>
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

        $("#oa_sisi_gigi").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_sisi_gigi'); ?>",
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
            placeholder: 'Pilih Sisi Gigi ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $("#oa_diag_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_diag'); ?>",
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
            placeholder: 'Pilih Diagnosis ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $("#oa_trp_gigi_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_trp_gigi'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        // 3 = Poli Spesialis
                        poli_id: "3, 2",
                        id_dpjp: $("#id_dpjp").val(),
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
            placeholder: 'Pilih Terapi Gigi ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        $(".btn-all-element").click(function () {
            submit_odon_tindak('ALL', '-', 0, 0);
        });
        
        // Tabel odontogram tindakan Start

        var column_list_odon_tindak = [
            {"data": null
            },
            {"data": "elemen_gigi",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_sisi_gigi",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_diag",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_trp_gigi",
                render: function (data, type, row) {
                    if(row.stat_odon==="awal"){
                        return data + '<br><small><i>Odontogram Awal</i></small>';
                    }else if(row.stat_odon==="periksa_sebelum"){
                        return data + '<br><small><i>Pemeriksaan Sebelumnya</i></small>';
                    }else{
                        return data;
                    }
                }
            },
            {"data": "sisi_gigi",
                render: $.fn.dataTable.render.text()
            },
            {"data": "diag_id",
                render: $.fn.dataTable.render.text()
            },
            {"data": "trp_gigi_id",
                render: $.fn.dataTable.render.text()
            },
            {"data": "posisi",
                render: $.fn.dataTable.render.text()
            },
            {"data": "x",
                render: $.fn.dataTable.render.text()
            },
            {"data": "y",
                render: $.fn.dataTable.render.text()
            },
            {"data": null,
                render: function (data, type, row) {
                    if(row.stat_odon==="awal"){
                        return '<center>OA</center>';
                    }else if(row.stat_odon==="periksa_sebelum"){
                        return '<center>PS</center>';
                    }else{
                        var btn = '<center>' +
                                '<a class="btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill btn-sm"' +
                                ' href="javascript:void(0);">' +
                                '<i class="fa fa-trash"></i>' +
                                '</a>' +
                                '</center>';
                        return btn;
                    }
                }
            }
        ];

        var column_def_odon_tindak = [
            {
                "orderable": false,
                "targets": 0,
                "width": "10px",
                "class": "text-center",
            },
            {
                "orderable": true,
                "targets": 1,
                "class": "text-center",
            },
            {
                "visible": false,
                "targets": 5,
            },
            {
                "visible": false,
                "targets": 6,
            },
            {
                "visible": false,
                "targets": 7,
            },
            {
                "visible": false,
                "targets": 8,
            },
            {
                "visible": false,
                "targets": 9,
            },
            {
                "visible": false,
                "targets": 10,
            }
        ];

        table_odon_tindak = $('.table-odon-tindak').DataTable({
            "bProcessing": false,
            "bServerSide": false,
            "lengthMenu": [[-1], ["All"]],
            "columnDefs": column_def_odon_tindak,
            "columns": column_list_odon_tindak,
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

        $('.table-odon-tindak').tooltip({
            selector: "[data-toggle=tooltip]",
            container: "body"
        });

        $('.table-odon-tindak tfoot th').each(function () {
            var title = $('.table-odon-tindak tfoot th').eq($(this).index()).text();
            if (title !== "Aksi" && title !== "ID") {
                $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
            } else {
                $(this).html('');
            }
        });
        
        $('.table-odon-tindak tbody').on( 'click', 'i.fa-trash', function () {
            table_odon_tindak
                .row( $(this).parents('tr') )
                .remove()
                .draw();
            renderSvgOdonTindak();
        } );

        table_odon_tindak.columns().every(function () {
            var that = this;
            $('input', this.footer()).on('keyup change', function (ev) {
                that
                        .search(this.value)
                        .draw();
            });
        });
        table_odon_tindak.on( 'order.dt search.dt', function () {
            table_odon_tindak.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                cell.innerHTML = i+1;
            } );
        } ).draw();
        // Tabel odontogram tindakan End
        
        // Render gambar odontogram start
        $('#odontogram-tindakan').svg({
            settings: {width: '620px', height: '280px'}
        });
        renderSvgOdonTindak();
        // Render gambar odontogram end

        // Script pemeriksaan pasien Start
        $("input[name=riwayat_alergi]").click(function (e) {
            var checked = $(this).val();
            // Jika riwayat Alergi ada maka harus disebutkan
            if (checked === "1") {
                $(".ket-riwayat-alergi").show("fast");
                $("#ket_riwayat_alergi").attr("required", true).focus();
            } else {
                $(".ket-riwayat-alergi").hide("fast");
                $("#ket_riwayat_alergi").attr("required", false);
            }
        });
        
        stat_riwayat_alergi();
        
        function stat_riwayat_alergi(){
            var checked = "<?=@$tindakan['riwayat_alergi'];?>";
            // Jika riwayat Alergi ada maka harus disebutkan
            if (checked === "1") {
                $(".ket-riwayat-alergi").show("fast");
                $("#ket_riwayat_alergi").attr("required", true).focus();
            } else {
                $(".ket-riwayat-alergi").hide("fast");
                $("#ket_riwayat_alergi").attr("required", false);
            }
        }
        
        set_skala_nyeri();

        $("#skala_nyeri").change(function () {
            set_skala_nyeri();
        });

        function set_skala_nyeri() {
            var skala_nyeri = $("#skala_nyeri").val();
            if (skala_nyeri === "0") {
                $(".lbl-skala-nyeri").html("Tidak Nyeri");
            } else if (Number(skala_nyeri) >= 1 && Number(skala_nyeri) <= 3) {
                $(".lbl-skala-nyeri").html("Nyeri Ringan");
            } else if (Number(skala_nyeri) >= 4 && Number(skala_nyeri) <= 6) {
                $(".lbl-skala-nyeri").html("Nyeri Sedang");
            } else if (Number(skala_nyeri) >= 7 && Number(skala_nyeri) <= 10) {
                $(".lbl-skala-nyeri").html("Nyeri Berat");
            } else {
                $(".lbl-skala-nyeri").html("-");
            }
        }

        $("#id_perawat").select2({
            ajax: {
                url: "<?= site_url('r_data/get_ref_perawat'); ?>",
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
            placeholder: 'Pilih Perawat ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });
        
        var id_perawat = "<?= @$tindakan['id_perawat']; ?>";

        if (id_perawat) {
            var id_perawatSelect = $('#id_perawat');
            $.ajax({
                url: "<?= site_url('r_data/get_ref_perawat'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    id: id_perawat
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                id_perawatSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                id_perawatSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }

        $("#diagnosis_utama").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_diag'); ?>",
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
            placeholder: 'Pilih Diagnosis ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });
        
        $("#diagnosis_penyerta").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_diag'); ?>",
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
            placeholder: 'Pilih Diagnosis ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });
        
        $("#id_dpjp").select2({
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
        
        var id_dpjp = "<?= @$tindakan['id_dpjp']; ?>";
        if(!id_dpjp){
            id_dpjp = "<?= @$val['peg_id']; ?>";
        }
        if (id_dpjp) {
            var id_dpjpSelect = $('#id_dpjp');
            $.ajax({
                url: "<?= site_url('r_data/get_ref_dokter'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    id: id_dpjp
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                id_dpjpSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                id_dpjpSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }
        
        get_table_odon_tindak();
        // Script pemeriksaaan pasien End
        
        $("#form_add").on("submit", function (event) {
            event.preventDefault();
            var input = $(this).serialize();
            var submit = $(this).attr('action');
            
            var data = table_odon_tindak.rows().data();
            var table = [];
            $.each(data, function (key, value) {
                if(value.stat_odon!=="awal" && value.stat_odon!=="periksa_sebelum"){                    
                    table.push(value);
                }
            });
            input+= '&table=' + JSON.stringify(table);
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
    });

    // Fungsi odontogram tindakan Start
    function get_table_odon_tindak(){
        var rm_psn_id = "<?= @$tindakan['id']; ?>";
        var psn_id = $("#psn_id").val();
        $.ajax({
            type: "POST",
            url: "<?=site_url('trn_poli_sp/get_trn_odon_tindak');?>",
            data: {
                "rm_psn_id": rm_psn_id
                , "psn_id": psn_id
                , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
            },
            success: function (resp) {
                var obj = jQuery.parseJSON(resp);
                update_csrf(obj);
                if (obj.state === "1") {
                    table_odon_tindak.rows.add(obj.data).draw(false);
                    renderSvgOdonTindak();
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
    
    function submit_odon_tindak(elemen_gigi, posisi, x, y) {
        var sisi_gigi = $("#oa_sisi_gigi").val();
        var oa_sisi_gigi = $('#oa_sisi_gigi').select2('data');
        if(oa_sisi_gigi.length === 0) {
          alert("Sisi gigi belum dipilih!");
          return false;
        }
        
        var diag_id = $("#oa_diag_id").val();
        var oa_diag_id = $('#oa_diag_id').select2('data');
        if(oa_diag_id.length === 0) {
          alert("Diagnosis belum dipilih!");
          return false;
        }
        
        var trp_gigi_id = $("#oa_trp_gigi_id").val();
        var oa_trp_gigi_id = $('#oa_trp_gigi_id').select2('data');
        if(oa_trp_gigi_id.length === 0) {
          alert("Terapi belum dipilih!");
          return false;
        }
        
        table_odon_tindak.row.add( {
            "elemen_gigi": elemen_gigi,
            "nm_sisi_gigi": oa_sisi_gigi[0].text,
            "nm_diag": oa_diag_id[0].text,
            "nm_trp_gigi": oa_trp_gigi_id[0].text,
            "sisi_gigi": sisi_gigi,
            "diag_id": diag_id,
            "trp_gigi_id": trp_gigi_id,
            "posisi": posisi,
            "x": x,
            "y": y
        } ).draw();
        
        $('#oa_sisi_gigi').val(null).trigger('change');
        $('#oa_diag_id').val(null).trigger('change');
        $('#oa_trp_gigi_id').val(null).trigger('change');
        renderSvgOdonTindak();
    }

    function delete_odontogram_tindak(id) {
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

                $.ajax({
                    type: "POST",
                    url: "<?= site_url('trn_poli_sp/delete_odontogram_awal'); ?>",
                    data: {
                        "id": id
                        , "stat": "delete"
                        , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
                    },
                    success: function (resp) {
                        var obj = jQuery.parseJSON(resp);
                        update_csrf(obj);
                        if (obj.state === "1") {
                            $('#oa_sisi_gigi').val(null).trigger('change');
                            $('#oa_diag_id').val(null).trigger('change');
                            $('#oa_trp_gigi_id').val(null).trigger('change');
                            renderSvgOdonAwal();
                            table_odon_awal.ajax.reload();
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
    // Fungsi odontogram tindakan End

</script>