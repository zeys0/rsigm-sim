@include('components.forms.select', [
  'label' => $label,
  'name' => $name,
  'value' => ($value == null) ? null : $value,
  'readonly' => isset($readonly) ? $readonly : false,
  'options' => $perawatList,
  'class' => 'select2options'
])
