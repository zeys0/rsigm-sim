@include('components.forms.radio', [
  'label' => $label,
  'name' => $name,
  'value' => $value,
  'readonly' => $readonly,
  'options' => [
    ['value' => 'Laki-laki'],
    ['value' => 'Perempuan'],
  ]
])
