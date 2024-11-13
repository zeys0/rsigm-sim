@extends('layouts.master')

@section('css')
<!-- code css here -->
<!-- CSS Just for demo purpose, don't include it in your project -->
<link rel="stylesheet" href="{{ asset('atlantis/css/demo.css') }}">
<style>
  .card .separator-dashed, .card-light .separator-dashed {
    margin: 5px 0;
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
        <button type="button" onclick="window.location.reload()" class="btn btn-white btn-border btn-round mr-2" style="border: 2px solid white !important;">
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
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Ketersediaan Ruang Rawat Inap</div>
        </div>
        <div class="card-body p-0" style="max-height: 340px; overflow: auto;">
            <table class="table table-bordered table-striped mb-0 text-center">
              <thead>
                <tr>
                  <th scope="col">Kelas</th>
                  <th scope="col">Ruang</th>
                  <th scope="col">Bed Terpakai</th>
                  <th scope="col">Bed Tersedia</th>
                  <th scope="col">Total Bed</th>
                </tr>
              </thead>
              <tbody>
                @foreach($kamar as $kmr)
                  <tr>
                    @if($loop->first || ($kamar[$loop->index - 1]->keterangan != $kmr->keterangan))
                      <td>{{ $kmr->keterangan }}</td>
                    @else
                      <td></td>
                    @endif
                    <td>{{ $kmr->type }}</td>
                    <td>{{ $kmr->terpakai }}</td>
                    <td>{{ $kmr->tersedia }}</td>
                    <td>{{ $kmr->total }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <div class="card-title"> <span >Jadwal Operasi</span>
          </div>
        </div>
        <div class="card-body p-0">
          <table class="table table-bordered table-striped mb-0 text-center">
            <thead>
              <tr>
                <th scope="col">No Peserta</th>
                <th scope="col">Tanggal</th>
                <th scope="col">Poli</th>
              </tr>
            </thead>
            <tbody>
              @forelse($antreanOperasi as $jadwalOperasi)
              <tr>
                <td>{{ $jadwalOperasi->nopeserta }}</td>
                <td>{{ $jadwalOperasi->tanggaloperasi->isoFormat("DD MMMM Y") }}</td>
                <td>{{ $jadwalOperasi->namapoli }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="3">Belum ada jadwal operasi</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-md-8">
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <div class="card-title"> <span id="headerPengunjung">Pengunjung Harian</span>
                <button class="btn btn-success btn-sm pull-right" id="modal-detail" data-toggle="modal"
                  data-target="#kunjunganModal"><i class="icon-calendar"></i></button>
              </div>
            </div>
            <div class="card-body">
              <div class="chart-container">
                <canvas id="multipleLineChart"></canvas>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <div class="card-title">Rencana Kontrol Terdekat</div>
            </div>
            <div class="card-body">
              <table id="data-kontrol" class="table table-bordered table-striped">
                <thead class="text-center">
                  <th>Tanggal</th>
                  <th>Unit</th>
                  <th>Dokter</th>
                  <th>Pasien</th>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>
    <div class="col-md-4">
      <div class="card">
        <div class="card-header">
          <div class="card-title"><span id="header10PenyakitBesar">10 Besar Penyakit</span>
            <button class="btn btn-success btn-sm pull-right" id="modal-detail" data-toggle="modal"
            data-target="#10PenyakitBesarModal"><i class="icon-calendar"></i></button>
          </div>
        </div>
        <div class="card-body">
          <table class="table table-bordered table-striped">
            <thead class="text-center">
              <th style="width: 25px">No</th>
              <th>Kode</th>
              <th>Diagnosa</th>
              <th style="width: 100px">Jumlah</th>
            </thead>
            <tbody id="listPenyakit10Besar">
                @foreach ($listPenyakit as $penyakit)
                  <tr class="p-1">
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $penyakit->kode }}</td>
                    <td>{{ $penyakit->diagnosa }}</td>
                    <td class="text-center">{{ $penyakit->jumlah }}</td>
                  </tr>
                @endforeach
            </tbody>
          </table>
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
              <h4 class="modal-title" id="modal-title">Periode Kunjungan</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span>
              </button>
          </div>
          <div class="modal-body">
              <form id="form-detail" data-parsley-validate method="POST" action="">
                  {{ csrf_field() }}
                <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label class="col-12 col-form-label" style="text-align: left;">Tanggal Awal</label>
                        <div class="col-12 p-0 input-group">
                          <input id="tanggal_awal" name="tanggal_awal" type="text" class="form-control tanggal" autocomplete="off" value="01{{ date('-m-Y') }}">
                          <div class="input-group-prepend">
                            <span class="input-group-text">
                            <i class="icon-calendar"></i>
                            </span>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-12 col-form-label" style="text-align: left;">Tanggal Akhir</label>
                        <div class="col-12 p-0 input-group">
                            <input id="tanggal_akhir" name="tanggal_akhir" type="text" class="form-control tanggal" autocomplete="off" value="{{ date('d-m-Y') }}">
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
            <button id="btn-filter" type="button" class="btn btn-primary">Filter</button>
          </div>
      </div>
  </div>
</div>

<!--Modal 10 Penyakit Besar-->
<div class="modal" id="10PenyakitBesarModal">
  <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content ">
          <div id="header-modal" class="modal-header">
              <h4 class="modal-title" id="modal-title">Filter 10 Besar Penyakit</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span>
              </button>
          </div>
          <div class="modal-body">
              <form id="form-detail" data-parsley-validate method="POST" action="">
                  {{ csrf_field() }}
                <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label class="col-12 col-form-label" style="text-align: left;">Tanggal Awal</label>
                        <div class="col-12 p-0 input-group">
                          <input id="tanggal_awal_2" name="tanggal_awal_2" type="text" class="form-control tanggal" autocomplete="off" value="01{{ date('-m-Y') }}">
                          <div class="input-group-prepend">
                            <span class="input-group-text">
                            <i class="icon-calendar"></i>
                            </span>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-12 col-form-label" style="text-align: left;">Tanggal Akhir</label>
                        <div class="col-12 p-0 input-group">
                            <input id="tanggal_akhir_2" name="tanggal_akhir_2" type="text" class="form-control tanggal" autocomplete="off" value="{{ date('d-m-Y') }}">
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
            <button id="btn-filter-10-penyakit-besar" type="button" class="btn btn-primary">Filter</button>
          </div>
      </div>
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

  var myMultipleLineChart;
  $(document).ready(function () {
    refreshData();
    $('#headerPengunjung').html('Pengunjung Harian : '+$('#tanggal_awal').val()+' s/d '+ $('#tanggal_akhir').val());

    var tabelKontrol = $('#data-kontrol').DataTable({
        paginate: true,
        info: true,
        sort: true,
        processing: true,
        serverSide: true,
        order: [],
        ajax: {
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            url: "{{ action('HomeController@listRencanaKontrol') }}",
            method: 'POST',
        },
        columns: [
          { data: 'tanggal', class: 'text-center' },
          { data: 'unit.unit' },
          { data: 'dokter.name' },
          { data: 'pasien.nama'}
        ]
    });
  });

  $('#btn-filter').click(function(){
    myMultipleLineChart.destroy();
    refreshData();
    $('#kunjunganModal').modal('hide');
    $('#headerPengunjung').html("Pengunjung Harian Periode : "+$('#tanggal_awal').val()+" s/d "+ $('#tanggal_akhir').val());
  });

  $('#btn-filter-10-penyakit-besar').click(function(){
    refresh10PenyakitBesar()
    $('#10PenyakitBesarModal').modal('hide');
    $('#header10PenyakitBesar').html("10 Besar Penyakit Periode : "+$('#tanggal_awal_2').val()+" s/d "+ $('#tanggal_akhir_2').val());
  });

  function refresh10PenyakitBesar(){
    $.ajax({
      url: "{{ url('dashboard/count10PenyakitBesar') }}",
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      type: "POST",
      data: {
        'tanggal_awal': $('#tanggal_awal_2').val(),
        'tanggal_akhir': $('#tanggal_akhir_2').val(),
      },
      success: function (response){
        $('#listPenyakit10Besar').empty();

        response.forEach(function(penyakit, index) {
          $('#listPenyakit10Besar').append(`
            <tr class="p-1">
              <td class="text-center">${index + 1}</td>
              <td class="text-center">${penyakit.kode}</td>
              <td>${penyakit.diagnosa}</td>
              <td class="text-center">${penyakit.jumlah}</td>
            </tr>
          `);
        });
      }
    })
  }

  function refreshData(){
    $.ajax({
      url: "{{ url('dashboard/countPengunjung') }}",
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      type: "POST",
      data: {
        'tanggal_awal': $('#tanggal_awal').val(),
        'tanggal_akhir': $('#tanggal_akhir').val(),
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

      var multipleLineChart = document.getElementById('multipleLineChart').getContext('2d');
      myMultipleLineChart = new Chart(multipleLineChart, {
        type: 'line',
        data: {
          labels: tanggalTampil,
          datasets: [{
            label: "Pengunjung",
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
            data: jumlah
          }]
        },
        options : {
          responsive: true,
          scales: {
            yAxes: [{
              ticks: {
                beginAtZero:true,
                stepSize: 10
              }
            }]
          },
          maintainAspectRatio: false,
          legend: {
            position: 'bottom',
            display: false,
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
      }
    });
  };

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
