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
                <h2 class="text-white pb-2 fw-bold">Dashboard</h2>
                <h5 class="text-white op-7 mb-3">RSIGM Sultan Agung</h5>
            </div>
        </div>
    </div>
</div>

<div class="page-inner mt--5">
    @if($showNotification)
        <div class="row">
            <div class="col-md-12">
                <div class="card text-center" @if($typeApproval == 'due') style="border: #f0ad4e 2px solid;" @else style="border: #f04e4e 2px solid;" @endif>
                    <div class="card-body">
                        <h4><b>Silahkan Approve Laporan Keuangan Periode {{ Carbon\Carbon::createFromDate($year, $month)->locale('id')->isoFormat('MMMM YYYY') }}</b></h4>
                    </div>
                    <div class="card-footer">
                        <a href="{{ url('dashboard_direksi/approve/' . $month . '/' . $year) }}" class="btn @if($typeApproval == 'due') btn-warning @else btn-danger @endif btn-block">Approve</a>
                    </div>
                </div>  
            </div>
        </div>
    @endif
    <div class="row mt--2">
        <div class="col-md-4">
            <div class="card text-center">
                <h4 class="card-header" style="background-color: yellow;">Periode</h4>
                <div class="card-body pb-4">
                    <span id="periode">0</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <h4 class="card-header" style="background-color: #5cb85c;">Pendapatan</h4>
                <div class="card-body pb-4">
                    <span id="pendapatan">0</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <h4 class="card-header" style="background-color: #f0ad4e;">Pengeluaran</h4>
                <div class="card-body pb-4">
                    <span id="pengeluaran">0</span>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row mx-4">
    <div class="col">
        <div class="card">
            <div class="card-header">
                <div class="card-title"> <span id="headerPendapatan">Grafik Pendapatan Periode: </span> 
                    <button class="btn btn-success btn-sm pull-right" id="modal-detail" data-toggle="modal" data-target="#kunjunganModal"><i class="icon-calendar"></i></button>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="PendapatanChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row mx-4">
    <div class="col">
        <div class="card">
            <div class="card-header">
                <div class="card-title"> <span id="headerPengeluaran">Grafik Pengeluaran Periode: </span> 
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="PengeluaranChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!--Modal Kunjungan per Hari-->
<div class="modal" id="kunjunganModal">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content ">
            <div id="header-modal" class="modal-header">
                <h4 class="modal-title" id="modal-title">Periode </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-detail" data-parsley-validate method="POST" action="">
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <div class="col-12 p-0 input-group" id="periode_form">
                                    <input id="periode_input" name="periode_input" type="text" class="form-control " autocomplete="off">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="icon-calendar"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="form_group">
                                <div class="input-group">
                                    <select id="listPeriode" class="form-control tidakTampil">
                                        <option value="" selected disabled hidden>Pilih Periode</option>
                                        <option value="Bulanan">Bulanan</option>
                                        <option value="Tahunan">Tahunan</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Batal</button>
                <button id="btn-filter" type="button" class="btn btn-primary">Filter</button>
            </div>
        </div>
    </div>
</div>
@endsection
@push('javascript')
<script>
    $("#periode_input").datepicker( {
        format: "mm-yyyy",
        viewMode: "months", 
        minViewMode: "months"
    });  

    $('#periode_input').on('change', function() {
        $('#listPeriode').removeClass('tidakTampil');
        let tanggalAwal = $('#periode_input').val();
        $('#listPeriode').change( function(){
            if ($('#listPeriode').val() == 'Tahunan' ) {
                let tanggal =  $('#periode_input').val().slice(-4); 
                $('#periode_input').val(tanggal);  
            } else if ($('#listPeriode').val() == 'Bulanan') {
                $('#periode_input').val(tanggalAwal);
            }
        });

    });

    function refreshData() {
        $.ajax({
            url: "{{ url('dashboard/countPengunjung') }}", 
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type: "POST",
            data: {
                'periode': $('#periode_input').val(),
            }, 
            success: function (response) {
                var tanggal = new Array();
                var jumlah  = new Array();
                var firstDate = response.tanggalAwal;
                var lastDate = response.tanggalAkhir;
                var dates = [ ...Array(
                Date.parse(lastDate)/86400000 - Date.parse(firstDate)/86400000 + 1).keys()    
                ].map(k => new Date(
                    86400000*k+Date.parse(firstDate)
                ).toISOString().slice(0,10));
                let res = []; 
                let temp; 
                for(let i=0,j=0; i<dates.length; i++) {
                    if(response.kunjungan[j] === undefined) { 
                        temp = 0 
                    } else { 
                        temp = response.kunjungan[j] 
                    }
                    res[i] = {
                        tanggal: dates[i], 
                        jumlah: dates[i] === temp.tanggal ? response.kunjungan[j++].jumlah : 0
                    }; 
                }; 
                res.forEach(function(a){
                    tanggal.push(a.tanggal);
                    jumlah.push(a.jumlah);
                });
                var tanggalTampil = new Array();
                tanggal.forEach(function(a){
                    var tahun = a.slice(0,4);
                    var hari  = a.slice(-2);
                    var bulan = a.slice(5,7); 
                    var ar = hari +"-"+ bulan +"-"+ tahun;
                    tanggalTampil.push(ar);
                });

            }   
        });
    }
</script>
@endpush
