<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}"
  id="area-tab-{{ $tabIndex }}-{{ $riwayatPasien->id }}" role="tabpanel" style="min-height: 300px;">
  <div class="row">
   <div class="col-md-12">
    @include('components.forms.icd.icd9')
   </div>
  </div>
  <hr>
  <div class="row">
   <div class="col-md-12">
    @include('components.forms.icd.icd10')
   </div>
  </div>
</div>
