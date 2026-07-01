<table>
  <tr>
    <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm; width: 180mm;">
      ODONTOGRAM
    </td>
  </tr>
</table>
@if (!empty($data->odontogramImage))
  <img src="{{ $data->odontogramImage }}" alt="Odontogram Image" style="display: block; width: 150mm; margin: 5mm 0mm 0mm 15mm;">
@else
  <img src="images/odontogram_pdf.png" alt="Odontogram Image" style="display: block; width: 130mm; margin: 5mm 0mm 0mm 20mm;">
@endif

<!-- Jika ada data ondontogram -->
@php
  $dataOdontogram = \App\LogOdontogram::where('log_id', $data->id)
      ->where('log_table', 'log_rekam_medis')
      ->where('keterangan', 'Odontogram')
      ->where('form_id', $odontogramName)
      ->first();
@endphp
@if($dataOdontogram != null)
  <table cellpadding="1" cellspacing="2">
    <tr>
      <th>Posisi Gigi</th>
      <th>Diagnosa</th>
      <th>Terapi</th>
    </tr>
      @foreach($dataOdontogram->odontogram_detail as $dataOdontogram1)
        <tr>
          <td style="width: 45mm; vertical-align: top;">
            {{ $dataOdontogram1->posisi_gigi }}
          </td>
          <td style="width: 64mm; vertical-align: top;">
            {{ $dataOdontogram1->diagnosa }}
          </td>
          <td style="width: 64mm; vertical-align: top;">
            @if ($dataOdontogram1->tindakan != null)
              {{ $dataOdontogram1->tindakan }}
            @else
              ~
            @endif
          </td>
        </tr>
      @endforeach
  </table>
    @endif
