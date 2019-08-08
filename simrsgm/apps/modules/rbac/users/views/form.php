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
?> 
<div class="form-group row">
    <?php
    echo form_input($form['id']);
    echo form_label($form['full_name']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo form_input($form['full_name']);
    echo form_error('full_name', '<div class="note">', '</div>');
    echo '</div>';
    ?>
</div>
<div class="form-group row">
    <?php
    echo form_label($form['username']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo form_input($form['username']);
    echo form_error('username', '<div class="note">', '</div>');
    echo '</div>';
    ?>
</div>
<div class="form-group row">
    <?php
    echo form_label($form['email']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo form_input($form['email']);
    echo form_error('email', '<div class="note">', '</div>');
    echo '</div>';
    ?>
</div>
<div class="form-group row">
    <?php
    echo form_label($form['password']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo form_input($form['password']);
    echo form_error('password', '<div class="note">', '</div>');
    echo '</div>';
    ?>
</div>
<div class="form-group row">
    <?php
    echo form_label($form['password_confirm']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo form_input($form['password_confirm']);
    echo form_error('password_confirm', '<div class="note">', '</div>');
    echo '</div>';
    ?>
</div>

<div class="form-group row">
    <?php
    echo form_label($form['api_key']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo '<div class="input-group">';
    echo form_input($form['api_key']);
    echo '<div class="input-group-append">';
    echo '<button class="btn btn-primary btn-api" type="button">Generate Key</button>';
    echo '</div>';
    echo '</div>';
    echo form_error('api_key', '<div class="note">', '</div>');
    echo '</div>';
    ?>
</div>
<div class="form-group row">
    <?php
    echo form_label('Pilih Grup Pengguna', '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo form_dropdown($form['group_id']['name'], $form['group_id']['data'], $form['group_id']['value'], $form['group_id']['attr']);
    echo form_error('group_id', '<div class="note">', '</div>');
    echo '</div>';
    ?>
</div>
<div class="form-group row">
    <?php
    echo form_label('Pilih Status Aktif', '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo form_dropdown($form['active']['name'], $form['active']['data'], $form['active']['value'], $form['active']['attr']);
    echo form_error('active', '<div class="note">', '</div>');
    echo '</div>';
    ?>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm" data-dismiss="modal" aria-label="Close">
        Batal
    </button>
    <button type="submit" class="btn btn-outline-success m-btn--pill btn-sm">
        Simpan
    </button>
</div>
<?php echo form_close();?>

<script type="text/javascript">
    $(document).ready(function () {
        $(".btn-api").click(function(){
            $.ajax({
                type: "GET",
                url: "<?=site_url('users/generate_token');?>",
                success: function (resp) {
                    $("#api_key").val(resp);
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