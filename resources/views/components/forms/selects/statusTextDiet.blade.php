@include('components.forms.select', [
  'label' => $label,
  'name' => $name,
  'value' => $value,
  'readonly' => isset($readonly) ? $readonly : false,
  'required' => isset($required) ? $required : false,
  'class' => 'select2',
  'options' => [
    ['value' => 'generated','label' => 'generated'],
    ['value' => 'extensions','label' => 'extensions'],
    ['value' => 'additional','label' => 'additional'],
    ['value' => 'empty','label' => 'empty'],
  ]
])
