@php
  $path = request()->path();
  $spesialis = $listSpesialis[$path];
@endphp

@include(
  'components.base_table_antrian',
  [
    'title' => $spesialis['title'],
    'url' => $spesialis['url'],
    'columns' => $spesialis['columns'],
    'datas' => $spesialis['datas'],
    'unit_id' => $spesialis['unit_id']
  ]
)
