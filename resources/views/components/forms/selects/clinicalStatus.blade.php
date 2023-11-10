@include('components.forms.select', [
  'label' => $label,
  'name' => $name,
  'value' => $value,
  'readonly' => isset($readonly) ? $readonly : false,
  'required' => isset($required) ? $required : false,
  'class' => 'select2',
  'options' => [
    ['value' => 'Active','label' => 'Active'],
    ['value' => 'Recurrence','label' => 'Recurrence'],
    ['value' => 'Relapse','label' => 'Relapse'],
    ['value' => 'Inactive','label' => 'Inactive'],
    ['value' => 'Remission','label' => 'Remission'],
    ['value' => 'Resolved','label' => 'Resolved'],
  ]
])
