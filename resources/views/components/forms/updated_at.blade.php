@component(
  'components.forms.base',
  [
    'label'  => $label,
    'style'   => $style,
    'required'=> isset($required) && $required ? 'required' : ''
  ]
)
  <input
    type="text"
    class="form-control input-full {{ isset($class) ? $class : '' }}"
    value="{{ $detail->updated_at }}"
    placeholder="{{ $placeholder ?? $label }}"
    readonly
  />
  @if($info != null)
    <span>{!! $info !!}</span>
  @endif
@endcomponent
