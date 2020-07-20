@extends('layouts.master')

@section('css')
<!-- code css here -->
<!-- CSS Just for demo purpose, don't include it in your project -->
<link rel="stylesheet" href="{{ asset('atlantis/css/demo.css') }}">
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row py-5">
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
                        <h3 class="text-center"><b>Laporan Keuangan Periode<br>{{ Carbon\Carbon::createFromDate($year, $month)->locale('id')->isoFormat('MMMM YYYY') }}</b></h3>
                        <table class="table">
                            <tr>
                                <td style="vertical-align: middle !important;"><h4><b>Total Pendapatan</b></h4></td>
                                <td style="text-align: right; vertical-align: middle !important;"><h4><b>Rp {{ number_format($rekapBulanan[0]->total_pendapatan ?? 0) }}</b></h4></td>
                                <td style="width: 200px; vertical-align: middle !important;">
                                    <a id="penerimaanExcel" class="btn btn-sm btn-success float-right">Excel</a>
                                    <a id="penerimaanPdf" class="btn btn-sm btn-danger float-right mx-1">Pdf</a>
                                    <a href="{{ url('laporanKeuangan/penerimaan/' . $month . '/' . $year) }}" target="_blank" class="btn btn-sm btn-info float-right">Rincian</a>
                                </td>
                            </tr>
                            @foreach($detailLaporan as $detail)
                                <tr>
                                    <td>&emsp;&emsp;&emsp;&emsp;{{ $detail->nama_unit }}</td>
                                    <td style="text-align: right;">Rp {{ number_format($detail->pendapatan) }}</td>
                                    <td @if($loop->last) style="padding-bottom: 20px" @endif></td>
                                </tr>
                            @endforeach
                            <tr>
                                <td style="vertical-align: middle !important;"><h4><b>Total Pengeluaran</b></h4></td>
                                <td style="text-align: right; vertical-align: middle !important;"><h4><b>Rp {{ number_format($rekapBulanan[0]->total_pengeluaran ?? 0) }}</b></h4></td>
                                <td style="vertical-align: middle !important;">
                                    <a id="pengeluaranExcel" class="btn btn-sm btn-success float-right">Excel</a>
                                    <a id="pengeluaranPdf" class="btn btn-sm btn-danger float-right mx-1">Pdf</a>
                                    <a href="{{ url('laporanKeuangan/jasaMedis/' . $month . '/' . $year) }}" class="btn btn-sm btn-info float-right">Rincian</a>
                                </td>
                            </tr>
                            <tr>
                                <td><h4><b>Laba Kotor</b></h4></td>
                                <td style="text-align: right;"><h4><b>Rp {{ number_format($rekapBulanan[0]->laba_kotor ?? 0) }}</b></h4></td>
                            </tr>
                        </table>
                    </div>
                    <div class="row" style="margin-top: 6em;">
                        @if($dataApproval)
                            @foreach($dataApproval->approval as $approval)
                            <div class="col-md-4 text-center">
                                <h5>{{ $approval->jabatan }}</h5>
                                <form action="" method="post" id="approval{{$approval->id}}" class="approvalForm">
                                    @csrf
                                    <div class="input-group mb-3">
                                        <input type="hidden" id="idapproval{{$approval->id}}" name="idapproval" value="{{ $approval->id }}">
                                        <input type="hidden" name="bulan" value="{{ $month }}">
                                        <input type="hidden" name="tahun" value="{{ $year }}">
                                        <input type="text" id="name-approval-{{$loop->iteration}}" class="form-control" placeholder="{{ $approval->nama_karyawan }}" name="namaapproval{{$approval->id}}" value="{{ $approval->nama_karyawan }}" @if(Auth()->user()->id != $approval->karyawan_id) disabled='disabled' @endif>
                                        <div class="input-group-append">
                                            <button
                                                class="btn btn-success btn-approval" 
                                                type="button" 
                                                id="button-approval-{{$loop->iteration}}"
                                                @if(Auth()->user()->id != $approval->karyawan_id) disabled='disabled' @endif>
                                                Approve
                                            </button>
                                        </div>
                                    </div>
                                </form> 
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('javascript')
<script>
    $(document).ready(function(){
        @if($dataApproval)
            @foreach($dataApproval->approval as $approvalSetting)
                @if($approvalSetting->status_approve == 'Disetujui')
                    $('#button-approval-{{ $loop->iteration }}').html('Ok');
                    $('#button-approval-{{ $loop->iteration }}').removeClass('btn-success');
                    $('#button-approval-{{ $loop->iteration }}').addClass('btn-primary');
                    $('#button-approval-{{ $loop->iteration }}').prop('disabled', true);
                    $('#name-approval-{{ $loop->iteration }}').prop('disabled', true);
                @endif
                @if($approvalSetting->status_approve == 'Belum disetujui')
                    $('#button-approval-{{ $loop->iteration + 1 }}').prop('disabled', true);
                @endif
                $('#button-approval-{{ $loop->iteration }}').on('click', function() {
                    approvalConfirmation("{{ $approvalSetting->id }}");
                });
            @endforeach
        @endif
    });

    $('#penerimaanPdf').on('click', function() {
        exportPdfPenerimaan();
    });
    $('#penerimaanExcel').on('click', function() {
        exportExcelPenerimaan();
    });
    $('#pengeluaranPdf').on('click', function() {
        exportPdfJasaMedis();
    });
    $('#pengeluaranExcel').on('click', function() {
        exportExcelJasaMedis();
    });

    function approvalConfirmation(iteration)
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
                var data = $('#approval' + iteration).serialize();
                $.ajax({
                    url: "{{ url('dashboard_direksi/approved') }}",
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    type: 'POST',
                    data: data,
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

    function exportExcelPenerimaan() {
            var tanggal_awal  = "{{ $tanggalAwal }}"; 
            var tanggal_akhir = "{{ $tanggalAkhir }}";
            window.location = '{{ url("laporanKeuangan/penerimaan/dataExcel?") }}' + 'tanggal_awal=' + tanggal_awal + '&tanggal_akhir=' + tanggal_akhir;
        }

    function exportPdfPenerimaan() {
        var tanggal_awal  = "{{ $tanggalAwal }}";
        var tanggal_akhir = "{{ $tanggalAkhir }}";
        window.open ('{{ url("laporanKeuangan/penerimaan/dataPdf?") }}' +  
        'tanggal_awal=' + tanggal_awal + '&tanggal_akhir=' + tanggal_akhir);
    }

    function exportExcelJasaMedis() {
        var tanggal_awal  = "{{ $tanggalAwal }}";
        var tanggal_akhir = "{{ $tanggalAkhir }}";
        window.location = '{{ url("laporanKeuangan/jasaMedis/dataExcel?") }}' + 'tanggal_awal=' + tanggal_awal + '&tanggal_akhir=' + tanggal_akhir;
    }

    function exportPdfJasaMedis() {
        var tanggal_awal  = "{{ $tanggalAwal }}";
        var tanggal_akhir = "{{ $tanggalAkhir }}";
        window.open ('{{ url("laporanKeuangan/jasaMedis/dataPdf?") }}' +  
        'tanggal_awal=' + tanggal_awal + '&tanggal_akhir=' + tanggal_akhir);
    }
</script>
@endpush
