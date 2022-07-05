@for ($i = 0; $i < count($data); $i++)
  <tr>
    <td>
      {{ $data[$i]['namaJnsKontrol'] }}<br>
      {{ $data[$i]['noSuratKontrol'] }}
    </td>
    <td>
      <b>{{ $data[$i]['nama'] }}</b><br>
      No.Kartu : {{ $data[$i]['noKartu'] }}<br>
      No.SEP : {{ $data[$i]['noSepAsalKontrol'] }}
    </td>
    <td>
      Poli : {{ $data[$i]['namaPoliTujuan'] }}<br>
      Dokter : {{ $data[$i]['namaDokter'] }}</td>
    <td>
      {{ $data[$i]['tglTerbitKontrol'] }}
    </td>
    <td>
      {{ $data[$i]['tglRencanaKontrol'] }}
    </td>
    @if(config('app.env')!='production')
    <td class="text-center">
      <button id="btn-hapus" class="btn btn-xs btn-danger" data-id="{{ $data[$i]['noSuratKontrol'] }}">
        <i class="icon-trash"></i>
      </button>
    </td>
    @endif
  </tr>
@endfor
