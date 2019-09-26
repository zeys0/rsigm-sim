@include('components.forms.input', [
  'label' => $label,
  'name' => $value,
  'value' => date('d F Y', strtotime($value)),
  'readonly' => isset($readonly) ? $readonly : false,
])