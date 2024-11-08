@php
  $widthEach = 110/count($contents);
@endphp
<table cellspacing="0" cellpadding="0" style="margin-top: 10px;">
  <tr style="border: solid 1px;">
    @foreach($contents as $content)
      <td style="padding: 4px 10px; font-weight: bold; width: {{ $widthEach }}mm;">{{ $content['label'] }} {{ $data[$content['name']] ?? '' }}</td>
    @endforeach
  </tr>
</table>
