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
  <img src="images/taring.png" style="width: 24px;">
  @if(array_key_exists($number, $result))
    @if(in_array('DISTAL', $result[$number]))
      <div class="taring-kiri DISTAL" style="border-bottom: 11px solid transparent; border-top: 11px solid transparent; border-left: 6px solid red; height: 2px; width: 3px; position: absolute; top: 0px;"></div>
    @endif
    @if(in_array('MESIAL', $result[$number]))
      <div class="taring-kanan MESIAL" style="border-bottom: 11px solid transparent; border-top: 11px solid transparent; border-right: 6px solid red; height: 2px; width: 3px; position: absolute; top: 0px; right: 0px;"></div>
    @endif
    @if(in_array('BUKAL/LABIAL', $result[$number]))
      <div class="taring-atas BUKAL/LABIAL" style="border-right: 6px solid transparent; border-left: 6px solid transparent; border-top: 12px solid red; height: 6px; width: 12px; position: absolute; top: 0px;"></div>
    @endif
    @if(in_array('PALATAL', $result[$number]))
      <div class="taring-bawah PALATAL" style="border-left: 6px solid transparent; border-right: 6px solid transparent; border-bottom: 12px solid red; height: 3px; width: 12px; position: absolute; bottom: 0px; right: 0px;"></div>
    @endif
  @endif
  </div>
<div style="width: 24px; text-align: center;">
  {{ ($number ?? '~') }}
</div>
