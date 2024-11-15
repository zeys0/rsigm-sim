<div class="row">
  <div class="col-md-12">
    <div class="form-group form-inline" style="margin-top: 20px; justify-content: space-between;">
      <div>

      </div>
      @if(Auth::user()->tipe!="Mahasiswa")
        <button type="button" class="btn btn-lg btn-success" onclick="open_reactive_modal({{ $riwayatId }});">
          Aktifkan
        </button>
      @endif
    </div>
  </div>
</div>

@include(
  'components.kunjungan_reactive_modal',
  [
    'riwayatId'   => $riwayatId,
    'unit'        => $unit,
    'pasienName'  => $pasienName,
    'dokterName'  => $dokterName
  ]
)
