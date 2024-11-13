@php
  $dataOdontogram = $data->pluck('posisi_gigi')->toArray();
@endphp

<div style="width: 450px; height: 210px; padding: 0px 75px; margin-top: 10px;">
  <table style="border-collapse: collapse; border-spacing: 0px;">
    <tr>
      <td style="border-bottom: solid 1px grey; border-right: solid 1px grey;">
        <table>
          <tr>
            <td>
              @include('pages.printTemplate.gigi_geraham_atas',['number' => 18, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 17, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 16, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 15, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 14, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 13, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 12, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 11, 'data' => $dataOdontogram] )
            </td>
          </tr>
          <tr>
            <td>
              <!-- kosong -->
            </td>
            <td>
              <!-- kosong -->
            </td>
            <td>
              <!-- kosong -->
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 55, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 54, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 53, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 52, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 51, 'data' => $dataOdontogram] )
            </td>
          </tr>
        </table>
      </td>
      <td style="border-bottom: solid 1px grey; border-left: solid 1px grey;">
        <table>
          <tr>
            <td>
              @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 21, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 22, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 23, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 24, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 25, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 26, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 27, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 28, 'data' => $dataOdontogram] )
            </td>
          </tr>
          <tr>
            <td>
              @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 61, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 62, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 63, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 64, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 65, 'data' => $dataOdontogram] )
            </td>
            <td>
              <!-- kosong  -->
            </td>
            <td>
              <!-- kosong  -->
            </td>
            <td>
              <!-- kosong  -->
            </td>
          </tr>
        </table>
      </td>
    </tr>
    <tr>
      <td style="border-top: solid 1px grey; border-right: solid 1px grey;">
        <table>
          <tr>
            <td>
              <!-- kosong -->
            </td>
            <td>
              <!-- kosong -->
            </td>
            <td>
              <!-- kosong -->
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 85, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 84, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 83, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 82, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 81, 'data' => $dataOdontogram] )
            </td>
          </tr>
          <tr>
            <td>
              @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 48, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 47, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 46, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 45, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 44, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 43, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 42, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 41, 'data' => $dataOdontogram] )
            </td>
          </tr>
        </table>
      </td>
      <td style="border-top: solid 1px grey; border-left: solid 1px grey;">
        <table>
          <tr>
            <td>
              @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 71, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 72, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 73, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 74, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 75, 'data' => $dataOdontogram] )
            </td>
            <td>
              <!-- kosong  -->
            </td>
            <td>
              <!-- kosong  -->
            </td>
            <td>
              <!-- kosong  -->
            </td>
          </tr>
          <tr>
            <td>
              @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 31, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 42, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 33, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 34, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 35, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 36, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 37, 'data' => $dataOdontogram] )
            </td>
            <td>
              @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 38, 'data' => $dataOdontogram] )
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</div>

<table style="border-collapse: collapse; border-spacing: 0px; margin-bottom: 10px;">
  <tr>
    <td style="font-weight: bold; width: 40mm; border: solid 1px; padding: 4px 10px; text-align: center;">Element - Lokasi</td>
    <td style="font-weight: bold; width: 116mm; border: solid 1px; padding: 4px 10px;">Diagnosis</td>
  </tr>
  @foreach($data as $item)
    <tr style="background-color: {{ $loop->odd ? '#d6d6d6' : '#ffffff' }};">
      <td style="width: 40mm; border: solid 1px; padding: 4px 10px; text-align: center;">{{ $item->posisi_gigi }}</td>
      <td style="width: 116mm; border: solid 1px; padding: 4px 10px;">{{ $item->kode_diagnosa . ' - ' . $item->diagnosa }}</td>
    </tr>
  @endforeach
</table>
