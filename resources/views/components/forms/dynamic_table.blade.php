<div class="col-md-12">
  <div class="form-group">
    <div class="col-md-12">
      <div class="table-responsive">
        <table id="tabel-data-{{$riwayatPasien->id}}" class="display table table-striped" width="100%">
          <thead>
            @foreach ($headerTable as $headerTable)
            <th style="text-align: {{ $headerTable['align'] }};">{{ $headerTable['name'] }}</th>
            @endforeach
          </thead>
          <tbody>
            @foreach ($data as $dataDetail)
            <tr>
              <td>{{ date('Y-m-d H:i', strtotime($dataDetail->created_at)) }}</td>
              <td>{{ $dataDetail->layanan->tindakan }}</td>
              <td>
                @foreach ($dataDetail->tenaga_medis as $tenagaMedis)
                  {{ $tenagaMedis->karyawan->nama }}  ({{ $tenagaMedis->sebagai }})<br>
                @endforeach
              </td>
              <td style="text-align: right;">{{ number_format($dataDetail->tarif_pembulatan, 0, ',', '.') }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
