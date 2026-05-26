@extends('layouts.master')

@section('css')
<!-- code css here -->
<style>
  #header-modal {
    background-color: #31CE36;
    color: #fff;
  }

  @media (min-width: 992px) {
    .modal-lg {
      width: 600px !important;
      max-width: 600px !important;
    }
  }

  @media (min-width: 1200px) {
    .modal-lg {
      width: 600px !important;
      max-width: 600px !important;
    }
  }
</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
  <div class="page-inner py-5">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
      <div>
        <h2 class="text-white pb-2 fw-bold">Form Pendaftaran Pasien BPJS</h2>
        <h5 class="text-white op-7 mb-3">Transaksi Pencatatan Pendaftaran Seluruh Pasien RSIGM Sultan Agung</h5>
      </div>
    </div>
  </div>
</div>
<div class="page-inner mt--5">
  <div class="row mt--2">
    <div class="col-md-12">
      <div class="card full-height">
        <div class="card-body">
          <form class="m-form m-form--label-align-left- m-form--state-" id="form_pendaftaran" method="POST" action="{{ url('pendaftaran/create') }}">
            {{ csrf_field() }} {{ method_field('POST') }}
            <input type="hidden" name="pasienType" id="pasienType" value="pasien">
            <input type="hidden" value="true" name="isBpjs">
            <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist" style="padding-left: 20px;">
              <li class="nav-item" style="background-color: white;">
                <a class="nav-link active" id="pills-pasien-tab" data-toggle="pill" href="#pills-bpjs" role="tab" aria-controls="pills-profile" aria-selected="false">
                  <i class="icon-magnifier"></i>&nbsp;&nbsp; Pasien BPJS
                </a>
              </li>
              <li class="nav-item" style="background-color: white;">
                <a class="nav-link" id="pills-peserta-tab" data-toggle="pill" href="#pills-peserta-bpjs" role="tab" aria-controls="pills-profile" aria-selected="false">
                  <i class="icon-book-open"></i>&nbsp;&nbsp; Check Peserta BPJS
                </a>
              </li>
            </ul>
            <div class="tab-content mt-2 mb-3" id="pills-tabContent" style="border: 1px solid #ebedf2; margin-top: -24px !important; padding-top: 30px !important; padding-bottom: 10px !important;">
              <div class="tab-pane fade show active" id="pills-bpjs" role="tabpanel" aria-labelledby="pills-bpjs" style="min-height: 150px;">
                <!-- tab pasien BPJS -->
                @include('pages.pasien.form_pendaftaran_tab_pasien_bpjs')
                <hr>
                <div class="row">
                  <div class="col-md-6 col-12" id='field-pendaftaran-rawat'>
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Tipe Pasien</label>
                      <div class="col-md-8 p-0">
                        <input type="hidden" id="tipe" name="tipe" value="BPJS">
                        <div class="form-check" style="justify-content: left;">
                          <label class="form-radio-label">
                            <input class="form-radio-input" type="radio" id="tipe_pasien" name="tipe_pasien" value="Dewasa" checked onchange="showHidePenangguangJawab(this);">
                            <span class="form-radio-sign"> &nbsp;&nbsp;Dewasa</span>
                          </label>
                          <label class="form-radio-label">
                            <input class="form-radio-input" type="radio" id="tipe_pasien" name="tipe_pasien" value="Pediatric" onchange="showHidePenangguangJawab(this);">
                            <span class="form-radio-sign"> &nbsp;&nbsp;Pediatric</span>
                          </label>
                          <label class="form-radio-label">
                            <input class="form-radio-input" type="radio" id="tipe_pasien" name="tipe_pasien" value="Geriatri" onchange="showHidePenangguangJawab(this);">
                            <span class="form-radio-sign"> &nbsp;&nbsp;Geriatri</span>
                          </label>
                        </div>
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label class="col-md-4 label-control" style="text-align: left;">Keluhan Utama</label>
                      <div class="col-md-8 p-0">
                        <textarea id="keluhan" name="keluhan" rows="3" class="form-control input-full" placeholder="Keluhan Utama" style="height: 88px !important;"></textarea>
                        <div class="text-danger">* Keluhan Utama wajib diisi</div>
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label for="agama" class="col-md-4 col-form-label" style="text-align: left;">Pilihan Instalasi</label>
                      <div class="col-md-8 p-0">
                        <select id="instalasi_id" name="instalasi_id" class="form-control-sm select2" style="width: 100%">
                        @foreach ($instalasi as $instalasi)
                          <option value="{{ $instalasi->id }}">{{ $instalasi->nama }}</option>
                        @endforeach
                          </select>
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Pilihan Unit</label>
                      <div class="col-md-8 p-0">
                        <select id="rawat_jalan" name="unit_id" class="form-control-sm select2" style="width: 100%">
                          @foreach ($unitRawatJalan as $rawatJalanUnit)
                            <option value="{{ $rawatJalanUnit->id }}">{{ $rawatJalanUnit->unit }}</option>
                          @endforeach
                        </select>
                      </div>
                    </div>

                    <div class="form-group form-inline" id="option_dokter">
                      <label for="dokter_id" class="col-md-4 col-form-label" style="text-align: left;">Nama Dokter</label>
                      <div class="col-md-8 p-0">
                        <select id="dokter_id" name="dokter_id" class="form-control" style="width: 100%">
                        @foreach ($dokterList as $dokter)
                          <option value="{{ $dokter->id }}">{{ $dokter->name }}</option>
                        @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;"></label>
                      <div class="col-md-8 p-0">
                        <div class="form-check">
                          <label class="form-check-label float-left">
                            <input type="checkbox" id="oral_screening" name="oral_screening" class="form-check-input">
                            <span class="form-check-sign">Lakukan Oral Screening</span>
                          </label>
                        </div>
                      </div>
                    </div>

                    <div class="form-group form-inline form-check">
                      <div class="col-12 form-group" id="alert_oral_screening"></div>
                    </div>
                  </div>
                  <div class="col-md-6 col-12">
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Nama Penanggung Jawab</label>
                      <div class="col-md-8 p-0">
                        <input type="text" id="penanggung_jawab_nama" name="penanggung_jawab_nama" class="form-control input-full" value="" placeholder="Penanggung Jawab">
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Hubungan Dengan Pasien</label>
                      <div class="col-md-8 p-0">
                        <input type="text" id="penanggung_jawab_hubungan" name="penanggung_jawab_hubungan" class="form-control input-full" value="" placeholder="Hubungan Dengan Pasien">
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">KTP</label>
                      <div class="col-md-8 p-0">
                        <input type="text" id="penanggung_jawab_ktp" name="penanggung_jawab_ktp" class="form-control input-full" value="" placeholder="KTP">
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Umur</label>
                      <div class="col-md-8 p-0">
                        <input type="number" id="penanggung_jawab_umur" name="penanggung_jawab_umur" class="form-control input-full" value="0" placeholder="Umur">
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Pekerjaan</label>
                      <div class="col-md-8 p-0">
                        <input type="text" id="penanggung_jawab_pekerjaan" name="penanggung_jawab_pekerjaan" class="form-control input-full" value="" placeholder="Pekerjaan">
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label class="col-md-4 label-control" style="text-align: left;">Alamat</label>
                      <div class="col-md-8 p-0">
                        <textarea id="penanggung_jawab_alamat" name="penanggung_jawab_alamat" rows="3" class="form-control input-full" placeholder="Alamat" style="height: 88px !important;"></textarea>
                      </div>
                    </div>
                  </div>
                </div>
                <hr>
                <div class="row">
                  <div class="col-md-6 col-12">
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal SEP</label>
                      <div class="col-md-8 p-0">
                        <input type="text" id="tanggal_sep" name="tanggal_sep" class="form-control input-full tanggal" value="{{ date('d-m-Y')  }}" placeholder="Tanggal SEP">
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label for="agama" class="col-md-4 col-form-label" style="text-align: left;">Instalasi BPJS</label>
                      <div class="col-md-8 p-0">
                        <select id="kode_layanan" name="kode_layanan" class="form-control select2" style="width: 100%">
                          <option value="1">Rawat Inap</option>
                          <option value="2" selected>Rawat Jalan</option>
                        </select>
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Tujuan Kunjungan</label>
                      <div class="col-md-8 p-0">
                        <select id="tujuan_kunjungan" name="tujuan_kunjungan" class="form-control select2" style="width: 100%">
                          <option value="0" selected>Normal</option>
                          <option value="1">Prosedur</option>
                          <option value="2">Konsul Dokter</option>
                        </select>
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Assesment Pelayanan</label>
                      <div class="col-md-8 p-0">
                        <select id="assessment_pelayanan" name="assessment_pelayanan" class="form-control select2" style="width: 100%">
                          <option value="" selected>-- Pilih Assesment Pelayanan --</option>
                          <option value="1">Poli spesialis tidak tersedia pada hari sebelumnya</option>
                          <option value="2">Jam Poli telah berakhir pada hari sebelumnya</option>
                          <option value="3">Dokter Spesialis yang dimaksud tidak praktek pada hari sebelumnya</option>
                          <option value="4">Atas Instruksi RS</option>
                          <option value="5">Tujuan Kontrol</option>
                        </select>
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Flag Procedure</label>
                      <div class="col-md-8 p-0">
                        <select id="flagProcedure" name="flagProcedure" class="form-control select2" style="width: 100%">
                          <option value="" selected>-- Pilih Flag Prosedur --</option>
                          <option value="0">Prosedur Tidak Berkelanjutan</option>
                          <option value="1">Prosedur dan Terapi Berkelanjutan</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6 col-12">
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">No. Surat Kontrol</label>
                      <div class="col-md-8 p-0">
                        <input type="text" id="no_surat_kontrol" name="no_surat_kontrol" class="form-control input-full" placeholder="No. Surat Kontrol">
                        <input type="hidden" id="igd_type" name="igd_type" value="18" class="form-control input-full">
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">DPJP Surat Kontro</label>
                      <div class="col-md-8 form-inline p-0">
                        <button type="button" class="btn btn-sm mr-2" style="height: 42px; width: 42px; border: solid 1px grey;" onclick="getDpjpSuratKontrol();">
                          <i class="fas fa-sync-alt"></i>
                        </button>
                        <div style="width: calc(100% - 50px) !important;">
                          <input type="text" id="nama_dpjp_kontrol" name="nama_dpjp_kontrol" class="form-control input-full" placeholder="DPJP Surat Kontrol">
                          <input type="hidden" id="dpjp_kontrol" name="dpjp_kontrol" value="" class="form-control input-full">
                        </div>
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Diagnosa</label>
                      <div class="col-md-8 p-0">
                        <select id="diagnosa_bpjs" name="diagnosa_bpjs" class="form-control" style="width: 100%;">
                        </select>
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Poli Sesuai BPJS</label>
                      <div class="col-md-8 p-0">
                        <select id="poli_bpjs" name="poli_bpjs" class="form-control" style="width: 100%;">
                        </select>
                      </div>
                    </div>
                    <div class="form-group form-inline">
                      <label class="col-md-4 col-form-label" style="text-align: left;">DPJP Sesuai BPJS</label>
                      <div class="col-md-8 form-inline p-0">
                        <button id="btn-refresh-dpjp" type="button" class="btn btn-sm mr-2" style="height: 42px; width: 42px; border: solid 1px grey;">
                          <i class="fas fa-sync-alt"></i>
                        </button>
                        <div style="width: calc(100% - 50px) !important;">
                          <select id="dpjp_bpjs" name="dpjp_bpjs" class="form-group input-full select2 required" style="width: 100%;">
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class="form-group form-inline" style="display: none;">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Catatan</label>
                      <div class="col-md-8 p-0">
                        <input type="text" id="catatan_bpjs" name="catatan_bpjs" class="form-control input-full" placeholder="Catatan">
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="btn-group" style="margin: 20px;">
                      <button id="btn-batal" type="button" class="btn btn-lg btn-warning">Batal</button>
                      <button id="btn-simpan" type="button" class="btn btn-lg btn-success btn-info-klinik-integrasi">Simpan</button>
                    </div>
                  </div>
                </div>
              </div>

              <div class="tab-pane fade" id="pills-peserta-bpjs" role="tabpanel" aria-labelledby="pills-peserta-bpjs" style="min-height: 150px;">
                <!-- tab peserta BPJS -->
                @include('pages.pasien.form_pendaftaran_tab_peserta_bpjs')
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Detail Pasien -->
<div class="modal" id="modal-detail" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="width: auto;">
      <div id="header-modal" class="modal-header">
        <h4 class="modal-title" id="modal-title">Data Pasien Detail</h4>
      </div>
      <div class="modal-body" id="modal-body">
        <div class="row mb-5">
          <div class="col-md-6 col-12">
            <span class="no-rm"></span><br>
            <span class="tanggal-pendaftaran"></span><br>
            <span class="nomor-pendaftaran"></span><br>
            <span class="nama-pasien"></span><br>
          </div>
          <div class="col-md-6 col-12">
            <span class="umur"></span><br>
            <span class="kelamin"></span><br>
            <span class="status-nikah"></span>
            <br>
            <span class="telp"></span><br>
            <span class="alamat"> </span><br>
          </div>
        </div>
      </div>
      <div class="modal-footer text-center">
      </div>
    </div>
  </div>
