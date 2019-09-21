@include('components.forms.select', [
  'label' => $label,
  'name' => $name,
  'value' => $value,
  'readonly' => $readonly,
  'options' => [
    ['value' => 'Islam'],
    ['value' => 'Kristen'],
    ['value' => 'Katolik'],
    ['value' => 'Hindu'],
    ['value' => 'Budha'],
  ]
])