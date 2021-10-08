@if (isset($style))
<div class="form-group form-inline form-check" style="{{ $style }}">
@else
<div class="form-group form-inline form-check">
@endif
  @if (isset($label))
  <label class="col-md-4 col-form-label" style="text-align: left;">{{ $label }}</label>
  <div class="col-md-8">
  @endif
    {{ $slot }}
  @if (isset($label))
  </div>
  @endif
</div>
