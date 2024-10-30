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
    id="{{ $name }}"
    name="{{ $name }}"
    class="form-control input-full {{ isset($class) ? $class : '' }}"
    value="{{ isset($readonly) && $readonly && $value == '' ? '-' : $value }}"
    placeholder="{{ $placeholder ?? $label }}"
    {{ isset($readonly) && $readonly ? 'readonly' : '' }}
    {{ isset($required) && $required ? 'required' : '' }}
    data-parsley-errors-messages-disabled
  />
  @if($information != null)
    <span>{!! $information !!}</span>
  @endif
@endcomponent
