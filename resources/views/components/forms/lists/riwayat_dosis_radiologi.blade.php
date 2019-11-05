<div class="form-group">
  <label class="col-md-12">Riwayat Dosis Radiologi</label>
  <div class="col-md-12">
    <table class="display table table-striped no-footer">
      <thead>
        <td>No</td>
        <td>Tanggal</td>
        <td>Dosis</td>
      </thead>
      <tbody>
        @foreach ($logRadiologiList as $logRadiologi)
          <tr>
            <td>{{ $loop->iteration }}.</td>
            <td>{{ $logRadiologi->getDatetime() }}</td>
            <td>{{ json_decode($logRadiologi->information)->dosis }} msv</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>