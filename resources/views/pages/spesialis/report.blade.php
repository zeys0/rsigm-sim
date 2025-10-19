@php
  $path = str_replace('/report', '', request()->path());
  $spesialis = $listSpesialis[$path];
@endphp

@include(
  'components.base_report_spesialis',
  [
    'title' => $spesialis['title'],
    'url' => $spesialis['url'],
    'unit_id' => $spesialis['unit_id']
  ]
)
