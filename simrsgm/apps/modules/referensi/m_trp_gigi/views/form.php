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
    echo form_open($submit,$attributes); 
?> 
    <div class="form-group row">
        <?php 
            echo form_input($form['id']);
            echo form_label($form['kd']['placeholder'],'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo form_input($form['kd']);
            echo form_error('kd','<div class="note">','</div>'); 
            echo '</div>';
        ?>
    </div>  
    <div class="form-group row">
        <?php 
            echo form_label($form['nm']['placeholder'],'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo form_input($form['nm']);
            echo form_error('nm','<div class="note">','</div>'); 
            echo '</div>';
        ?>
    </div> 
    <div class="form-group row">
        <?php 
            echo form_label("&nbsp;",'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo '<label class="m-checkbox"> ' . $form['s_aktif']['placeholder'];
            echo form_checkbox($form['s_aktif'],true,($form['s_aktif']['data-value']=="t") ? true : false);
            echo '<span></span>';
            echo '</label>';
            echo form_error('s_aktif','<div class="note">','</div>'); 
            echo '</div>';
        ?>
    </div>
    <div class="form-group row">
        <?php 
            echo form_label("&nbsp;",'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo '<label class="m-checkbox"> ' . $form['is_disc']['placeholder'];
            echo form_checkbox($form['is_disc'],true,($form['is_disc']['data-value']=="t") ? true : false);
            echo '<span></span>';
            echo '</label>';
            echo form_error('s_aktif','<div class="note">','</div>'); 
            echo '</div>';
        ?>
    </div>
    <div class="form-group row">
        <?php 
            echo form_label("&nbsp;",'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo '<label class="m-checkbox"> ' . $form['is_assr']['placeholder'];
            echo form_checkbox($form['is_assr'],true,($form['is_assr']['data-value']=="t") ? true : false);
            echo '<span></span>';
            echo '</label>';
            echo form_error('s_aktif','<div class="note">','</div>'); 
            echo '</div>';
        ?>
    </div>
    <div class="form-group row">
        <?php 
            echo form_label("&nbsp;",'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo '<label class="m-checkbox"> ' . $form['is_general']['placeholder'];
            echo form_checkbox($form['is_general'],true,($form['is_general']['data-value']=="t") ? true : false);
            echo '<span></span>';
            echo '</label>';
            echo form_error('s_aktif','<div class="note">','</div>'); 
            echo '</div>';
        ?>
    </div>
<div class="modal-footer">
    <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm" data-dismiss="modal" aria-label="Close">
        Batal
    </button>
    <button type="submit" class="btn btn-outline-primary m-btn--pill btn-sm">
        Simpan
    </button>
</div>
            <?php echo form_close();?>

<script type="text/javascript">
    $(document).ready(function () {        
        $("#form_add").on( "submit", function( event ) {
            event.preventDefault();
            var input = $( this ).serialize();
            var submit = "<?php echo $submit;?>"; 
            $.ajax({
                type: "POST",
                url: submit,
                data: input,
                success: function(resp){   
                    var obj = jQuery.parseJSON(resp);
                    update_csrf(obj);
                    if(obj.state==="1"){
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
                    }else{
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
                error:function(event, textStatus, errorThrown) {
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