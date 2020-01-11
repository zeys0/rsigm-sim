@extends('layouts.master')

@section('css')
<!-- code css here -->
<!-- CSS Just for demo purpose, don't include it in your project -->
<link rel="stylesheet" href="{{ asset('atlantis/css/demo.css') }}">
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
        <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2" style="border: 2px solid white !important;">
          <i class="la flaticon-add-user"></i> Refresh
        </button>
      </div>
    </div>
  </div>
</div>
<div class="page-inner mt--5">
  <div class="row mt--2">
    <div class="col-md-4">
      <div class="card">
        <div class="card-body pb-0">
          <!-- <div class="h1 fw-bold float-right text-primary">+5%</div> -->
          <h2 class="mb-2" id="countPengunjung">0</h2>
          <p class="text-muted">Pengunjung Hari Ini</p>
          <div class="pull-in sparkline-fix">
            <div id="lineChart"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card">
        <div class="card-body pb-0">
          <!-- <div class="h1 fw-bold float-right text-warning">+7%</div> -->
          <h2 class="mb-2" id="countLayanan">0</h2>
          <p class="text-muted">Layanan Hari Ini</p>
          <div class="pull-in sparkline-fix">
            <div id="lineChart2"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card">
        <div class="card-body pb-0">
          <!-- <div class="h1 fw-bold float-right text-danger">-3%</div> -->
          <h2 class="mb-2" id="countPasien">0</h2>
          <p class="text-muted">Total Pasien</p>
          <div class="pull-in sparkline-fix">
            <div id="lineChart3"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-4">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Poli Terpopuler</div>
        </div>
        <div class="card-body pb-0">
          <div class="d-flex">
            <div class="avatar">
              <img src="{{ asset('atlantis/img/logoproduct.svg') }}" alt="..." class="avatar-img rounded-circle">
            </div>
            <div class="flex-1 pt-1 ml-2">
              <h6 class="fw-bold mb-1">IGD</h6>
            </div>
            <div class="d-flex ml-auto align-items-center">
              <h3 class="text-info fw-bold">+17</h3>
            </div>
          </div>
          <div class="separator-dashed"></div>
          <div class="d-flex">
            <div class="avatar">
              <img src="{{ asset('atlantis/img/logoproduct.svg') }}" alt="..." class="avatar-img rounded-circle">
            </div>
            <div class="flex-1 pt-1 ml-2">
              <h6 class="fw-bold mb-1">Oral Screening</h6>
            </div>
            <div class="d-flex ml-auto align-items-center">
              <h3 class="text-info fw-bold">+300</h3>
            </div>
          </div>
          <div class="separator-dashed"></div>
          <div class="d-flex">
            <div class="avatar">
              <img src="{{ asset('atlantis/img/logoproduct3.svg') }}" alt="..." class="avatar-img rounded-circle">
            </div>
            <div class="flex-1 pt-1 ml-2">
              <h6 class="fw-bold mb-1">Radiologi</h6>
            </div>
            <div class="d-flex ml-auto align-items-center">
              <h3 class="text-info fw-bold">+350</h3>
            </div>
          </div>
          <div class="separator-dashed"></div>
          <div class="d-flex">
            <div class="avatar">
              <img src="{{ asset('atlantis/img/logoproduct.svg') }}" alt="..." class="avatar-img rounded-circle">
            </div>
            <div class="flex-1 pt-1 ml-2">
              <h6 class="fw-bold mb-1">Teknik Gigi</h6>
            </div>
            <div class="d-flex ml-auto align-items-center">
              <h3 class="text-info fw-bold">+300</h3>
            </div>
          </div>
          <div class="separator-dashed"></div>
        </div>
      </div>
    </div>
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Statistik IMUT</div>
        </div>
        <div class="card-body">
          <div class="chart-container">
            <canvas id="multipleLineChart"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div>
        @include('components.forms.selects.diagnosa', [
          'label' => 'Diagnosa',
          'name' => '',
          'value' => '',
          'readonly' => false
        ])
  </div>
  <div>
        @include('components.forms.selects.perawat', [
        'label' => 'Perawat',
        'name' => 'perawat',
        'value' => '',
        'readonly' => false
      ])
  </div>
  <div>
      @include('components.forms.selects.tindakan',[
      'label' => 'Tindakan',
      'name' => 'tindakan',
      'value' => '',
      'readonly' => false
      ])
  </div>
  <div>

  </div>
