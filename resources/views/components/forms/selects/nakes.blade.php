@include(
  'components.forms.select',
  [
    'label' => $label,
    'name' => $name,
    'value' => $value ?? 0,
    'ajaxUrl' => $ajaxUrl ?? url('select2/nakes'),
    'placeholder' => 'Cari Nakes...',
    'readonly' => isset($readonly) ? $readonly : false,
    'required' => isset($required) ? $required : false,
    'class' => '' . (isset($formClass) ? $formClass : ''),
    'selected' => $selected ?? []
  ]
)
