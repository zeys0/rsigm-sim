@include('components.forms.select', [
  'label' => $label,
  'name' => $name,
  'value' => $value ?? 0,
  'readonly' => isset($readonly) ? $readonly : false,
  'required' => isset($required) ? $required : false,
  'options' => $nakesList,
  'class' => 'select2 ' . (isset($formClass) ? $formClass : '')
])