</div>
@endsection

@push('javascript')
<!-- javascript body here -->
<script src="{{ asset('atlantis/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js') }}"></script>
<!-- jQuery Scrollbar -->
<script src="{{ asset('atlantis/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
<!-- jQuery Sparkline -->
<script src="{{ asset('atlantis/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>
<!-- Atlantis JS -->
<!-- Chart JS -->
<script src="{{ asset('atlantis/js/plugin/chart.js/chart.min.js') }}"></script>
<script src="{{ asset('atlantis/js/atlantis.min.js') }}"></script>
<!-- Atlantis DEMO methods, don't include it in your project! -->
<script src="{{ asset('atlantis/js/setting-demo.js') }}"></script>
<script>
  var multipleLineChart = document.getElementById('multipleLineChart').getContext('2d');

  var myMultipleLineChart = new Chart(multipleLineChart, {
    type: 'line',
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
      datasets: [{
        label: "Active Users",
        borderColor: "#1d7af3",
        pointBorderColor: "#FFF",
        pointBackgroundColor: "#1d7af3",
        pointBorderWidth: 2,
        pointHoverRadius: 4,
        pointHoverBorderWidth: 1,
        pointRadius: 4,
        backgroundColor: 'transparent',
        fill: true,
        borderWidth: 2,
        data: [542, 480, 430, 550, 530, 453, 380, 434, 568, 610, 700, 900]
      }]
    },
    options : {
      responsive: true, 
      maintainAspectRatio: false,
      legend: {
        position: 'bottom',
        labels : {
          padding: 10,
          fontColor: '#1d7af3',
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

  $.ajax({
    url: "{{ url('dashboard/countData') }}",
    type: "get",
    success: function (response) {
      $('#countPengunjung').html(response.countPengunjung);
      var data7pengunjung   = [];
      for (var i = response.last7Pengunjung.length - 1; i >= 0; i--) {
        data7pengunjung.push(response.last7Pengunjung[i].qty);
      };

      $('#lineChart').sparkline(data7pengunjung, 
        {
          type: 'line',
          height: '70',
          width: '100%',
          lineWidth: '2',
          lineColor: '#177dff',
          fillColor: 'rgba(23, 125, 255, 0.14)'
        }
      );

      $('#countLayanan').html(response.countLayanan);
      var data7layanan   = [];
      for (var i = response.last7Layanan.length - 1; i >= 0; i--) {
        data7layanan.push(response.last7Layanan[i].qty);
      };

      $('#lineChart2').sparkline(data7layanan, 
        {
          type: 'line',
          height: '70',
          width: '100%',
          lineWidth: '2',
          lineColor: '#f3545d',
          fillColor: 'rgba(243, 84, 93, .14)'
        }
      );

      $('#countPasien').html(response.countPasien);
      var data7pasien   = [];
      for (var i = response.last7Pasien.length - 1; i >= 0; i--) {
        data7pasien.push(response.last7Pasien[i].qty);
      };

      $('#lineChart3').sparkline(data7pasien, 
        {
          type: 'line',
          height: '70',
          width: '100%',
          lineWidth: '2',
          lineColor: '#ffa534',
          fillColor: 'rgba(255, 165, 52, .14)'
        }
      );
    },
    error: function (jqXHR, textStatus, errorThrown) {
      console.log(textStatus, errorThrown);
    }
  });
</script>
@endpush
