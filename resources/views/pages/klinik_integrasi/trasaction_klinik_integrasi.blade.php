@include(
  'components.base_table_antrian', [
    'title' => 'Antrian Klinik Integrasi',
    'url' => 'klinikIntegrasi/store',
    'columns' => ['NIM', 'Nama Mahasiswa'],
    'datas' => ['mahasiswa.username', 'mahasiswa.name']
  ]
)
