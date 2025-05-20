@component(
  'components.forms.base',
  [
    'label'   => $label,
    'style'   => $style,
    'required'=> isset($required) && $required ? 'required' : ''
  ]
)
  <textarea
    id="{{ $name }}"
    name="{{ $name }}"
    rows="5"
    class="form-control input-full {{ isset($class) ? $class : '' }}"
    placeholder="{{ $placeholder ?? $label }}"
    {{ isset($readonly) && $readonly ? 'readonly' : '' }}
    {{ isset($required) && $required ? 'required' : '' }}
    data-parsley-errors-messages-disabled
  >{{ $value }}</textarea>
@endcomponent
