@include('components.forms.select', [
  'label' => $label,
  'name' => $name,
  'value' => 'final',
  'readonly' => isset($readonly) ? $readonly : false,
  'required' => isset($required) ? $required : false,
  'class' => 'select2',
  'options' => [
    ['value' => 'preliminary','label' => 'preliminary'],
    ['value' => 'final','label' => 'final'],
    ['value' => 'amended','label' => 'amended'],
    ['value' => 'entered-in-error','label' => 'entered-in-error'],
  ]
])
