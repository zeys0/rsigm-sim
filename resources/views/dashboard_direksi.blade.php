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
    #periode {
        font-size: 16px;
    }
    #pendapatan {
        font-size: 16px;
    }
    #pengeluaran {
        font-size: 16px;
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
            <div class="ml-md-auto py-2 py-md-0">
                <button type="button" id="create-laporan-periode" class="btn btn-white btn-border btn-round mr-2" style="border: 2px solid white !important; margin-bottom: 10px; font-weight: bold;">
                    Buat Laporan Per Periode
                </button>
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
                        <h4><b>Laporan Keuangan periode {{ Carbon\Carbon::createFromDate($year, $month)->locale('id')->isoFormat('MMMM YYYY') }} sudah dibuat,  sudah bisa dilakukan persetujuan</b></h4>
                    </div>
                    <div class="card-footer">
                        <a href="{{ url('dashboard_direksi/approve/' . $month . '/' . $year) }}" class="btn @if($typeApproval == 'due') btn-warning @else btn-danger @endif btn-block">Lihat Laporan Keuangan</a>
                    </div>
                </div>  
            </div>
        </div>
    @endif
    <div class="row mt--2">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-header" style="background-color:#ebdb34;">
                    <div class="card-title">Periode</div>
                </div>
                <div class="card-body pb-4">
                    <span id="periode"></span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-header" style="background-color:#5cb85c;">
                    <div class="card-title">Pendapatan</div>
                </div>
                <div class="card-body pb-4">
                    <span id="pendapatan"></span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-header" style="background-color:#f0ad4e;">
                    <div class="card-title">Pengeluaran</div>
                </div>
                <div class="card-body pb-4">
                    <span id="pengeluaran"></span>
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
                    <button class="btn btn-success btn-sm pull-right" id="modal-detail" data-toggle="modal" data-target="#chartModal"><i class="icon-calendar"></i></button>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="pendapatanChart"></canvas>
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
                    <canvas id="pengeluaranChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>


<!--Modal Grafik-->
<div class="modal" id="chartModal">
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
                                    <input id="periode_input" name="periode_input" type="text" class="form-control " value="{{date('m-Y')}}" autocomplete="off">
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
<div class="modal fade" id="pilihperiodemodal" tabindex="-1" role="dialog" aria-labelledby="pilihperiodemodalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="pilihperiodemodalLabel">Periode</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="" method="post" id="formpilihperiode">
              <div class="form-group">
                  <label for="periodeinput">Periode</label>
                  <input type="month" name="periodeinput" id="periodeinput" class="form-control">
              </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-success" id="btn-create-laporan">Buat Laporan</button>
        </div>
      </div>
    </div>
  </div>
@endsection
@push('javascript')
<script src="{{ asset('atlantis/js/plugin/chart.js/chart.min.js') }}"></script>
<script src="{{ asset('atlantis/js/atlantis.min.js') }}"></script>

