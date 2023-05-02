<div class="row mt-3 mb-3">
    <div class="col-md-12 mb-3">
        <h3>Riwayat pelayanan</h3>
    </div>
    <div class="col-md-12">
        <table class="table" id="riwayatdatatable">
            <thead>
                <th>No</th>
                <th>Tanggal</th>
                <th>Unit</th>
                <th>Assesment</th>
                <th>Planning</th>
                <th class="text-center"><i class='icon-grid'></i></th>
            </thead>
        </table>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#riwayatdatatable').DataTable({
            destroy: true,
            paginate: true,
            sort: true,
            processing: true,
            serverSide: true,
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
                    data: 'datetime',
                    class: 'text-center'
                },
                {
                    data: 'unit',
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
                    data: 'action',
                    class: 'text-center'
                }
            ]
        })
    })
</script>