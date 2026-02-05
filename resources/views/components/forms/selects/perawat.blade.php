@include('components.forms.select', [
  'label' => $label,
  'name' => $name,
  'value' => ($value == null) ? null : $value,
  'readonly' => isset($readonly) ? $readonly : false,
  'required' => isset($required) ? $required : false,
  'class' => 'select2'
])
