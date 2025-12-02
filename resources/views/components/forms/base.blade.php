<div class="form-group form-inline form-check {{ $formClass ?? 'col-12' }}" style="{{ (isset($style) ? $style : '') }}">
  @if (isset($label))
    <label class="col-md-4 col-form-label" style="text-align: left;">{{ $label }} {!! isset($required) && $required ? '<span style="color: red; margin-left: 5px;"> *</span>' : '' !!}</label>
    <div class="col-md-8 form-inline">
      @endif
        {{ $slot }}
      @if (isset($label))
    </div>
  @endif
</div>
