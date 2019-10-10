<div class="form-group form-inline">
  <label class="col-md-4 col-form-label" style="text-align: left;">{{ $label }}</label>
  <div class="col-md-8">
    <div class="input-group">
      <input 
        type="text"
        id="{{ $name }}"
        name="{{ $name }}"
        class="form-control rupiah" 
        placeholder="{{ $placeholder ?? $label }}"
        value="{{ $value }}">
      <div class="input-group-append">
        <span class="input-group-text">{!! $unit !!}</span>
      </div>
    </div>
  </div>
</div>