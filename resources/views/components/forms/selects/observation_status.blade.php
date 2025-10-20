@include('components.forms.select', [
  'label' => $label,
  'name' => $name,
  'value' =>  $value == '' ? 'final' : $value,
  'readonly' => isset($readonly) ? $readonly : false,
  'required' => isset($required) ? $required : false,
  'options' => [
    ['value' => 'registered'],
    ['value' => 'preliminary'],
    ['value' => 'final'],
    ['value' => 'amended'],
    ['value' => 'corrected'],
    ['value' => 'cancelled'],
    ['value' => 'entered-in-error'],
    ['value' => 'unknown']
  ]
])
