@include('components.forms.radio', [
  'label' => $label,
  'name' => $name,
  'value' => $value,
  'readonly' => isset($readonly) ? $readonly : false,
  'options' => [
    ['value' => 'A'],
    ['value' => 'B'],
    ['value' => 'AB'],
    ['value' => 'O'],
    ['value' => 'Tidak Tahu'],
  ]
])
