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
            echo form_label($form['stk_min']['placeholder'],'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo form_input($form['stk_min']);
            echo form_error('stk_min','<div class="note">','</div>'); 
            echo '</div>';
        ?>
    </div> 
    <div class="form-group row">
        <?php 
            echo form_label($form['ktg_id']['placeholder'],'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo form_dropdown($form['ktg_id']['name']
                    , $form['ktg_id']['data']
                    , $form['ktg_id']['value']
                    , $form['ktg_id']['attr']);
            echo form_error('ktg_id','<div class="note">','</div>'); 
            echo '</div>';
        ?>
    </div>
    <div class="form-group row">
        <?php 
            echo form_label($form['jns_id']['placeholder'],'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo form_dropdown($form['jns_id']['name']
                    , $form['jns_id']['data']
                    , $form['jns_id']['value']
                    , $form['jns_id']['attr']);
            echo form_error('jns_id','<div class="note">','</div>'); 
            echo '</div>';
        ?>
    </div>
    <div class="form-group row">
        <?php 
            echo form_label($form['sat_id']['placeholder'],'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo form_dropdown($form['sat_id']['name']
                    , $form['sat_id']['data']
                    , $form['sat_id']['value']
                    , $form['sat_id']['attr']);
            echo form_error('sat_id','<div class="note">','</div>'); 
            echo '</div>';
        ?>
    </div>
    <div class="form-group row">
        <?php 
            echo form_label($form['rak_id']['placeholder'],'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo form_dropdown($form['rak_id']['name']
                    , $form['rak_id']['data']
                    , $form['rak_id']['value']
                    , $form['rak_id']['attr']);
            echo form_error('rak_id','<div class="note">','</div>'); 
            echo '</div>';
        ?>
    </div>
    <div class="form-group row">
        <?php 
            echo form_label($form['des']['placeholder'],'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo form_textarea($form['des']);
            echo form_error('des','<div class="note">','</div>'); 
            echo '</div>';
        ?>
    </div>
    <div class="form-group row">
        <?php 
            echo form_label("&nbsp;",'',array('class'=>'col-sm-3 col-form-label',));
            echo '<div class="col-sm-9">';
            echo '<label class="m-checkbox"> ' . $form['s_aktif']['placeholder'];
            echo form_checkbox($form['s_aktif'],true,($form['s_aktif']['value']=="t") ? true : false);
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
        var ktg_id = "<?=$form['ktg_id']['value']; ?>";
        var jns_id = "<?=$form['jns_id']['value']; ?>";
        var sat_id = "<?=$form['sat_id']['value']; ?>";
        
        $("#ktg_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_ktg'); ?>",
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
            placeholder: 'Masukkan Kategori Barang ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });
        if (ktg_id) {
            var ktg_idSelect = $('#ktg_id');
            $.ajax({
                url: "<?= site_url('r_data/get_m_ktg'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    id: ktg_id
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                ktg_idSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                ktg_idSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }
        
        $("#jns_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_jns'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        page: params.page,
                        ktg_id: $("#ktg_id").val()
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
            placeholder: 'Masukkan Jenis Barang ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });
        if (jns_id) {
            var jns_idSelect = $('#jns_id');
            $.ajax({
                url: "<?= site_url('r_data/get_m_jns'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    id: jns_id
                    ,ktg_id: ktg_id
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                jns_idSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                jns_idSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }   
        
        $("#sat_id").select2({
            ajax: {
                url: "<?= site_url('r_data/get_m_sat'); ?>",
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
            placeholder: 'Masukkan Satuan ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });
        if (sat_id) {
            var sat_idSelect = $('#sat_id');
            $.ajax({
                url: "<?= site_url('r_data/get_m_sat'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    id: sat_id
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                sat_idSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                sat_idSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }
        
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
</script>