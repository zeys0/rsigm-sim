<!-- Kunjungan Finalize Modal -->
<div class="modal fade" id="kunjungan-reactive-modal-{{ $riwayatId }}">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header card-success text-center" style="font-size: 20px;">
        <div class="modal-title" style="font-size: 20px;">
          Aktifkan kembali Data {{ $unit }} - {{ $pasienName }}
        </div>
      </div>
      <div class="modal-body">
        <div class="text-center">
          <div class="alert alert-warning" role="alert" style="font-size: 20px;">
            Setelah diaktifkan lagi, data dapat diubah lagi
            <br>
            Apakah anda yakin?
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-success" data-dismiss="modal"
          onclick="reactive('form-{{ $riwayatId }}')">Aktifkan</button>
      </div>
    </div>
  </div>
</div>
<!-- Kunjungan Finalize Modal -->

