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

<script>
  $('#tabel-data' + riwayatId).DataTable({
      destroy:    true,
      paginate:   true,
      info:       true,
      sort:       true,
      processing: true,
      serverSide: true,
      order:      [],
      ajax:       
      {
                    headers:  { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url:      "{{ $url }}",
                    method:   'POST',
                    data:     {
                      'tanggal_awal': $('#tanggal_awal').val(),
                      'tanggal_akhir': $('#tanggal_akhir').val()
                    }
      },
      columns:
          [
              { data: 'DT_RowIndex', class: 'text-center', width: '20px', orderable: false, searchable: false },
              { data: 'pendaftaran.nomor_pendaftaran', class: 'text-center', width: '110px' },
              {
                  data: 'created_at', class: 'text-center', width: '100px', render: function (data, type, row) {
                      return create_tanggal_indo(data);
                  }
              },
              { data: 'pasien.nomor_rm', class: 'text-center', width: '100px' },
              { data: 'pasien.nama' },
              { data: 'pasien.alamat' },
              { data: 'pasien.kelamin' },
              { data: 'action', class: 'text-center', width: '20px', orderable: false, searchable: false }
          ]
  });
</script>