@include('components.forms.input', [
  'label' => $label,
  'name' => $name,
  'value' => date('d F Y', strtotime($value)),
  'readonly' => isset($readonly) ? $readonly : false,
])