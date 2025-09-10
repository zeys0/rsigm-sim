@include('components.forms.select', [
    'label' => $label,
    'name' => $name,
    'value' => $value ?? null,
    'readonly' => $readonly ?? false,
    'required' => $required ?? false,
    'options' => \App\Kamar::getSelectOptions(),
    'class' => 'select2'
])
