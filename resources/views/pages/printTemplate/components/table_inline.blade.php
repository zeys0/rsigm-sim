@php
  $widthEach = 110/count($contents);
@endphp
<div style="border: solid 1px; margin-top: 10px; padding: 2px;">
  <table cellspacing="0" cellpadding="0">
    <tr style="border: solid 1px;">
      @foreach($contents as $content)
        <td style="padding: 4px 10px; font-weight: bold; width: {{ $widthEach }}mm;">{{ $content['label'] }} {{ $data[$content['name']] ?? '' }}</td>
      @endforeach
    </tr>
  </table>
</div>
