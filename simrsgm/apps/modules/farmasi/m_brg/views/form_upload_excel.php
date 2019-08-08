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
echo form_open(site_url("m_brg/submit_excel"), $attributes);
?> 
<div class="alert alert-info" role="alert">
    Tatacara upload file excel.
    <ol>
        <li>Pastikan template excel sesuai, contoh format excel bisa didownload <b><a style="color: #fff;" href="<?= base_url('files/template/tmp_obat.xls'); ?>" target="_blank" title="Tarif Terapi">di sini</a></b></li>
        <li>Isikan data berdasarkan masing masing kolom</li>
        <li>Pastikan data yang anda isikan benar.</li>
        <li>Klik tombol Choos File, pilih file excel yang akan di upload</li>
        <li>Tekan tombol <b>Simpan</b> untuk menyimpan data.</li>
    </ol>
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
    echo form_label($form['jns']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo form_dropdown($form['jns']['name']
            , $form['jns']['data']
            , $form['jns']['value']
            , $form['jns']['attr']);
    echo form_error('jns', '<div class="note">', '</div>');
    echo '</div>';
    ?>
</div> 
<div class="form-group row">
    <?php
    echo form_label($form['file_excel']['placeholder'], '', array('class' => 'col-sm-3 col-form-label',));
    echo '<div class="col-sm-9">';
    echo form_input($form['file_excel']);
    echo form_error('file_excel', '<div class="note">', '</div>');
    echo '</div>';
    ?>
</div> 
<div class="modal-footer">
    <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm " data-dismiss="modal" aria-label="Close">
        Batal
    </button>
    <button type="submit" class="btn btn-outline-primary m-btn--pill btn-sm btn-upload">
        Simpan
    </button>
</div>
<?php echo form_close(); ?>

<script type="text/javascript">
    $(document).ready(function () {
        $(".btn-upload").click(function () {
            submit();
        });
        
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
    });
    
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
                            $("#form-modal").modal("hide");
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