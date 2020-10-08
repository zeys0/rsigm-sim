@include('components.base_table_antrian', [
  'title' => 'Antrian IGD',
  'url' => '/igd/store',
  'columns' => ['Keluhan', 'Tipe IGD'], 
  'datas' => ['keluhan_utama', 'igd_type']
])
