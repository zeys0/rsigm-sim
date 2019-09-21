@include('components.forms.radio', [
  'label' => $label,
  'name' => $name,
  'value' => $value,
  'readonly' => $readonly,
  'options' => [
    ['value' => 'A'],
    ['value' => 'B'],
    ['value' => 'AB'],
    ['value' => 'O'],
  ]
])
