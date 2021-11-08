@extends('layouts.master')

@section('css')
  <!-- code css here -->
  <style>
    .card-header-custom {
      width: calc(100% - 30px);
      margin-top: -25px;
      margin-left: 15px !important;
      padding: 10px 10px 10px 10px;
      border-radius: 5px;
      font-size: 20px;
      font-weight: bold;
      background: linear-gradient(-45deg, #57ca71, #28a745) !important;
      color: white;
      vertical-align: middle;
    }

    .btn-border.btn-white {
      color: #fff !important;
      border: 2px solid #fff !important;
      font-size: 12px;
    }

    .select2-container--default .select2-selection--single {
      background-color: #fff;
      border: 1px solid #aaa;
      border-radius: 0px;
    }

    .select2-container .select2-selection--single {
      box-sizing: border-box;
      cursor: pointer;
      display: block;
      height: 44px;
      user-select: none;
      -webkit-user-select: none;
    }

    input::placeholder{
      color: rgb(199, 198, 198) !important;
      font-weight: normal !important;
    }

    textarea::placeholder{
      color: rgb(199, 198, 198) !important;
      font-weight: normal !important;
    }
  </style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
      <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
        <div>
          <h2 class="text-white pb-2 fw-bold">Form Kunjungan Pasien</h2>
          <h5 class="text-white op-7 mb-3">Pencatatan Kunjungan Detail Pasien RSIGM Sultan Agung</h5>
        </div>
      </div>
    </div>
  </div>
  <div class="page-inner mt--5">
    <div class="row mt--2">
      <div class="col-md-12">
        <div class="card full-height">
          <div class="card-body">
            <div class="col-12">
              <div class="row">
                <div class="col-12">
                  <h4>
                    <strong>Data Pasien</strong> ( Nomor Pendaftaran : {{ $logPendaftaran->id }},
                    Tanggal Pendaftaran : {{ date('Y-m-d', strtotime($logPendaftaran->datetime)) }} )
                  </h4>
                </div>
              </div>
              <div class="row">
                <div class="col-md-4 col-12">
                  <span>
                    <strong>
                      @if($logPendaftaran->pasien_type == 'pasien')
                        <i class="icon-notebook"></i>&nbsp;&nbsp;Nomor RM:
                        {{$logPendaftaran->pasien->nomor_rm}}
                      @else
                        Pasien Luar
                      @endif
                    </strong>
                  </span>
                  <br>
                  <span><i class="icon-user"></i>&nbsp;&nbsp;{{$logPendaftaran->pasien->nama}}</span>
                  <br>
                  <span>
                      <i class="icon-present"></i>
                      &nbsp;&nbsp;{{ Carbon\Carbon::create(date('Y-m-d', strtotime($logPendaftaran->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }}
                      ({{ Carbon\Carbon::parse(date('Y-m-d', strtotime($logPendaftaran->pasien->tanggal_lahir)))->age }} Tahun )
                  </span>
                  <br>
                  @if($logPendaftaran->pasien->kelamin=='Laki-laki')
                    <span><i class="icon-symbol-male"></i>&nbsp;&nbsp;Laki-laki</span>
                  @else
                    <span><i class="icon-symbol-female"></i>&nbsp;&nbsp;Perempuan</span>
                  @endif
                  <br>
                  @if($logPendaftaran->pasien_type == 'pasien')
                    @if($logPendaftaran->pasien->status_pernikahan=='Belum Menikah')
                      <span><i class="flaticon-like-1"></i>&nbsp;&nbsp;Belum Menikah</span>
                    @else
                      <span><i class="fas fa-heart" style="color: red;"></i>&nbsp;&nbsp;Menikah</span>
                    @endif
                  @endif
                  <br>
                  </div>
                  <div class="col-md-4 col-12">
                    <span>
                      <i class="icon-phone"></i>&nbsp;&nbsp;{{ $logPendaftaran->pasien->telp }}
                    </span>
                    <br>
                    <span>
                      <i class="icon-map"></i>&nbsp;&nbsp;
                      {{$logPendaftaran->pasien->alamat}},&nbsp;
                      @if($logPendaftaran->pasien->kelurahan_nama == null)
                        {{$logPendaftaran->pasien->wilayah_kelurahan->nama ?? ''}},&nbsp;
                        {{$logPendaftaran->pasien->wilayah_kelurahan->wilayah_kecamatan->nama ?? ''}},&nbsp;
                        {{$logPendaftaran->pasien->wilayah_kelurahan->wilayah_kecamatan->wilayah_kota->nama ?? ''}},&nbsp;
                        {{$logPendaftaran->pasien->wilayah_kelurahan->wilayah_kecamatan->wilayah_kota->wilayah_provinsi->nama ?? ''}}
                      @else
                        {{$logPendaftaran->pasien->kelurahan_nama ?? ''}},&nbsp;
                        {{$logPendaftaran->pasien->kecamatan_nama ?? ''}},&nbsp;
                        {{$logPendaftaran->pasien->kota_nama ?? ''}},&nbsp;
                        {{$logPendaftaran->pasien->provinsi_nama ?? ''}}
                      @endif
                    </span>
                    <br>
                  </div>
                  <div class="col-md-4 col-12" style="display: none;">
                    <table style="width: 100%; font-weight: bold;">
                      <tr>
                        <td>Biaya Layanan</td>
                        <td>:</td>
                        <td style="text-align: right;">0</td>
                      </tr>
                      <tr>
                        <td>Biaya Farmasi</td>
                        <td>:</td>
                        <td style="text-align: right;">0</td>
                      </tr>
                      <tr>
                        <td style="border-top: solid 1px #575962; font-size: 20px;">Total Biaya</td>
                        <td style="border-top: solid 1px #575962; font-size: 20px;">:</td>
                        <td style="border-top: solid 1px #575962; font-size: 20px; text-align: right;">100,000,000</td>
                      </tr>
                    </table>
                  </div>
                </div>

                @if($logPendaftaran->pasien_type == 'pasien')
                  <div class="alert alert-warning my-3" role="alert">
                    <div class="row">
                      <div class="col-auto mr-auto">
                        @if($logPendaftaran->pasien->alergi=='-')
                          <span>
                            <strong>
                              <i class="fas fa-exclamation-triangle" style="color:#ebb134"></i>&nbsp;&nbsp;Pasien Tidak Memiliki Alergi
                            </strong>
                          </span>
                        @else
                          <span>
                            <strong>
                              <i class="fas fa-exclamation-triangle" style="color:#ebb134"></i>&nbsp;&nbsp;Alergi :
                            </strong>
                            {{$logPendaftaran->pasien->alergi}}
                          </span>
                        @endif
                      </div>
                      <div class="col-auto ml-auto">
                        <button type="button" class="btn btn-xs btn-warning" onclick="open_alergi_modal()"><i class="icon-note"></i></a>
                      </div>
                    </div>
                  </div>
                @endif

                <div class="dropdown-divider"></div>

                <ul class="nav nav-pills nav-secondary nav-pills-no-bd mb-1" id="pills-tab" role="tablist">
                  @foreach($logPendaftaran->log_rekam_medis as $rekamMedis)
                    <li class="nav-item">
                      <a class="nav-link"
                          id="pills-tab-{{ $rekamMedis->id }}" data-toggle="pill" href="#" role="tab"
                          aria-controls="pills-home-nobd" aria-selected="true"
                          onclick="setFormActive(this); openRekamMedisDetail({{ $rekamMedis->id }});">
                          {{ $rekamMedis->tipe }}
                      </a>
                    </li>
                  @endforeach
                  @if($logPendaftaran->logFarmasi !== null)
                    <li class="nav-item">
                      <a class="nav-link"
                          id="pills-tab-{{ $logPendaftaran->logFarmasi->id }}" data-toggle="pill" href="#" role="tab"
                          aria-controls="pills-home-nobd" aria-selected="true"
                          onclick="setFormActive(this); openRekamMedisDetail({{ $logPendaftaran->logFarmasi->id }});">
                          Farmasi
                      </a>
                    </li>
                  @endif

                  @if($logPendaftaran->logBilling !== null)
                    <li class="nav-item">
                      <a class="nav-link"
                          id="pills-tab-{{ $logPendaftaran->logBilling->id }}" data-toggle="pill" href="#" role="tab"
                          aria-controls="pills-home-nobd" aria-selected="true"
                          onclick="setFormActive(this); openRekamMedisDetail({{ $logPendaftaran->logBilling->id }});">
                          Billing
                      </a>
                    </li>
                  @endif
              </ul>
            </div>
            <div class="col-12" id="formDetailRekamMedis"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('javascript')
	<!-- javascript body here -->
  <script>
    $(document).ready(function() {
      setFormAndButtonActive();
    });

    function setFormAndButtonActive() {
      $('#' + window.localStorage.getItem('FormActive')).click();
      $('#' + window.localStorage.getItem('ButtonActive')).click();
    }

    function openRekamMedisDetail(a) {
      $('#overlay').show();
      $.ajax({
        method: 'get',
        url: '{{ url("/logRekamMedis/detail") }}/' + a,
        data: {
          "_token": "{{ csrf_token() }}"
        },
        async: true,
        success: function (response) {
          $('#formDetailRekamMedis').html(response);
          $.getScript('{{ asset("atlantis/js/plugin/parsleyjs/dist/parsley.min.js") }}');
          $.getScript('{{ asset("js/jquery.form.js") }}');
          $('#overlay').hide();
        },
        error: function () {
          swal({
            title: "Error buka halaman rekam medis detail",
            type: 'error',
            icon: 'error'
          });
          $('#overlay').hide();
        }
      });
    }

    async function setFormActive(a) {
      window.localStorage.setItem('FormActive', $(a).attr('id'));
    };

    async function setButtonActive(a) {
      window.localStorage.setItem('ButtonActive', $(a).attr('id'));
    };

    function simpanRekamMedis() {
      swal({
          title: 'Simpan Data',
          showLoaderOnConfirm: true,
          buttons: {
              cancel: {
                  visible: true,
                  text: 'Batal',
                  className: 'btn btn-warning'
              },
              confirm: {
                  text: 'Simpan',
                  className: 'btn btn-success'
              }
          }
      }).then((Simpan) => {
          if (Simpan) {
            $('#overlay').show();
            $('#form-rekam-medis').ajaxForm({
              success: function (response) {
                $('#overlay').hide();
                if (response.status == true) {
                  setFormAndButtonActive();
                  swal({
                    title: response.message,
                    type: 'success',
                    icon: 'success'
                  });
                } else {
                  swal({
                    title: response.message,
                    type: 'error',
                    icon: 'error'
                  });
                }
              },
              error: function () {
                swal({
                  title: 'Transaksi Error',
                  type: 'error',
                  icon: 'error'
                });
              }
            }).submit();
          } else {
              swal.close();
          }
      });
    }
  </script>
@endpush
