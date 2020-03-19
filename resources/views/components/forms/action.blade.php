<div class="row">
    <div class="col-md-12">
        <div class="form-group form-inline" style="margin-top: 20px; justify-content: space-between;">
            <div>
                <button type="button" class="btn btn-lg btn-warning" onclick="open_reset_modal();"
                    disabled>Reset</button>
                <button type="button" class="btn btn-lg btn-secondary" onclick="submit_form('form-{{ $riwayatId }}');"
                    disabled>Simpan</button>
            </div>
            <button type="button" class="btn btn-lg btn-success" onclick="open_finalize_modal({{ $riwayatId }});"
                disabled>Finalisasi</button>
        </div>
    </div>
</div>

@include(
  'components.kunjungan_finalize_modal', 
  [
    'riwayatId'   => $riwayatId,
    'unit'        => $unit,
    'pasienName'  => $pasienName,
    'dokterName'  => $dokterName
  ]
)
