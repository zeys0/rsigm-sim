<table id="tabel-data" class="display table table-striped" width="100%">
  <thead style="background-color: #c2c2c2;">
    <tr>
      <th style="text-align: center; vertical-align: middle !important" rowspan="2">No</th>
      <th style="text-align: center; vertical-align: middle !important" rowspan="2">
        Nama Kelas
      </th>
      <th style="text-align: center; vertical-align: middle !important" rowspan="2">
        Nama Ruang
      </th>
      <th style="text-align: center; vertical-align: middle !important" rowspan="2">
        Kapasitas
      </th>
      <th style="text-align: center; vertical-align: middle !important" rowspan="2">
        Tersedia
      </th>
      <th style="text-align: center; vertical-align: middle !important" colspan="3">
        Tersedia
      </th>
      <th style="text-align: center; vertical-align: middle !important" rowspan="2">
        Update
      </th>
      <th style="text-align: center; vertical-align: middle !important" rowspan="2">
        <i class="icon-grid"></i>
      </th>
    </tr>
    <tr>
      <th class="text-center">L</th>
      <th class="text-center">P</th>
      <th class="text-center">L & P</th>
    </tr>
  </thead>
  <tbody>
    @for($i=0; $i < count($kamar); $i++)
      <tr>
        <td>{{ ($i + 1) }}</td>
        <td>{{ $kamar[$i]['namakelas'] }}</td>
        <td>{{ $kamar[$i]['namaruang'] }}</td>
        <td class="text-center">{{ $kamar[$i]['kapasitas'] }}</td>
        <td class="text-center">{{ $kamar[$i]['tersedia'] }}</td>
        <td class="text-center">{{ $kamar[$i]['tersediapria'] }}</td>
        <td class="text-center">{{ $kamar[$i]['tersediawanita'] }}</td>
        <td class="text-center">{{ $kamar[$i]['tersediapriawanita'] }}</td>
        <td class="text-center">
          {{ \Carbon\Carbon::createFromTimestampMs($kamar[$i]['last_update'])
            ->timezone('Asia/Jakarta')
            ->translatedFormat('d M Y H:i') }}
        </td>
        <td class="text-center">
          <div class="btn-group">
            <button type="button" id="btn-edit" class="btn btn-warning btn-xs"
              data-kodekelas="{{ $kamar[$i]['kodekelas'] }}" data-namakelas="{{ $kamar[$i]['namakelas'] }}"
              data-koderuang="{{ $kamar[$i]['koderuang'] }}" data-namaruang="{{ $kamar[$i]['namaruang'] }}"
              data-kapasitas="{{ $kamar[$i]['kapasitas'] }}" data-tersedia="{{ $kamar[$i]['tersedia'] }}"
              data-tersedia_l="{{ $kamar[$i]['tersediapria'] }}" data-tersedia_p="{{ $kamar[$i]['tersediawanita'] }}"
              data-tersedia_lp="{{ $kamar[$i]['tersediapriawanita'] }}">
              <i class="icon-note"></i>
            </button>
            <button type="button" id="btn-delete" class="btn btn-danger btn-xs"
              data-kodekelas="{{ $kamar[$i]['kodekelas'] }}" data-koderuang="{{ $kamar[$i]['koderuang'] }}">
              <i class="icon-trash"></i>
            </button>
          </div>
        </td>
      </tr>
    @endfor
  </tbody>
</table>
