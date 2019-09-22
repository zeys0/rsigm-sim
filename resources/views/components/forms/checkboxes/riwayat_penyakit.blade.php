@include('components.forms.checkbox', [
  'label' => $label,
  'value' => $value,
  'readonly' => isset($readonly) ? $readonly : false,
  'options' => [
    ['name' => 'riwayat_penyakit_tidak_ada', 'label' => 'Tidak Ada'],
    ['name' => 'riwayat_penyakit_hipertensi', 'label' => 'Hipertensi'],
    ['name' => 'riwayat_penyakit_jantung', 'label' => 'Jantung'],
    ['name' => 'riwayat_penyakit_paruparu', 'label' => 'Paru-paru'],
    ['name' => 'riwayat_penyakit_ginjal', 'label' => 'Ginjal'],
    ['name' => 'riwayat_penyakit_lainnya', 'label' => 'Lainnya'],
  ],
  'checkboxEtcName' => 'riwayat_penyakit_lainnya_desc',
])
