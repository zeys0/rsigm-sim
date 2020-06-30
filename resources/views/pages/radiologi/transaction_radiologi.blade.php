@include('components.base_table_transaction', [
  'title' => 'Radiologi',
  'url' => '/radiologi/list',
  'columns' => ['Teknik Radiologi'],
  'datas' => ['teknik_radiologi.tindakan']
])
