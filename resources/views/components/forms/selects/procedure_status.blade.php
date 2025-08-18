@include('components.forms.select', [
  'label' => $label,
  'name' => $name,
  'value' =>  $value == '' ? 'completed' : $value,
  'readonly' => isset($readonly) ? $readonly : false,
  'required' => isset($required) ? $required : false,
  'options' => [
    ['value' => 'preparation'],
    ['value' => 'in-progress'],
    ['value' => 'not-done'],
    ['value' => 'on-hold'],
    ['value' => 'stopped'],
    ['value' => 'completed'],
    ['value' => 'entered-in-error'],
    ['value' => 'unknown']
  ]
])
