@for ($i = 0; $i < count($data); $i++)
  <tr>
    <td>
      {{ $data[$i]['noRujukan'] }}
    </td>
    <td>
      <b>{{ $data[$i]['nama'] }}</b><br>
      No.Kartu : {{ $data[$i]['noKartu'] }}<br>
      No.SEP : {{ $data[$i]['noSep'] }}
    </td>
    <td>
      Poli : {{ $data[$i]['ppkDirujuk'] }}<br>
      Dokter : {{ $data[$i]['namaPpkDirujuk'] }}</td>
    <td>
      {{ $data[$i]['tglRujukan'] }}
    </td>
    <td class="text-center">
      <button id="btn-hapus" class="btn btn-xs btn-danger" data-id="{{ $data[$i]['noRujukan'] }}">
        <i class="icon-trash"></i>
      </button>
    </td>
  </tr>
@endfor
