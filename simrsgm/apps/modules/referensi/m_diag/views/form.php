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
    echo form_label($form['kd']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo form_input($form['kd']);
    echo form_error('kd', '<div class="note">', '</div>');
    echo '</div>';
    ?>
</div>  
<div class="form-group row">
    <?php
    echo form_label($form['nm']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo form_input($form['nm']);
    echo form_error('nm', '<div class="note">', '</div>');
    echo '</div>';
    ?>
</div> 
<div class="form-group row">
    <?php
    echo form_label($form['code_icd']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo form_dropdown($form['code_icd']['name']
            , $form['code_icd']['data']
            , $form['code_icd']['value']
            , $form['code_icd']['attr']);
    echo form_error('code_icd', '<div class="note">', '</div>');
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
<?php echo form_close(); ?>

<script type="text/javascript">
    $(document).ready(function () {
        $("#code_icd").select2({
            ajax: {
                url: "<?= site_url('r_data/get_code_icd'); ?>",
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
            placeholder: 'Masukkan Kata Kunci ...',
            dropdownAutoWidth: true,
            width: '100%',
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 2,
            templateResult: format_nama, // omitted for brevity, see the source of this page
            templateSelection: format_nama_terpilih // omitted for brevity, see the source of this page
        });

        var code_icd = "<?= @$form['code_icd']['value']; ?>";

        if (code_icd) {
            var code_icdSelect = $('#code_icd');
            $.ajax({
                url: "<?= site_url('r_data/get_code_icd'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 250,
                data: {
                    id: code_icd
                }
            }).then(function (data) {
                // create the option and append to Select2
                var option = new Option(data.items[0].text, data.items[0].id, true, true);
                code_icdSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                code_icdSelect.trigger({
                    type: 'change.select2',
                    params: {
                        data: data
                    }
                });
            });
        }
        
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
    
    

    function format_nama_terpilih(repo) {
        return repo.full_name || repo.text;
    }

    function format_nama(repo) {
        if (repo.loading)
            return "Mencari data ... ";


        var markup = "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__meta'>" +
                "<div class='select2-result-repository__title'><b>" + repo.text + "</b></div>";

        markup += "<div class='select2-result-repository__statistics'>" +
                "<div class='select2-result-repository__forks'>" + repo.desc + "</div>" +
                "</div>" +
                "</div></div>";
        return markup;
    }
</script>