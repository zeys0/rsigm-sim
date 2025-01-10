@php
  $widthLabel = $width ?? 50;
  $widthContent = 170 - 2 - $widthLabel;
@endphp

<div style="padding-left: 10px;">
  <table>
    <tr>
      <td style="width: {{ $widthLabel }}mm; {{ ($content['style'] ?? '') }}">{{ $content['label'] }}</td>
      <td style="width: 02mm;">:</td>
      <td style="width: {{ $widthContent }}mm;">
        {{ $data[$content['name']] ?? '' }}
        {{ $content['unit'] ?? '' }}
        @php
          if(isset($content['keterangan'])) {
            if(isset($data[$content['keterangan']['name']])) {
              echo ', ' . $data[$content['keterangan']['name']];
            }
          }
        @endphp
      </td>
    </tr>
  </table>
</div>