</div>

<!-- Modal tambah provinsi -->
<div class="modal" id="provinsiModal" >
  <div class="modal-dialog" >
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h5 class="modal-title" id="modal-title">Tambah Data Provinsi</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
      </div>
      <div class="modal-body">
        <form id="form-tambahProvinsi" data-parsley-validate method="POST" action="{{ url('wilayah/addprovinsi') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <input id="id" name="id" type="hidden">
            <div class="form-group form-inline">
              <label class="col-md-4" for="provinsi">Provinsi</label>
                <input type="text" id="provinsi" name="provinsi" onkeyup="this.value = this.value.toUpperCase()" class="col-md-8 form-control input-full required"  data-parsley-errors-messages-disabled>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
        <button id="btn-simpanProvinsi" type="button" class="btn btn-success">Simpan</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal tambah kota -->
<div class="modal" id="kotaModal" >
  <div class="modal-dialog" >
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h5 class="modal-title" id="modal-title">Tambah Data Kota</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
      </div>
      <div class="modal-body">
        <form id="form-tambahKota" data-parsley-validate method="POST" action="{{ url('wilayah/addkota') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <input id="id" name="id" type="hidden">
            <div class="form-group form-inline">
              <label class="col-md-4" for="provinsi">Provinsi</label>
              <input type="hidden" id="provinsiKota" name="provinsiKota" class="col-md-8 form-control input-full"  data-parsley-errors-messages-disabled>
              <input type="text" readonly id="provinsiKotaNama" name="provinsiKotaNama" class="col-md-8 form-control input-full"  data-parsley-errors-messages-disabled>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4" for="kota">Kota</label>
                <input type="text" id="kota" name="kota" onkeyup="this.value = this.value.toUpperCase()" class="col-md-8 form-control input-full" data-parsley-errors-messages-disabled>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
        <button id="btn-simpanKota" type="button" class="btn btn-success">Simpan</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal tambah kecamatan -->
