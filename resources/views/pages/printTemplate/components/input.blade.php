<div style="padding-left: 10px;">
  <table>
    <tr>
      <td style="width: 50mm;">{{ $content['label'] }}</td>
      <td style="width: 02mm;">:</td>
      <td style="width: 118mm;">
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
