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

</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Form Kunjungan Pasien</h2>
                <h5 class="text-white op-7 mb-3">RSIGM Sultan Agung</h5>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height mb-5">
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
                                <span>
                                    <i class="icon-user"></i>&nbsp;&nbsp;{{$logPendaftaran->pasien->nama}}</span><br>
                                <span>
                                    <i class="icon-present"></i>&nbsp;&nbsp;{{ Carbon\Carbon::create(date('Y-m-d', strtotime($logPendaftaran->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }}(
                                    {{ Carbon\Carbon::parse(date('Y-m-d', strtotime($logPendaftaran->pasien->tanggal_lahir)))->age }}
                                    Tahun )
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
                    </div>

                    <div class="modal" id="modal-rujukan">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header card-success">
                                    <div class="modal-title" style="font-size: 20px;">
                                        Rujukan Internal
                                    </div>
                                </div>
                                <div id="modal-body" class="modal-body">
                                    <form id="form-rujukan" method="POST" action="{{ url('rujukan/create') }}" data-parsley-validate>
                                        {{ csrf_field() }} {{ method_field('POST') }}
                                        <input type="hidden" id="rujukan_log_pendaftaran_id" name="log_pendaftaran_id" value="{{ $logPendaftaran->id }}">
                                        <input type="hidden" id="rujukan_riwayat_pasien_asal_id" name="riwayat_pasien_asal_id" value="{{ $logPendaftaran->id }}">
                                        <input type="hidden" id="rujukan_pasien_id" name="pasien_id" value="{{ $logPendaftaran->pasien->id }}">
                                        <input type="hidden" id="rujukan_dari_unit_id" name="rujukan_dari_unit_id">
                                        <div class="form-group form-inline" style="display: none;">
                                            <label class="col-md-5 col-12 col-form-label p-0" style="text-align: left;">Dokter yang Merujuk</label>
                                            <div class="col-md-7 col-12 p-0">
                                                <select id="dokter_asal_id" name="dokter_asal_id" class="form-group input-full select2" style="width: 100%;">
                                                    @foreach($dokterList as $dokter)
                                                        <option value="{{$dokter->id}}">{{$dokter->nama}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-5 col-12 col-form-label p-0" style="text-align: left;">Rujukan Ke</label>
                                            <div class="col-md-7 col-12 p-0">
                                                <select id="unit_id" name="unit_id" class="form-group input-full required select2" style="width: 100%;" required data-parsley-errors-messages-disabled>
                                                    @foreach($unitList as $unit)
                                                        <option value="{{$unit->id}}">{{$unit->unit}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline" id="option_teknik_radiologi" style="display: none;">
                                            <div class="col-md-12" style="display:flex; padding-left: 0px;"> 
                                                <label for="teknik_radiologi" class="col-md-5 col-12 col-form-label p-0" style="text-align: left;">Jenis Pemeriksaan Radiologi</label>
                                                <div class="col-md-6 col-12 p-0" style="margin-left: 6px;">
                                                    <select id="teknik_radiologi_id" name="teknik_radiologi_id[]" class="form-control input-full select2 teknik_radiologi required" style="width: 100%">
                                                    </select>
                                                </div>
                                                <button id="btn-tambah-new-pemeriksaan-radiologi" type="button" class="btn btn-sm btn-success ml-2"  style="height: 42px;"><i class="fas fa-plus"></i></button>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline" id="field-pemeriksaan-radiologi">
                                        </div>
                                        <div class="form-group form-inline" style="display: none;">
                                            <label class="col-md-5 col-12 col-form-label p-0" style="text-align: left;">Dokter yang Dirujuk</label>
                                            <div class="col-md-7 col-12 p-0">
                                                <select id="dokter_id" name="dokter_id" class="form-group input-full select2" style="width: 100%;">
                                                    @foreach($dokterList as $dokter)
                                                        <option value="{{$dokter->id}}">{{$dokter->nama}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-5 col-12 col-form-label p-0" style="text-align: left;">Keterangan</label>
                                            <div class="col-md-7 col-12 p-0">
                                                <textarea id="description" name="description" class="form-control input-full" placeholder="Keterangan" rows="3" required data-parsley-errors-messages-disabled></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline float-right">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
                                                <button id="btn-tambah-kunjungan" type="button" class="btn btn-success" onclick="simpan_rujukan();">Simpan</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- modal dental -->
                    <div class="modal" id="modal-lab-dental">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header card-success">
                                    <div class="modal-title" style="font-size: 20px;">
                                        Lab Dental
                                    </div>
                                </div>
                                <div id="modal-body" class="modal-body">
                                    <form id="form-lab-dental" method="POST" action="{{ url('') }}" data-parsley-validate>
                                        {{ csrf_field() }} {{ method_field('POST') }}
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Order</label>
                                            <div class="col-md-8 p-0">
                                              <input type="text" id="tanggal_order" name="tanggal_order" class="form-control input-full tanggal" placeholder="Tanggal Order" value="{{ date('d-m-Y') }}" onchange="getUmur(this);">
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Nama Pasien</label>
                                            <div class="col-md-8 p-0">
                                              <input type="text" id="nama" name="nama" class="form-control input-full" value="" placeholder="Nama Pasien">
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Form Order</label>
                                            <div class="col-md-8 p-0">
                                              <div class="form-check" style="justify-content: left;">
                                                <label class="form-radio-label">
                                                  <input class="form-radio-input" type="radio" id="form-order" name="form-order" value="Gigi-tiruan-sebagian-lepasan">
                                                  <span class="form-radio-sign"> &nbsp;&nbsp;Gigi Tiruan Sebagian Lepasan</span>
                                                </label>
                                                <label class="form-radio-label">
                                                  <input class="form-radio-input" type="radio" id="form-order" name="form-order" value="Orthodentik-lepasan">
                                                  <span class="form-radio-sign"> &nbsp;&nbsp;Orthodentik Lepasan</span>
                                                </label>
                                                <label class="form-radio-label">
                                                  <input class="form-radio-input" type="radio" id="form-order" name="form-order" value="Gigi-tiruan-cekat">
                                                  <span class="form-radio-sign"> &nbsp;&nbsp;Gigi Tiruan Cekat</span>
                                                </label>
                                              </div>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Estimasi</label>
                                            <div class="col-md-8 p-0">
                                                <select name="estimasi">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                </select>
                                                &nbsp; Hari
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Selesai</label>
                                            <div class="col-md-8 p-0">
                                              <input type="text" id="tanggal_selesai" name="tanggal_selesai" class="form-control input-full tanggal" placeholder="Tanggal Selesai" value="{{ date('d-m-Y') }}" onchange="getUmur(this);">
                                            </div>
                                        </div>
                                        <div class="form-group form-inline float-right">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
                                                <button id="btn-tambah-dental" type="button" class="btn btn-success" onclick="simpan_rujukan();">Simpan</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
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
                                <button type="button" class="btn btn-xs btn-warning" onclick="open_alergi_modal()"><i
                                        class="icon-note"></i></a>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="dropdown-divider"></div>

                    <ul class="nav nav-pills nav-secondary nav-pills-no-bd mb-1" id="pills-tab" role="tablist">
                        @foreach($riwayatPasienList as $riwayatPasien)
                            @if(strpos(str_replace(url('/'), '', url()->previous()), '/billing') !== false || \Request::is('billingAdmin/*') || $tipe=='billing')
                                @if($riwayatPasien->master_unit->unit == 'Billing')
                                    <li class="nav-item">
                                        <a class="nav-link active"
                                            id="pills-tab-kunjungan-{{ $riwayatPasien->id }}" data-toggle="pill"
                                            href="#pills-kunjungan-{{ $riwayatPasien->id }}" role="tab"
                                            aria-controls="pills-home-nobd" aria-selected="true" onclick="setFormActive(this);">
                                            {{ $riwayatPasien->master_unit->unit }}
                                        </a>
                                    </li>
                                    @php
                                        $tabBilingId = $riwayatPasien->id;
                                    @endphp
                                @endif
                            @elseif(strpos(str_replace(url('/'), '', url()->previous()), '/farmasi') !== false)
                                @if($riwayatPasien->master_unit->unit == 'Farmasi')
                                    <li class="nav-item">
                                        <a class="nav-link active"
                                            id="pills-tab-kunjungan-{{ $riwayatPasien->id }}" data-toggle="pill"
                                            href="#pills-kunjungan-{{ $riwayatPasien->id }}" role="tab"
                                            aria-controls="pills-home-nobd" aria-selected="true" onclick="setFormActive(this);">
                                            {{ $riwayatPasien->master_unit->unit }}
                                        </a>
                                    </li>
                                    @php
                                        $tabBilingId = $riwayatPasien->id;
                                    @endphp
                                @endif
                            @else
                                <li class="nav-item">
                                    <a class="nav-link {{ $loop->iteration == 1 ? 'active' : '' }}"
                                        id="pills-tab-kunjungan-{{ $riwayatPasien->id }}" data-toggle="pill"
                                        href="#pills-kunjungan-{{ $riwayatPasien->id }}" role="tab"
                                        aria-controls="pills-home-nobd" aria-selected="true" onclick="setFormActive(this);">
                                        {{ $loop->iteration }}. {{ $riwayatPasien->master_unit->unit }}
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                    
                    <div class="tab-content mb-3" id="pills-tabContent">
                        @for ($i = 0; $i < count($form); $i++)
                            @if(strpos(str_replace(url('/'), '', url()->previous()), '/billing') !== false || \Request::is('billingAdmin/*') || $tipe=='billing')
                                @if($tabBilingId == $riwayatPasienList[$i]->id)
                                    <div class="tab-pane fade show active" id="pills-kunjungan-{{ $riwayatPasienList[$i]->id }}" role="tabpanel" aria-labelledby="pills-tab-kunjungan-{{ $riwayatPasienList[$i]->id }}">
                                        {!! $form[$i] !!}
                                    </div>
                                @endif
                            @elseif(strpos(str_replace(url('/'), '', url()->previous()), '/farmasi') !== false)
                                @if($tabBilingId == $riwayatPasienList[$i]->id)
                                    <div class="tab-pane fade show active" id="pills-kunjungan-{{ $riwayatPasienList[$i]->id }}" role="tabpanel" aria-labelledby="pills-tab-kunjungan-{{ $riwayatPasienList[$i]->id }}">
                                        {!! $form[$i] !!}
                                    </div>
                                @endif
                            @else
                                <div class="tab-pane fade {{ $i == 0 ? 'show active' : '' }}" id="pills-kunjungan-{{ $riwayatPasienList[$i]->id }}" role="tabpanel" aria-labelledby="pills-tab-kunjungan-{{ $riwayatPasienList[$i]->id }}">
                                    {!! $form[$i] !!}
                                </div>
                            @endif
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kunjungan Reset Modal -->
<div class="modal fade" id="kunjungan-reset-modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header card-success text-center" style="font-size: 20px;">
                <div class="modal-title" style="font-size: 20px;">
                    Reset Data
                </div>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <div>Seluruh data yang belum disimpan akan terhapus. Apakah anda yakin untuk mereset data?</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning" onclick="window.location.reload()">Reset</button>
            </div>
        </div>
    </div>
</div>
<!-- Kunjungan Reset Modal -->

<!-- Edit Alergi Modal -->
<div class="modal fade" id="edit-alergi-modal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="form-alergi" method="POST" action="{{ url('admin/pasien/updateAlergi')}}" data-parsley-validate>
        {{ csrf_field() }} {{ method_field('POST') }}
        <div class="modal-header card-success text-center" style="font-size: 20px;">
          <div class="modal-title" style="font-size: 20px;">Edit Data Alergi</div>
        </div>
        <div class="modal-body">
          <div class="form-group form-inline">
            <label class="col-md-5 col-12 col-form-label p-0" style="text-align: left;">Alergi Pasien</label>
            <div class="col-md-7 col-12 p-0">
              <textarea id="alergi" name="alergi" rows="2" class="form-control input-full" placeholder="Masukkan alergi pasien">{{$logPendaftaran->pasien->alergi}}</textarea>
              <input type="text" id="id" name="id" class="form-control input-full" placeholder="Alergi" value="{{$logPendaftaran->pasien->id}}" hidden>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
          <button id="btn-simpan" type="button" class="btn btn-success">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- Edit Alergi Modal -->
@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
    var xxx = 0;

    function setFormAndButtonActive() {
        $('#' + window.localStorage.getItem('FormActive')).click();
        $('#' + window.localStorage.getItem('ButtonActive')).click();
    }

    $('.select2').select2({
        placeholder: {
            text: 'Select an option',
            allowClear: true
        },
    });

    $('#unit_id').on('change', function () {
        if ($('#unit_id').val() === '1') {
            $('#option_teknik_radiologi').show();
            $('#teknik_radiologi_id').attr('required');
        } else {
            $('#option_teknik_radiologi').hide();
            $('#teknik_radiologi_id').removeAttr('required');
        }
    });

    // $('.select2').val(null).trigger('change');

    function open_modal(a) {
      $('#form-rujukan')[0].reset();
      $('#dokter_asal_id').val(null).trigger('change');
      $('#unit_id').val(null).trigger('change');
      $('#teknik_radiologi_id').val(null).trigger('change');
      $('#dokter_id').val(null).trigger('change');
      $('#rujukan_dari_unit_id').val($(a).data('rujukan_dari_unit_id'));
      $('.modal-title').html('Rujukan Dari : ' + $(a).data('log_type'));
      $('#rujukan_riwayat_pasien_asal_id').val($(a).data('riwayat_pasien_id'));
      $('#modal-rujukan').modal('show');
    };

    // modal lab dental
    function open_modal2(a) {
      $('#form-lab-dental')[0].reset();
      $('.modal-title').html('Lab Dental');
      $('#modal-lab-dental').modal('show');
    };

    function simpan_rujukan() {
      if ($('#form-rujukan').parsley().validate()==true){
        $('#overlay').show();
        $('#form-rujukan').ajaxForm({
            success: function (response) {
                $('#overlay').hide();
                if (response.status == true) {
                location.reload();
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
      }
    };

    function submit_form(formNameId, data) {
        $('#overlay').show();
        $('#' + formNameId).ajaxForm({
            data: data,
            success: function (response) {
                if (response.status === true) {
                    $('#overlay').hide();
                    swal({
                        title: response.message,
                        type: 'success',
                        icon: 'success'
                    }).then((Confirm) => {
                        location.reload();
                    })
                } else {
                    $('#overlay').hide();
                    swal({
                        title: response.message,
                        type: 'warning',
                        icon: 'warning'
                    });
                }
            },
            error: function () {
                $('#overlay').hide();
                swal({
                    title: 'Transaksi Error',
                    type: 'error',
                    icon: 'error'
                });
            }
        }).submit();
    }

    function hapus_row_oral_screening(r, tableNameId) {
        var i = r.parentNode.parentNode.rowIndex;
        document.getElementById(tableNameId).deleteRow(i);
    };

    function open_reset_modal() {
        $('#kunjungan-reset-modal').modal('show');
    };

    function open_alergi_modal() {
        $('#edit-alergi-modal').modal('show');
    };

    function open_finalize_modal(riwayatId) {
        $('#kunjungan-finalize-modal-' + riwayatId).modal('show');
    };

    function finalize(formNameId) {
        submit_form(formNameId, {
            finalize: 1
        });
    }

    function getFormFocus(targetForm) {
        document.getElementById(targetForm).scrollIntoView();
    }

    $('#btn-simpan').on('click', function () {
        if ($('#form-alergi').parsley().validate() == true) {
            $('#overlay').show();
            $('#form-alergi').ajaxForm({
                success: function (response) {
                    if (response.status == true) {
                        location.reload();
                        swal({
                            title: response.message,
                            type: 'success',
                            icon: 'success'
                        });
                        $('#form-alergi')[0].reset();
                        $('#edit-alergi-modal').modal('hide');
                    } else {
                        location.reload();
                        swal({
                            title: response.message,
                            type: 'error',
                            icon: 'error'
                        });
                    }
                    $('#overlay').hide();
                },
                error: function () {
                    swal({
                        title: "Data Gagal Disimpan",
                        type: 'error',
                        icon: 'error'
                    });
                    $('#overlay').hide();
                }
            }).submit();
        }
    });

    function setFormActive(a) {
        window.localStorage.setItem('FormActive', $(a).attr('id'));
    };

    function setButtonActive(a) {
        window.localStorage.setItem('ButtonActive', $(a).attr('id'));
    };

    $(document).ready(function () {
        setFormAndButtonActive();
        setListPemeriksaanRadiologi();
    });

    $(document).ready(function () {
        // numeral.locale('id');
        var grandTotal = $('#billingGrandTotalAsli').val();
        var hargaSetelahDiskon = $('#billingSetelahDiskon').val();
        var bayar = numeral($('#billingBayar').val()).value();
        if (hargaSetelahDiskon == 0) {
            var diskon = 0;
            var hargaSetelahDiskon = grandTotal - diskon;
        } else {
            var diskon = grandTotal - hargaSetelahDiskon;
            var hargaSetelahDiskon = $('#billingSetelahDiskon').val();
        }
        $('#billingBayar').val(numeral(bayar).format('0,0'));
        $('#billingGrandTotal').val(numeral(grandTotal).format('0,0'));
        $('#billingSetelahDiskon').val(numeral(hargaSetelahDiskon).format('0,0'));
        $('#billingDiskon').val(numeral(diskon).format('0,0'));
        var kembalian = numeral(bayar).value() - (grandTotal - diskon);
        if (kembalian < 0) {
            $('#billingKembalian').val(numeral(kembalian).format('0,0'));
            $('#btn-simpan-billing').prop('disabled', true);
        } else {
            $('#billingKembalian').val(numeral(kembalian).format('0,0'));
            $('#btn-simpan-billing').prop('disabled', false);
        }
    });

    $(document).ready(function(){
        $("select[name='dokter_id']").select2();
        $("select[name='perawat_id']").select2();
    });

    function cetak_oral_screening(id) {
        window.open("{{ url('oralScreening/print/pdf/oralscreening') }}/" + id);
    }

    function setListPemeriksaanRadiologi() {
        $('.teknik_radiologi').select2({
            ajax: {
                url: "{{ url('radiologi/list_tindakan') }}",
                dataType: 'json',
                delay: 500,
                data: function (params) {
                    return {
                        q: params.term, // search term
                        page: 30
                    };
                },
                processResults: function (data, params) {
                    params.page = params.page || 1;

                    return {
                        results: data.items,
                        pagination: {
                            more: (params.page * 30) < data.total_count
                        }
                    };
                },
                cache: false
            },
            placeholder: 'Pilih Tindakan Radiologi',
            allowClear: true,
            minimumInputLength: 0,
            templateResult: formatRepoRadiologi,
        }).on('click', function () {
        var data = $(this).find('option:selected').text();
        $('#radiologi_nama').val(data);
      });

      function formatRepoRadiologi(repo) {
        if (repo.loading) {
          console.log(repo.text);
          return repo.text;
        }

        var $container = $(
          "<div class='select2-result-repository clearfix'>" +
          "<div class='select2-result-repository__meta'>" +
          "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
          "<div class='select2-result-repository__address'></div>" +
          "<div class='select2-result-repository__birthday'></div>" +
          "<div class='select2-result-repository__phone'></div>" +
          "</div>" +
          "</div>" +
          "</div>"
        );

        $container.find(".select2-result-repository__title").text(repo.tindakan);
        $container.find(".select2-result-repository__address").append(' Tarif Umum : Rp ' + numeral(repo.select_master_tarif.tarif_jenis_id == 1 ? repo.select_master_tarif.tarif_pembulatan : 0).format('0,0'));
        $container.find(".select2-result-repository__birthday").append(' Tarif Spesialis : Rp ' + numeral(repo.select_master_tarif.tarif_jenis_id == 2 ? repo.select_master_tarif.tarif_pembulatan : 0).format('0,0'));

        return $container;
      }
    }

    $('#btn-tambah-new-pemeriksaan-radiologi').on('click', function() {
        $('#field-pemeriksaan-radiologi').append(`
        <div class="col-md-12" style="display:flex; padding-left: 0px;">    
            <div class="col-md-5"></div>
            <div class="col-md-6 col-12 p-0" style="margin-left: 6px;">
                <select id="teknik_radiologi_id" name="teknik_radiologi_id[]" class="form-control select2 teknik_radiologi required" style="width: 100%">
                </select>
            </div>
            <button type="button" class="btn btn-sm btn-danger ml-2 btn-delete-pemeriksaan-radiologi" style="height: 40px; margin-bottom: 10px;"><i class="fas fa-trash"></i></button>
        </div>
        `);
        setListPemeriksaanRadiologi();
    });

    $(document).on('click', '.btn-delete-pemeriksaan-radiologi', function() {
        console.log($(this).parent());
        $(this).parent().remove();
    })
</script>
@endpush
