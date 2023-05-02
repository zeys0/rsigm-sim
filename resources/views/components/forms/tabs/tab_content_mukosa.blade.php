<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}" id="area-tab-{{ $tabIndex }}-{{ $riwayatPasien->id }}" role="tabpanel" style="min-height: 300px;">
  <div class="row">
    @include(
      'pages.odontogram.form_mukosa',
      [
        'log_type'    => $riwayatPasien->tipe,
        'riwayatId'   => $riwayatPasien->id,
        'dataMukosa'  => $data
      ]
    )
  </div>
</div>
