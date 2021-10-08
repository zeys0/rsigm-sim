@include('components.base_table_report', [
  'title'   => 'Laporan Radiologi',
  'url'     => '/radiologi/list',
  'columns' => ['Jenis Pemeriksaan', 'Status'],
  'datas'  => ['teknik_radiologi.tindakan', 'status']
])
