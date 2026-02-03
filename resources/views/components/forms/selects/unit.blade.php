@include('components.forms.select_v2', [
  'label' => $label ?? null,
  'name' => $name,
  'value' => ($value == null) ? null : $value,
  'readonly' => isset($readonly) ? $readonly : false,
  'required' => isset($required) ? $required : false,
  'options' => $unitList,
  'class' => 'form-control select2',
  'style' => null
])