<div class="modal" id="kecamatanModal" >
  <div class="modal-dialog" >
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h5 class="modal-title" id="modal-title">Tambah Data Kecamatan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
      </div>
      <div class="modal-body">
        <form id="form-tambahKecamatan" data-parsley-validate method="POST" action="{{ url('wilayah/addkecamatan') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <input id="id" name="id" type="hidden">
            <div class="form-group form-inline">
              <label class="col-md-4" for="provinsi">Provinsi</label>
                <input type="text" readonly id="provinsiKotaNama2" name="provinsiKotaNama2" class="col-md-8 form-control input-full required" data-parsley-errors-messages-disabled>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4" for="kota">Kota</label>
                <input type="hidden" readonly id="kotaKecamatan" name="kotaKecamatan" class="col-md-8 form-control input-full required" data-parsley-errors-messages-disabled>
                <input type="text" readonly id="kotaKecamatanNama" name="kotaKecamatanNama" class="col-md-8 form-control input-full required" data-parsley-errors-messages-disabled>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4" for="kecamatan">Kecamatan</label>
                <input type="text" id="kecamatan" name="kecamatan" onkeyup="this.value = this.value.toUpperCase()" class="col-md-8 form-control input-full required" data-parsley-errors-messages-disabled>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
        <button id="btn-simpanKecamatan" type="button" class="btn btn-success">Simpan</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal tambah kelurahan -->
