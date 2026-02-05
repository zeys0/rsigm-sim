@include(
  'components.forms.select', [
    'label' => $label,
    'name' => $name,
    'value' => $value ?? 0,
    'valueLabel' => $valueLabel ?? '',
    'ajaxUrl' => $ajaxUrl ?? url('select2/dokter'),
    'placeholder' => $placeholder ?? 'Cari dokter...',
    'readonly' => isset($readonly) ? $readonly : false,
    'required' => isset($required) ? $required : false,
    'class' => 'select2-dokter ' . (isset($formClass) ? $formClass : ''),
  ]
)
