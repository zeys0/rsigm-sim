@include('components.forms.input', [
    'label' => $label,
    'name' => $name,
    'value' => isset($value) && $value ? date('d-m-Y', strtotime($value)) : '',
    'class' => 'form-control input-full tanggal',
    'readonly' => isset($readonly) ? $readonly : false,
])
