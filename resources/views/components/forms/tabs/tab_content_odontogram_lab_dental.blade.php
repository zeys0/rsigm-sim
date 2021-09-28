<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}" id="area-tab-{{ $tabIndex }}-{{ $riwayatPasien->id }}" role="tabpanel" style="min-height: 300px;">
  <div class="row">
    @include('pages.lab_dental.form_lab_dental_odontogram', ['log_type' => 'Lab Dental', 'RiwayatId' => $riwayatPasien->id, 'type_lab_dental' => $tab[0][0]['type']])
  </div>
</div>
