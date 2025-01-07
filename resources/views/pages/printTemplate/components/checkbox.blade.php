@php
  $widthLabel = $width ?? 50;
  $widthContent = 170 - 2 - $widthLabel;
@endphp

<div style="padding-left: 10px;">
  <table>
    <tr>
      <td style="width: {{ $widthLabel }}mm; {{ $content['style'] ?? '' }}">{{ $content['label'] }}</td>
      <td style="width: 02mm;">:</td>
      <td style="width: {{ $widthContent }}mm;">
        @foreach($content['options'] as $option)
          @if(($data[$option['name']] ?? '') == 'on')
            <div style="vertical-align: top; margin-bottom: 2px;">
              <img src="images/check.png" style="width: 15px; margin: 2px 5px 0px 0px;">{{ $option['label'] }}
            </div>
          @else
            <div style="vertical-align: top; margin-bottom: 2px;">
              <img src="images/uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;">{{ $option['label'] }}
            </div>
          @endif
        @endforeach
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
