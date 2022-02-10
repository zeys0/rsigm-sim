<div class="form-group form-inline form-check">
  <label class="col-md-4 col-form-label" style="text-align: left;">{{ $label }}</label>
  <div class="col-md-8">
    <input type="file" id="{{ $name }}" name="{{ $name }}" class="form-control input-full"
      value="{{ isset($readonly) && $readonly && $value == '' ? '-' : $value }}"
      placeholder="{{ $placeholder ?? $label }}" {{ isset($readonly) && $readonly ? 'readonly' : '' }} multiple />
      <img src="{{ asset('/images/RekamMedisImages/' . $name . $logRekamMedis->id . '.jpg') }}" style="width: 100%; height: auto; margin-top: 10px;">
  </div>
</div>
