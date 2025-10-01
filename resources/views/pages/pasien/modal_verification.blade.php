<!-- Modal Verification -->
  <div class="modal" id="modal-verification" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div id="header-modal" class="modal-header">
          <h3 class="modal-title" id="modal-title">Verifikasi DPJP : {{ Auth::user()->name }}</h4>
        </div>
        <div class="modal-body" id="modal-body">
          <div class="row">
            <div class="col-12">
              <div class="form-group form-inline">
                <label class="col-form-label col-4" for="verivication-pass">Password</label>
                <input type="password" id="verivication-pass" name="verivication-pass" class="form-control col-8 input-full" autocomplete="off"/>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-warning" data-dismiss="modal" onclick="$('#modal-verification').modal('hide');">Batal</button>
          <button type="button" id="btn-simpan-verification" class="btn btn-info" data-form="">Simpan Verification</button>
        </div>
      </div>
    </div>
  </div>
<!-- End Modal Verification -->
