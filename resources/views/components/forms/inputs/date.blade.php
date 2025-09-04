@include('components.forms.input', [
    'label' => $label,
    'name' => $name,
    'value' => isset($value) ? date('d F Y', strtotime($value)) : '',
    'class' => 'form-control input-full tanggal datepicker',
    'readonly' => isset($readonly) ? $readonly : false,
])
