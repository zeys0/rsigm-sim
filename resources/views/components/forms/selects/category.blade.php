@include('components.forms.select', [
  'label' => $label,
  'name' => $name,
  'value' => $value,
  'readonly' => isset($readonly) ? $readonly : false,
  'required' => isset($required) ? $required : false,
  'class' => 'select2',
  'options' => [
    ['value' => 'problem-list-item|Problem List Item', 'label' => 'Problem List Item'],
    ['value' => 'encounter-diagnosis|Encounter Diagnosis', 'label' => 'Encounter Diagnosis'],
  ]
])
