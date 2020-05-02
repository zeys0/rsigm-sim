@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Dashboard</h2>
                <h5 class="text-white op-7 mb-3">Dokter Gigi Muda (DGM)</h5>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-4">
            <div class="card full-height">
                <div class="card-header">
                    <h3>Saldo</h3>
                </div>
                <div class="card-body">
                    <h3>Rp</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card full-height">
                <div class="card-header">
                    <h3>Pengeluaran Bulan Ini</h3>
                </div>
                <div class="card-body">
                    <h3>Rp</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="card full-height">
                <div class="card-header">
                    <h3>Grafik Pengeluaran Bulanan Semester X</h3>
                </div>
                <div class="card-body">
                    <canvas id="grafik-bulanan-dgm-bulanan"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card full-height">
                <div class="card-header">
                    <h3>5 Pasien Terakhir</h3>
                </div>
                <div class="card-body">
                    <div class="table-responseive">
                        <table class="table">
                            <thead>
                                <th>No</th>
                                <th>No. Pendaftaran</th>
                                <th>Tanggal</th>
                                <th>No. RM</th>
                                <th>Pasien</th>
                                <th>Status</th>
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
</script>

@endpush
