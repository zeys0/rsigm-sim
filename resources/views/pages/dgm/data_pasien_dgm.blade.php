@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Data Pasien</h2>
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
                        <table class="table table-striped" id="table_data_pasien">
                            <thead>
                                <th>No</th>
                                <th style="text-align: center !important;">No. Pendaftaran</th>
                                <th style="text-align: center !important;">Tanggal</th>
                                <th style="text-align: center !important;">No. RM</th>
                                <th style="text-align: center !important;">Nama Pasien</th>
                                <th style="text-align: center !important;">Supervisor</th>
                                <th style="text-align: center !important;">Diagnosa</th>
                                <th style="text-align: center !important;">Tindakan</th>
                                <th style="text-align: center !important;">Status</th>
                                <th style="text-align: center !important;"><i class="icon-grid"></i></th>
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
</script>

@endpush
