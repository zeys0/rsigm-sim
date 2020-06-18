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
            <div class="card">
                <div class="card-body pb-0">
                    <h2 class="mb-2" id="periode">0</h2>
                    <p class="text-muted">Periode</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body pb-0">
                <!-- <div class="h1 fw-bold float-right text-primary">+5%</div> -->
                    <h2 class="mb-2" id="pendapatan">0</h2>
                    <p class="text-muted">Pendapatan Periode ini</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body pb-0">
                    <h2 class="mb-2" id="pengeluaran">0</h2>
                    <p class="text-muted">Pengeluaran Periode Ini</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <div class="card-title"> <span id="headerPendapatanTahunan">Grafik Pendapatan Periode: </span> 
                        <button class="btn btn-success btn-sm pull-right" id="modal-detail" data-toggle="modal" data-target="#chartTahunanModal"><i class="icon-calendar"></i></button>
                    </div>
                </div>
                <div class="card-body pb-0">
                    <div class="chart-container">
                        <canvas id="pendapatanTahunanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <div class="card-title"> <span id="headerPengeluaranTahunan">Grafik Pengeluaran Periode: </span> 
                    </div>
                </div>
                <div class="card-body pb-0">
                    <div class="chart-container">
                        <canvas id="pengeluaranTahunanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <div class="card-title"> <span id="headerPendapatanBulanan">Grafik Pendapatan Periode: </span> 
                        <button class="btn btn-success btn-sm pull-right" id="modal-detail" data-toggle="modal" data-target="#chartBulananModal"><i class="icon-calendar"></i></button>
                    </div>
                </div>
                <div class="card-body pb-0">
                    <div class="chart-container">
                        <canvas id="pendapatanBulananChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <div class="card-title"> <span id="headerPengeluaranBulanan">Grafik Pengeluaran Periode: </span> 
                    </div>
                </div>
                <div class="card-body pb-0">
                    <div class="chart-container">
                        <canvas id="pengeluaranBulananChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!--Modal Grafik-->
<div class="modal" id="chartTahunanModal">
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
                                    <input id="periode_input_tahunan" name="periode_input" type="text" class="form-control " value="{{date('Y')}}" autocomplete="off">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="icon-calendar"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Batal</button>
                <button id="btn-filter-tahunan" type="button" class="btn btn-primary">Filter</button>
            </div>
        </div>
    </div>
</div>
<div class="modal" id="chartBulananModal">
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
                                    <input id="periode_input_bulanan" name="periode_input" type="text" class="form-control " value="{{date('m-Y')}}" autocomplete="off">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="icon-calendar"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Batal</button>
                <button id="btn-filter-bulanan" type="button" class="btn btn-primary">Filter</button>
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
    var pendapatanBulananLineChart; 
    var pengeluaranBulananLineChart;
    var pendapatanTahunanLineChart; 
    var pengeluaranTahunanLineChart;
    var jumlahPendapatan = 0; 
    var jumlahPengeluaran = 0;

    $(document).ready(function () {
        refreshData($('#periode_input_bulanan').val());
        refreshData($('#periode_input_tahunan').val());
    });

    $("#periode_input_bulanan").datepicker( {
        format: "mm-yyyy",
        viewMode: "months", 
        minViewMode: "months"
    });  
    $("#periode_input_tahunan").datepicker( {
        format: "yyyy",
        viewMode: "years", 
        minViewMode: "years"
    });  

    $('#btn-filter-bulanan').click(function(){
        pendapatanBulananLineChart.destroy();
        pengeluaranBulananLineChart.destroy();
        refreshData($('#periode_input_bulanan').val());
        $('#chartBulananModal').modal('hide');
    });

    $('#btn-filter-tahunan').click(function(){
        pendapatanTahunanLineChart.destroy();
        pengeluaranTahunanLineChart.destroy();
        refreshData($('#periode_input_tahunan').val());
        $('#chartTahunanModal').modal('hide');
    });

    function refreshData(periode) {
        console.log(periode);
        $.ajax({
            url: "{{ url('dashboard_direksi/getGrafik') }}", 
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type: "POST",
            data: {
                'periode': periode,
            }, 
            success: function (response) { 
                var tanggal     = new Array();
                var pendapatan  = new Array();
                var pengeluaran = new Array();
                var labelPendapatan = "pendapatan"; 
                var labelPengeluaran = "pengeluaran"; 
                var colorPendapatan =  "#1d7af3";
                var colorPengeluaran = "#FF0000";
                pendapatanBulananLine = document.getElementById('pendapatanBulananChart').getContext('2d');
                pendapatanTahunanLine = document.getElementById('pendapatanTahunanChart').getContext('2d');
                pengeluaranBulananLine = document.getElementById('pengeluaranBulananChart').getContext('2d');
                pengeluaranTahunanLine = document.getElementById('pengeluaranTahunanChart').getContext('2d');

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
                    }); console.log(res);
                    
                    var tanggalTampil = new Array();
                    tanggal.forEach(function(a){
                        var tahun = a.slice(0,4);
                        var hari  = a.slice(-2);
                        var bulan = a.slice(5,7); 
                        var ar = hari +"-"+ bulan +"-"+ tahun;
                        tanggalTampil.push(ar);
                    });
                    pendapatanBulananChart(pendapatanBulananLine, tanggalTampil, pendapatan, labelPendapatan, colorPendapatan); 
                    pengeluaranBulananChart(pengeluaranBulananLine, tanggalTampil, pengeluaran, labelPengeluaran, colorPengeluaran); 
                    $('#pendapatan').html("Rp. "+numeral(jumlahPendapatan).format('0,0'));
                    $('#pengeluaran').html("Rp. "+numeral(jumlahPengeluaran).format('0,0'));
                    $('#periode').html(response.periode);
                    $('#headerPendapatanBulanan').html("Grafik Pendapatan Periode: "+response.periode);
                    $('#headerPengeluaranBulanan').html("Grafik Pengeluaran Periode: "+response.periode);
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
                    res.forEach(function(a){
                        jumlahPendapatan += Number(a.pendapatan);
                        jumlahPengeluaran += Number(a.pengeluaran);
                        pendapatan.push(a.pendapatan);
                        pengeluaran.push(a.pengeluaran);
                    });
                    pendapatanTahunanChart(pendapatanTahunanLine, dates, pendapatan, labelPendapatan, colorPendapatan); 
                    pengeluaranTahunanChart(pengeluaranTahunanLine, dates, pengeluaran, labelPengeluaran, colorPengeluaran); 
                    $('#headerPendapatanTahunan').html("Grafik Pendapatan Periode: "+response.periode);
                    $('#headerPengeluaranTahunan').html("Grafik Pengeluaran Periode: "+response.periode);
                }
            }   
        });        
    }

    function pendapatanBulananChart(chart, waktu, data, label, color) {
        pendapatanBulananLineChart = new Chart(chart, {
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
    function pendapatanTahunanChart(chart, waktu, data, label, color) {
        pendapatanTahunanLineChart = new Chart(chart, {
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
    function pengeluaranBulananChart(chart, waktu, data, label, color) {
        pengeluaranBulananLineChart = new Chart(chart, {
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
    function pengeluaranTahunanChart(chart, waktu, data, label, color) {
        pengeluaranTahunanLineChart = new Chart(chart, {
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
        $('#overlay').show();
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
                $('#overlay').hide();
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