<script type="text/javascript">
    var pendapatanLineChart; 
    var pengeluaranLineChart;
    var jumlahPendapatan = 0; 
    var jumlahPengeluaran = 0;

    $(document).ready(function () {
        refreshData();
    });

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

    $('#btn-filter').click(function(){
        pendapatanLineChart.destroy();
        pengeluaranLineChart.destroy();
        refreshData();
        $('#chartModal').modal('hide');
    });

    function refreshData() {
        $.ajax({
            url: "{{ url('dashboard_direksi/getGrafik') }}", 
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type: "POST",
            data: {
                'periode': $('#periode_input').val(),
            }, 
            success: function (response) { 
                var tanggal     = new Array();
                var pendapatan  = new Array();
                var pengeluaran = new Array();
                var labelPendapatan = "pendapatan"; 
                var labelPengeluaran = "pengeluaran"; 
                var colorPendapatan =  "#1d7af3";
                var colorPengeluaran = "#FF0000";
                pendapatanLineChart = document.getElementById('pendapatanChart').getContext('2d');
                pengeluaranLineChart = document.getElementById('pengeluaranChart').getContext('2d');

                if(response.status == 'bulanan') 
                {
                    let firstDate = response.tanggalAwal;
                    let lastDate = response.tanggalAkhir;
                    let dates = [ ...Array(
                    Date.parse(lastDate)/86400000 - Date.parse(firstDate)/86400000 + 1).keys()    
                    ].map(k => new Date(
                        86400000*k+Date.parse(firstDate)
                    ).toISOString().slice(0,10));
                    let res = []; 
                    let temp; 
                    let temp2;      
                    for(let i=0,j=0, k=0; i<dates.length; i++) {
                        if(response.pendapatan[k] === undefined) { 
                            temp = 0 
                        } 
                        else { 
                            temp = response.pendapatan[k] 
                        }
                        if(response.pengeluaran[j] === undefined) { 
                            temp2 = 0 
                        } else { 
                            temp2 = response.pengeluaran[j] 
                        }
                        res[i] = {
                            tanggal: dates[i], 
                            pengeluaran: dates[i] === temp2.tanggal ? response.pengeluaran[j++].pengeluaran : 0,
                            pendapatan: dates[i] === temp.tanggal ? response.pendapatan[k++].pendapatan : 0,
                        }; 
                    }; 
                    res.forEach(function(a){
                        jumlahPendapatan += Number(a.pendapatan);
                        jumlahPengeluaran += Number(a.pengeluaran);
                        tanggal.push(a.tanggal);
                        pendapatan.push(a.pendapatan);
                        pengeluaran.push(a.pengeluaran);
                    });

                    var tanggalTampil = new Array();
                    tanggal.forEach(function(a){
                        var tahun = a.slice(0,4);
                        var hari  = a.slice(-2);
                        var bulan = a.slice(5,7); 
                        var ar = hari +"-"+ bulan +"-"+ tahun;
                        tanggalTampil.push(ar);
                    });
                    pendapatanChart(pendapatanLineChart, tanggalTampil, pendapatan, labelPendapatan, colorPendapatan); 
                    pengeluaranChart(pengeluaranLineChart, tanggalTampil, pengeluaran, labelPengeluaran, colorPengeluaran); 
                    $('#pendapatan').html("Rp. "+numeral(jumlahPendapatan).format('0,0'));
                    $('#pengeluaran').html("Rp. "+numeral(jumlahPengeluaran).format('0,0'));
                    $('#periode').html(response.periode);
                    $('#headerPendapatan').html("Grafik Pendapatan Periode: "+response.periode);
                    $('#headerPengeluaran').html("Grafik Pengeluaran Periode: "+response.periode);
                } else if (response.status == 'tahunan') { 
                    let dates = ['Januari','Februari','Maret','April','Mei','Juni', 'Juli','Agustus','September', 'Oktober','November','Desember'];
                    let angkaBulan = ['1','2','3','4','5','6','7','8','9', '10','11','12'];
                    let res = []; 
                    let temp; 
                    let temp2;
                    for(let i=0,j=0, k=0; i<angkaBulan.length; i++) {
                        if(response.pendapatan[j] === undefined) { 
                            temp = 0 
                        } else {
                            temp = response.pendapatan[j].bulan
                        }

                        if(response.pengeluaran[k] === undefined) { 
                            temp2 = 0 
                        } else {
                            temp2 = response.pengeluaran[k].bulan
                        }
                        res[i] = {
                            tanggal: angkaBulan[i], 
                            pendapatan: angkaBulan[i] == temp ? response.pendapatan[j++].pendapatan : 0,
                            pengeluaran: angkaBulan[i] == temp ? response.pengeluaran[k++].pengeluaran : 0,
                        }; 
                    }; 
                    console.log(res);
                    res.forEach(function(a){
                        jumlahPendapatan += Number(a.pendapatan);
                        jumlahPengeluaran += Number(a.pengeluaran);
                        pendapatan.push(a.pendapatan);
                        pengeluaran.push(a.pengeluaran);
                    });
                    pendapatanChart(pendapatanLineChart, dates, pendapatan, labelPendapatan, colorPendapatan); 
                    pengeluaranChart(pengeluaranLineChart, dates, pengeluaran, labelPengeluaran, colorPengeluaran); 
                    $('#pendapatan').html("Rp. "+numeral(jumlahPendapatan).format('0,0'));
                    $('#pengeluaran').html("Rp. "+numeral(jumlahPengeluaran).format('0,0'));
                    $('#periode').html($('#periode_input').val());
                    $('#headerPendapatan').html("Grafik Pendapatan Periode: "+$('#periode_input').val());
                    $('#headerPengeluaran').html("Grafik Pengeluaran Periode: "+$('#periode_input').val());
                }
            }   
        });        
    }

    function pendapatanChart(chart, waktu, data, label, color) {
        pendapatanLineChart = new Chart(chart, {
            type: 'line',
            data: {
                labels: waktu,
                datasets: [{
                    label: label,
                    borderColor: color,
                    pointBorderColor: "#FFF",
                    pointBackgroundColor: color,
                    pointBorderWidth: 2,
                    pointHoverRadius: 4,
                    pointHoverBorderWidth: 1,
                    pointRadius: 4,
                    backgroundColor: 'transparent',
                    fill: true,
                    borderWidth: 2,
                    data: data
                }]
            },
            options : {
                responsive: true, 
                scales: {
                yAxes: [{
                    ticks: {
                    beginAtZero:true,
                    }
                }]
            },
                maintainAspectRatio: false,
                legend: {
                position: 'bottom',
                display: false,
                labels : {
                            padding: 10,
                            fontColor: color,
                    }   
                },
                tooltips: {
                    bodySpacing: 4,
                    mode:"nearest", 
                    intersect: 0,
                    position:"nearest",
                    xPadding:10,
                    yPadding:10,
                    caretPadding:10
                },
                layout:{
                    padding:{left:15,right:15,top:15,bottom:15}
                }   
            }
        });
    }
    function pengeluaranChart(chart, waktu, data, label, color) {
        pengeluaranLineChart = new Chart(chart, {
            type: 'line',
            data: {
                labels: waktu,
                datasets: [{
                    label: label,
                    borderColor: color,
                    pointBorderColor: "#FFF",
                    pointBackgroundColor: color,
                    pointBorderWidth: 2,
                    pointHoverRadius: 4,
                    pointHoverBorderWidth: 1,
                    pointRadius: 4,
                    backgroundColor: 'transparent',
                    fill: true,
                    borderWidth: 2,
                    data: data
                }]
            },
            options : {
                responsive: true, 
                scales: {
                yAxes: [{
                    ticks: {
                    beginAtZero:true,
                    }
                }]
            },
                maintainAspectRatio: false,
                legend: {
                position: 'bottom',
                display: false,
                labels : {
                            padding: 10,
                            fontColor: color,
                    }   
                },
                tooltips: {
                    bodySpacing: 4,
                    mode:"nearest", 
                    intersect: 0,
                    position:"nearest",
                    xPadding:10,
                    yPadding:10,
                    caretPadding:10
                },
                layout:{
                    padding:{left:15,right:15,top:15,bottom:15}
                }   
            }
        });
    }

    $('#create-laporan-periode').on('click',  function() {
        $('.modal-header').css('background-color', '#31CE36');
        $('.modal-header').css('color', '#fff');
        $('#pilihperiodemodal').modal('show');
    });

    $('#btn-create-laporan').on('click',  function() {
        var date = $('#periodeinput').val();
        $.ajax({
            url: "{{ url('dashboard_direksi/createLaporanBaru') }}",
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type: 'POST',
            data: {
                bulan: date.split('-')[1],
                tahun: date.split('-')[0]
            },
            success: function(response) {
                $('#pilihperiodemodal').modal('hide');
                if(response.status) {
                    swal({
                        title: response.message,
                        icon: 'success',
                        type: 'success'
                    });
                } else {
                    swal({
                        title: response.message,
                        icon: 'error',
                        type: 'error'
                    });
                }
            }
        });
    });
</script>
@endpush