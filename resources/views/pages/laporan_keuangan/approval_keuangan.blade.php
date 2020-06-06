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
                        @foreach($dataApproval as $approval)
                        <div class="col-md-4 text-center">
                            <h5>Approve {{ $loop->iteration }}</h5>
                            <form action="" method="post" id="approval{{$approval->id}}" class="approvalForm">
                                @csrf
                                <div class="input-group mb-3">
                                    <input type="hidden" name="idapproval{{$approval->id}}" value="{{ $approval->karyawan_id }}">
                                    <input type="text" class="form-control" placeholder="{{ $approval->nama_karyawan }}" name="namaapproval{{$approval->id}}" value="{{ $approval->nama_karyawan }}" @if(Auth()->user()->id != $approval->karyawan_id) disabled='disabled' @endif>
                                    <div class="input-group-append">
                                        <button
                                            class="btn btn-success btn-approval" 
                                            type="button" 
                                            id="button-approval-{{$approval->id}}"
                                            @if(Auth()->user()->id != $approval->karyawan_id) disabled='disabled' @endif>
                                            Approve
                                        </button>
                                    </div>
                                </div>
                            </form> 
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('javascript')
<script>
    let tingkat = 0;
    $('#button-approval-1').on('click', function() {
        tingkat = 1;
        approvalConfirmation(tingkat);
    });
    $('#button-approval-2').on('click', function() {
        tingkat = 2;
        approvalConfirmation(tingkat);
    });
    $('#button-approval-3').on('click', function() {
        tingkat = 3;
        approvalConfirmation(tingkat);
    });

    function approvalConfirmation(tingkat)
    {
        swal({
            title: 'Approve Laporan Keuangan?',
            icon: 'warning',
            type: 'warning',
            showLoaderOnConfirm: true,
            buttons: {
                cancel: {
                    visible: true,
                    text: 'Batal',
                    className: 'btn btn-warning'
                },
                confirm: {
                    text: 'Approve',
                    className: 'btn btn-success'
                }
            }
        }).then((Confirm) => {
            if(Confirm){
                $.ajax({
                    url: "{{ url('dashboard_direksi/approved') }}",
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    type: 'POST',
                    data: {
                        tingkat: tingkat,
                        month: "{{ $month }}",
                        year: "{{ $year }}",
                    },
                    success: function(response) {
                        if(response.status) {
                            swal({
                                title: response.message,
                                icon: 'success',
                                type: 'success',
                            }).then((Confirm) => {
                                window.location.reload();
                            })
                        } else {
                            swal({
                                title: response.message,
                                icon: 'error',
                                type: 'error',
                            }).then((Confirm) => {
                                window.location.reload();
                            })
                        }
                    }
                });
            }
        });
    }

    $(document).ready(function(){
        @if($rekapBulanan)
            @if($rekapBulanan[0]->status_tindakan == 'Dibayarkan')
                $('#button-approval-1').html('Ok');
                $('#button-approval-1').removeClass('btn-success');
                $('#button-approval-1').addClass('btn-primary');

                $('#button-approval-2').html('Ok');
                $('#button-approval-2').removeClass('btn-success');
                $('#button-approval-2').addClass('btn-primary');

                $('#button-approval-3').html('Ok');
                $('#button-approval-3').removeClass('btn-success');
                $('#button-approval-3').addClass('btn-primary');
            @elseif($rekapBulanan[0]->status_tindakan == 'Disetujui Direksi')
                $('#button-approval-1').html('Ok');
                $('#button-approval-1').removeClass('btn-success');
                $('#button-approval-1').addClass('btn-primary');

                $('#button-approval-2').html('Ok');
                $('#button-approval-2').removeClass('btn-success');
                $('#button-approval-2').addClass('btn-primary');

            @elseif($rekapBulanan[0]->status_tindakan == 'Disetujui Manager Keuangan')
                $('#button-approval-1').html('Ok');
                $('#button-approval-1').removeClass('btn-success');
                $('#button-approval-1').addClass('btn-primary');
            @endif
        @else
            $('input').prop('disabled', 'true');
            $('.btn-approval').prop('disabled', 'true');
        @endif
    });
</script>
@endpush
