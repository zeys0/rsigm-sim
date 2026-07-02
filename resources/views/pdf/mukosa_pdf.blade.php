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
  $dataMukosa = \App\LogOdontogram::where('log_id', $data->id)
      ->where('log_table', 'log_rekam_medis')
      ->where('keterangan', 'Mukosa')
      ->where('form_id', $mukosaName)
      ->first();
@endphp
@if($dataMukosa != null)
  @php
    $mukosaAliases = ['M30a' => 'M30', 'M31a' => 'M31', 'M32a' => 'M32'];
    $mukosaGrouped = [];
    foreach ($dataMukosa->odontogram_detail as $detail) {
      $pos = $detail->posisi_gigi;
      $canonical = $mukosaAliases[$pos] ?? $pos;
      $displayNum = ltrim($canonical, 'M');
      $ket = $detail->keterangan_odontogram_detail;
      if (!isset($mukosaGrouped[$canonical])) {
        $mukosaGrouped[$canonical] = ['display' => $displayNum, 'keterangan' => $ket];
      } elseif ($ket && $ket !== $mukosaGrouped[$canonical]['keterangan']) {
        $mukosaGrouped[$canonical]['keterangan'] .= ($mukosaGrouped[$canonical]['keterangan'] ? '; ' : '') . $ket;
      }
    }
  @endphp
  <table cellpadding="1" cellspacing="2">
    <tr>
      <th>Nomor</th>
      <th>Keterangan</th>
    </tr>
    @foreach($mukosaGrouped as $item)
      <tr>
        <td style="width: 45mm; vertical-align: top;">
          {{ $item['display'] }}
        </td>
        <td style="width: 130mm; vertical-align: top;">
          @if ($item['keterangan'] != null)
            {{ $item['keterangan'] }}
          @else
            ~
          @endif
        </td>
      </tr>
    @endforeach
  </table>
@endif