<div class="modal" id="kelurahanModal" >
  <div class="modal-dialog" >
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h5 class="modal-title" id="modal-title">Tambah Data Kelurahan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
      </div>
      <div class="modal-body">
        <form id="form-tambahKelurahan" data-parsley-validate method="POST" action="{{ url('wilayah/addkelurahan') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <input id="id" name="id" type="hidden">
            <div class="form-group form-inline">
              <label class="col-md-4" for="provinsi">Provinsi</label>
                <input type="text" readonly id="provinsiKotaNama3" name="provinsiKotaNama3" class="col-md-8 form-control input-full required" data-parsley-errors-messages-disabled>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4" for="kota">Kota</label>
                <input type="text" readonly id="kotaKecamatanNama2" name="kotaKecamatanNama2" class="col-md-8 form-control input-full required" data-parsley-errors-messages-disabled>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4" for="kecamatan">Kecamatan</label>
                <input type="hidden" readonly id="kecamatanKelurahan" name="kecamatanKelurahan" value="1101010" class="col-md-8 form-control input-full required" required data-parsley-errors-messages-disabled>
                <input type="text" readonly id="kecamatanKelurahanNama" name="kecamatanKelurahanNama" value="1101010" class="col-md-8 form-control input-full required" required data-parsley-errors-messages-disabled>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4" for="kelurahan">Kelurahan</label>
                <input type="text" id="kelurahan" name="kelurahan" onkeyup="this.value = this.value.toUpperCase()" class="col-md-8 form-control input-full required" data-parsley-errors-messages-disabled>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
        <button id="btn-simpanKelurahan" type="button" class="btn btn-success">Simpan</button>
      </div>
    </div>
  </div>
</div>

