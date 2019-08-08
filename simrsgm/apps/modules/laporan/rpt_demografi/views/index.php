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
    , 'name' => 'form_add'
    , 'target' => '_blank');
echo form_open($submit, $attributes);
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
                </div>
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group row">
                                <?php
                                echo form_label("Periode", '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo '<div class="input-group input-group-sm">';
                                echo form_input($form['periode_awal']);
                                echo '<div class="input-group-append">';
                                echo '<span class="input-group-text" id="basic-addon2">';
                                echo 'S/D';
                                echo '</span>';
                                echo '</div>';
                                echo form_input($form['periode_akhir']);
                                echo '</div>';
                                echo form_error('periode_awal', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group row">
                                <?php
                                echo form_label($form['jenis']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo form_dropdown($form['jenis']['name']
                                        , $form['jenis']['data']
                                        , $form['jenis']['value']
                                        , $form['jenis']['attr']);
                                echo form_error('jenis', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <div class="row align-items-center">
                                <div class="col-lg-12">
                                    <button type="submit" class="btn btn-outline-primary m-btn--pill btn-sm btn-preview" 
                                            value="preview" name="submit" id="submit">
                                        <i class="fa fa-search"></i> Tampilkan
                                    </button>
                                    <button type="submit" class="btn btn-outline-danger m-btn--pill btn-sm btn-submit" 
                                            value="pdf" name="submit" id="submit">
                                        <i class="fa fa-file-pdf-o"></i> Cetak ke PDF
                                    </button>
                                    <!--                                    <button type="submit" class="btn btn-outline-success m-btn--pill btn-sm btn-submit" 
                                                                                value="excel" name="submit" id="submit">
                                                                            <i class="fa fa-file-excel-o"></i> Export ke Excel
                                                                        </button>-->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="table-preview"></div>
                        </div>
                    </div>
                </div>               
            </div>
        </div>
        <!--/.col-->
    </div>
</div>
<?php echo form_close(); ?>
<script type="text/javascript">
    $(document).ready(function () {
        $(".btn-preview").click(function () {
            preview();
        });

        $(".btn-submit").click(function () {
            submit();
        });

        function preview() {
            var periode_awal = $("#periode_awal").val();
            var periode_akhir = $("#periode_akhir").val();
            var jenis = $("#jenis").val();
            var jenis_nama = $("#jenis option:selected").html();
//            var input = $(this).serialize();
            var submit = $(this).attr('action');
            $("#form_add").ajaxForm({
                type: "POST",
                url: submit,
                data: {
                    "periode_awal": periode_awal,
                    "periode_akhir": periode_akhir,
                    "jenis": jenis,
                    "jenis_nama": jenis_nama
                },
                beforeSend: function () {
                    $(".table-preview").html("");
                    $('.btn').attr('disabled', true);
                },
                success: function (resp) {
                    $('.btn').attr('disabled', false);
                    var obj = jQuery.parseJSON(resp);
                    update_csrf(obj);
                    if (obj.state === "1") {
                        $(".table-preview").html(obj.data);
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
                    $('.btn').attr('disabled', false);
                    swal({
                        title: "Kesalahan!",
                        html: 'Pesan: ' + textStatus + ' , HTTP: ' + errorThrown,
                        type: "error"
                    }).then((result) => {
                        if (result.value) {

                        }
                    });
                }
            });
        }

        function submit() {
            var input = $(this).serialize();
            var submit = $(this).attr('action');
            $("#form_add").ajaxForm({
                type: "POST",
                url: submit,
                data: input,
                beforeSend: function () {
                    $('.btn').attr('disabled', true);
                },
                success: function (resp) {
                    $('.btn').attr('disabled', false);
                    var obj = jQuery.parseJSON(resp);
                    update_csrf(obj);
                    if (obj.state === "1") {
                        swal({
                            title: obj.title,
                            html: obj.msg,
                            type: "success"
                        }).then((result) => {
                            if (result.value) {
                                var win = window.open(base_url("files/" + obj.filename), '_blank');
                                if (win) {
                                    //Browser has allowed it to be opened
                                    win.focus();
                                } else {
                                    //Browser has blocked it
                                    alert('Please allow popups for this website');
                                }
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
                    $('.btn').attr('disabled', false);
                    swal({
                        title: "Kesalahan!",
                        html: 'Pesan: ' + textStatus + ' , HTTP: ' + errorThrown,
                        type: "error"
                    }).then((result) => {
                        if (result.value) {

                        }
                    });
                }
            });
        }
    });
</script>