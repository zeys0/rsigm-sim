<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}" id="area-tab-{{ $tabIndex }}-{{ $riwayatPasien->id }}" role="tabpanel" style="min-height: 300px;">
  <div class="row">
    @include('pages.resep.form_resep', ['riwayatId' => $riwayatPasien->id, 'dataResep' => $data])
  </div>
</div>
