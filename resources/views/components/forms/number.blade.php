@component(
  'components.forms.base',
  [
    'label'   => $label,
    'style'   => $style,
    'required'=> isset($required) && $required ? 'required' : ''
  ]
)
  <input
    type="number"
    id="{{ $name }}"
    name="{{ $name }}"
    class="form-control input-full {{ isset($class) ? $class : '' }}"
    value="{{ isset($readonly) && $readonly && $value == '' ? '-' : $value }}"
    placeholder="{{ $placeholder ?? $label }}"
    {{ isset($readonly) && $readonly ? 'readonly' : '' }}
    data-parsley-errors-messages-disabled
  />
@endcomponent
