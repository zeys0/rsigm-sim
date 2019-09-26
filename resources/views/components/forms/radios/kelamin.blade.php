@include('components.forms.radio', [
  'label' => $label,
  'name' => $name,
  'value' => $value,
  'readonly' => isset($readonly) ? $readonly : false,
  'options' => [
    ['value' => 'Laki-laki'],
    ['value' => 'Perempuan'],
  ]
])
