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
echo form_open($submit_peg_trp, $attributes);
echo form_input($form['peg_id']);
?> 
<div class="form-group row">
    <?php
    echo form_label("Pilih Tindakan", '', array('class' => 'col-sm-12 col-form-label',));
    echo '<div class="col-sm-12">';
    echo form_dropdown($form['trp_gigi_id']['name']
            , $form['trp_gigi_id']['data']
            , $data_peg_trp
            , $form['trp_gigi_id']['attr']
    );
    echo form_error('trp_gigi_id', '<div class="note">', '</div>');
    echo '</div>';
    ?>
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
<?php echo form_close(); ?>

<script type="text/javascript">
    $(document).ready(function () {
        var trp_gigi_id = $('#trp_gigi_id').bootstrapDualListbox({
            nonSelectedListLabel: 'Daftar Tindakan',
            selectedListLabel: 'Tindakan Yang Sudah Dipilih',
            preserveSelectionOnMove: 'moved',
            moveOnSelect: false,
            selectorMinimalHeight: 500,
            filterTextClear: 'Tampilkan Semua'
        });
        $("#form_add").on("submit", function (event) {
            event.preventDefault();
            var trp_gigi_id = $('[name="trp_gigi_id[]"]').val();
            var peg_id = $('[name="peg_id"]').val();
            swal({
                title: "Konfirmasi Simpan!",
                text: "Simpan tindakan ke dalam daftar tindakan dokter ?",
                type: "info",
                showCancelButton: true,
                confirmButtonColor: "#c9302c",
                confirmButtonText: "Ya, Lanjutkan!",
                cancelButtonText: "Batalkan!",
                closeOnConfirm: false
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        type: "POST",
                        url: "<?php echo $submit_peg_trp; ?>",
                        data: {"trp_gigi_id": trp_gigi_id
                            , "peg_id": peg_id
                            , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
                        },
                        success: function (resp) {
                            var obj = jQuery.parseJSON(resp);
                            if (obj.state === "1") {
                                swal({
                                    title: "Berhasil",
                                    text: obj.msg,
                                    type: "success"
                                }, function () {

                                });
                            } else {
                                swal("Kesalahan", obj.msg, "error");
                            }
                        },
                        error: function (event, textStatus, errorThrown) {
                            swal("Error !", 'Error Message: ' + textStatus + ' , HTTP Error: ' + errorThrown, "error");
                        }
                    });
                }
            });
        });
    });
</script>