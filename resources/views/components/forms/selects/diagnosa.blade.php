@include('components.forms.select', [
  'label' => $label,
  'name' => $name,
  'value' => $value ?? 0,
  'readonly' => isset($readonly) ? $readonly : false,
  'required' => isset($required) ? $required : false,
  'options' => $diagnosaList,
  'class' => 'select2',
  'multiple' => $multiple
])
