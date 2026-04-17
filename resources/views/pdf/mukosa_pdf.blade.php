<table cellpadding="1" cellspacing="2">
  <tr>
    <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm; width: 176mm;">
      PETA MUKOSA
    </td>
  </tr>
</table>
@if (!empty($data->mukosaImage))
  <img src="{{ $data->mukosaImage }}" alt="Mukosa Image" style="display: block; width: 100mm; margin: 5mm 0mm 0mm 30mm;">
@else
  <img src="images/mukosa_pdf.png" alt="Mukosa Image" style="display: block; width: 100mm; margin: 5mm 0mm 0mm 30mm;">
@endif

<!-- Jika ada data mukosa -->
 @php
  $dataMukosa = null;
  if ($data->mukosa != null) {
    $dataMukosa = $data->mukosa->where('form_id', $odontogramName)->first();
  }
@endphp
@if($dataMukosa != null)
  <table cellpadding="1" cellspacing="2">
    <tr>
      <th>Nomor</th>
      <th>Keterangan</th>
    </tr>
    @foreach($dataMukosa->odontogram_detail as $dataMukosa1)
      <tr>
        <td style="width: 30mm; vertical-align: top;">
          {{ $dataMukosa1->posisi_gigi }}
        </td>
        <td style="width: 145mm; vertical-align: top;">
          @if ($dataMukosa1->keterangan_odontogram_detail != null)
            {{ $dataMukosa1->keterangan_odontogram_detail }}
          @else
            ~
          @endif
        </td>
      </tr>
    @endforeach
  </table>
@endif
