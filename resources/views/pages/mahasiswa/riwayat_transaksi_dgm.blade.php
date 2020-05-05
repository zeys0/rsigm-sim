@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Riwayat Transaksi</h2>
                <h5 class="text-white op-7 mb-3">Dokter Gigi Muda (DGM)</h5>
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
                        <table class="table table-striped" id="table_riwayat_transaksi">
                            <thead>
                                <th>No</th>
                                <th style="text-align: center !important;">Tanggal</th>
                                <th style="text-align: center !important;">Keterangan</th>
                                <th style="text-align: center !important;">Total</th>
                                <th style="text-align: center !important;">Saldo</th>
                            </thead>
                            <tbody></tbody>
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
    $(document).ready( function() {
        $('#table_riwayat_transaksi').DataTable({
            destroy: true,
            paginate: true,
            info: true,
            sort: true,
            processing: true,
            serverSide: true,
            order: [
                [1, 'desc']
            ],
            ajax: {
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ url('dgm/getHistoryTransaction') }}",
                method: 'POST',
            },
            columns: [
                { data: 'DT_RowIndex', class: 'text-center', orderable: false, searchable: false },
                { data: 'tanggal' },
                { data: 'keterangan' },
                { data: 'deposit_out', class: 'text-right' },
                { data: 'deposit_in', class: 'text-right' },
            ]
        });
    });
</script>

@endpush
