@component(
  'components.forms.base',
  [
    'label' => $label,
    'style' => $style,
    'required'=> isset($required) && $required ? 'required' : ''
  ]
)
  <input
    type="text"
    id="{{ $name }}"
    name="{{ $name }}"
    class="form-control input-full time-mask {{ isset($class) ? $class : '' }}"
    value="{{ isset($readonly) && $readonly && $value == '' ? '-' : $value }}"
    placeholder="{{ $placeholder ?? '00:00' }}"
    inputmode="numeric"
    data-parsley-time="true"
    data-parsley-trigger="keyup change blur"
    {{ isset($readonly) && $readonly ? 'readonly' : '' }}
    data-parsley-errors-messages-disabled
  />
@endcomponent
