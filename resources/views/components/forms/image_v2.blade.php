<div class="form-group form-inline form-check">
  <label class="col-md-4 col-form-label" style="text-align: left;">{{ $label }}</label>
  <div class="col-md-8">
    <input type="file" name="{{ $name }}_file" class="form-control input-full"
      value="{{ isset($readonly) && $readonly && $value == '' ? '-' : $value }}"
      placeholder="{{ $placeholder ?? $label }}" {{ isset($readonly) && $readonly ? 'readonly' : '' }} multiple />
    <input type="hidden" name="{{ $name }}" value="{{ isset($readonly) && $readonly && $value == '' ? '-' : $value }}"
      placeholder="{{ $placeholder ?? $label }}" {{ isset($readonly) && $readonly ? 'readonly' : '' }} multiple />
      @if($value!="")
        <img src="{{ asset('/images/RekamMedisImages/' . $value) }}" style="width: 100%; height: auto; margin-top: 10px;">
      @else
        <img src="{{ asset('/images/RekamMedisImages/no_image.png')}}" style="width: 100%; height: auto; margin-top: 10px; border: solid 1px #ededed; border-radius: 10px;">
      @endif
  </div>
</div>
