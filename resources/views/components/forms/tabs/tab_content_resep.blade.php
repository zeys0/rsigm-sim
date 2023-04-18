<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}" id="area-tab-{{ $tabIndex }}-{{ $riwayatPasien->id }}" role="tabpanel" style="min-height: 300px;">
  <div class="row">
    @include('pages.resep.form_resep', ['riwayatId' => $riwayatPasien->id, 'dataResep' => $data])
  </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group form-inline form-check">
                <label class="col-md-4 col-form-label" style="text-align: left;">Apakah ada penggunaan obat High Alert?</label>
                <div class="col-md-8">
                    <div class="form-check" style="justify-content: left;">
                        <label class="form-radio-label" style="cursor: pointer;">
                            <input class="form-radio-input" type="radio" id="penggunaan_obat_high_alert" name="penggunaan_obat_high_alert"
                                value="Ada" @if(isset(json_decode($dataForm['information'])->penggunaan_obat_high_alert ) && json_decode($dataForm['information'])->penggunaan_obat_high_alert == 'Ada') checked @endif>
                            <span class="form-radio-sign"> &nbsp;&nbsp;Ada</span>
                        </label>
                        <label class="form-radio-label" style="cursor: pointer;">
                            <input class="form-radio-input" type="radio" id="penggunaan_obat_high_alert" name="penggunaan_obat_high_alert"
                                value="Tidak Ada" @if(isset(json_decode($dataForm['information'])->penggunaan_obat_high_alert ) && json_decode($dataForm['information'])->penggunaan_obat_high_alert == 'Tidak Ada') checked @endif>
                            <span class="form-radio-sign"> &nbsp;&nbsp;Tidak Ada</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
