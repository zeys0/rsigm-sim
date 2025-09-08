@php
  $kamars = \App\Kamar::with('kamar_type')->get();
  $kamarList = [];
  foreach ($kamars as $kamar) {
      $option_label = '';
      if ($kamar->kamar_type) {
          $option_label .= $kamar->kamar_type->type . ' - ';
      }
      $option_label .= $kamar->nomor;
      $kamarList[] = ['value' => $kamar->id, 'label' => $option_label];
  }
@endphp
@include('components.forms.select', [
  'label' => $label,
  'name' => $name,
  'value' => $value ?? null,
  'readonly' => $readonly ?? false,
  'required' => $required ?? false,
  'options' => $kamarList,
  'class' => 'select2'
])
