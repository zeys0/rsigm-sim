@php
  $result = [];
  if (!empty($data) && is_array($data)) {
    foreach ($data as $item) {
      $split = explode(' - ', $item);
      if (count($split) === 2) {
          $key = $split[0];
          $value = $split[1];

          if (isset($result[$key])) {
            $result[$key][] = $value;
          } else {
            $result[$key] = [$value];
          }
      }
    }
  }
@endphp

<div style="width: 24px; height: 24px; position: relative; margin: 2px;">
  <img src="images/geraham.png" style="width: 24px;">
  @if(array_key_exists($number, $result))
    @if(in_array('DISTAL', $result[$number]))
      <div class="geraham-kiri DISTAL" style="border-bottom: 6px solid transparent; border-top: 6px solid transparent; border-left: 6px solid red; height: 12px; width: 5px; position: absolute; top: 0px;"></div>
    @endif
    @if(in_array('LINGUAL', $result[$number]))
      <div class="geraham-atas LINGUAL" style="border-right: 6px solid transparent; border-left: 6px solid transparent; border-top: 6px solid red; height: 5px; width: 12px; position: absolute; top: 0px;"></div>
    @endif
    @if(in_array('MESIAL', $result[$number]))
      <div class="geraham-kanan MESIAL" style="border-bottom: 6px solid transparent; border-top: 6px solid transparent; border-right: 6px solid red; height: 12px; width: 5px; position: absolute; top: 0px; right: 0px;"></div>
    @endif
    @if(in_array('BUKAL/LABIAL', $result[$number]))
      <div class="geraham-bawah BUKAL/LABIAL" style="border-left: 6px solid transparent; border-right: 6px solid transparent; border-bottom: 6px solid red; height: 5px; width: 12px; position: absolute; bottom: 0px; right: 0px;"></div>
    @endif
    @if(in_array('OKLUSAL/INSISAL', $result[$number]))
      <div class="geraham-tengah OKLUSAL/INSISAL" style="background-color: red; height: 12px; width: 12px; position: absolute; top: 6px; left: 6px;"></div>
    @endif
  @endif
</div>
<div style="width: 24px; text-align: center;">
  {{ ($number ?? '~') }}
</div>
