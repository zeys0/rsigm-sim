<div class="row">
    <div class="col-md-4">
        <a href="<?=site_url("register_pasien/rpt_fd_pasien/{$id}");?>" target="_blank" class="btn btn-block btn-primary">
            <i class="fa fa-file"></i> Form Pendaftaran Pasien
        </a>
    </div>
    <div class="col-md-4">
        <a href="<?=site_url("register_pasien/rpt_kartu_pasien/{$id}");?>" target="_blank" class="btn btn-block btn-success">
            <i class="fa fa-credit-card"></i> Kartu Pasien
        </a>
    </div>
    <div class="col-md-4">
        <a href="<?=site_url("register_pasien/rpt_lbl_pasien/{$id}");?>" target="_blank" class="btn btn-block btn-secondary">
            <i class="fa fa-tags"></i> Label Pasien
        </a>
    </div>
</div>
<br>
<div class="modal-footer">
    <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm" data-dismiss="modal" aria-label="Close">
        Batal
    </button>
</div>

