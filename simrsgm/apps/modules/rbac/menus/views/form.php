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
            echo form_label($form['menu_name']['placeholder'],'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo form_input($form['menu_name']);
            echo form_error('menu_name','<div class="note">','</div>'); 
            echo '<div class="checkbox">';
            echo '<label style="padding-top: 5px;">';
            echo form_checkbox($form['chkmainmenu']);
            echo "Menu Utama <small>( Centang jika ini adalah menu utama )</small>";
            echo '</label>';
            echo '</div>';
            echo '</div>';
        ?>
    </div>
    <div class="form-group row form-mainmenu">
        <?php
            echo form_label('Parent Menu','',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo form_dropdown($form['mainmenuid']['name']
                    ,$form['mainmenuid']['data'] 
                    ,$form['mainmenuid']['value'] 
                    ,$form['mainmenuid']['attr']);
            echo form_error('mainmenuid','<div class="note">','</div>'); 
            echo '</div>';
        ?>
    </div>    
    <div class="form-group row">
        <?php 
            echo form_label($form['link']['placeholder'],'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo form_input($form['link']);
            echo form_error('link','<div class="note">','</div>'); 
            echo '</div>';
        ?>
    </div>
    <div class="form-group row">
        <?php
            echo form_label($form['icon']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo '<div class="input-group input-group-sm">';
            echo form_input($form['icon']);
            echo '<span class="input-group-append">';
            echo '<button type="button" class="btn btn-primary btn-icon">Pilih Icon</button>';
            echo '</span>';
            echo '</div>';
            echo form_error('icon', '<div class="note">', '</div>');
            echo '</div>';
        ?>
    </div>
    <div class="form-group row list-icon" style="display: none;">
        <?php
            echo '<div class="col-sm-12" style="height: 250px; overflow-y: auto;">';
            echo $flat_icons;
            echo '</div>';
            echo form_error('icon', '<div class="note">', '</div>');
            echo '</div>';
        ?>
    </div>
    <div class="form-group row">
        <?php 
            echo form_label($form['description']['placeholder'],'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo form_textarea($form['description']);
            echo form_error('description','<div class="note">','</div>'); 
            echo '</div>';
        ?>
    </div>
    <div class="form-group row">
        <?php
            echo form_label('Status Menu','',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo form_dropdown($form['statmenu']['name']
                    ,$form['statmenu']['data'] 
                    ,$form['statmenu']['value'] 
                    ,$form['statmenu']['attr']
                    );
            echo form_error('statmenu','<div class="note">','</div>'); 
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
        show_main_menu();
        $("#chkmainmenu").click(function(){
            show_main_menu();
        });
        
        $(".btn-icon").click(function() {
            if(!$('.list-icon').is(':visible')){
                $(".list-icon").show("slow");
            }
            else{
                $(".list-icon").hide("slow");
            }
        });
        
        $(".m-demo-icon__preview").click(function(){
            var icon = $(this).html();
            var i = icon.indexOf('"');
            var ii = icon.substring(i+1, icon.length);
            var iii = ii.indexOf('"');
            var res = ii.substring(0, iii);
            $("#icon").val(res);
//            $(".list-icon").hide();
        });
        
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
    
    function show_main_menu(){
        var link = "<?php echo $form['link']['value']; ?>";
        var mainmenuid = "<?php echo$form['mainmenuid']['value']; ?>";
        if($("#chkmainmenu").prop("checked")===true){
            $("#mainmenuid").attr('required', false)
                          .attr('disabled', true);
            $(".form-mainmenu").hide(); 
            if(!link){
                link = "#";
            }
            $("#link").attr('required', false)
                      .val(link);
        } else {
            $("#mainmenuid").attr('required', true)
                          .attr('disabled', false);
            $("#mainmenuid").val(mainmenuid);
            $(".form-mainmenu").show(); 
            $('#link').attr('required', true)
                      .val(link);
        }              
    }
</script>