<!-- Modal Verification -->
  <div class="modal" id="modal-verification" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div id="header-modal" class="modal-header">
          <h2 class="modal-title" id="modal-title" style="width: 100%; text-align: center;">Verifikasi DPJP : {{ Auth::user()->name }}</h2>
        </div>
        <div class="modal-body" id="modal-body">
          <div class="row">
            <div class="col-12">
              <input type="hidden" id="verification_id" name="verification_id" value=""/>
              <input type="hidden" id="verification_type" name="verification_type" value=""/>
              <div class="form-group">
                <label class="col-form-label text-center col-12" for="verivication_pass">Password</label>
                <input type="password" id="verivication_pass" name="verivication_pass" class="form-control text-center col-12" autocomplete="off"/>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-warning" data-dismiss="modal" onclick="$('#modal-verification').modal('hide');">Batal</button>
          <button type="button" id="btn-simpan-verification" class="btn btn-info">Simpan Verification</button>
        </div>
      </div>
    </div>
  </div>
<!-- End Modal Verification -->

@push('javascript')
<script>
  $(document).ready(function() {
    $('#btn-simpan-verification').on('click', function() {
      const verificationId = $('#verification_id').val();
      const verificationType = $('#verification_type').val();
      const verificationPass = $('#verivication_pass').val();
      if(verificationPass === '') {
        alert('Password harus diisi!');
        return;
      }
      $('#overlay').show();
      $.ajax({
        url: "{{ url('verification') }}",
        type: "POST",
        data: {
          verification_id: verificationId,
          verification_type: verificationType,
          verification_pass: verificationPass,
          _token: "{{ csrf_token() }}"
        },
        success: function(response) {
          $('#overlay').hide();
          $('#modal-verification').modal('hide');
          if(response.status === true) {
            swal({
              title: response.message,
              type: 'success',
              icon: 'success'
            });
            location.reload();
          } else {
            $('#overlay').hide();
            swal({
              title: response.message,
              type: 'error',
              icon: 'error'
            });
          }
        },
        error: function(xhr) {
          $('#overlay').hide();
          swal({
            title: 'Terjadi kesalahan pada server!',
            type: 'error',
            icon: 'error'
          });
        }
      });
    });
  });
</script>
@endpush
