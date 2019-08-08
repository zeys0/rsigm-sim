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
            echo form_label($form['almt']['placeholder'],'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo form_textarea($form['almt']);
            echo form_error('almt','<div class="note">','</div>'); 
            echo '</div>';
        ?>
    </div> 
    <div class="form-group row">
        <?php 
            echo form_label($form['email']['placeholder'],'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo form_input($form['email']);
            echo form_error('email','<div class="note">','</div>'); 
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
    <div class="row">
        <div class="col-md-12">
            <div class="form-group row">
                <?php 
                    echo form_label($form['telp']['placeholder'],'',array('class'=>'col-sm-3 col-form-label',));
                    echo '<div class="col-sm-9">';
                    echo form_input($form['telp']);
                    echo form_error('telp','<div class="note">','</div>'); 
                    echo '</div>';
                ?>
            </div> 
        </div>
        <div class="col-md-12">
            <div class="form-group row">
                <?php 
                    echo form_label($form['hp']['placeholder'],'',array('class'=>'col-sm-3 col-form-label',));
                    echo '<div class="col-sm-9">';
                    echo form_input($form['hp']);
                    echo form_error('hp','<div class="note">','</div>'); 
                    echo '</div>';
                ?>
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