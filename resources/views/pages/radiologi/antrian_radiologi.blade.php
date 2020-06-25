@include('components.base_table_antrian', [
  'title' => 'Antrian Radiologi',
  'url' => '/radiologi/list-antrian',
  'columns' => ['Teknik Radiologi'],
  'datas' => ['teknik_radiologi.tindakan']
])
