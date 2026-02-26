@include(
  'components.forms.select',
  [
    'label' => $label,
    'name' => $name,
    'value' => ($value == null) ? null : $value,
    'ajaxUrl' => $ajaxUrl ?? url('select2/perawat'),
    'placeholder' => 'Cari Perawat...',
    'readonly' => isset($readonly) ? $readonly : false,
    'required' => isset($required) ? $required : false,
    'class' => '' . (isset($formClass) ? $formClass : ''),
    'selected' => $selected ?? []
  ]
)
