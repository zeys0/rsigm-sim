@extends('layouts.master')

@section('css')
<!-- code css here -->
<!-- CSS Just for demo purpose, don't include it in your project -->
<link rel="stylesheet" href="{{ asset('atlantis/css/demo.css') }}">
<style>
    .card .separator-dashed, .card-light .separator-dashed {
        margin: 5px 0;
    }

    .tidakTampil {
        display: none;
    }
</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Approval Keuangan Periode {{ Carbon\Carbon::createFromDate($year, $month)->locale('id')->isoFormat('MMMM YYYY') }} </h2>
            </div>
        </div>
    </div>
</div>

<div class="page-inner mt--5">
    <div class="row mx-4">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <div class="card-title text-center">
                        <img src="{{ url('images/header2.png') }}" alt="Header RSIGM" class="img-fluid">
                    </div>
                </div>
                <div class="card-body">
                    <div class="container mb-5">
                        <table class="table">
                            <tr>
                                <td><h4>Total Pendapatan</h4></td>
                                <td style="text-align: right;"><h4>Rp {{ number_format($rekapBulanan[0]->total_pendapatan ?? 0) }}</h4></td>
                            </tr>
                            <tr>
                                <td><h4>Total Pengeluaran</h4></td>
                                <td style="text-align: right;"><h4>Rp {{ number_format($rekapBulanan[0]->total_pengeluaran ?? 0) }}</h4></td>
                            </tr>
                            <tr style="border-top: 1px solid #000">
                                <td><h4><b>Laba Kotor</b></h4></td>
                                <td style="text-align: right;"><h4><b>Rp {{ number_format($rekapBulanan[0]->laba_kotor ?? 0) }}</b></h4></td>
                            </tr>
                        </table>
                    </div>
                    <div class="row" style="margin-top: 6em;">
                        <div class="col-md-4 text-center">
                            <h5>Approve 1</h5>
                            <form action="" method="post" id="approval1">
                                @csrf
                                <div class="input-group mb-3">
                                    <input type="hidden" name="idapproval1" value="1">
                                    <input type="text" class="form-control" placeholder="Nama Approval 1" name="namaapproval1">
                                    <div class="input-group-append">
                                    <button class="btn btn-success" type="button" id="button-approval-1">Approve</button>
                                    </div>
                                </div>
                            </form> 
                        </div>
                        <div class="col-md-4 text-center">
                            <h5>Approve 2</h5>
                            <form action="" method="post" id="approval2">
                                @csrf
                                <div class="input-group mb-3">
                                    <input type="hidden" name="idapproval2" value="2">
                                    <input type="text" class="form-control" placeholder="Nama Approval 2" name="namaapproval2">
                                    <div class="input-group-append">
                                    <button class="btn btn-success" type="button" id="button-approval-2">Approve</button>
                                    </div>
                                </div>
                            </form> 
                        </div>
                        <div class="col-md-4 text-center">
                            <h5>Approve 3</h5>
                            <form action="" method="post" id="Approval3">
                                @csrf
                                <div class="input-group mb-3">
                                    <input type="hidden" name="idapproval3" value="3">
                                    <input type="text" class="form-control" placeholder="Nama Approval 3" name="namaapproval3">
                                    <div class="input-group-append">
                                    <button class="btn btn-success" type="button" id="button-approval-3">Approve</button>
                                    </div>
                                </div>
                            </form> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('javascript')
<script>
    $('#button-approval-1').on('click', function() {
        swal({
            title: 'Approve Laporan Keuangan?',
            icon: 'warning',
            type: 'warning'
        });
    });
    $('#button-approval-2').on('click', function() {
        swal({
            title: 'Approve Laporan Keuangan?',
            icon: 'warning',
            type: 'warning'
        });
    });
    $('#button-approval-3').on('click', function() {
        swal({
            title: 'Approve Laporan Keuangan?',
            icon: 'warning',
            type: 'warning'
        });
    });
</script>
@endpush
