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

  .swal-text {
    text-align: center;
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
      <div class="card full-height mb-3">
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
                  <i class="icon-user"></i>&nbsp;&nbsp;{{$logPendaftaran->pasien->nama}}
                </span>
                <br>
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
                @if($logPendaftaran->logKontrol!=null)
                  <br>
                  <button class="btn btn-grey mt-3">
                    <i class="fas fa-calendar-check"></i>
                    Jadwal Kontrol : {{ date('d-m-Y', strtotime($logPendaftaran->logKontrol->tanggal_rencana_kontrol)) }} jam {{ $logPendaftaran->logKontrol->jam_rencana_kontrol }}
                  </button>
                @endif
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
            <div class="modal-dialog" style="min-width: 650px;">
              <div class="modal-content">
                <div class="modal-header card-success">
                  <div class="modal-title" style="font-size: 20px;">
                    Rujukan Internal
                  </div>
                </div>
                <div id="modal-body">
                  <form id="form-rujukan" method="POST" action="{{ url('rujukan/create') }}" data-parsley-validate>
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <input type="hidden" id="rujukan_log_pendaftaran_id" name="log_pendaftaran_id" value="{{ $logPendaftaran->id }}">
                    <input type="hidden" id="rujukan_riwayat_pasien_asal_id" name="riwayat_pasien_asal_id" value="{{ $logPendaftaran->id }}">
                    <input type="hidden" id="rujukan_pasien_id" name="pasien_id" value="{{ $logPendaftaran->pasien->id }}">
                    <input type="hidden" id="rujukan_dari_unit_id" name="rujukan_dari_unit_id" value="">
                    <input type="hidden" id="rujukan_jenis_tarif_id" name="rujukan_jenis_tarif_id" value="">
                    <input type="hidden" id="rujukan_jenis_tarif_nama" name="rujukan_jenis_tarif_nama" value="">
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
                    <!-- TODO -->
                    <div class="form-group form-inline">
                      <label class="col-md-5 col-12 col-form-label p-0" style="text-align: left;">Rujukan Ke</label>
                      <div class="col-md-7 col-12 p-0">
                        <select id="unit_id" name="unit_id" class="form-group input-full required select2" style="width: 100%;" required data-parsley-errors-messages-disabled>
                          @foreach($pemeriksaanPenunjangUnitList as $unit)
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

          <div class="dropdown-divider mb-3"></div>
          <div class="table-responsive">
            @include(
              'components.base_table_riwayat',
              [
                'pasien_id' => $logPendaftaran->pasien->id
              ]
            )
          </div>

          <div class="dropdown-divider mb-3"></div>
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

<!-- modal dental -->
<div class="modal" id="modal-lab-dental">
  <div class="modal-dialog modal-lg">
      <div class="modal-content">
          <div class="modal-header card-success">
              <div class="modal-title" style="font-size: 20px;">
                  Lab Dental
              </div>
          </div>
          <div id="modal-body" class="modal-body">
              <form id="form-lab-dental" method="POST" action="{{ action('RujukanController@createRujukanLabDental') }}" data-parsley-validate>
                  {{ csrf_field() }} {{ method_field('POST') }}
                  <input type="hidden" id="instalasi_id" name="instalasi_id" value="6">
                  <input type="hidden" id="departemen_id" name="departemen_id" value="8">
                  <input type="hidden" id="unit_id" name="unit_id" value="6">
                  <input type="hidden" id="rujukan_log_pendaftaran_id" name="log_pendaftaran_id" value="{{ $logPendaftaran->id }}">
                  <input type="hidden" id="dari_unit_id" name="dari_unit_id" value="">
                  <input type="hidden" id="riwayat_pasien_asal_id" name="riwayat_pasien_asal_id" value="">
                  <input type="hidden" id="rujukan_pasien_id" name="pasien_id" value="{{ $logPendaftaran->pasien->id }}">
                  <input type="hidden" id="jenis_tarif_id" name="jenis_tarif_id" value="">
                  <input type="hidden" id="jenis_tarif_nama" name="jenis_tarif_nama" value="">
                  <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Order</label>
                      <div class="col-md-8 p-0">
                        <input type="text" id="tanggal_order" name="tanggal_order" class="form-control input-full" placeholder="Tanggal Order" value="{{ date('d-m-Y') }}" readonly>
                      </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
                    <div class="col-md-8 p-0">
                      <input type="text" id="telp" name="telp" class="form-control input-full" placeholder="081234******" value=""
                        required data-parsley-errors-messages-disabled>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Handphone</label>
                    <div class="col-md-8 p-0">
                      <input type="text" id="handphone" name="handphone" class="form-control input-full" placeholder="081234******"
                        value="" required data-parsley-errors-messages-disabled>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Estimasi</label>
                    <div class="col-md-3 p-0">
                      <input type="text" id="estimasi" name="estimasi" class="form-control input-full rupiah readonly" value="0"
                        placeholder="Estimasi Jumlah Hari" onkeyup="getEstimatedDate(this);" required
                        data-parsley-errors-messages-disabled disabled/>
                    </div>
                    <div class="col-md-3">
                      Hari
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;"></label>
                    <div class="col-md-8 p-0">
                      <div id="informasi_umur" style="color: green; font-size: small;"><span class="fa fa-info-circle"></span> Estimasi tidak termasuk hari
                        Sabtu dan Minggu</div>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Selesai</label>
                      <div class="col-md-8 p-0">
                        <input type="text" id="tanggal_selesai" name="tanggal_selesai" class="form-control input-full" placeholder="Tanggal Selesai" value="{{ date('d-m-Y') }}" readonly>
                      </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-12 col-form-label p-0" style="text-align: left;">Keterangan</label>
                    <div class="col-md-8 col-12 p-0">
                      <textarea id="description" name="description" class="form-control input-full" placeholder="Keterangan" rows="3"
                        required data-parsley-errors-messages-disabled></textarea>
                    </div>
                  </div>
                  <div class="form-check form-inline">
                    <label class="col-4">Form Order</label>
                    <div class="col-8 form-inline pl-0">
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="pilih_form_master" name="pilih_form_master" style="margin-right: 10px;" value="lab-dental-gigi-tiruan-sebagian-lepasan" onclick="openForm(this, 7);" required data-parsley-errors-messages-disabled>
                        <span class="form-radio-sign" style="text-align: center;"> Gigi Tiruan Lepasan<br><div style="color: green;">( 7 Hari Kerja )</div></span>
                      </label>
                      <label class="form-radio-label ml-3">
                        <input class="form-radio-input" type="radio" id="pilih_form_master" name="pilih_form_master" style="margin-right: 10px;" value="lab-dental-orthodontik-lepasan" onclick="openForm(this, 7);" required data-parsley-errors-messages-disabled>
                        <span class="form-radio-sign" style="text-align: center;"> Orthodontik Lepasan<br><div style="color: green;">( 7 Hari Kerja )</div></span>
                      </label>
                      <label class="form-radio-label ml-3">
                        <input class="form-radio-input" type="radio" id="pilih_form_master" name="pilih_form_master" style="margin-right: 10px;" value="lab-dental-gigi-tiruan-cekat" onclick="openForm(this, 5);" required data-parsley-errors-messages-disabled>
                        <span class="form-radio-sign" style="text-align: center;"> Gigi Tiruan Cekat<br><div style="color: green;">( 5 Hari Kerja )</div></span>
                      </label>
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-12" id="formOrder">

                    </div>
                  </div>

                  <div class="form-group form-inline float-right">
                      <div class="btn-group">
                          <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
                          <button id="btn-tambah-dental" type="button" class="btn btn-success" onclick="simpan_rujukan_dental();">Simpan</button>
                      </div>
                  </div>
              </form>
          </div>
      </div>
  </div>
</div>

<!-- Modal Rujukan Eksternal -->
<div class="modal fade" id="modal-rujukan-eksternal">
  <div class="modal-dialog modal-lg">
      <div class="modal-content">
          <div class="modal-header card-success">
              <div class="modal-title" style="font-size: 20px;">
                  Rujukan Eksternal
              </div>
          </div>
          <div id="modal-body" class="modal-body" style="max-height: 70vh; overflow-y: auto;">
            <div class="col-12">
              <div class="row">
                  <div class="col-12">
                      <h4><strong>Data Pasien</strong> ( Nomor Pendaftaran : {{ $logPendaftaran->nomor_pendaftaran }},
                          Tanggal Pendaftaran : {{ date('Y-m-d', strtotime($logPendaftaran->datetime)) }} )
                      </h4>
                  </div>
              </div>
              <div class="row mb-5">
                  <div class="col-md-6 col-12">
                      <span><strong><i class="icon-notebook"></i>&nbsp;&nbsp;Nomor RM:
                              {{$logPendaftaran->pasien->nomor_rm}}</strong></span><br>
                      <span><i class="icon-user"></i>&nbsp;&nbsp;{{$logPendaftaran->pasien->nama}}</span><br>
                      <span><i
                              class="icon-present"></i>&nbsp;&nbsp;{{ Carbon\Carbon::create(date('Y-m-d', strtotime($logPendaftaran->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }}
                          (
                          {{ Carbon\Carbon::parse(date('Y-m-d', strtotime($logPendaftaran->pasien->tanggal_lahir)))->age }}
                          Tahun )</span><br>
                      @if($logPendaftaran->pasien->kelamin=='Laki-laki')
                      <span><i class="icon-symbol-male"></i>&nbsp;&nbsp;Laki-laki</span>
                      @else
                      <span><i class="icon-symbol-female"></i>&nbsp;&nbsp;Perempuan</span>
                      @endif<br>
                      @if($logPendaftaran->pasien->status_pernikahan=='Belum Menikah')
                      <span><i class="flaticon-like-1"></i>&nbsp;&nbsp;Belum Menikah</span>
                      @else
                      <span><i class="fas fa-heart" style="color: red;"></i>&nbsp;&nbsp;Menikah</span>
                      @endif<br>
                  </div>
                  <div class="col-md-6 col-12">
                      <span><i class="icon-phone"></i>&nbsp;&nbsp;{{$logPendaftaran->pasien->telp}}</span><br>
                      <span><i class="icon-map"></i>&nbsp;&nbsp;
                          {{$logPendaftaran->pasien->alamat}},&nbsp;
                          @if($logPendaftaran->pasien->wilayah_kelurahan != null)
                          {{$logPendaftaran->pasien->wilayah_kelurahan->nama}},&nbsp;
                          {{$logPendaftaran->pasien->wilayah_kelurahan->wilayah_kecamatan->nama}},&nbsp;
                          {{$logPendaftaran->pasien->wilayah_kelurahan->wilayah_kecamatan->wilayah_kota->nama}},&nbsp;
                          {{$logPendaftaran->pasien->wilayah_kelurahan->wilayah_kecamatan->wilayah_kota->wilayah_provinsi->nama}}
                          @endif
                      </span><br>
                  </div>
              </div>
            </div>
            <form class="m-form m-form--label-align-left- m-form--state-" id="form-rujukan-eksternal" method="POST" action="{{ url('rujukanEksternal/create') }}">
              {{ csrf_field() }} {{ method_field('POST') }}
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group form-inline">
                      <input type="hidden" name="log_pendaftaran_id" value="{{$logPendaftaran->id}}">
                      <input type="hidden" name="pasien_id" value="{{$logPendaftaran->pasien->id}}">
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">RS Tujuan</label>
                    <div class="col-md-8 p-0">
                      <input type="text" id="faskes_tujuan" name="faskes_tujuan" class="form-control input-full" value="" placeholder="RS Tujuan">
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Dokter Pengirim</label>
                    <div class="col-md-8 p-0">
                      <select id="dokter_id" name="dokter_id" class="form-group input-full select2" style="width: 100%;">
                        @foreach($dokterList as $dokter)
                          <option value="{{$dokter->id}}">{{$dokter->name}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Transfer</label>
                    <div class="col-md-8 p-0">
                      <input type="text" id="tanggal_rujukan" name="tanggal_rujukan" class="form-control input-full tanggal" placeholder="Tanggal Transfer" value="{{ date('d-m-Y') }}">
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Alasan Transfer</label>
                    <div class="col-md-8 p-0">
                      <div class="form-check" style="justify-content: left;">
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="alasan_rujukan" name="alasan_rujukan" value="Alih Rawat">
                          <span class="form-radio-sign"> &nbsp;&nbsp;Alih Rawat</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="alasan_rujukan" name="alasan_rujukan" value="Fasilitas Penunjang">
                          <span class="form-radio-sign"> &nbsp;&nbsp;Fasilitas Penunjang</span>
                        </label>
                      </div>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Atas Rekomendasi</label>
                    <div class="col-md-8 p-0">
                      <div class="form-check" style="justify-content: left;">
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="atas_rekomendasi_rujukan" name="atas_rekomendasi_rujukan" value="Advice Dokter">
                          <span class="form-radio-sign"> &nbsp;&nbsp;Advice Dokter</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="atas_rekomendasi_rujukan" name="atas_rekomendasi_rujukan" value="Permintaan Pasien/Keluarga">
                          <span class="form-radio-sign"> &nbsp;&nbsp;Permintaan Pasien/Keluarga</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="atas_rekomendasi_rujukan" name="atas_rekomendasi_rujukan" value="Kondisi Klinis">
                          <span class="form-radio-sign"> &nbsp;&nbsp;Kondisi Klinis</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="atas_rekomendasi_rujukan" name="atas_rekomendasi_rujukan" value="Lainnya">
                          <span class="form-radio-sign"> &nbsp;&nbsp;Lainnya</span>
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Kategori Transfer</label>
                    <div class="col-md-8 p-0">
                      <div class="form-check" style="justify-content: left;">
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="kategori_rujukan" name="kategori_rujukan" value="Level 0">
                          <span class="form-radio-sign"> &nbsp;&nbsp;Level 0</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="kategori_rujukan" name="kategori_rujukan" value="Level 0,5">
                          <span class="form-radio-sign"> &nbsp;&nbsp;Level 0,5</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="kategori_rujukan" name="kategori_rujukan" value="Level 1">
                          <span class="form-radio-sign"> &nbsp;&nbsp;Level 1</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="kategori_rujukan" name="kategori_rujukan" value="Level 2">
                          <span class="form-radio-sign"> &nbsp;&nbsp;Level 2</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="kategori_rujukan" name="kategori_rujukan" value="Level 3">
                          <span class="form-radio-sign"> &nbsp;&nbsp;Level 3</span>
                        </label>
                      </div>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Pendamping Selama Rujuk</label>
                    <div class="col-md-8 p-0">
                      <div class="form-check" style="justify-content: left;">
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="pendamping_rujukan" name="pendamping_rujukan" value="Dokter">
                          <span class="form-radio-sign"> &nbsp;&nbsp;Dokter</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="pendamping_rujukan" name="pendamping_rujukan" value="Perawat">
                          <span class="form-radio-sign"> &nbsp;&nbsp;Perawat</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="pendamping_rujukan" name="pendamping_rujukan" value="Lainnya">
                          <span class="form-radio-sign"> &nbsp;&nbsp;Lainnya</span>
                        </label>
                      </div>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Kompetensi Pendamping</label>
                    <div class="col-md-8 p-0">
                      <div class="form-check" style="justify-content: left;">
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="kompetensi_pendamping_rujukan" name="kompetensi_pendamping_rujukan" value="ATLS">
                          <span class="form-radio-sign"> &nbsp;&nbsp;ATLS</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="kompetensi_pendamping_rujukan" name="kompetensi_pendamping_rujukan" value="ACLS">
                          <span class="form-radio-sign"> &nbsp;&nbsp;ACLS</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="kompetensi_pendamping_rujukan" name="kompetensi_pendamping_rujukan" value="ATCN">
                          <span class="form-radio-sign"> &nbsp;&nbsp;ATCN</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="kompetensi_pendamping_rujukan" name="kompetensi_pendamping_rujukan" value="BT&CLS">
                          <span class="form-radio-sign"> &nbsp;&nbsp;BT&CLS</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="kompetensi_pendamping_rujukan" name="kompetensi_pendamping_rujukan" value="BLS">
                          <span class="form-radio-sign"> &nbsp;&nbsp;BLS</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="kompetensi_pendamping_rujukan" name="kompetensi_pendamping_rujukan" value="APN">
                          <span class="form-radio-sign"> &nbsp;&nbsp;APN</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="kompetensi_pendamping_rujukan" name="kompetensi_pendamping_rujukan" value="EN">
                          <span class="form-radio-sign"> &nbsp;&nbsp;EN</span>
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Indikasi Medis</label>
                    <div class="col-md-8 p-0">
                      <textarea id="indikasi_medis" name="indikasi_medis" rows="3" class="form-control input-full" placeholder="Indikasi Medis"></textarea>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Riwayat Penyakit</label>
                    <div class="col-md-8 p-0">
                      <textarea id="riwayat_penyakit" name="riwayat_penyakit" rows="3" class="form-control input-full" placeholder="Riwayat Pasien"></textarea>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Riwayat Alergi</label>
                    <div class="col-md-8 p-0">
                      <textarea id="riwayat_alergi" name="riwayat_alergi" rows="3" class="form-control input-full" placeholder="Riwayat Alergi" value="">{{ $logPendaftaran->pasien->alergi }}</textarea>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Diagnosa</label>
                    <div class="col-md-8 p-0">
                      <textarea id="diagnosa" name="diagnosa" rows="3" class="form-control input-full" placeholder="Diagnosa"></textarea>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Tindakan</label>
                    <div class="col-md-8 p-0">
                      <textarea id="tindakan" name="tindakan" rows="3" class="form-control input-full" placeholder="Tindakan"></textarea>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Obat</label>
                    <div class="col-md-8 p-0">
                      <textarea id="obat" name="obat" rows="3" class="form-control input-full" placeholder="Obat"></textarea>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Cairan</label>
                    <div class="col-md-8 p-0">
                      <textarea id="cairan" name="cairan" rows="3" class="form-control input-full" placeholder="Cairan"></textarea>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Catatan Tambahan</label>
                    <div class="col-md-8 p-0">
                      <textarea id="catatan_tambahan" name="catatan_tambahan" rows="3" class="form-control input-full" placeholder="Catatan Tambahan"></textarea>
                    </div>
                  </div>
                </div>
              </div>
              <div class="dropdown-divider"></div>
              <center><h3 class="my-5">Monitoring Pasien <button type="button" id="btn-tambah" class="btn btn-default btn-sm">Tambah</button></h3></center>
              <div class="table-responsive">
                <table id="tabel-data-detail" class="display table table-striped" width="100%">
                  <thead>
                    <tr>
                      <th style="vertical-align: middle;">Status Transfer</th>
                      <th style="vertical-align: middle;">Keadaan Umum</th>
                      <th style="vertical-align: middle;">Td</th>
                      <th style="vertical-align: middle;">Nadi</th>
                      <th style="vertical-align: middle;">Pernapasan</th>
                      <th style="vertical-align: middle;">Suhu</th>
                      <th style="vertical-align: middle;">Nyeri</th>
                      <th style="vertical-align: middle;">SpO2</th>
                      <th style="vertical-align: middle;">Keterangan</th>
                      <th style="vertical-align: middle;">Action</th>
                    </tr>
                  </thead>
                  <tbody>

                  </tbody>
                </table>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group form-inline">
                    <div class="btn-group" style="margin-top: 20px;">
                      <button id="btn-batal" type="button" class="btn btn-lg btn-warning">Batal</button>
                      <button id="btn-simpan-rujukan-eksternal" type="button" class="btn btn-lg btn-success">Simpan</button>
                      <!-- <button id="btn-cetak" type="button" class="btn btn-lg btn-primary">Cetak</button> -->
                    </div>
                  </div>
                </div>
              </div>
            </form>
            <div>
      </div>
  </div>
</div>
</div>
</div>

<!-- modal rujukan internal -->
<div class="modal fade" id="modal-rujukan-internal">
  <div class="modal-dialog modal-lg">
      <div class="modal-content">
          <div class="modal-header card-success">
              <div class="modal-title" style="font-size: 20px;">
                  Rujukan Internal
              </div>
          </div>
          <div id="modal-body" class="modal-body">
              <form id="form-rujukan-internal" method="POST" action="{{ action('RujukanController@createRujukanLabDental') }}" data-parsley-validate>
                  {{ csrf_field() }} {{ method_field('POST') }}
                  <!-- TODO Next MR Tambah Form Input   -->
                  <input type="hidden" name="log_pendaftaran_id" value="{{$logPendaftaran->id}}">
                  <input type="hidden" name="pasien_id" value="{{$logPendaftaran->pasien->id}}">
                  <div class="form-group form-inline">
                    <label class="col-md-5 col-12 col-form-label p-0" style="text-align: left;">Rujukan Ke</label>
                    <div class="col-md-7 col-12 p-0">
                      <select id="unit_id" name="unit_id" class="form-group input-full required select2" style="width: 100%;" required data-parsley-errors-messages-disabled>
                        @foreach($rujukanInternal as $unit)
                          <option value="{{$unit->id}}">{{$unit->unit}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="form-group form-inline float-right">
                      <div class="btn-group">
                          <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
                          <button id="btn-tambah-dental" type="button" class="btn btn-success" onclick="">Simpan</button>
                      </div>
                  </div>
              </form>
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

<div class="modal fade" id="modal-detail-monitoring">
  <div class="modal-dialog">
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h4 class="modal-title" id="modal-title">Monitoring Pasien</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="form-detail" data-parsley-validate method="POST" enctype="multipart/form-data" action="{{ url('tambah_barang') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <div class="row">
              <div class="col-md-12">
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Status Transfer</label>
                  <div class="col-md-8 p-0">
                    <select id="status_transfer" name="status_transfer" class="form-control input-full" style="width: 100%;">
                      <option value="Sebelum Transfer" selected>Sebelum Transfer</option>
                      <option value="Selama Transfer">Selama Transfer</option>
                      <option value="Sampai RS Tujuan">Sampai RS Transfer</option>
                    </select>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Keadaan Umum</label>
                  <div class="col-md-8 p-0">
                    <input type="text" id="keadaan_umum" class="form-control input-full" placeholder="Keadaan Umum">
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Td</label>
                  <div class="col-md-8 p-0">
                    <input type="text" id="td" class="form-control input-full" placeholder="Td">
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label for="beli" class="col-md-4 col-form-label" style="text-align: left;">Nadi</label>
                  <div class="col-md-8 p-0">
                    <input type="text" id="nadi" class="form-control input-full" placeholder="Nadi">
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Pernapasan</label>
                  <div class="col-md-8 p-0">
                    <input type="text" id="pernapasan" class="form-control input-full" placeholder="Pernapasan">
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Suhu</label>
                  <div class="col-md-8 p-0">
                    <input type="text" id="suhu" class="form-control input-full" placeholder="Suhu">
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Nyeri</label>
                  <div class="col-md-8 p-0">
                    <input type="text" id="nyeri" class="form-control input-full" placeholder="Nyeri">
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">SpO2</label>
                  <div class="col-md-8 p-0">
                    <input type="text" id="spo2" class="form-control input-full" placeholder="SpO2">
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Keterangan</label>
                  <div class="col-md-8 p-0">
                    <input type="text" id="keterangan" class="form-control input-full" placeholder="Keterangan">
                  </div>
                </div>
              </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Keluar</button>
        <button id="btn-tambah-list" type="button" class="btn btn-primary" onclick="addListIntoTable();">Tambah</button>
      </div>
    </div>
  </div>
</div>


@endsection

@push('javascript')
<!-- javascript body here -->

@if(isset($logSatuSehat->waktu_proses_mulai) == null && $logSatuSehat != null)
      <script>
        document.addEventListener("DOMContentLoaded", function () {
          swal({
              title: "Yang terhormat DPJP / Perawat, apakah ingin memulai mengisi rekam medis pasien?",
              closeOnClickOutside: false,
              closeOnEsc: false,
              buttons: {
                  confirm: {
                      text: 'Iya',
                      className: 'btn btn-success'
                  }
              }
          }).then((Confirm) => {
              if (Confirm) {
                  $('#overlay').show();
                  var uuid = '{{ isset($logSatuSehat->uuid) ? $logSatuSehat->uuid : "" }}'
                  $.ajax({
                      headers: {
                          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                      },
                      url: "{{ url('satusehat/update/waktuMulai/') }}" + "/" +uuid,
                      type: "put",
                      success: function (response) {
                          if (response.status == true) {
                              $('#overlay').hide();
                              swal({
                                  title: response.message,
                                  type: 'success',
                                  icon: 'success'
                              }).then((Confirm) => {
                                  location.reload();
                              });
                          } else {
                              $('#overlay').hide();
                              swal({
                                  title: response.message,
                                  text: response.note,
                                  type: 'error',
                                  icon: 'error',
                              });
                              location.reload();
                          }
                      }
                  });
              }
          });
        });
      </script>
    @endif


<script type="text/javascript">
  function setFormAndButtonActive() {
    $('#' + window.localStorage.getItem('FormActive')).click();
    $('#' + window.localStorage.getItem('ButtonActive')).click();
  }

  function getEstimatedDate(estimasi) {
    var endDate = new Date();
    var estimasi = parseInt($(estimasi).val());
    while (estimasi > 0) {
      if (endDate.getDay() + estimasi > 5) {
        const usedRangeDay = 5 - endDate.getDay();
        endDate.setDate(endDate.getDate() + usedRangeDay + 2);
        estimasi = estimasi - usedRangeDay;
      } else {
        endDate.setDate(endDate.getDate() + estimasi);
        estimasi -= estimasi;
      }
    }
    $('#tanggal_selesai').val(create_tanggal_indo(endDate.toISOString()));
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


  function open_modal(a) {
    $('#form-rujukan')[0].reset();
    $('#dokter_asal_id').val(null).trigger('change');
    $('#unit_id').val(null).trigger('change');
    $('#teknik_radiologi_id').val(null).trigger('change');
    $('#dokter_id').val(null).trigger('change');
    $('#rujukan_dari_unit_id').val($(a).data('rujukan_dari_unit_id'));
    $('#rujukan_jenis_tarif_id').val($(a).data('rujukan_jenis_tarif_id'));
    $('#rujukan_jenis_tarif_nama').val($(a).data('rujukan_jenis_tarif_nama'));
    $('.modal-title').html('Rujukan Dari : ' + $(a).data('log_type'));
    $('#rujukan_riwayat_pasien_asal_id').val($(a).data('riwayat_pasien_id'));
    setListPemeriksaanRadiologi($('#rujukan_jenis_tarif_id').val());
    $('#modal-rujukan').modal('show');
  };

  // modal rujukan internal TODO
  function open_modal_rujukan_internal(a) {
    $('#form-rujukan-internal')[0].reset();
    $('.modal-title').html('Rujukan Internal');
    $('#modal-rujukan-internal').modal('show');
  };

  function open_modal_rujukan_eksternal(a) {
    $('#form-rujukan-eksternal')[0].reset();
    $('.modal-title').html('Rujukan Eksternal');
    $('#modal-rujukan-eksternal').modal('show');
  }

  // modal lab dental
  function open_modal2(a) {
    $('#form-lab-dental')[0].reset();
    $('#riwayat_pasien_asal_id').val($(a).data('riwayat_pasien_id'));
    $('#dari_unit_id').val($(a).data('rujukan_dari_unit_id'));
    $('#jenis_tarif_id').val($(a).data('jenis_tarif_id'));
    $('#jenis_tarif_nama').val($(a).data('jenis_tarif_nama'));
    $('.modal-title').html('Lab Dental');
    $('#modal-lab-dental').modal('show');
  };

  function simpan_rujukan() {
    if ($('#form-rujukan').parsley().validate()==true){
      swal({
        title: "Simpan Rujukan?",
        type: "info",
        icon: "info",
        showCancelButton: true,
        showLoaderOnConfirm: true,
        buttons: {
          cancel: {
            visible: true,
            text: 'Tidak',
            className: 'btn btn-warning'
          },
          confirm: {
            text: 'Simpan',
            className: 'btn btn-success'
          }
        }
      }).then((Confirm) => {
        if (Confirm) {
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
        } else {
          $('#overlay').hide();
          swal.close();
        }
      });
    }
  };

  function simpan_rujukan_dental() {
      if ($('#form-lab-dental').parsley().validate() == true) {
        swal({
          title: "Simpan Rujukan?",
          type: "info",
          icon: "info",
          showCancelButton: true,
          showLoaderOnConfirm: true,
          buttons: {
            cancel: {
              visible: true,
              text: 'Tidak',
              className: 'btn btn-warning'
            },
            confirm: {
              text: 'Simpan',
              className: 'btn btn-success'
            }
          }
        }).then((Confirm) => {
          if (Confirm) {
            $('#overlay').show();
            $('.readonly').removeAttr('disabled');
            $('#form-lab-dental').ajaxForm({
              success: function (response) {
                $('.readonly').attr('disabled', 'disabled');
                $('#overlay').hide();
                if (response.status == true) {
                  swal({
                    title: response.message,
                    type: 'success',
                    icon: 'success'
                  }).then(function() {
                    location.reload();
                  });
                } else {
                  swal({
                    title: response.message,
                    text: response.error,
                    type: 'error',
                    icon: 'error'
                  });
                }
              },
              error: function () {
                swal({
                  title: response.message,
                  text: response.error,
                  type: 'error',
                  icon: 'error'
                });
              }
            }).submit();
          } else {
            $('#overlay').hide();
            swal.close();
          }
        });
      }
    };

  function submit_form(formNameId, data) {
    if ($('#' + formNameId).parsley().validate()==false){
      $('#overlay').hide();
      swal({
        title: 'Yang terhormat DPJP / Perawat pastikan semua data yang wajib diisi, terisi dengan baik',
        type: 'warning',
        icon: 'warning'
      });
      return
    }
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
            text: response.notes,
            type: 'warning',
            icon: 'warning'
          });
        }
      },
      error: function (err) {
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
  });

  $(document).ready(function () {
    var grandTotal = $('#billingGrandTotalAsli').val();
    var hargaSetelahDiskon = $('#billingSetelahDiskon').val();
    var bayar = numeral($('#billingBayar').val()).value();
    var diskon = numeral($('#billingDiskon').val()).value();
    var kembalian = bayar - numeral(hargaSetelahDiskon).value();
    if (hargaSetelahDiskon == 0) {
      var hargaSetelahDiskon = grandTotal - diskon;
      $('#billingSetelahDiskon').val(numeral(hargaSetelahDiskon).format('0,0'));
    }
    var kembalian = numeral(bayar).value() - (Math.ceil((grandTotal - diskon) / 1000) * 1000);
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

  function setListPemeriksaanRadiologi(tarifJenis) {
    $('.teknik_radiologi').select2({
      ajax: {
        url: "{{ url('radiologi/list_tindakan') }}",
        dataType: 'json',
        delay: 500,
        data: function (params) {
          return {
            q: params.term, // search term
            page: 30,
            tarif_jenis_id: tarifJenis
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
    });

    function formatRepoRadiologi(repo) {
      if (repo.loading) {
        return repo.text;
      }

      var $container = $(
        "<div class='select2-result-repository clearfix'>" +
          "<div class='select2-result-repository__meta'>" +
            "<div class='select2-result-repository__title' style='font-weight: bold;'>" + repo.text + "</div>" +
            "<div class='select2-result-repository__address'>Rp. " + numeral(repo.tarif_pembulatan).format() + "</div>" +
          "</div>" +
        "</div>"
      );
      return $container;
    }

    $('.teknik_radiologi').on('select2:select', function (e) {
      var data = e.params.data;
      if (data.tarif_pembulatan==null) {
        swal($('#rujukan_jenis_tarif_nama').val() + ' belum ditentukan pada tindakan ini!', 'Nama Tindakan : ' + data.text, 'error');
        $(this).val(null).trigger('change');
      }
    });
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
    setListPemeriksaanRadiologi($('#rujukan_jenis_tarif_id').val());
  });

  function openForm(a, estimasi) {
    $('#overlay').show();
    $.ajax({
      url: "{{ action('LogRekamMedisController@getFormOrder') }}",
      data: {
        'master_form' : $(a).val()
      },
      type: "get",
      success: function (response) {
        $('#overlay').hide();
        $('#formOrder').html(response);
        $('#master_form').val($(a).val());
        $('#estimasi').val(estimasi).trigger('keyup');
        $('.readonly').attr('disabled', 'disabled');
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log(textStatus, errorThrown);
        $('#overlay').hide();
      }
    });
  };

  $(document).on('click', '.btn-delete-pemeriksaan-radiologi', function() {
    $(this).parent().remove();
  })

  $('.tanggal').datepicker({
    format: "dd-mm-yyyy",
    autoclose: true
  });

  $('.select2').select2({
    placeholder: {
      text: 'Select an option',
      allowClear: true
    }
  });

  $('.select2').val(null).trigger('change');

  $('#btn-tambah').on('click', function () {
    $('#modal-detail-monitoring').modal('show');
  })

  $('#btn-simpan-rujukan-eksternal').on('click', function () {
    swal({
      title: "Simpan Data?",
      type: "info",
      icon: "info",
      showCancelButton: true,
      showLoaderOnConfirm: true,
      buttons: {
        cancel: {
          visible: true,
          text: 'Tidak',
          className: 'btn btn-warning'
        },
        confirm: {
          text: 'Simpan',
          className: 'btn btn-success'
        }
      }
    }).then((Confirm) => {
      if (Confirm) {
        $('#overlay').show();
        var dataForm = $("#form-rujukan-eksternal").serialize();
        $.ajax({
          headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
          url: "{{ url('rujukanEksternal/create') }}",
          type: "post",
          data: dataForm,
          success: function (response) {
            if (response.status == true) {
              $('#overlay').hide();
              swal({
                title: response.message,
                type: "success",
                icon: "success",
                showCancelButton: false,
                showLoaderOnConfirm: true,
                buttons: {
                  confirm: {
                    text: 'Ok',
                    className: 'btn btn-info'
                  }
                }
              }).then((Confirm) => {
                if (Confirm) {
                  $('#overlay').hide();
                  location.replace(`{{ url("rujukanEksternal") }}`);
                }
              });
            } else {
              $('#overlay').hide();
            }
          },
          error: function (jqXHR, textStatus, errorThrown) {
            if (jqXHR.status == 422) {
              $('#overlay').hide();
              swal({
                title: jqXHR.responseJSON.message,
                text: Object.values(jqXHR.responseJSON.errors).map(error => error[0]).join('\n'),
                type: 'error',
                icon: 'error'
              });
            }
          }
        });
      } else {
        $('#overlay').hide();
        swal.close();
      }
    });
  });

  $('#btn-batal').on('click', function () {
  swal({
  title: 'Apakah anda yakin?',
  text: 'Data yang belum disimpan akan hilang',
  icon: 'info',
  showCancelButton: true,
  showLoaderOnConfirm: true,
  buttons: {
  confirm: {
  text: 'Ok',
  className: 'btn btn-success'
  },
  cancel: {
  visible: true,
  text: 'Batal',
  className: 'btn btn-warning'
  }
  }
  }).then((Confirm) => {
  //  TODO
    if(Confirm){
  location.replace('{{ url("rujukanEksternal") }}');
    }
  })
  });

  $('#pasien_id').select2({
    ajax: {
      url: '{{ url("master/optionPasien") }}',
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
      cache: true
    },
    placeholder: '-- Pilih Nama Pasien --',
    minimumInputLength: 0,
    templateResult: formatRepo,
    templateSelection: formatRepoSelection
  });

  function formatRepo(repo) {
    if (repo.loading) {
      return repo.text;
    }

    var $container = $(
      "<div class='select2-result-repository clearfix'>" +
      "<div class='select2-result-repository__meta'>" +
      "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
      "<div class='select2-result-repository__statistics'>" +
      "<div class='select2-result-repository__address'><i class='icon-map'></i> </div>" +
      "<div class='select2-result-repository__birthday'><i class='icon-present'></i> </div>" +
      "<div class='select2-result-repository__phone'><i class='icon-note'></i> </div>" +
      "</div>" +
      "</div>" +
      "</div>"
    );

    $container.find(".select2-result-repository__title").text(repo.nama);
    $container.find(".select2-result-repository__address").append(repo.alamat);
    $container.find(".select2-result-repository__birthday").append(create_tanggal_indo(repo.tanggal_lahir));
    $container.find(".select2-result-repository__phone").append(repo.nomor_rm);

    return $container;
  }

  function formatRepoSelection(repo) {
    return repo.nama || repo.nama;
  }

  function addListIntoTable() {
    $addItem  = '<tr>' +
                  '<td><input type="hidden" name="status_transfer[]" value="' + $('#status_transfer').val() + '">' + $('#status_transfer').val() + '</td>' +
                  '<td><input type="hidden" name="keadaan_umum[]" value="' + $('#keadaan_umum').val() + '">' + $('#keadaan_umum').val() + '</td>' +
                  '<td><input type="hidden" name="td[]" value="' + $('#td').val() + '">' + $('#td').val() + '</td>' +
                  '<td><input type="hidden" name="nadi[]" value="' + $('#nadi').val() + '">' + $('#nadi').val() + '</td>' +
                  '<td><input type="hidden" name="pernapasan[]" value="' + $('#pernapasan').val() + '">' + $('#pernapasan').val() + '</td>' +
                  '<td><input type="hidden" name="suhu[]" value="' + $('#suhu').val() + '">' + $('#suhu').val() + '</td>' +
                  '<td><input type="hidden" name="nyeri[]" value="' + $('#nyeri').val() + '">' + $('#nyeri').val() + '</td>' +
                  '<td><input type="hidden" name="spo2[]" value="' + $('#spo2').val() + '">' + $('#spo2').val() + '</td>' +
                  '<td><input type="hidden" name="keterangan[]" value="' + $('#keterangan').val() + '">' + $('#keterangan').val() + '</td>' +
                  '<td><button class="btn btn-xs btn-danger" onClick="$(this).parents(\'tr\').remove();"><i class="icon-trash"></i></button></td>' +
                '</tr>';
    $('#tabel-data-detail').append($addItem);
  }
</script>
@endpush
