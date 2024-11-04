@extends('layouts.master')

@section('css')
  <!-- code css here -->
  <style>
    .nav-pills.nav-secondary .nav-link.active {
      background: #28a745;
      border: 1px solid #28a745;
    }

    .form-check, .form-group {
      padding: 5px;
    }

    .form-inline label {
      display: -ms-flexbox;
      display: flex;
      -ms-flex-align: center;
      align-items: flex-start;
      -ms-flex-pack: center;
      justify-content: left;
      margin-bottom: 0;
      vertical-align: top;
    }
  </style>
@endsection

@section('body')
  <div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
      <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
        <div>
          <h2 class="text-white pb-2 fw-bold">Rincian Rawat Inap</h2>
        </div>
      </div>
    </div>
  </div>
  <div class="page-inner mt--5">
    <div class="row mt--2">
      <div class="col-md-12">
        <div class="card full-height">
          <div class="card-body">
            <div class="row">
              <div class="col-md-3 col-12">
                <div class="form-group">
                  <label for="nama" class="form-label" style="text-align: left;">Tanggal Awal</label>
                  <div class="input-icon">
                    <input id="tanggal_awal" name="tanggal_awal" type="text" class="form-control tanggal" autocomplete="off" value="01{{ date('-m-Y') }}">
                    <span class="input-icon-addon">
                      <i class="icon-calendar"></i>
                    </span>
                  </div>
                </div>
                <div class="form-group">
                  <label for="nama" class="form-label" style="text-align: left;">Tanggal Akhir</label>
                  <div class="input-icon">
                    <input id="tanggal_akhir" name="tanggal_akhir" type="text" class="form-control tanggal" autocomplete="off" value="{{ date('d-m-Y') }}">
                    <span class="input-icon-addon">
                      <i class="icon-calendar"></i>
                    </span>
                  </div>
                </div>
                <div class="form-group">
                  <button type="button" id="btn-refresh" class="btn form-control btn-default btn-border btn-round" onclick="refresh_data();">
                    <i class="fas fa-search"></i> Cari
                  </button>
                </div>
              </div>
              <div class="col-md-9 col-12" id="result-data">

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('javascript')
  <!-- javascript body here -->
  <script type="text/javascript">
    $(document).ready(function () {
      refresh_data();
    });

    function refresh_data() {
      $('#overlay').show();
      $.ajax({
        type: 'ajax',
        method: 'post',
        url: '{{ action("MorbiditasController@dataRawatInap") }}',
        data: {
          "_token": "{{ csrf_token() }}",
          "tanggal_awal": $('#tanggal_awal').val(),
          "tanggal_akhir": $('#tanggal_akhir').val()
        },
        async: true,
        success: function (response) {
          $('#result-data').html(response)
          $('#overlay').hide();
        }
      });
    }
  </script>
@endpush
