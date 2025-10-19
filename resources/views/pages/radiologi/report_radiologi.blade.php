@include('components.base_table_report', [
  'title'   => 'Laporan Radiologi',
  'url'     => '/radiologi/list-antrian',
  'columns' => ['Jenis Pemeriksaan', 'Status'],
  'datas'  => ['teknik_radiologi.tindakan', 'status']
])
