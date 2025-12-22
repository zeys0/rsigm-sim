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
                  <i class="icon-present"></i>&nbsp;&nbsp;{{ Carbon\Carbon::create(date('Y-m-d',
                  strtotime($logPendaftaran->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }}(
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
              <div class="col-md-8 col-12">
                <span>
                  {{ strtoupper($logPendaftaran->pasien->agama) }}
                </span>
                <br>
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
                  {{$logPendaftaran->pasien->wilayah_kelurahan->wilayah_kecamatan->wilayah_kota->wilayah_provinsi->nama
                  ?? ''}}
                  @else
                  {{$logPendaftaran->pasien->kelurahan_nama ?? ''}},&nbsp;
                  {{$logPendaftaran->pasien->kecamatan_nama ?? ''}},&nbsp;
                  {{$logPendaftaran->pasien->kota_nama ?? ''}},&nbsp;
                  {{$logPendaftaran->pasien->provinsi_nama ?? ''}}
                  @endif
                </span>
                <br>
                <span>
                  <i class="fa fa-id-card" aria-hidden="true"></i></i>&nbsp;&nbsp;
                  Tipe Pasien : {{ $logPendaftaran->tipe }}
                  @if($logPendaftaran->noSep != '')
                    <br>
                    <a href="{{ url('/bpjsService/printSep/' . $logPendaftaran->noSep) }}" target="_blank">
                      No.SEP : {{ $logPendaftaran->noSep }}
                    </a>
                  @endif
                </span>
                @if($logPendaftaran->logKontrol!=null)
                <br>
                <button class="btn btn-grey mt-3">
                  <i class="fas fa-calendar-check"></i>
                  Jadwal Kontrol : {{ date('d-m-Y', strtotime($logPendaftaran->logKontrol->tanggal_rencana_kontrol)) }}
                  jam {{ $logPendaftaran->logKontrol->jam_rencana_kontrol }}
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
                    <input type="hidden" id="rujukan_log_pendaftaran_id" name="log_pendaftaran_id"
                      value="{{ $logPendaftaran->id }}">
                    <input type="hidden" id="rujukan_riwayat_pasien_asal_id" name="riwayat_pasien_asal_id"
                      value="{{ $logPendaftaran->id }}">
                    <input type="hidden" id="rujukan_pasien_id" name="pasien_id"
                      value="{{ $logPendaftaran->pasien->id }}">
                    <input type="hidden" id="rujukan_dari_unit_id" name="rujukan_dari_unit_id" value="">
                    <input type="hidden" id="rujukan_jenis_tarif_id" name="rujukan_jenis_tarif_id" value="">
                    <input type="hidden" id="rujukan_jenis_tarif_nama" name="rujukan_jenis_tarif_nama" value="">
                    <div class="form-group form-inline" style="display: none;">
                      <label class="col-md-5 col-12 col-form-label p-0" style="text-align: left;">Dokter yang
                        Merujuk</label>
                      <div class="col-md-7 col-12 p-0">
                        <select id="dokter_asal_id" name="dokter_asal_id" class="form-group input-full select2"
                          style="width: 100%;">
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
                        <select id="unit_id" name="unit_id" class="form-group input-full required select2"
                          style="width: 100%;" required data-parsley-errors-messages-disabled>
                          @foreach($pemeriksaanPenunjangUnitList as $unit)
                          <option value="{{$unit->id}}" class="pemeriksaan-penunjang">{{$unit->unit}}</option>
                          @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="form-group form-inline" id="option_teknik_radiologi" style="display: none;">
                      <div class="col-md-12" style="display:flex; padding-left: 0px;">
                        <label for="teknik_radiologi" class="col-md-5 col-12 col-form-label p-0"
                          style="text-align: left;">Jenis Pemeriksaan Radiologi</label>
                        <div class="col-md-6 col-12 p-0" style="margin-left: 6px;">
                          <select id="teknik_radiologi_id" name="teknik_radiologi_id[]"
                            class="form-control input-full select2 teknik_radiologi required" style="width: 100%">
                          </select>
                        </div>
                        <button id="btn-tambah-new-pemeriksaan-radiologi" type="button"
                          class="btn btn-sm btn-success ml-2" style="height: 42px;"><i class="fas fa-plus"></i></button>
                      </div>
                    </div>
                    <div class="form-group form-inline" id="field-pemeriksaan-radiologi">
                    </div>
                    <div class="form-group form-inline" style="display: none;">
                      <label class="col-md-5 col-12 col-form-label p-0" style="text-align: left;">Dokter yang
                        Dirujuk</label>
                      <div class="col-md-7 col-12 p-0">
                        <select id="dokter_id" name="dokter_tujuan_id" class="form-group input-full select2"
                          style="width: 100%;">
                          @foreach($dokterList as $dokter)
                          <option value="{{$dokter->id}}">{{$dokter->nama}}</option>
                          @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label class="col-md-5 col-12 col-form-label p-0" style="text-align: left;">Keterangan</label>
                      <div class="col-md-7 col-12 p-0">
                        <textarea id="description" name="description" class="form-control input-full"
                          placeholder="Keterangan" rows="3" required data-parsley-errors-messages-disabled></textarea>
                      </div>
                    </div>
                    <div class="form-group form-inline float-right">
                      <div class="btn-group">
                        <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
                        <button id="btn-tambah-kunjungan" type="button" class="btn btn-success"
                          onclick="simpan_rujukan();">Simpan</button>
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
                    <i class="fas fa-exclamation-triangle" style="color:#ebb134"></i>&nbsp;&nbsp;Pasien Tidak Memiliki
                    Alergi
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

          <div class="dropdown-divider mb-3"></div>
          <h3>Riwayat pelayanan</h3>
          <div style="display: flex;">
            <button id="btn-riwayat-pelayanan" class="btn btn-primary mr-2" data-id="{{ $logPendaftaran->pasien_id }}" onclick="showRiwayatPelayanan(this);">
              Lihat Riwayat Pelayanan
            </button>
            @if(auth()->user()->kode_dokter_bpjs != null AND ( $logPendaftaran->noKartu != null OR $logPendaftaran->pasien->no_bpjs != null ))
              <button id="btn-icare" class="btn btn-success btn-border mr-2" data-nama-pasien="{{ $logPendaftaran->pasien->nama }}" data-no-kartu="{{ $logPendaftaran->noKartu ?? $logPendaftaran->pasien->no_bpjs }}" data-id="{{ $logPendaftaran->noSep }}" onclick="openIcare(this);">
                icare
              </button>
              <div style="margin-left: 10px;">
                Riwayat pelayanan pasien yang dilakukan<br>Faskes lain yang bekerjasama dengan BPJS
              </div>
            @endif
          </div>
          <div class ="row" id="display-riwayat-pelayanan">
            <!-- Show Riwayat Pelayanan Disini -->
          </div>

          <div class="dropdown-divider mb-3"></div>
          <ul class="nav nav-pills nav-secondary nav-pills-no-bd mb-1" id="pills-tab" role="tablist">
            @foreach($riwayatPasienList as $riwayatPasien)
              @if(strpos(str_replace(url('/'), '', url()->previous()), '/billing') !== false || \Request::is('billingAdmin/*') || $tipe=='billing')
                @if($riwayatPasien->master_unit->unit == 'Billing')
                  <li class="nav-item">
                    <a class="nav-link active" id="pills-tab-kunjungan-{{ $riwayatPasien->id }}" data-toggle="pill"
                      href="#pills-kunjungan-{{ $riwayatPasien->id }}" role="tab" aria-controls="pills-home-nobd"
                      aria-selected="true" onclick="setFormActive(this);">
                      {{ $riwayatPasien->log_type }}
                    </a>
                  </li>
                  @php
                    $tabBilingId = $riwayatPasien->id;
                  @endphp
                @endif
              @elseif(strpos(str_replace(url('/'), '', url()->previous()), '/farmasi') !== false)
                @if($riwayatPasien->master_unit->unit == 'Farmasi')
                  <li class="nav-item">
                    <a class="nav-link active" id="pills-tab-kunjungan-{{ $riwayatPasien->id }}" data-toggle="pill"
                      href="#pills-kunjungan-{{ $riwayatPasien->id }}" role="tab" aria-controls="pills-home-nobd"
                      aria-selected="true" onclick="setFormActive(this);">
                      {{ $riwayatPasien->log_type }}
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
                    href="#pills-kunjungan-{{ $riwayatPasien->id }}" role="tab" aria-controls="pills-home-nobd"
                    aria-selected="true" onclick="setFormActive(this);">
                    {{ $loop->iteration }}. {{ $riwayatPasien->log_type }}
                  </a>
                </li>
              @endif
            @endforeach
          </ul>

          <div class="tab-content mb-3" id="pills-tabContent">
            @for ($i = 0; $i < count($form); $i++) @if(strpos(str_replace(url('/'), '' , url()->previous()), '/billing')
              !== false || \Request::is('billingAdmin/*') || $tipe=='billing')
              @if($tabBilingId == $riwayatPasienList[$i]->id)
              <div class="tab-pane fade show active" id="pills-kunjungan-{{ $riwayatPasienList[$i]->id }}"
                role="tabpanel" aria-labelledby="pills-tab-kunjungan-{{ $riwayatPasienList[$i]->id }}">
                {!! $form[$i] !!}
              </div>
              @endif
              @elseif(strpos(str_replace(url('/'), '', url()->previous()), '/farmasi') !== false)
              @if($tabBilingId == $riwayatPasienList[$i]->id)
              <div class="tab-pane fade show active" id="pills-kunjungan-{{ $riwayatPasienList[$i]->id }}"
                role="tabpanel" aria-labelledby="pills-tab-kunjungan-{{ $riwayatPasienList[$i]->id }}">
                {!! $form[$i] !!}
              </div>
              @endif
              @else
              <div class="tab-pane fade {{ $i == 0 ? 'show active' : '' }}"
                id="pills-kunjungan-{{ $riwayatPasienList[$i]->id }}" role="tabpanel"
                aria-labelledby="pills-tab-kunjungan-{{ $riwayatPasienList[$i]->id }}">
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
        <form id="form-lab-dental" method="POST" action="{{ action('RujukanController@createRujukanLabDental') }}"
          data-parsley-validate>
          {{ csrf_field() }} {{ method_field('POST') }}
          <input type="hidden" id="instalasi_id" name="instalasi_id" value="6">
          <input type="hidden" id="departemen_id" name="departemen_id" value="8">
          <input type="hidden" id="unit_id" name="unit_id" value="6">
          <input type="hidden" id="rujukan_log_pendaftaran_id" name="log_pendaftaran_id"
            value="{{ $logPendaftaran->id }}">
          <input type="hidden" id="dari_unit_id" name="dari_unit_id" value="">
          <input type="hidden" id="riwayat_pasien_asal_id" name="riwayat_pasien_asal_id" value="">
          <input type="hidden" id="rujukan_pasien_id" name="pasien_id" value="{{ $logPendaftaran->pasien->id }}">
          <input type="hidden" id="jenis_tarif_id" name="jenis_tarif_id" value="">
          <input type="hidden" id="jenis_tarif_nama" name="jenis_tarif_nama" value="">
          <div class="form-group form-inline">
            <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Order</label>
            <div class="col-md-8 p-0">
              <input type="text" id="tanggal_order" name="tanggal_order" class="form-control input-full"
                placeholder="Tanggal Order" value="{{ date('d-m-Y') }}" readonly>
            </div>
          </div>
          <div class="form-group form-inline">
            <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
            <div class="col-md-8 p-0">
              <input type="text" id="telp" name="telp" class="form-control input-full" placeholder="081234******"
                value="" required data-parsley-errors-messages-disabled>
            </div>
          </div>
          <div class="form-group form-inline">
            <label class="col-md-4 col-form-label" style="text-align: left;">Handphone</label>
            <div class="col-md-8 p-0">
              <input type="text" id="handphone" name="handphone" class="form-control input-full"
                placeholder="081234******" value="" required data-parsley-errors-messages-disabled>
            </div>
          </div>
          <div class="form-group form-inline">
            <label class="col-md-4 col-form-label" style="text-align: left;">Estimasi</label>
            <div class="col-md-3 p-0">
              <input type="text" id="estimasi" name="estimasi" class="form-control input-full rupiah readonly" value="0"
                placeholder="Estimasi Jumlah Hari" onkeyup="getEstimatedDate(this);" required
                data-parsley-errors-messages-disabled disabled />
            </div>
            <div class="col-md-3">
              Hari
            </div>
          </div>
          <div class="form-group form-inline">
            <label class="col-md-4 col-form-label" style="text-align: left;"></label>
            <div class="col-md-8 p-0">
              <div id="informasi_umur" style="color: green; font-size: small;"><span class="fa fa-info-circle"></span>
                Estimasi tidak termasuk hari
                Sabtu dan Minggu</div>
            </div>
          </div>
          <div class="form-group form-inline">
            <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Selesai</label>
            <div class="col-md-8 p-0">
              <input type="text" id="tanggal_selesai" name="tanggal_selesai" class="form-control input-full"
                placeholder="Tanggal Selesai" value="{{ date('d-m-Y') }}" readonly>
            </div>
          </div>
          <div class="form-group form-inline">
            <label class="col-md-4 col-12 col-form-label p-0" style="text-align: left;">Keterangan</label>
            <div class="col-md-8 col-12 p-0">
              <textarea id="description" name="description" class="form-control input-full" placeholder="Keterangan"
                rows="3" required data-parsley-errors-messages-disabled></textarea>
            </div>
          </div>
          <div class="form-check form-inline">
            <label class="col-4">Form Order</label>
            <div class="col-8 form-inline pl-0">
              <label class="form-radio-label">
                <input class="form-radio-input" type="radio" id="pilih_form_master" name="pilih_form_master"
                  style="margin-right: 10px;" value="lab-dental-gigi-tiruan-sebagian-lepasan"
                  onclick="openForm(this, 7);" required data-parsley-errors-messages-disabled>
                <span class="form-radio-sign" style="text-align: center;"> Gigi Tiruan Lepasan<br>
                  <div style="color: green;">( 7 Hari Kerja )</div>
                </span>
              </label>
              <label class="form-radio-label ml-3">
                <input class="form-radio-input" type="radio" id="pilih_form_master" name="pilih_form_master"
                  style="margin-right: 10px;" value="lab-dental-orthodontik-lepasan" onclick="openForm(this, 7);"
                  required data-parsley-errors-messages-disabled>
                <span class="form-radio-sign" style="text-align: center;"> Orthodontik Lepasan<br>
                  <div style="color: green;">( 7 Hari Kerja )</div>
                </span>
              </label>
              <label class="form-radio-label ml-3">
                <input class="form-radio-input" type="radio" id="pilih_form_master" name="pilih_form_master"
                  style="margin-right: 10px;" value="lab-dental-gigi-tiruan-cekat" onclick="openForm(this, 5);" required
                  data-parsley-errors-messages-disabled>
                <span class="form-radio-sign" style="text-align: center;"> Gigi Tiruan Cekat<br>
                  <div style="color: green;">( 5 Hari Kerja )</div>
                </span>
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
              <button id="btn-tambah-dental" type="button" class="btn btn-success"
                onclick="simpan_rujukan_dental();">Simpan</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal rujukan internal -->
<div class="modal" id="modal-internal">
  <div class="modal-dialog modal-lg" style="min-width: 650px;">
    <div class="modal-content" style="max-height:calc(100vh - 200px);;">
      <div class="modal-header card-success">
        <div class="modal-title" style="font-size: 20px;">
          Rujukan Internal
        </div>
      </div>
      <div id="modal-body" style="overflow-y: scroll;">
        <form id="form-internal" method="POST" data-parsley-validate>
          {{ csrf_field() }} {{ method_field('POST') }}
          <input type="hidden" id="rujukan_log_pendaftaran_id_internal" name="log_pendaftaran_id"
            value="{{ $logPendaftaran->id }}">
          <input type="hidden" id="rujukan_riwayat_pasien_asal_id_internal" name="riwayat_pasien_asal_id"
            value="{{ $logPendaftaran->id }}">
          <input type="hidden" id="rujukan_pasien_id_internal" name="pasien_id"
            value="{{ $logPendaftaran->pasien->id }}">
          <input type="hidden" id="riwayat_pasien_tujuan_id" name="riwayat_pasien_tujuan_id" value="">
          <div class="form-group form-inline">
            <label class="col-4" style="text-align: left;">Rujukan Ke</label>
            <div class="col-8 p-0">
              <select id="unit_id_internal" name="unit_id" class="form-group input-full required select2"
                style="width: 100%;" required data-parsley-errors-messages-disabled>
                @foreach($rujukanInternal as $unit)
                <option value="{{$unit->id}}" class="rujukan-internal">{{$unit->unit}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="form-group form-inline">
            <label class="col-4" style="text-align: left;">Keterangan</label>
            <div class="col-8 p-0">
              <textarea id="description_internal" name="description" class="form-control input-full"
                placeholder="Keterangan" rows="3" required data-parsley-errors-messages-disabled></textarea>
            </div>
          </div>

          <div class="form-group form-inline">
            <label class="col-4" style="text-align: left;">DPJP Utama</label>
            <div class="col-8 p-0">
              <select id="dokter_asal_id_internal" name="dokter_asal_id" class="form-group input-full select2"
                style="width: 100%;">
                @foreach($dokterList as $dokter)
                <option value="{{$dokter->id}}">{{$dokter->name}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="form-check form-inline">
            <label class="col-4">Status</label>
            <div class="col-8 form-inline pl-0">
              <label class="form-radio-label">
                <input class="form-radio-input" type="radio" id="pilih_status_rujukan" name="status_rujukan"
                  style="margin-right: 10px;" value="Asuransi Lain" onclick="openForm(this, 7);" required
                  data-parsley-errors-messages-disabled>
                <span class="form-radio-sign" style="text-align: center;">Asuransi Lain</span>
              </label>
              <label class="form-radio-label ml-3">
                <input class="form-radio-input" type="radio" id="pilih_status_rujukan" name="status_rujukan"
                  style="margin-right: 10px;" value="BPJS" required data-parsley-errors-messages-disabled>
                <span class="form-radio-sign" style="text-align: center;"> BPJS</span>
              </label>
              <label class="form-radio-label ml-3">
                <input class="form-radio-input" type="radio" id="pilih_status_rujukan" name="status_rujukan"
                  style="margin-right: 10px;" value="Umum" required data-parsley-errors-messages-disabled>
                <span class="form-radio-sign" style="text-align: center;"> Umum</span>
              </label>
            </div>
          </div>
          <hr>
          <div class="form-group form-inline">
            <label class="col-4" style="text-align: left;">Assesment/Diagnosa utama</label>
            <div class="col-8 p-0">
              <select id="icd10select" name="icd10select" class="form-control icd10select input-full"
                style="width: 100%" data-parsley-errors-messages-disabled>
              </select>
            </div>
          </div>
          <div class="form-group form-inline form-check" style="padding-left: 15px; padding-right: 15px">
            <table class="table table-striped table-bordered p-0" style="width: 100%">
              <thead>
                <tr>
                  <th>Kode ICD10</th>
                  <th>Nama ICD10</th>
                  <th>Tipe ICD10</th>
                  <th class="text-center"><i class="icon-grid"></i></th>
                </tr>
              </thead>
              <tbody id="tableicd10data" class="tableicd10data">
                @if(isset($data['icd10id']) && count($data['icd10id']) > 0)
                @for($icd10DataIndex = 0; $icd10DataIndex < count($data['icd10id']); $icd10DataIndex++)
                  <tr id="{{ $data['icd10kode'][$icd10DataIndex] }}" style="background: @if($icd10DataIndex % 2 == 0) #F2F2F2 @else #FFFFFF @endif">
                    <td>
                      <input type='hidden' name='icd10id[]' value='{{ $data["icd10id"][$icd10DataIndex] }}'>
                      <input type='hidden' name='icd10kode[]' value='{{ $data["icd10kode"][$icd10DataIndex] }}'>
                      {{ $data["icd10kode"][$icd10DataIndex] }}
                    </td>
                    <td>
                      <input type='hidden' name='icd10nama[]' value='{{ $data["icd10nama"][$icd10DataIndex] }}'>
                      {{ $data["icd10nama"][$icd10DataIndex] }}
                      @php
                      $kodeicd10 = $data["icd10kode"][$icd10DataIndex];
                      @endphp
                    </td>
                    <td width="50px">
                      <select name="icd10tipe[]" class="form-control">
                        <option value="primer" @if($data['icd10tipe'][$icd10DataIndex]=='primer') selected @endif>Primer</option>
                        <option value="sekunder" @if($data['icd10tipe'][$icd10DataIndex]=='sekunder') selected @endif>Sekunder</option>
                      </select>
                    </td>
                    <td width="20px" style="vertical-align: middle !important;">
                      <button class="btn btn-danger btn-xs" type="button" onclick="removeIcd10(this)"><i
                          class="fas fa-trash"></i></button>
                    </td>
                  </tr>
                  @endfor
                  @endif
              </tbody>
            </table>
          </div>
          <div class="form-check form-inline">
            <label class="col-4">Anamnesa</label>
            <div class="col-8 form-inline p-0">
              <textarea id="anamnesa_rujukan" name="anamnesa_rujukan" class="form-control input-full required"
                placeholder="Keterangan" rows="3" style="width: 100%;"></textarea>
            </div>
          </div>
          <div class="form-check form-inline">
            <label class="col-4">Keperluan</label>
            <div class="col-8 form-inline p-0">
              <label class="form-radio-label">
                <input class="form-radio-input" type="radio" id="pilih_keperluan_rujukan" name="keperluan_rujukan"
                  style="margin-right: 10px;" value="Konsultasi" required data-parsley-errors-messages-disabled>
                <span class="form-radio-sign" style="text-align: center;">Konsultasi</span>
              </label>
              <label class="form-radio-label ml-3">
                <input class="form-radio-input" type="radio" id="pilih_keperluan_rujukan" name="keperluan_rujukan"
                  style="margin-right: 10px;" value="Rawat Bersama" required data-parsley-errors-messages-disabled>
                <span class="form-radio-sign" style="text-align: center;">Rawat Bersama</span>
              </label>
              <label class="form-radio-label ml-3">
                <input class="form-radio-input" type="radio" id="pilih_keperluan_rujukan" name="keperluan_rujukan"
                  style="margin-right: 10px;" value="Alih Rawat" required data-parsley-errors-messages-disabled>
                <span class="form-radio-sign" style="text-align: center;">Alih Rawat</span>
              </label>
            </div>
          </div>
          <div class="form-check form-inline">
            <label class="col-4">Intruksi</label>
            <div class="col-8 form-inline p-0">
              <textarea id="intruksi_rujukan" name="intruksi_rujukan" class="form-control input-full required"
                placeholder="Intruksi Rujukan" rows="3" style="width: 100%;"></textarea>
            </div>
          </div>
          <hr />
          <div class="form-group form-inline">
            <label class="col-4" style="text-align: left;">DPJP Konsultan</label>
            <div class="col-8 p-0">
              <select id="dokter_asal_id_internal" name="dokter_tujuan_id" class="form-group input-full select2"
                style="width: 100%;">
                @foreach($dokterList as $dokter)
                <option value="{{$dokter->id}}">{{$dokter->name}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="form-check form-inline">
            <label class="col-4">Jawaban Konsultasi (Jika Ada)</label>
            <div class="col-8 form-inline p-0">
              <textarea id="jawaban_konsultasi" name="jawaban_konsultasi" class="form-control input-full required"
                placeholder="Keterangan" rows="3" style="width: 100%;"></textarea>
            </div>
          </div>
          <div class="form-group form-inline float-right">
            <div class="btn-group">
              <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
              <button id="btn-tambah-kunjungan_internal" type="button" class="btn btn-success"
                onclick="simpan_rujukan_internal();">Simpan</button>
              <button id="btn-edit-kunjungan_internal" type="button" class="btn btn-success"
                onclick="update_rujukan_internal();">Simpan Edit</button>
                <button id="btn-edit-dari-kunjungan_internal" type="button" class="btn btn-success"
                onclick="update_rujukan_internal_dari();">Simpan Edit</button>
              <a id="btn-cetak-rujukan-internal" class="btn btn-lg btn-primary" target="_blank">Cetak</a>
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
              <textarea id="alergi" name="alergi" rows="2" class="form-control input-full"
                placeholder="Masukkan alergi pasien">{{$logPendaftaran->pasien->alergi}}</textarea>
              <input type="text" id="id" name="id" class="form-control input-full" placeholder="Alergi"
                value="{{$logPendaftaran->pasien->id}}" hidden>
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

<!-- History Modal -->
  <div class="modal" id="history-modal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div id="header-modal" class="modal-header" style="background-color: #31CE36;color: #fff;">
          <h4 class="modal-title" id="modal-title">Riwayat Pasien [Nama Pasien]</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" class="text-white">×</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="watermarked" data-watermark="RSIGM Sultan Agung • {{auth()->user()->nama_dokter_bpjs ?? "Nama Dokter Belum Diatur"}} • {{date("d F Y")}}">
            <iframe src="" id="icare-iframe"
              frameborder="0" width="100%" style="height: 75vh;" id="riwayat-pasien"></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
<!-- History Modal -->

@include('pages.pasien.modal_verification')
@include(
  'pages.pasien.modal_tindakan_operasi',
  [
    'data' => $logPendaftaran
  ]
)

@endsection

@push('javascript')
<!-- javascript body here -->

<script>
  $(document).ready(function () {
    checkIfTableIcd10Empty();

    $('.icd10select').select2({
      ajax: {
        url: '{{ url("dataIcd/getIcd10") }}',
        dataType: 'json',
        type: 'GET',
        delay: 500,
        data: function (params) {
          return {
            q: params.term,
            page: params.page || 30
          };
        },
        processResults: function (data, params) {
          return {
            results: data
          }
        },
        cache: true
      },
      dropdownParent: $('#modal-internal'),
      placeholder: "Pilih ICD10",
      minimumInputLength: 2,
      allowClear: true
    });
  })

  $('.icd10select').on('change', function () {
    checkIfTableIcd10Empty();
    let val = $(this).val().split('|');
    let background = $('.tableicd10data').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
    let element = `<tr id="${val[1]}" style='background: ${background}'>
        <td>
          <input type='hidden' name='icd10id[]' value='${val[0]}'>
          <input type='hidden' name='icd10kode[]' value='${val[1]}'>
          ${val[1]}
        </td>
        <td>
          <input type='hidden' name='icd10nama[]' value='${val[2]}'>
          ${val[2]}
        </td>
        <td width="50px">
          <select name="icd10tipe[]" class="form-control">
            <option value="primer">Primer</option>
            <option value="sekunder">Sekunder</option>
          </select>
        </td>
        <td width="20px" style="vertical-align: middle !important"><button class="btn btn-danger btn-xs" onclick="removeIcd10(this)"><i class="fas fa-trash"></i></button></td>
      </tr>`
    $('.tableicd10data').append(element);
    $('.icd10select').val(null);
  })

  function removeIcd10(r) {
    var i = r.parentNode.parentNode;
    i.remove();
    checkIfTableIcd10Empty();
  }

  function checkIfTableIcd10Empty() {
    let background = $('.tableicd10data').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
    if ($('.tableicd10data').children().length == 0) {
      let element = `<tr class="icd10nodata" style='background: ${background}'>
        <td colspan='4' class='text-center'>Belum ada data ICD10 yang tersimpan</td>
      </tr>`
      $('.tableicd10data').append(element);
    } else {
      $('.icd10nodata').remove();
    }
  }
</script>
@if(strpos(str_replace(url('/'), '', url()->previous()), '/billing') === false)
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
              url: "{{ url('satusehat/update/waktuMulai/') }}" + "/" + uuid,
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
    $('#btn-tambah-kunjungan_internal').show();
    $('#btn-cetak-rujukan-internal').hide();
    $('#btn-edit-kunjungan_internal').hide();
    $('#btn-edit-dari-kunjungan_internal').hide();
    $('.icd10nodata').remove();
    $('#form-internal')[0].reset();
    $('#dokter_asal_id_internal').val(null).trigger('change');
    $('#unit_id_internal').val(null).trigger('change');
    $('#rujukan_dari_unit_id_internal').val($(a).data('rujukan_dari_unit_id'));
    $('.modal-title').html('Rujukan Dari : ' + $(a).data('log_type'));
    $('#rujukan_riwayat_pasien_asal_id_internal').val($(a).data('riwayat_pasien_id'));
    $('#form-internal input, #form-internal textarea, #form-internal select').prop('disabled', false);
    let background = $('.tableicd10data').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
    let element = `<tr class="icd10nodata" style='background: ${background}'>
        <td colspan='4' class='text-center'>Belum ada data ICD10 yang tersimpan</td>
      </tr>`
    $('.tableicd10data').html(element);
    $('#modal-internal').modal('show');
  };

  function preview_modal_rujukan_internal(a) {
    $('#btn-tambah-kunjungan_internal').hide();
    $('#btn-cetak-rujukan-internal').show();
    $('#btn-edit-dari-kunjungan_internal').show();
    $('#btn-edit-kunjungan_internal').hide();
    $('#unit_id_internal, #description_internal').prop('disabled', true);
    $('.icd10nodata').remove();
    $.ajax({
      url: '/rujukanInternal/previewDari/' + $(a).data('riwayat_pasien_dari'),
      type: 'GET',
      success: function (response) {
        if (response.status) {
          $('#form-internal')[0].reset();
          $('#riwayat_pasien_tujuan_id').val($(a).data('riwayat_pasien_dari'));
          $('#dokter_asal_id_internal').val(response.data.rujukan_internal.dokter_perujuk).trigger('change');
          $('#description_internal').val(response.data.keterangan.description);
          $('input[name="status_rujukan"][value="' + response.data.rujukan_internal.status_rujukan + '"]').prop('checked', true);
          $('input[name="keperluan_rujukan"][value="' + response.data.rujukan_internal.keperluan_rujukan + '"]').prop('checked', true);
          $('#anamnesa_rujukan').val(response.data.rujukan_internal.anamnesa_rujukan);
          $('#intruksi_rujukan').val(response.data.rujukan_internal.intruksi_rujukan);
          $('#jawaban_konsultasi').val(response.data.rujukan_internal.jawaban_konsultasi);
          if ($('#unit_id_internal option[value="' + response.data.rujukan_dari.id + '"]').length === 0) {
            $('#unit_id_internal')
              .append('<option value="' + response.data.rujukan_dari.id + '" selected>' + response.data.rujukan_dari.unit + '</option>')
              .trigger('change');
          }

          let icd10List = response.data.icd10;
          if (icd10List.length > 0) {
            let tableBody = '';
            $.each(icd10List, function (index, item) {
              tableBody += `<tr>
                                  <td>${item.kode_icd10}</td>
                                  <td>${item.nama_icd10}</td>
                                  <td>${item.tipe_icd10}</td>
                                  <td>
                                    <button class="btn btn-danger btn-xs" onclick="removeIcd10(this)"><i class="fas fa-trash"></i></button>
                                  </td>
                                </tr>`;
            });
            $('.tableicd10data').html(tableBody);
          }
          $('#btn-cetak-rujukan-internal').attr('href', "/rujukanInternal/printPdf?id=" + response.data.rujukan_internal.id);

          $('#modal-internal').modal('show');
        } else {
          swal('Failed to fetch data', response.note, 'error');
        }
      },
      error: function () {
        swal('Error fetching data', '', 'error');
      }
    });

  }

  function preview_modal_rujukan_internal_tujuan(a) {
    $('#btn-tambah-kunjungan_internal').hide();
    $('#btn-cetak-rujukan-internal').show();
    $('#btn-edit-dari-kunjungan_internal').hide();
    $('#btn-edit-kunjungan_internal').show();
    $('#unit_id_internal, #description_internal').prop('disabled', true);
    $('.icd10nodata').remove();
    $.ajax({
      url: '/rujukanInternal/previewTujuan/' + $(a).data('riwayat_pasien_dari'),
      type: 'GET',
      success: function (response) {
        if (response.status) {
          $('#form-internal')[0].reset();
          $('#riwayat_pasien_tujuan_id').val($(a).data('riwayat_pasien_dari'));
          $('#dokter_asal_id_internal').val(response.data.rujukan_internal.dokter_perujuk).trigger('change');
          $('#description_internal').val(response.data.keterangan.description);
          $('input[name="status_rujukan"][value="' + response.data.rujukan_internal.status_rujukan + '"]').prop('checked', true);
          $('input[name="keperluan_rujukan"][value="' + response.data.rujukan_internal.keperluan_rujukan + '"]').prop('checked', true);
          $('#anamnesa_rujukan').val(response.data.rujukan_internal.anamnesa_rujukan);
          $('#intruksi_rujukan').val(response.data.rujukan_internal.intruksi_rujukan);
          $('#jawaban_konsultasi').val(response.data.rujukan_internal.jawaban_konsultasi);
          $('#unit_id_internal').append('<option value="' + response.data.rujukan_ke.id + '" selected>' + response.data.rujukan_ke.unit + '</option>').trigger('change');

          let icd10List = response.data.icd10;
          if (icd10List.length > 0) {
            let tableBody = '';
            $.each(icd10List, function (index, item) {
              tableBody += `<tr>
                                  <td>${item.kode_icd10}</td>
                                  <td>${item.nama_icd10}</td>
                                  <td>${item.tipe_icd10}</td>
                                  <td>
                                    <button class="btn btn-danger btn-xs" onclick="removeIcd10(this)"><i class="fas fa-trash"></i></button>
                                  </td>
                                </tr>`;
            });
            $('.tableicd10data').html(tableBody);
          }
          $('#btn-cetak-rujukan-internal').attr('href', "/rujukanInternal/printPdf?id=" + response.data.rujukan_internal.id);

          $('#modal-internal').modal('show');
        } else {
          swal('Failed to fetch data', response.note, 'error');
        }
      },
      error: function () {
        swal('Error fetching data', '', 'error');
      }
    });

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
    if ($('#form-rujukan').parsley().validate() == true) {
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

  function update_rujukan_internal() {
    if ($('#form-internal').parsley().validate() == true) {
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
          $('#form-internal').ajaxForm({
            url: "{{ url('rujukanInternal/update') }}",
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },

            type: "POST",
            success: function (response) {
              $('#overlay').hide();
              if (response.status == true) {
                swal({
                  title: response.message,
                  type: 'success',
                  icon: 'success'
                }).then(function () {
                  location.reload();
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
                title: response.message,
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
  }

  function update_rujukan_internal_dari() {
    if ($('#form-internal').parsley().validate() == true) {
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
          $('#form-internal').ajaxForm({
            url: "{{ url('rujukanInternal/updateDari') }}",
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },

            type: "POST",
            success: function (response) {
              $('#overlay').hide();
              if (response.status == true) {
                swal({
                  title: response.message,
                  type: 'success',
                  icon: 'success'
                }).then(function () {
                  location.reload();
                });
              } else {
                swal({
                  title: response.note,
                  type: 'error',
                  icon: 'error'
                });
              }
            },
            error: function () {
              swal({
                title: response.message,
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
  }

  function simpan_rujukan_internal() {
    if ($('#form-internal').parsley().validate() == true) {
      swal({
        title: "Perbarui Rujukan?",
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
          $('#form-internal').ajaxForm({
            url: "{{ url('rujukanInternal/create') }}",
            type: "POST",
            success: function (response) {
              $('#overlay').hide();
              if (response.status == true) {
                swal({
                  title: response.message,
                  type: 'success',
                  icon: 'success'
                }).then(function () {
                  location.reload();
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
                }).then(function () {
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
    console.log(formNameId);
    if ($('#' + formNameId).parsley().validate() == false) {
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

  function open_reactive_modal(riwayatId) {
    $('#kunjungan-reactive-modal-' + riwayatId).modal('show');
  };

  function finalize(formNameId) {
    submit_form(formNameId, {
      finalize: 1
    });
  }

  function reactive(formNameId) {
    submit_form(formNameId, {
      finalize: 0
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

    $("select[name='dokter_id']").select2();
    $("select[name='perawat_id']").select2();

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
      if (data.tarif_pembulatan == null) {
        swal($('#rujukan_jenis_tarif_nama').val() + ' belum ditentukan pada tindakan ini!', 'Nama Tindakan : ' + data.text, 'error');
        $(this).val(null).trigger('change');
      }
    });
  }

  $('#btn-tambah-new-pemeriksaan-radiologi').on('click', function () {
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
        'master_form': $(a).val()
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

  $(document).on('click', '.btn-delete-pemeriksaan-radiologi', function () {
    $(this).parent().remove();
  })

  function openIcare(propData) {
    $('#overlay').show();
    $('#icare-iframe').attr("src", "")
    $.ajax({
      url: "{{action('ICareController@getBPJSUrl')}}",
      type: 'GET',
      data: {
        no_kartu : $(propData).data('no-kartu')
      },
      success: (res) => {
        if (res.code != 200) {
          return swal({
            title: "Gagal membuka I-Care",
            text: res.message,
            icon: 'error'
          })
        }
        $('#icare-iframe').attr("src", res.data.url)
        $('#modal-title').text(`History Pasien ${$(propData).data('nama-pasien')}`)
        $('#history-modal').modal('show')
      },
      error: (err) => {
        console.log(err);
      },
      complete: () => $('#overlay').hide()
    });
  }

  function showRiwayatPelayanan(a) {
    $('#overlay').show();
    $.ajax({
      type: 'ajax',
      method: 'POST',
      url: '{{ url("/pages/showRiwayatPelayanan") }}',
      data: {
        "_token": "{{ csrf_token() }}",
        "pasienId":  $(a).data('id')
      },
      async: true,
      success: function (response) {
        $('#display-riwayat-pelayanan').html(response);
        $('#overlay').hide();
      },
      error: function () {
        swal({
          title: response.message,
          type: 'error',
          icon: 'error'
        });
        $('#overlay').hide();
      }
    });
  };

  function svgToBase64(svgEl) {
    const serializer = new XMLSerializer();
    let source = serializer.serializeToString(svgEl);

    // Pastikan xmlns ada
    if (!source.match(/^<svg[^>]+xmlns="/)) {
      source = source.replace(
        /^<svg/,
        '<svg xmlns="http://www.w3.org/2000/svg"'
      );
    }

    // Encode
    return 'data:image/svg+xml;base64,' +
      btoa(unescape(encodeURIComponent(source)));
  };
</script>
@endpush
