<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}" id="area-tab-{{ $tabIndex }}-{{ $riwayatPasien->id }}" role="tabpanel" style="min-height: 300px;">
    <div class="row">
      @include('pages.bahan.form_bahan', ['riwayatId' => $riwayatPasien->id, 'dataBahan' => $data])
    </div>
  </div>
