@include('components.forms.select_v2', [
  'label' => null,
  'name' => $name,
  'value' => ($value == null) ? null : $value,
  'readonly' => isset($readonly) ? $readonly : false,
  'required' => isset($required) ? $required : false,
  'options' => $departemenList,
  'class' => 'form-control select2',
  'style' => null
])
