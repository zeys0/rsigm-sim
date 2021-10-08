@include('components.forms.checkbox', [
  'label' => $label,
  'value' => $value,
  'readonly' => isset($readonly) ? $readonly : false,
  'options' => [
    ['name' => 'keluhan_autoanamnesis', 'label' => 'Autoanamnesis'],
    ['name' => 'keluhan_alloanamnesis', 'label' => 'Alloanamnesis'],
  ],
])