@endsection
@push('javascript')
<script type="text/javascript">

  $('#btn-simpanProvinsi').on('click', function(){
    if ($('#form-tambahProvinsi').parsley().validate() == true) {
      $('#overlay').show();
      $('#form-tambahProvinsi').ajaxForm({
        success: function (response) {
          if(response.status == true) {
            swal({
              title: response.message,
              type: 'success',
              icon: 'success'
            });
            $('#form-tambahProvinsi')[0].reset();
            $('#provinsiModal').modal('hide');
          } else {
            swal({
              title: response.message,
              type: 'error',
              icon: 'error'
            });
          }
          $('#overlay').hide();
        },
        error: function (jqXHR, textStatus, errorThrown) {
          if (jqXHR.status == 422) {
            swal({
              title: jqXHR.responseJSON.message,
              text: Object.values(jqXHR.responseJSON.errors).map(
                error => error[0]).join('\n'),
              type: 'error',
              icon: 'error'
            });
          }
          $('#overlay').hide();
        }
      }).submit();
    }
  });

  $('#btn-simpanKota').on('click', function(){
    if ($('#form-tambahKota').parsley().validate() == true) {
      $('#overlay').show();
      $('#form-tambahKota').ajaxForm({
        success: function (response) {
          if(response.status == true) {
            swal({
              title: response.message,
              type: 'success',
              icon: 'success'
            });
            $('#form-tambahKota')[0].reset();
            $('#kotaModal').modal('hide');
          } else {
            swal({
              title: response.message,
              type: 'error',
              icon: 'error'
            });
          }
          $('#overlay').hide();
        },
        error: function (jqXHR, textStatus, errorThrown) {
          if (jqXHR.status == 422) {
            swal({
              title: jqXHR.responseJSON.message,
              text: Object.values(jqXHR.responseJSON.errors).map(
                error => error[0]).join('\n'),
              type: 'error',
              icon: 'error'
            });
          }
          $('#overlay').hide();
        }
      }).submit();
    }
  });

  $('#btn-simpanKecamatan').on('click', function(){
    if ($('#form-tambahKecamatan').parsley().validate() == true) {
      $('#overlay').show();
      $('#form-tambahKecamatan').ajaxForm({
        success: function (response) {
          if(response.status == true) {
            swal({
              title: response.message,
              type: 'success',
              icon: 'success'
            });
            $('#form-tambahKecamatan')[0].reset();
            $('#kecamatanModal').modal('hide');
          } else {
            swal({
              title: response.message,
              type: 'error',
              icon: 'error'
            });
          }
          $('#overlay').hide();
        },
        error: function (jqXHR, textStatus, errorThrown) {
          if (jqXHR.status == 422) {
            swal({
              title: jqXHR.responseJSON.message,
              text: Object.values(jqXHR.responseJSON.errors).map(
                error => error[0]).join('\n'),
              type: 'error',
              icon: 'error'
            });
          }
          $('#overlay').hide();
        }
      }).submit();
    }
  });

  $('#btn-simpanKelurahan').on('click', function(){
    if ($('#form-tambahKelurahan').parsley().validate() == true) {
      $('#overlay').show();
      $('#form-tambahKelurahan').ajaxForm({
        success: function (response) {
          if(response.status == true) {
            swal({
              title: response.message,
              type: 'success',
              icon: 'success'
            });
            $('#form-tambahKelurahan')[0].reset();
            $('#kelurahanModal').modal('hide');
          } else {
            swal({
              title: response.message,
              type: 'error',
              icon: 'error'
            });
          }
          $('#overlay').hide();
        },
        error: function (jqXHR, textStatus, errorThrown) {
          if (jqXHR.status == 422) {
            swal({
              title: jqXHR.responseJSON.message,
              text: Object.values(jqXHR.responseJSON.errors).map(
                error => error[0]).join('\n'),
              type: 'error',
              icon: 'error'
            });
          }
          $('#overlay').hide();
        }
      }).submit();
    }
  });

  $('#btn-tambahProvinsi').on('click', function () {
    $('#header-modal').css('background-color', '#31CE36');
    $('#header-modal').css('color', '#fff');
    $('#modal-title').html('Tambah Provinsi');
    $('#form-tambahProvinsi')[0].reset();
    $('#form-tambahProvinsi').parsley().validate();
    $('#provinsiModal').modal('show');
  });

  $('#btn-tambahKota').on('click', function () {
    $('#header-modal').css('background-color', '#31CE36');
    $('#header-modal').css('color', '#fff');
    $('#modal-title').html('Tambah Kota');
    $('#form-tambahKota')[0].reset();
    var data = $('#provinsi_id').select2('data')
    if(data.length > 0){
      $('#provinsiKota').val(data[0].id);
      $('#provinsiKotaNama').val(data[0].text);
      $('#form-tambahKota').parsley().validate();
      $('#kotaModal').modal('show');
    } else {
      swal({
        title: "Silakan Pilih Provinsi Dulu",
        type: 'error',
        icon: 'error',
      });
    }
  });

  $('#btn-tambahKecamatan').on('click', function () {
    $('#header-modal').css('background-color', '#31CE36');
    $('#header-modal').css('color', '#fff');
    $('#modal-title').html('Tambah Kecamatan');
    $('#form-tambahKecamatan')[0].reset();
    var data = $('#provinsi_id').select2('data')
    var data2 = $('#kota_id').select2('data')
    if (data.length > 0 && data2.length > 0){
      $('#provinsiKotaNama2').val(data[0].text);
      $('#kotaKecamatan').val(data2[0].id);
      $('#kotaKecamatanNama').val(data2[0].text);
      $('#form-tambahKecamatan').parsley().validate();
      $('#kecamatanModal').modal('show');
    }  else {
      swal({
        title: "Silakan pilih provinsi dan kota dulu",
        type: 'error',
        icon: 'error',
      });
    }
  });

  $('#btn-tambahKelurahan').on('click', function () {
    $('#header-modal').css('background-color', '#31CE36');
    $('#header-modal').css('color', '#fff');
    $('#modal-title').html('Tambah Kelurahan');
    $('#form-tambahKelurahan')[0].reset();
    var data = $('#provinsi_id').select2('data')
    var data2 = $('#kota_id').select2('data')
    var data3 = $('#kecamatan_id').select2('data')
    if (data.length > 0 && data2.length > 0 && data3.length > 0){
      $('#provinsiKotaNama3').val(data[0].text);
      $('#kotaKecamatanNama2').val(data2[0].text);
      $('#kecamatanKelurahan').val(data3[0].id);
      $('#kecamatanKelurahanNama').val(data3[0].text);
      $('#form-tambahKelurahan').parsley().validate();
      $('#kelurahanModal').modal('show');
    } else {
      swal({
        title: "Silakan pilih provinsi, kota, dan kecamatan dulu",
        type: 'error',
        icon: 'error',
      });
    }
  });

  $('.tanggal').datepicker({
    format: "dd-mm-yyyy",
    autoclose: true
  });

  $('.select2').select2({
    minimumResultsForSearch: Infinity
  });

  $('#btn-simpan').on('click', function () {
      swal({
        title: "Simpan data pendaftaran?",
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
              var dataForm = $("#form_pendaftaran").serialize();
              $.ajax({
                  headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  },
                  url: "{{ url('pendaftaran/create') }}",
                  type: "post",
                  data: dataForm,
                  success: function (response) {
                      if (response.status == true) {
                        $('#overlay').hide();
                        function getAge(dateString) {
                          var today = new Date();
                          var birthDate = new Date(dateString);
                          var age = today.getFullYear() - birthDate.getFullYear();
                          var m = today.getMonth() - birthDate.getMonth();
                          if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                            age--;
                          }
                          return age;
                        }

                        var no_pendaftaran = response.data.nomor_pendaftaran.slice(7,11);
                        var tahun = response.data.created_at.slice(0, 4);
                        var bulan = response.data.created_at.slice(5, 7);
                        var hari = response.data.created_at.slice(8, 10);
                        var tgl_pendaftaran = hari + "-" + bulan + "-" + tahun;
                        var alamat = response.data.pasien.alamat;
                        var alergi = response.data.pasien.alergi;

                        var jenis_kelamin = response.data.pasien.kelamin;
                        var icon_jenis_kelamin = "";
                        if (jenis_kelamin == "Laki-laki") {
                          icon_jenis_kelamin = "<i class='icon-symbol-male'> </i> &nbsp;&nbsp;";
                        } else {
                          icon_jenis_kelamin = "<i class='icon-symbol-female'> </i> &nbsp;&nbsp;";
                        }
                        var kelurahan_id = response.data.pasien.kelurahan_id;
                        var kelurahan = response.data.pasien.kelurahan_nama;
                        var kecamatan = response.data.pasien.kecamatan_nama;
                        var kota = response.data.pasien.kota_nama;
                        var provinsi = response.data.pasien.provinsi_nama;
                        var status_menikah = response.data.pasien.status_pernikahan;
                        var icon_nikah = "";
                        if (status_menikah == "Belum Menikah") {
                          icon_nikah = "<i class='flaticon-like-1'> </i> &nbsp;&nbsp;";
                        } else {
                          icon_nikah = "<i class='fas fa-heart' style='color: red;'> </i> &nbsp;&nbsp;";
                        }

                        $('.nomor-pendaftaran').html("<i class='fas fa-list-ol'></i>  &nbsp;&nbsp;" +no_pendaftaran);
                        $('.tanggal-pendaftaran').html("<i class='icon-calendar'></i> &nbsp;&nbsp;" +tgl_pendaftaran);
                        $('.no-rm').html("<strong> <i class='icon-notebook'></i>&nbsp;&nbsp;" +response.data.pasien.nomor_rm + "</strong>");
                        $('.nama-pasien').html("<i class='icon-user'></i> &nbsp;&nbsp;" + response.data.pasien.nama);
                        $('.umur').html("<i class='icon-present'></i> &nbsp;&nbsp;" + getAge(response.data.pasien.tanggal_lahir) + " tahun");
                        $('.kelamin').html(icon_jenis_kelamin + "" + response.data.pasien.kelamin);
                        $('.status-nikah').html(icon_nikah + "" + response.data.pasien.status_pernikahan);
                        $('.telp').html("<i class='icon-phone'></i> &nbsp;&nbsp;" + response.data.pasien.telp);

                        var isradiologi = (response.data.instalasi_id == 5) ? 'cetakformulirRadiologi' : 'cetakformulir';

                          if(kecamatan){
                            $(".alamat").html(
                              "<i class='icon-map'></i> &nbsp;&nbsp;" +
                              alamat + ", " + kelurahan + ", " +
                              kecamatan + ", " + kota + ", " + provinsi
                            );
                          }else{
                              $.ajax({
                                url: '{{ url("wilayah/get") }}',
                                type: "GET",
                                dataType: "json",
                                data: {
                                  id: kelurahan_id
                                },
                                success: function (data) {
                                  $(".alamat").html(
                                    "<i class='icon-map'></i> &nbsp;&nbsp;" +
                                    alamat +
                                    ", " +
                                    data.wilayah.kelurahan +
                                    ", " +
                                    data.wilayah.kecamatan +
                                    ", " +
                                    data.wilayah.kota +
                                    ", " +
                                    data.wilayah.provinsi
                                  );
                                },
                                fail: function () {
                                  $(".alamat").html(
                                    "Alamat belum ditentukan");
                                }
                              });
                          }

                          $('.modal-footer').html("<div class='btn-group'> " +
                              "<a href='/bpjsService/printSep/" + response.data.noSep +"' class='btn btn-primary ml-auto' target='_blank'>" +
                                "<i class='icon-printer'> </i>&nbsp;&nbsp;Cetak SEP</a>" +
                              "<a href='/pendaftaran/cetaklabel/" + response.data.pasien.id +"' class='btn btn-info ml-auto' target='_blank'>" +
                                "<i class='icon-printer'> </i>&nbsp;&nbsp;Cetak Label</a>" +
                              "<a href='/pendaftaran/cetakkartu/" + response.data.pasien.id +"' class='btn btn-success' target='_blank'>" +
                                "<i class='icon-printer'> </i>&nbsp;&nbsp;Cetak Kartu</a>" +
                              "<a href='/pendaftaran/"+ isradiologi + "/" + response.data.id + "' class='btn btn-warning' target='_blank'>" +
                                "<i class='icon-printer'> </i>&nbsp;&nbsp;Cetak Formulir</a>" +
                              "<a onclick='window.location.reload()' class='btn btn-danger mr-auto'>" +
                                "<i class='icon-action-undo'></i>&nbsp;&nbsp;Kembali</a>" +
                              "</div>");

                          $('#modal-detail').modal({
                              backdrop: 'static',
                              keyboard: false
                          }, 'show');
                          if ($('#pills-home-tab').hasClass("active")) {
                              window.open("{{ url('pendaftaran') }}/" + isradiologi + "/" + response.data.id);
                          } else {
                              window.open("{{ url('pendaftaran/cetaknorm') }}/" + response.data.id);
                          }
                      } else {
                          $('#overlay').hide();
                          swal({
                              title: response.message,
                              text: response.note,
                              type: 'error',
                              icon: 'error',
                          });
                      }
                  },
                  error: function (jqXHR, textStatus, errorThrown) {
                      if (jqXHR.status == 422) {
                          $('#overlay').hide();
                          swal({
                              title: jqXHR.responseJSON.message,
                              text: Object.values(jqXHR.responseJSON.errors).map(
                                  error => error[0]).join('\n'),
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

    function alertOralScreening() {
        var alertMessage = '';
        if ($('#instalasi_id').val() != 1 && $('#instalasi_id').val() != null) {
            if ($('#pasien_id').val() != null) {
                $.ajax({
                    url: "{{ url('pendaftaran/getLastRiwayatPasien?id=') }}" + $('#pasien_id').val(),
                    type: "get",
                    success: function (response) {
                        if (response.status == false) {
                            if (response.data == null) {
                                alertMessage =
                                    '<div class="alert alert-warning" role="alert" style="width: 100%;"> ' +
                                    '<span data-notify="icon" class="fa fa-bell"></span>' +
                                    '<strong style="padding-left: 40px;">Pasien belum melakukan Oral Screening.</strong>' +
                                    '</div>';
                                $('#oral_screening').attr('checked', 'checked');
                            } else {
                                alertMessage =
                                '<div class="alert alert-warning" role="alert" style="width: 100%;"> ' +
                                '<span data-notify="icon" class="fa fa-bell"></span>' +
                                '<strong style="padding-left: 40px;">Oral Screening sudah lebih dari 3 bulan, perlu dilakukan ulang.' +
                                    '<p style="padding-left:40px;">Terakhir : ' +
                                create_tanggal_indo(response.data['datetime']) + '</strong>' +
                                '</div>';
                                $('#oral_screening').attr('checked', 'checked');
                            }

                            $('#alert_oral_screening').html(alertMessage);
                        } else {
                            alertMessage =
                                '<div class="alert alert-success" role="alert" style="width: 100%;"> ' +
                                '<span data-notify="icon" class="fas fa-check"></span>' +
                                '<strong style="padding-left: 40px;">Pasien terakhir melakukan Oral Screening'+
                                    '<p style="padding-left:40px;">tanggal : ' +
                                create_tanggal_indo(response.data['datetime']) + '</strong>' +
                                '</div>';
                            $('#alert_oral_screening').html(alertMessage);
                            $('#oral_screening').removeAttr('checked');
                        }
                    }
                });
            } else {
                alertMessage =  '<div class="m-alert m-alert--icon alert alert-warning" role="alert" style="width: 100%;"> ' +
                                '<div class="m-alert__icon">' +
                                '<i class="la la-warning"></i>' +
                                '</div>' +
                                '<div class="m-alert__text">' +
                                '<strong>Pasien Baru harus melakukan Oral Screening !</strong>' +
                                '</div>' +
                                '</div>';
                $('#alert_oral_screening').html(alertMessage);
                $('#oral_screening').attr('checked', 'checked');
            }
        }
    }

    $('#btn-batal').on('click', function () {
      location.reload();
    });

    function writeInformationPasien() {
        if ($('#pasien_id').val() != null) {
            $.ajax({
                url: $('#source-get-data-pasien').val() + $('#pasien_id').val(),
                type: "get",
                success: function (response) {
                  console.log(response.telp);
                    var informasi1 = '<b>' + response.nama + '</b><br>' +
                        response.alamat + '<br>' +
                        ((response.agama) ? response.agama + '<br>' : '') +
                        ((response.golongan_darah) ? 'Gol. Darah : ' + (response.golongan_darah ?? '-') : '') + '<br>';
                    var informasi2 = create_tanggal_indo(response.tanggal_lahir) + '<br>' +
                        response.kelamin + '<br>' +
                        ((response.status_pernikahan) ? response.status_pernikahan + '<br>' : '') +
                        ((response.telp) ? response.telp : response.telepon) + '<br>' +
                        ((response.alergi) ? 'Alergi : ' + (response.alergi ?? '-') : '');
                    $('#informasi1').html(informasi1);
                    $('#informasi2').html(informasi2);
                }
            });
        } else {
            var informasi1 = '<br>' + $('#nama').val() + '</br> (Pasien Baru)<br>' +
                $('#alamat').val() + '<br>' +
                $('#agama').val() + '<br>' +
                'Gol. Darah : ' + $('#golongan_darah').val() + '<br>';
            var informasi2 = $('#tanggal_lahir').val() + '<br>' +
                $('#kelamin').val() + '<br>' +
                $('#status_pernikahan').val() + '<br>' +
                $('#telp').val() + '<br>' +
                'Alergi : ' + $('#alergi').val();
            $('#informasi1').html(informasi1);
            $('#informasi2').html(informasi2);
        }
    }

    $('#pills-profile-tab').click(function(){
        $('#informasi1').empty();
        $('#informasi2').empty();
    });

    $('#provinsi_id').select2({
        ajax: {
            url: '{{ url("wilayah/provinsi") }}',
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
        placeholder: '-- Pilih Provinsi --',
        minimumInputLength: 0,
        templateResult: formatRepoWilayahProvinsi,
        templateSelection: formatRepoSelection
    }).on('change', function () {
      var data = $(this).find('option:selected').text();
      $('#provinsi_nama').val(data);
    });

    function formatRepoWilayahProvinsi(repo) {
        if (repo.loading) {
            return repo.text;
        }

        var $container = $(
            "<div class='select2-result-repository clearfix'>" +
            "<div class='select2-result-repository__meta'>" +
            "<div id='provinsi_nama' class='select2-result-repository__title' style='font-weight: bold;'></div>" +
            "</div>" +
            "</div>" +
            "</div>"
        );

        $container.find(".select2-result-repository__title").text(repo.nama);

        return $container;
    }

    $('#kota_id').select2({
        ajax: {
            url: '{{ url("wilayah/kota") }}',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                return {
                    q: params.term, // search term
                    provinsi_id: $('#provinsi_id').val(),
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
        placeholder: '-- Pilih Kota --',
        minimumInputLength: 0,
        templateResult: formatRepoWilayahKota,
        templateSelection: formatRepoSelection
    }).on('change', function () {
      var data = $(this).find('option:selected').text();
      $('#kota_nama').val(data);
    });

    function formatRepoWilayahKota(repo) {
        if (repo.loading) {
            return repo.text;
        }

        var $container = $(
            "<div class='select2-result-repository clearfix'>" +
            "<div class='select2-result-repository__meta'>" +
            "<div id='kota_nama' class='select2-result-repository__title' style='font-weight: bold;'></div>" +
            "<div class='select2-result-repository__address'><i class='icon-map'></i> </div>" +
            "</div>" +
            "</div>" +
            "</div>"
        );

        $container.find(".select2-result-repository__title").text(repo.nama);
        $container.find(".select2-result-repository__address").append('PROVINSI : ' + repo.wilayah_provinsi.nama);

        return $container;
    }

    $('#kecamatan_id').select2({
        ajax: {
            url: '{{ url("wilayah/kecamatan") }}',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                return {
                    q: params.term, // search term
                    provinsi_id: $('#provinsi_id').val(),
                    kota_id: $('#kota_id').val(),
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
        placeholder: '-- Pilih Kecamatan --',
        minimumInputLength: 0,
        templateResult: formatRepoWilayahKecamatan,
        templateSelection: formatRepoSelection
    }).on('change', function () {
      var data = $(this).find('option:selected').text();
      $('#kecamatan_nama').val(data);
    });

    function formatRepoWilayahKecamatan(repo) {
        if (repo.loading) {
            return repo.text;
        }

        var $container = $(
            "<div class='select2-result-repository clearfix'>" +
            "<div class='select2-result-repository__meta'>" +
            "<div id='kecamatan_id' class='select2-result-repository__title' style='font-weight: bold;'></div>" +
            "<div class='select2-result-repository__address'><i class='icon-map'></i> </div>" +
            "<div class='select2-result-repository__birthday'><i class='icon-present'></i> </div>" +
            "</div>" +
            "</div>" +
            "</div>"
        );

        $container.find(".select2-result-repository__title").text(repo.nama);
        $container.find(".select2-result-repository__address").append('PROVINSI : ' + repo.wilayah_kota.wilayah_provinsi
            .nama);
        $container.find(".select2-result-repository__birthday").append('KOTA : ' + repo.wilayah_kota.nama);

        return $container;
    }

    $('#kelurahan_id').select2({
        ajax: {
            url: '{{ url("wilayah/kelurahan") }}',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                return {
                    q: params.term, // search term
                    provinsi_id: $('#provinsi_id').val(),
                    kota_id: $('#kota_id').val(),
                    kecamatan_id: $('#kecamatan_id').val(),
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
        placeholder: '-- Pilih Kelurahan --',
        minimumInputLength: 0,
        templateResult: formatRepoWilayahKelurahan,
        templateSelection: formatRepoSelection
    }).on('change', function() {
        var data = $(this).find('option:selected').text();
        $('#kelurahan_nama').val(data);
    });

    function formatRepoWilayahKelurahan(repo) {
        if (repo.loading) {
            return repo.text;
        }

        var $container = $(
            "<div class='select2-result-repository clearfix'>" +
            "<div class='select2-result-repository__meta'>" +
            "<div id='kelurahan_nama' class='select2-result-repository__title' style='font-weight: bold;'></div>" +
            "<div class='select2-result-repository__address'><i class='icon-map'></i> </div>" +
            "<div class='select2-result-repository__birthday'><i class='icon-present'></i> </div>" +
            "<div class='select2-result-repository__phone'><i class='icon-note'></i> </div>" +
            "</div>" +
            "</div>" +
            "</div>"
        );

        $container.find(".select2-result-repository__title").text(repo.nama);
        $container.find(".select2-result-repository__address").append('PROVINSI : ' + repo.wilayah_kecamatan
            .wilayah_kota.wilayah_provinsi.nama);
        $container.find(".select2-result-repository__birthday").append('KOTA : ' + repo.wilayah_kecamatan.wilayah_kota
            .nama);
        $container.find(".select2-result-repository__phone").append('KECAMATAN : ' + repo.wilayah_kecamatan.nama);

        return $container;
    }

    function formatRepoSelection(repo) {
        return repo.nama || repo.nama;
    }

    function showHidePenangguangJawab(a) {
        if ($(a).val() == 'Pediatric') {
            $('.penanggung_jawab_form').show();
        } else {
            $('.penanggung_jawab_form').hide();
        }
    }

    $('#faskes_bpjs').select2({
      ajax: {
        url: '{{ action("BpjsReferensiController@getFaskes") }}',
        dataType: 'json',
        delay: 250,
        data: function (params) {
          return {
            q: params.term,
            page: 100
          };
        },
        processResults: function (data) {
          return {
            results: data.items
          };
        },
        cache: true
      },
      placeholder: '-- Pilih Faskes --',
      minimumInputLength: 3
    });

    $('#diagnosa_bpjs').select2({
      ajax: {
        url: '{{ action("BpjsReferensiController@getDiagnosa") }}',
        dataType: 'json',
        delay: 250,
        data: function (params) {
          return {
            q: params.term,
            page: 100
          };
        },
        processResults: function (data) {
          return {
            results: data.items
          };
        },
        cache: true
      },
      placeholder: '-- Pilih Diagnosa --',
      minimumInputLength: 3
    });

    $('#poli_bpjs').select2({
      ajax: {
        url: '{{ action("BpjsReferensiController@getPoli") }}',
        dataType: 'json',
        delay: 250,
        data: function (params) {
          return {
            q: params.term,
            page: 100
          };
        },
        processResults: function (data) {
          return {
            results: data.items
          };
        },
        cache: true
      },
      placeholder: '-- Pilih Poli --',
      minimumInputLength: 3
    });

    $('#dokter_id').select2({
        placeholder:{
          text: '-- Pilih Dokter --',
          allowClear: true
        }
      });

    $('#dokter_id').val(null).trigger('change');

    $('#poli_bpjs').on('change', function() {
      var tanggal = new Date;
      $.ajax({
        type: 'ajax',
        method: 'GET',
        url: '{{ url("/bpjsService/cariDpjpPoli") }}',
        data: {
          'tglSep': tanggal.toLocaleString('sv').substr(0, 10),
          'poli_bpjs': $('#poli_bpjs').val()
        },
        async: true,
        success: function (response) {
          if (response.code==200) {
            var addOption;
            for (let index = 0; index < response.data.list.length; index++) {
              addOption = addOption + '<option value="' + response.data.list[index].kode + '">' + response.data.list[index].nama + '</option>';
            }
            $('#dpjp_bpjs').html(addOption);
          } else {
            console.log("DPJP tidak ditemukan.");
          }
        },
        error: function () {
          console.log("Error get DPJP");
        }
      });
    });

    function getDpjpSuratKontrol() {
      var tanggal = new Date;
      $.ajax({
        type: 'ajax',
        method: 'GET',
        url: '{{ action("BpjsVclaimRencanaKontrolController@dataDetail") }}',
        data: {
          'noSuratKontrol': $('#no_surat_kontrol').val()
        },
        async: true,
        success: function (response) {
          $('#dpjp_kontrol').val(response.data.kodeDokterPembuat);
          $('#nama_dpjp_kontrol').val(response.data.namaDokterPembuat);
        },
        error: function () {
          console.log("Error get DPJP");
        }
      });
    };
</script>
@endpush
