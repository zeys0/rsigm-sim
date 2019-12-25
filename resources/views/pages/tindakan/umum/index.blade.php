@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Tindakan Umum</h2>
                <h5 class="text-white op-7 mb-3">Menambahkan tindakan umum</h5>
            </div>

            <div class="ml-md-auto py-2 py-md-0">
                <a href="{{route('tindakan.create')}}" class="btn btn-white btn-border btn-round mr-2">Tambah tindakan
                </a>
            </div>

        </div>
    </div>
</div>
<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="table_tindakan">
                            <thead>
                                <th>Id</th>
                                <th>Tindakan</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('javascript')
<script>
    $(document).ready(function () {
        $('#table_tindakan').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('tindakan.index') }}",
            },
            columns: [{
                    data: 'id',
                    name: 'id',
                },
                {
                    data: 'tindakan',
                    name: 'tindakan',
                },
                {
                    data: 'harga',
                    name: 'harga',
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false
                },
            ]
        });
    });

</script>
@endpush
