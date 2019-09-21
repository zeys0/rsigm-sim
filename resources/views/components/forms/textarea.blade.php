<div class="form-group form-inline">
  <label class="col-md-4 col-form-label" style="text-align: left;">{{ $label }}</label>
  <div class="col-md-8">
    <textarea
      id="{{ $name }}"
      name="{{ $name }}"
      rows="5"
      class="form-control input-full"
      placeholder="{{ $placeholder ?? $label }}"
      {{ isset($readonly) ? 'readonly' : '' }}
    >{{ $value }}</textarea>
  </div>
</div>
