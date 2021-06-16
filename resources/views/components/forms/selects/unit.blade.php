@include('components.forms.select', [
  'label' => null,
  'name' => $name,
  'value' => ($value == null) ? null : $value,
  'readonly' => isset($readonly) ? $readonly : false,
  'options' => $unitList,
  'class' => 'form-control select2',
  'style' => null
])
