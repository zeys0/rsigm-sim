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
echo form_input($form['jenis_hrg_id']);
echo form_input($form['poli_asal_id']);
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
                    <a class="nav-link m-tabs__link" href="javascript:void(0)" role="tab" 
                       onclick="load_url('<?= $show_resep . "?id=" . $form['daftar_id']['value']; ?>', '<?= $msg_main ?>', '<?= $msg_detail ?>')">
                        <i class="la la-medkit"></i>
                        Resep Obat
                    </a>
                </li>
                <li class="nav-item m-tabs__item ">
                    <a class="nav-link m-tabs__link active show" href="javascript:void(0)" role="tab">
                        <i class="la la-paperclip"></i>
                        Rujukan
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="m-portlet__body">
        <div class="tab-content">
            <div class="tab-pane active show" id="m_tabs_1_1" role="tabpanel">
                <ul class="nav nav-tabs justify-content-end" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active show" data-toggle="tab" href="#m_tabs_radiologi">
                            <i class="la la-exclamation-triangle"></i> Radiologi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link show" data-toggle="tab" href="#m_tabs_labteknik">
                            <i class="la la-gears"></i> Lab Teknik
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link show" data-toggle="tab" href="#m_tabs_labklinik">
                            <i class="la la-flask"></i> Lab Klinik
                        </a>
                    </li>
                </ul>                    

                <div class="tab-content">
                    <div class="tab-pane active" id="m_tabs_radiologi" role="tabpanel">
                        <?php $this->load->view('radiologi_table');?>
                    </div>
                    <div class="tab-pane" id="m_tabs_labteknik" role="tabpanel">
                        Rujukan Ke Lab Teknik
                    </div>
                    <div class="tab-pane" id="m_tabs_labklinik" role="tabpanel">
                        Rujukan Ke Lab Klinik
                    </div>
                </div>      
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm btn-batal">
                Selesai Tindakan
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
                                load_url('<?= $reload; ?>', '<?= $msg_main; ?>', '<?= $msg_detail; ?>');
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
</script>