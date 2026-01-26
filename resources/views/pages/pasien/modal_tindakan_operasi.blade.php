<!-- Modal Verification -->
  <div class="modal" id="modal-tindakan-operasi" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div id="header-modal" class="modal-header">
          <h2 class="modal-title" id="modal-title">Tambah Tindakan Operasi - IBS</h2>
        </div>
        <div class="modal-body" id="modal-body">
          <form id="form-tindakan-operasi" method="POST" data-parsley-validate>
            {{ csrf_field() }} {{ method_field('POST') }}
            <input type="hidden" name="log_pendaftaran_id" value="{{ $data->id }}"/>
            <input type="hidden" name="pasien_id" value="{{ $data->pasien_id }}"/>
            <input type="hidden" name="instalasi_id" value="{{ $data->instalasi_id }}"/>
            <input type="hidden" class="log_rekam_medis_id" name="log_rekam_medis_id" value=""/>
            <input type="hidden" name="rujukan_unit_id" value="22"/>
            <div class="row">
              <div class="col-12">
                <div class="form-group form-inline">
                  <label class="col-4" style="text-align: left;">Tanggal Rencana Tindakan</label>
                  <div class="col-8 p-0">
                    <input id="tindakan_operasi_tanggal_rencana_tindakan" name="tindakan_operasi_tanggal_rencana_tindakan" class="form-control input-full tanggal" placeholder="Tanggal Rencana Tindakan" value="{{ date('d-m-Y') }}" required data-parsley-errors-messages-disabled/>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-4" style="text-align: left;">Diagnosa</label>
                  <div class="col-8 p-0">
                    <input id="tindakan_operasi_diagnosa" name="tindakan_operasi_diagnosa" class="form-control input-full" placeholder="Diagnosa" required data-parsley-errors-messages-disabled/>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-4" style="text-align: left;">Rencana Tindakan</label>
                  <div class="col-8 p-0">
                    <textarea id="tindakan_operasi_rencana_tindakan" name="tindakan_operasi_rencana_tindakan" class="form-control input-full" placeholder="Rencana Tindakan" rows="3" required data-parsley-errors-messages-disabled></textarea>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-warning" data-dismiss="modal" onclick="$('#modal-tindakan-operasi').modal('hide');">Batal</button>
          <button type="button" id="btn-simpan-tindakan-operasi" class="btn btn-info" onclick="simpan_tindakan_operasi();">Simpan Tindakan Operasi</button>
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
          $('#modal-tindakan-operasi').modal('hide');
          if(response.status === true) {
            swal({
              title: response.message,
              type: 'success',
              icon: 'success'
            });
            location.reload();
          } else {
            swal({
              title: response.message,
              type: 'error',
              icon: 'error'
            });
          }
        },
        error: function(xhr) {
          swal({
            title: 'Terjadi kesalahan pada server!',
            type: 'error',
            icon: 'error'
          });
        }
      });
    });
  });

  function simpan_tindakan_operasi() {
    if ($('#form-tindakan-operasi').parsley().validate() == true) {
      swal({
        title: "Simpan Tindakan Operasi?",
        type: "info",
        icon: "info",
        showCancelButton: true,
        showLoaderOnConfirm: true,
        buttons: {
          cancel: {
            visible: true,
            text: 'Tidak',
            className: 'btn btn-warning'
          },
          confirm: {
            text: 'Simpan',
            className: 'btn btn-success'
          }
        }
      }).then((Confirm) => {
        if (Confirm) {
          $('#overlay').show();
          $('#form-tindakan-operasi').ajaxForm({
            url: "{{ url('logRekamMedis/createRujukan') }}",
            type: "POST",
            success: function (response) {
              $('#overlay').hide();
              if (response.status == true) {
                swal({
                  title: response.message,
                  type: 'success',
                  icon: 'success'
                }).then(function () {
                  location.reload();
                });
              } else {
                swal({
                  title: response.message,
                  type: 'error',
                  icon: 'error'
                });
              }
            },
            error: function () {
              swal({
                title: 'Transaksi Error',
                type: 'error',
                icon: 'error'
              });
            }
          }).submit();
        } else {
          $('#overlay').hide();
          swal.close();
        }
      });
    }
  };
</script>
@endpush
