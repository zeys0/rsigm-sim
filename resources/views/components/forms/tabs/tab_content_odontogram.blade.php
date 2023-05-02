<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}" id="area-tab-{{ $tabIndex }}-{{ $riwayatPasien->id }}" role="tabpanel" style="min-height: 300px;">
  <div class="row">
    @include(
      'pages.odontogram.form_odontogram',
      [
        'log_type'        => 'IGD',
        'riwayatId'       => $riwayatPasien->id,
        'dataOdontogram'  => $data
      ]
    )
  </div>
</div>
