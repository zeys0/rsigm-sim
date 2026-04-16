<div class="form-group form-inline {{ $formClass ?? 'col-12' }}">
  <label class="col-md-4 col-form-label" style="text-align: left;">{{ $label }} @if(isset($required) && $required)<span class="text-danger" style="margin-left: 5px">*</span>@endif</label>
  <div class="col-md-8">
    <div class="input-group">
      <input
        type="text"
        id="{{ $name }}"
        name="{{ $name }}"
        class="form-control"
        placeholder="{{ $placeholder ?? $label }}"
        value="{{ $value }}"
        {{ isset($required) && $required ? 'required' : '' }}
        {{ $properties ?? ""  }}
        data-parsley-errors-messages-disabled
      />
      <div class="input-group-append">
        <span class="input-group-text">{!! $unit !!}</span>
      </div>
    </div>
  </div>
</div>
