<div class="col-md-12 mb-3">
    <h3>Riwayat pelayanan</h3>
    @if(auth()->user()->kode_dokter_bpjs != null AND ( $data->noKartu != null OR $data->pasien->no_bpjs != null ))
    <div style="display: flex;">
      <button id="btn-icare" class="btn btn-success" data-nama-pasien="{{ $data->pasien->nama }}" data-no-kartu="{{ $data->noKartu ?? $data->pasien->no_bpjs }}" data-id="{{ $data->noSep }}" onclick="openIcare(this);">
        icare
      </button>
      <div style="margin-left: 10px;">
        Riwayat pelayanan pasien yang dilakukan<br>Faskes lain yang bekerjasama dengan BPJS
      </div>
    </div>
    @endif
</div>
<div class="col-md-12">
    <table class="table table-bordered table-striped" id="riwayatdatatable" style="width: 100%;">
        <thead>
            <th>No</th>
            <th>Tanggal</th>
            <th>Unit</th>
            <th>Subjective</th>
            <th>Objective</th>
            <th>Assesment</th>
            <th>Planning</th>
            <th>Keterangan</th>
            <th>Radiologi</th>
            <th class="text-center"><i class='icon-grid'></i></th>
        </thead>
    </table>
</div>
<script>
    $(document).ready(function() {
        $('#riwayatdatatable').DataTable({
            destroy: true,
            paginate: true,
            sort: true,
            processing: true,
            serverSide: true,
            lengthMenu: [5,10,25],
            pageLength: 5,
            oredr:[],
            ajax: {
                headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
                url: "{{ url('master/getRiwayatPelayanan') }}",
                method: 'POST',
                data: {
                    'pasien_id': "{{ $pasien_id }}"
                }
            },
            columns: [
                {
                    data: 'DT_RowIndex',
                    class: 'text-center',
                    width: '40px',
                    orderable: false,
                    searchable: false,
                },
                {
                    data: 'tanggal',
                    class: 'text-center'
                },
                {
                    data: 'unit',
                    class: 'text-left'
                },
                {
                    data: 'subjective',
                    class: 'text-left'
                },
                {
                    data: 'objective',
                    class: 'text-left'
                },
                {
                    data: 'assesment',
                    class: 'text-left'
                },
                {
                    data: 'planning',
                    class: 'text-left'
                },
                {
                    data: 'keterangan',
                    class: 'text-left'
                },
                {
                    data: 'radiologi',
                    class: 'text-center'
                },
                {
                    data: 'action',
                    class: 'text-center',
                    width: '50px',
                    orderable: false,
                    searchable: false,
                }
            ]
        })
    })
</script>
