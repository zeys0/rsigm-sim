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
        <h2 class="text-white pb-2 fw-bold">Lab. Dental Dashboard</h2>
        <h5 class="text-white op-7 mb-3">RSIGM Sultan Agung</h5>
      </div>
    </div>
  </div>
</div>
<div class="page-inner mt--5">
  <div class="row mt--2">
    <div class="col-md-4">
      <div class="card card-stats card-round">
        <div class="card-body ">
          <div class="row">
            <div class="col-3">
              <div class="icon-big text-center">
                <i class="flaticon-interface-6 text-warning"></i>
              </div>
            </div>
            <div class="col-9 col-stats">
              <div class="numbers">
                <p class="card-category">Order Belum Dikerjakan</p>
                <h4 class="card-title">15</h4>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card card-stats card-round">
        <div class="card-body ">
          <div class="row">
            <div class="col-3">
              <div class="icon-big text-center">
                <i class="flaticon-coins text-info"></i>
              </div>
            </div>
            <div class="col-9 col-stats">
              <div class="numbers">
                <p class="card-category">Order Dalam Pengerjaan</p>
                <h4 class="card-title">5</h4>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card card-stats card-round">
        <div class="card-body">
          <div class="row">
            <div class="col-3">
              <div class="icon-big text-center">
                <i class="flaticon-success text-success"></i>
              </div>
            </div>
            <div class="col-9 col-stats">
              <div class="numbers">
                <p class="card-category">Order Selesai Belum Diambil</p>
                <h4 class="card-title">23</h4>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <div class="card-title"> <span id="headerPengunjung">Trend Order Lab. Dental </span>
            <button class="btn btn-success btn-sm pull-right" id="modal-detail" data-toggle="modal" data-target="#kunjunganModal"><i class="icon-calendar"></i></button>
          </div>
        </div>
        <div class="card-body">
          <div class="chart-container">
            <canvas id="multipleLineChart"></canvas>
          </div>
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
              <h4 class="modal-title" id="modal-title">Periode</h4>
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
  $(document).ready(function () {

  });
</script>
@endpush
