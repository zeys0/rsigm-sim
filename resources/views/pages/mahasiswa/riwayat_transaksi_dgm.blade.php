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
                                <th style="text-align: center; vertical-align: middle; width: 40px;">No</th>
                                <th class="hidden">ID Trans</th>
                                <th style="text-align: center !important; width: 150px;">Tanggal</th>
                                <th style="text-align: center !important;">Keterangan</th>
                                <th style="text-align: center !important; width: 150px;">Total</th>
                                <th style="text-align: center !important; width: 150px;">Saldo</th>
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
                { data: 'DT_RowIndex',  class: 'text-center', orderable: false, searchable: false },
                { data: 'id',           class: "hidden"       },
                { data: 'tanggal',      orderable: false      },
                { data: 'keterangan',   orderable: false      },
                { data: 'total',        orderable: false,     render: function(data){
                    if(data > 0) {
                        return '<div style="color:#2DC48D">'+ numeral(data).format('0,0')  +'</div>';
                    }
                    else {
                        return '<div style="color:#DE678B">'+ numeral(data).format('0,0') +'</div>';
                    }
                }, class: 'text-right' },
                { data: 'saldo',        class: 'text-right',  orderable: false },
            ]
        });
    });
</script>

@endpush
