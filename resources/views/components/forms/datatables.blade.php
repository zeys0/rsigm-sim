<div class="table-responsive">
  <table id="tabel-data-{{$riwayatPasien->id}}" class="display table table-striped" width="100%">
    <thead>
      <tr>
        @foreach($headers as $header)
          <th class="{{ $header->class }}">{{ $header->caption }}</th>
        @endforeach
      </tr>
    </thead>
    <tbody>
    </tbody>
  </table>
</div>