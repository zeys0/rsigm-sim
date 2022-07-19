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
      <b>{{ $data[$i]['jnsPelayanan'] }}</b><br>
      Poli : {{ $data[$i]['poli'] }}<br>
      Diagnosa : {{ $data[$i]['diagnosa'] }}</td>
    <td>
      {{ $data[$i]['tglSep'] }}
    </td>
    <td>
      {{ $data[$i]['tglPlgSep'] }}
    </td>
    @if(config('app.env')!='production')
    <td class="text-center">
      <div class="btn-group">
        <button id="btn-cetak" class="btn btn-xs btn-success" data-id="{{ $data[$i]['noSep'] }}">
          <i class="icon-printer"></i>
        </button>
        <button id="btn-hapus" class="btn btn-xs btn-danger" data-id="{{ $data[$i]['noSep'] }}">
          <i class="icon-trash"></i>
        </button>
      </div>
    </td>
    @else
    <td class="text-center">
      <button id="btn-cetak" class="btn btn-xs btn-success" data-id="{{ $data[$i]['noSep'] }}">
        <i class="icon-printer"></i>
      </button>
    </td>
    @endif
  </tr>
@endfor
