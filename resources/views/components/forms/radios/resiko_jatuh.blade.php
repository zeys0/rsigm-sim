@include('components.forms.radio', [
  'label' => $label,
  'name' => $name,
  'value' => $value,
  'readonly' => isset($readonly) ? $readonly : false,
  'options' => [
    ['value' => 'Tidak Ada'],
    ['value' => 'Rendah'],
    ['value' => 'Tinggi'],
  ]
])
