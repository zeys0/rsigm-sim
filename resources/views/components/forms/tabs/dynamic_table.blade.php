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
            @foreach ($data['tindakan'] as $dataDetail)
            <tr>
              <td>{{ $dataDetail['created_at'] }}</td>
              <td>{{ $dataDetail['tindakan_id'] }}</td>
              <td>{{ $dataDetail['keterangan'] }}</td>
              <td>{{ $dataDetail['keterangan'] }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
