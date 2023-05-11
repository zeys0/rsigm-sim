<div class="col-md-12 mt-2 mb-3">
  <div style="width: 600px;" class="mx-auto">
    <img src="{{asset("/images/assessment_nyeri.jpeg")}}" alt="" style="width: 100%;">
  </div>
  <div class="row mx-auto" style="width: 600px;">
    <div class="col-md-4">
      <div class="form-check">
          <label class="form-radio-label" style="cursor: pointer; margin-left: 119px;">
            <input
              class="form-radio-input"
              type="radio"
              name="{{ $name ?? "nyeri"}}"
              value="Nyeri Ringan"
              {!! isset($value) && ($value == "Nyeri Ringan") ? 'checked="checked"' : '' !!}
              {{ $required ? "required" : ""}}
            />
          </label>
      </div>
    </div>
    <div class="col-md-4">
      <div class="form-check">
          <label class="form-radio-label" style="cursor: pointer; margin-left: 76px;">
            <input
              class="form-radio-input"
              type="radio"
              name="{{ $name ?? "nyeri"}}"
              value="Nyeri Sedang"
              {!! isset($value) && ($value == "Nyeri Sedang") ? 'checked="checked"' : '' !!}
            />
          </label>
      </div>
    </div>
    <div class="col-md-4">
      <div class="form-check">
          <label class="form-radio-label" style="cursor: pointer; margin-left: 59px;">
            <input
              class="form-radio-input"
              type="radio"
              name="{{ $name ?? "nyeri"}}"
              value="Nyeri Berat"
              {!! isset($value) && ($value == "Nyeri Berat") ? 'checked="checked"' : '' !!}
            />
          </label>
      </div>
    </div>
  </div>
  <div class="row mx-auto" style="width: 600px;">
    <div class="col-md-3">0: Tidak Nyeri</div>
    <div class="col-md-3">1-3: Nyeri Ringan</div>
    <div class="col-md-3">4-6: Nyeri Sedang</div>
    <div class="col-md-3">7-10: Nyeri Berat</div>
  </div>
</div>
