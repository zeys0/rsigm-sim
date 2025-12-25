@component(
  'components.forms.base',
  [
    'label' => $label,
    'style' => $style,
    'formClass' => $formClass ?? '',
    'required'=> isset($required) && $required ? 'required' : ''
  ]
)
  <div style="width: 100%;" class="mx-auto">
    <img src="{{asset("/images/assesment_nyeri_5.png")}}" alt="" style="width: 100%;">
  </div>
  <div class="row mx-auto" style="width: 100%; align-content: flex-end; align-items: flex-end;">
    <div class="col-md-2">
      <div class="form-check">
        <label class="form-radio-label d-flex flex-column align-items-center text-center" style="cursor: pointer; width: 100%;">
          <span>
            Tidak Sakit
          </span>
          <input
            class="form-radio-input"
            type="radio"
            name="{{ $name ?? "nyeri"}}"
            value="Tidak Sakit"
            {!! isset($value) && ($value == "Tidak Sakit") ? 'checked="checked"' : '' !!}
            {{ $required ? "required" : ""}}
          />
        </label>
      </div>
    </div>
    <div class="col-md-2">
      <div class="form-check">
        <label class="form-radio-label d-flex flex-column align-items-center text-center" style="cursor: pointer; width: 100%;">
          <span>
            Nyeri Ringan
          </span>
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
        <label class="form-radio-label d-flex flex-column align-items-center text-center" style="cursor: pointer; width: 100%;">
          <span>
            Nyeri Sedang
          </span>
          <input
            class="form-radio-input"
            type="radio"
            name="{{ $name ?? "nyeri"}}"
            value="Nyeri Sedang"
            {!! isset($value) && ($value == "Nyeri Sedang") ? 'checked="checked"' : '' !!}
            {{ $required ? "required" : ""}}
          />
        </label>
      </div>
    </div>
    <div class="col-md-2">
      <div class="form-check">
        <label class="form-radio-label d-flex flex-column align-items-center text-center" style="cursor: pointer; width: 100%;">
          <span>
            Nyeri Berat
          </span>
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
    <div class="col-md-2">
      <div class="form-check">
        <label class="form-radio-label d-flex flex-column align-items-center text-center" style="cursor: pointer; width: 100%;">
          <span>
            Tak Tertahankan
          </span>
          <input
            class="form-radio-input"
            type="radio"
            name="{{ $name ?? "nyeri"}}"
            value="Tak Tertahankan"
            {!! isset($value) && ($value == "Tak Tertahankan") ? 'checked="checked"' : '' !!}
          />
        </label>
      </div>
    </div>
  </div>
  @if($info != null)
    <span>{!! $info !!}</span>
  @endif
@endcomponent
