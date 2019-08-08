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
echo form_open($submit_batal, $attributes);
?> 
<div class="alert alert-danger">
    <b><i class="fa fa-warning"></i> Perhatian!</b>
    Untuk pembatalan pelayanan, silahkan isi keterangan dibawah ini
</div>

<div class="row">              
    <div class="col-lg-12">
        <div class="form-group row">
            <?php
            echo form_input($form['id']);
            echo form_label($form['ket_batal']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
            echo '<div class="col-sm-12">';
            echo form_textarea($form['ket_batal']);
            echo form_error('ket_batal', '<div class="note">', '</div>');
            echo '</div>';
            ?>
        </div>
    </div>          
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm" data-dismiss="modal" aria-label="Close">
        Batal
    </button>
    <button type="submit" class="btn btn-outline-success m-btn--pill btn-sm">
        Simpan
    </button>
</div>
<?php echo form_close(); ?>
<script type="text/javascript">
    $(document).ready(function () {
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
                                table.ajax.reload();
//                                $(".modal-header").show();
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
</script>