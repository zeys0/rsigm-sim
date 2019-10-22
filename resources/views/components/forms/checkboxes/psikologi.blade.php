@include('components.forms.checkbox', [
  'label' => $label,
  'value' => $value,
  'readonly' => isset($readonly) ? $readonly : false,
  'options' => [
    ['name' => 'skala_psikologi_tidak_masalah', 'label' => 'Tidak Masalah'],
    ['name' => 'skala_psikologi_marah', 'label' => 'Marah'],
    ['name' => 'skala_psikologi_cemas', 'label' => 'Cemas'],
    ['name' => 'skala_psikologi_gelisah', 'label' => 'Gelisah'],
    ['name' => 'skala_psikologi_takut', 'label' => 'Takut'],
    ['name' => 'skala_psikologi_bunuh_diri', 'label' => 'Bunuh Diri'],
    ['name' => 'skala_psikologi_depresi', 'label' => 'Depresi'],
    ['name' => 'skala_psikologi_lainnya', 'label' => 'Lainnya'],
  ],
  'checkboxEtcName' => 'skala_psikologi_lainnya_desc',
])
