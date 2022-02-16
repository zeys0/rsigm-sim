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
        <h2 class="text-white pb-2 fw-bold">Form Pendaftaran Pasien {{ ($id==1 ? 'IGD' : ($id==2 ? 'Rawat Jalan' : ($id==3 ? 'Rawat Inap' : ($id==4 ? 'Klinik Integrasi' : ($id==5 ? 'Luar': ''))))) }}</h2>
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
            <!-- form pendaftaran klinik integrasi -->
            <div class="mt-2 mb-3 info-klinik-integrasi" id="field-pendaftaran-klinik-integrasi" style="display: none;">
              <div style="border: 1px solid #ebedf2;  padding-top: 10px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group form-inline info-klinik-integrasi">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Mahasiswa</label>
                      <div class="col-md-8 p-0">
                        <select id="mahasiswa_id" name="mahasiswa_id" class="form-group input-full required select2 info-klinik-integrasi" style="width: 100%;">
                        </select>
                      </div>
                    </div>
                    <div class="form-group form-inline info-klinik-integrasi">
                      <label class="col-md-12 col-form-label" style="text-align: left;">
                        <span id="infoMahasiswa" style="width:100%"></span>
                      </label>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group form-inline info-klinik-integrasi">
                      <label class="col-md-4 col-form-label" style="text-align: left;">Supervisor</label>
                      <div class="col-md-8 p-0">
                        <select id="supervisor_id" name="supervisor_id" class="form-group input-full select2 info-klinik-integrasi" style="width: 100%;">
                        </select>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="info-detail-pasien" id="field-pendaftaran" style="display: none;">
              <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist" style="padding-left: 20px;">
                <li class="nav-item" style="background-color: white;">
                  <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">
                    <i class="icon-user-follow"></i> Pasien Baru
                  </a>
                </li>
                <li class="nav-item" style="background-color: white;">
                  <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">
                    <i class="icon-user"></i> Pasien Lama
                  </a>
                </li>
                <li class="nav-item" style="background-color: white;">
                  <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-bpjs" role="tab" aria-controls="pills-profile" aria-selected="false">
                    <i class="icon-user"></i> Pasien BPJS
                  </a>
                </li>
              </ul>
              <div class="tab-content mt-2 mb-3" id="pills-tabContent" style="border: 1px solid #ebedf2; margin-top: -24px !important; padding-top: 30px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                <!-- tab pasien baru -->
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                  @if($id == 5)
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Nama Pasien</label>
                        <div class="col-md-8 p-0">
                          <input type="text" id="nama" name="nama" class="form-control input-full" value="" placeholder="Nama Pasien">
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">KTP</label>
                        <div class="col-md-8 p-0">
                          <div class="input-icon" id="identitas-ktp-luar">
                            <input type="text" id="ktp_luar" name="ktp" class="form-control input-full" placeholder="33221803********" value="">
                            <span id="ktp_luar_icon" class="input-icon-addon"></span>
                          </div>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Lahir</label>
                        <div class="col-md-8 p-0">
                          <input type="text" id="tanggal_lahir" name="tanggal_lahir" class="form-control input-full tanggal" placeholder="Tanggal Lahir" value="{{ date('d-m-Y') }}" onchange="getUmur(this);">
                          <span id="informasi_umur" style="font-weight: bold; color: green;">Umur : 0 Tahun.</span>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Kelamin</label>
                        <div class="col-md-8 p-0">
                          <div class="form-check" style="justify-content: left;">
                            <label class="form-radio-label">
                              <input class="form-radio-input" type="radio" id="kelamin" name="kelamin" value="Laki-laki">
                              <span class="form-radio-sign"> &nbsp;&nbsp;Laki-laki</span>
                            </label>
                            <label class="form-radio-label">
                              <input class="form-radio-input" type="radio" id="kelamin" name="kelamin" value="Perempuan">
                              <span class="form-radio-sign"> &nbsp;&nbsp;Perempuan</span>
                            </label>
                          </div>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
                        <div class="col-md-8 p-0">
                          <input type="text" id="telp" name="telp" class="form-control input-full" placeholder="081234******" value="" required>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Alamat</label>
                        <div class="col-md-8 p-0">
                          <textarea id="alamat" name="alamat" rows="2" class="form-control input-full" placeholder="Jalan Kaligawe Raya No 4"></textarea>
                        </div>
                      </div>
                    </div>
                  </div>
                  @else
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Nomor RM</label>
                        <div class="col-md-8 p-0">
                          <input type="text" id="nomor_rm" name="nomor_rm" class="form-control input-full" value="-- Auto --" disabled="disabled" placeholder="Nomor RM">
                        </div>
                      </div>

                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Nama Pasien</label>
                        <div class="col-md-8 p-0">
                          <input type="text" id="nama" name="nama" class="form-control input-full" value="" placeholder="Nama Pasien">
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Pasien</label>
                        <div class="col-md-8 p-0">
                          <select id="pasien_jenis_id" name="pasien_jenis_id" class="form-group input-full required select2" style="width: 100%;">
                            @foreach($dataPasienJenis as $pasienJenis)
                              <option value="{{ $pasienJenis->id }}">{{ $pasienJenis->nama_pasien_jenis }}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <div class="col-md-4" style="padding-left: 10px; padding-right: 10px;">
                          <select id="identitas" class="input-full" style="height: 42px; color: #495057; font-weight: bold; border: transparent;" onChange="identitasOption();">
                            <option value="KTP" selected>KTP</option>
                            <option value="SIM">SIM</option>
                            <option value="Passport">Passport</option>
                          </select>
                        </div>
                        <div class="col-md-8 p-0">
                          <div class="input-icon" id="identitas-ktp">
                            <input type="pokok" id="ktp" name="ktp" class="form-control input-full" placeholder="33221803********" value="">
                            <span id="ktp_icon" class="input-icon-addon"></span>
                          </div>
                          <div class="input-icon" id="identitas-sim">
                            <input type="text" id="sim" name="sim" class="form-control input-full" placeholder="970214******" value="">
                            <span id="sim_icon" class="input-icon-addon"></span>
                          </div>
                          <div class="input-icon" id="identitas-passport">
                            <input type="text" id="passport" name="passport" class="form-control input-full" placeholder="A456****" value="">
                            <span id="passport_icon" class="input-icon-addon"></span>
                          </div>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Kelamin</label>
                        <div class="col-md-8 p-0">
                          <div class="form-check" style="justify-content: left;">
                            <label class="form-radio-label">
                              <input class="form-radio-input" type="radio" id="kelamin" name="kelamin" value="Laki-laki">
                              <span class="form-radio-sign"> &nbsp;&nbsp;Laki-laki</span>
                            </label>
                            <label class="form-radio-label">
                              <input class="form-radio-input" type="radio" id="kelamin" name="kelamin" value="Perempuan">
                              <span class="form-radio-sign"> &nbsp;&nbsp;Perempuan</span>
                            </label>
                          </div>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Status Pernikahan</label>
                        <div class="col-md-8 p-0">
                          <div class="form-check" style="justify-content: left;">
                            <label class="form-radio-label">
                              <input class="form-radio-input" type="radio" id="status_pernikahan" name="status_pernikahan" value="Belum Menikah">
                              <span class="form-radio-sign"> &nbsp;&nbsp;Belum Menikah</span>
                            </label>
                            <label class="form-radio-label">
                              <input class="form-radio-input" type="radio" id="status_pernikahan" name="status_pernikahan" value="Sudah Menikah">
                              <span class="form-radio-sign"> &nbsp;&nbsp;Sudah Menikah</span>
                            </label>
                          </div>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Lahir</label>
                        <div class="col-md-8 p-0">
                          <input type="text" id="tanggal_lahir" name="tanggal_lahir" class="form-control input-full tanggal" placeholder="Tanggal Lahir" value="{{ date('d-m-Y') }}" onchange="getUmur(this);">
                          <span id="informasi_umur" style="font-weight: bold; color: green;">Umur : 0 Tahun.</span>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Golongan Darah</label>
                        <div class="col-md-8 p-0">
                          <div class="form-check" style="justify-content: left;">
                            <label class="form-radio-label">
                              <input class="form-radio-input" type="radio" id="golongan_darah" name="golongan_darah" value="A">
                              <span class="form-radio-sign"> &nbsp;&nbsp;A</span>
                            </label>
                            <label class="form-radio-label">
                              <input class="form-radio-input" type="radio" id="golongan_darah" name="golongan_darah" value="B">
                              <span class="form-radio-sign"> &nbsp;&nbsp;B</span>
                            </label>
                            <label class="form-radio-label">
                              <input class="form-radio-input" type="radio" id="golongan_darah" name="golongan_darah" value="AB">
                              <span class="form-radio-sign"> &nbsp;&nbsp;AB</span>
                            </label>
                            <label class="form-radio-label">
                              <input class="form-radio-input" type="radio" id="golongan_darah" name="golongan_darah" value="O">
                              <span class="form-radio-sign"> &nbsp;&nbsp;O</span>
                            </label>
                            <label class="form-radio-label">
                              <input class="form-radio-input" type="radio" id="golongan_darah" name="golongan_darah" value="Tidak Tahu">
                              <span class="form-radio-sign"> &nbsp;&nbsp;Tidak Tahu</span>
                            </label>
                          </div>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Agama</label>
                        <div class="col-md-8 p-0">
                          <select id="agama" name="agama" class="form-group input-full required select2" style="width: 100%;">
                            <option value="Islam" selected>Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Khatolik">Khatolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Budha">Budha</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Provinsi</label>
                        <div class="col-md-6 p-0">
                          <select id="provinsi_id" name="provinsi_id" class="form-group input-full required" style="width: 100%;">
                          </select>
                          <input type="hidden" id="provinsi_nama" name="provinsi_nama" class="form-control input-full" value="">
                        </div>
                        <!-- Button trigger modal -->
                        <div class="col-md-1">
                          <button id="btn-tambahProvinsi" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px;"><i class="fas fa-plus"></i></button>
                        </div>

                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Kota</label>
                        <div class="col-md-6 p-0">
                          <select id="kota_id" name="kota_id" class="form-group input-full required" style="width: 100%;">
                          </select>
                          <input type="hidden" id="kota_nama" name="kota_nama" class="form-control input-full" value="">
                        </div>
                        <!-- Button trigger modal -->
                        <div class="col-md-1">
                          <button id="btn-tambahKota" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px;"><i class="fas fa-plus"></i></button>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Kecamatan</label>
                        <div class="col-md-6 p-0">
                          <select id="kecamatan_id" name="kecamatan_id" class="form-group input-full required" style="width: 100%;">
                          </select>
                          <input type="hidden" id="kecamatan_nama" name="kecamatan_nama" class="form-control input-full" value="">
                        </div>
                        <!-- Button trigger modal -->
                        <div class="col-md-1">
                          <button id="btn-tambahKecamatan" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px;"><i class="fas fa-plus"></i></button>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Kelurahan</label>
                        <div class="col-md-6 p-0">
                          <select id="kelurahan_id" name="kelurahan_id" class="form-group input-full required" style="width: 100%;">
                          </select>
                          <input type="hidden" id="kelurahan_nama" name="kelurahan_nama" class="form-control input-full" value="">
                        </div>
                        <!-- Button trigger modal -->
                        <div class="col-md-1">
                          <button id="btn-tambahKelurahan" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px;"><i class="fas fa-plus"></i></button>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Alamat</label>
                        <div class="col-md-8 p-0">
                          <textarea id="alamat" name="alamat" rows="2" class="form-control input-full" placeholder="Jalan Kaligawe Raya No 4"></textarea>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
                        <div class="col-md-8 p-0">
                          <input type="text" id="telp" name="telp" class="form-control input-full" placeholder="081234******" value="" required>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Ras Pasien</label>
                        <div class="col-md-8 p-0">
                          <select id="ras_id" name="ras_id" class="form-group input-full required select2" style="width: 100%;">
                            @foreach($rasList as $ras)
                              <option value="{{ $ras->id }}">{{ $ras->ras }}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Pendidikan Terakhir</label>
                        <div class="col-md-8 p-0">
                          <select id="pendidikan_id" name="pendidikan_id" class="form-group input-full required select2" style="width: 100%;">
                            @foreach($pendidikanList as $pendidikan)
                              <option value="{{ $pendidikan->id }}">{{ $pendidikan->pendidikan }}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Pekerjaan</label>
                        <div class="col-md-8 p-0">
                          <select id="pekerjaan_id" name="pekerjaan_id" class="form-group input-full required select2" style="width: 100%;">
                            @foreach($pekerjaanList as $pekerjaan)
                              <option value="{{ $pekerjaan->id }}">{{ $pekerjaan->pekerjaan }}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Alergi</label>
                        <div class="col-md-8 p-0">
                          <textarea id="alergi" name="alergi" rows="2" class="form-control input-full" placeholder="Alergi"></textarea>
                        </div>
                      </div>
                    </div>
                  </div>
                  @endif
                </div>

                <!-- tab pasien lama -->
                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" style="min-height: 150px;">
                  <!-- content tab nama pasien -->
                  <div class="row">
                    <div class="col-md-12 col-12 row">
                      <div class="col-md-6">
                        <div class="form-group form-inline">
                          <label class="col-md-4 col-form-label" style="text-align: left;">Cari Nama Pasien</label>
                          <div class="col-md-8 p-0">
                            <select id="pasien_id" name="pasien_id" class="form-group input-full required select2" style="width: 100%;">
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        @if($id == '5')
                        <input type="hidden" id="source-data-pasien" value='{{ url("master/optionPasienLuar") }}'>
                        <input type="hidden" id="source-get-data-pasien" value='{{ url("master/getDetailPasienLuar?id=") }}'>
                        @else
                        <input type="hidden" id="source-data-pasien" value='{{ url("master/optionPasien") }}'>
                        <input type="hidden" id="source-get-data-pasien" value='{{ url("master/getDetailPasien?id=") }}'>
                        @endif
                      </div>
                    </div>
                    <div class="col-md-12 col-12 row">
                      <div class="col-md-6">
                        <div class="form-group form-inline">
                          <div class="col-md-12">
                            <span id="informasi1"></span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group form-inline">
                          <div class="col-md-12">
                            <span id="informasi2"></span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- tab pasien BPJS -->
                <div class="tab-pane fade" id="pills-bpjs" role="tabpanel" aria-labelledby="pills-bpjs" style="min-height: 150px;">
                  @include('pages.pasien.form_pendaftaran_tab_pasien_bpjs')
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 col-12" id='field-pendaftaran-rawat'>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Tipe Pasien</label>
                    <div class="col-md-8 p-0">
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
                      @if($id == null)
                        <select id="instalasi_id" name="instalasi_id" class="form-control-sm custom-select" style="width: 100%">
                      @else
                        <input type="hidden" value="{{$id}}" class="form-control" name="instalasi_id" id="instalasi_id_kunjungan">
                        <select id="instalasi_id" name="" class="form-control-sm custom-select" disabled style="width: 100%">
                      @endif
                      @foreach ($instalasi as $instalasi)
                        <option value="{{ $instalasi->id }}">{{ $instalasi->nama }}</option>
                      @endforeach
                        </select>
                        <div class="text-danger">* Unit wajib diisi</div>
                    </div>
                  </div>
                  <div class="form-group form-inline" id="option_igd">
                    <label for="agama" class="col-md-4 col-form-label" style="text-align: left;">Pilihan Tipe</label>
                    <div class="col-md-8 p-0">
                      <select id="igd_type" name="igd_type" class="form-control-sm select2" style="width: 100%" disabled>
                        @foreach ($unitIgd as $igdUnit)
                          <option value="{{ $igdUnit->id }}">{{ $igdUnit->unit }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="form-group form-inline" id="option_unit">
                    <label for="rawat_jalan" class="col-md-4 col-form-label" style="text-align: left;">Pilihan Unit</label>
                    <div class="col-md-8 p-0">
                      <select id="rawat_jalan" name="unit_id" class="form-control-sm select2" style="width: 100%" disabled>
                        @foreach ($unitRawatJalan as $rawatJalanUnit)
                          <option value="{{ $rawatJalanUnit->id }}">{{ $rawatJalanUnit->unit }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <input type="hidden" value="{{ $unitRawatInap->id ?? 0  }}" name="rawat_inap" id="rawat_inap" disabled>
                  <input type="hidden" value="{{ $unitKlinikIntegrasi->id ?? 0 }}" name="klinik_integrasi" id="klinik_integrasi" disabled>
                  <input type="hidden" value="{{ $unitRadiologi->id ?? 0 }}" name="radiologi" id="radiologi" disabled>
                  <input type="hidden" value="{{ $unitRadiologi->tarif_jenis_id ?? 0 }}" id="rujukan_jenis_tarif_id" name="rujukan_jenis_tarif_id">
                  <input type="hidden" value="false" name="instalasi_pasien_luar" id="instalasi_pasien_luar">

                  <div class="form-group form-inline" id="option_teknik_radiologi">
                    <label for="teknik_radiologi_id" class="col-md-4 col-form-label" style="text-align: left;">Jenis Pemeriksaan Radiologi</label>
                    <div class="col-md-8 p-0">
                      <select id="teknik_radiologi_id" name="teknik_radiologi_id" class="form-control" style="width: 100%;">
                        @foreach ($teknikRadiologiList as $teknikRadiologi)
                          <option value="{{ $teknikRadiologi->id }}">{{ $teknikRadiologi->tindakan }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="form-group form-inline form-check">
                    <label class="col-12 form-check-label float-left">
                      <input type="checkbox" id="oral_screening" name="oral_screening" class="form-check-input">
                      <span class="form-check-sign">Lakukan Oral Screening</span>
                    </label>
                  </div>
                  <div class="form-group form-inline form-check">
                    <div class="col-12 form-group" id="alert_oral_screening"></div>
                  </div>
                </div>

                <div class="col-md-6 col-12" id='field-pendaftaran-radiologi'>
                  <div class="form-group form-inline" id="option_faskes_perujuk">
                    <label for="faskes_perujuk" class="col-md-4 col-form-label" style="text-align: left;">Faskes Perujuk</label>
                    <div class="col-md-6 p-0">
                      <select id="faskes_perujuk" name="faskes_perujuk" class="form-control-sm select2" style="width: 100%">

                      </select>
                    </div>
                    <button id="btn-tambah-faskes-perujuk" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px;"><i class="fas fa-plus"></i></button>
                  </div>
                  <div class="form-group form-inline" id="option_dokter_perujuk">
                    <label for="dokter_perujuk" class="col-md-4 col-form-label" style="text-align: left;">Dokter Perujuk</label>
                    <div class="col-md-6 p-0">
                      <select id="dokter_perujuk" name="dokter_perujuk" class="form-control-sm select2" style="width: 100%">
                      </select>
                    </div>
                    <button id="btn-tambah-dokter-perujuk" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px;"><i class="fas fa-plus"></i></button>
                  </div>
                  <div class="form-group form-inline" id="option_pilihan_jenis_instalasi_luar">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Instalasi</label>
                    <div class="col-md-8 p-0">
                      <div class="form-check" style="justify-content: left;">
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="jenis_instalasi_luar" name="jenis_instalasi_luar" value="Radiologi" checked onchange="showHideJenisInstalasiLuar(this);">
                          <span class="form-radio-sign"> &nbsp;&nbsp;Radiologi</span>
                        </label>
                        <label class="form-radio-label">
                          <input class="form-radio-input" type="radio" id="jenis_instalasi_luar" name="jenis_instalasi_luar" value="RawatJalan" onchange="showHideJenisInstalasiLuar(this);">
                          <span class="form-radio-sign"> &nbsp;&nbsp;Rawat Jalan</span>
                        </label>
                      </div>
                    </div>
                  </div>
                  <div class="form-group form-inline" id="option_jenis_pemeriksaan_radiologi" style="padding-bottom: 10px;">
                    <label for="jenis_pemeriksaan_radiologi" class="col-md-4 col-form-label" style="text-align: left;">Jenis Pemeriksaan Radiologi</label>
                    <div class="col-md-6 p-0">
                      <select id="jenis_pemeriksaan_radiologi" name="jenis_pemeriksaan_radiologi[]" class="form-control-sm input-full select2 required jenis_pemeriksaan_radiologi" style="width: 100%;">
                      </select>
                    </div>
                    <button id="btn-tambah-new-pemeriksaan-radiologi" type="button" class="btn btn-sm btn-success ml-2"  style="height: 42px;"><i class="fas fa-plus"></i></button>
                  </div>
                  <div class="form-group form-inline" id="field-pemeriksaan-radiologi" style="padding-top : 0px">
                  </div>
                  <div class="form-group form-inline" id="option_unit_luar" style="display: none;">
                    <label for="rawat_jalan" class="col-md-4 col-form-label" style="text-align: left;">Pilihan Unit</label>
                    <div class="col-md-6 p-0">
                      <select id="rawat_jalan_luar" name="unit_id_luar" class="form-control-sm select2" style="width: 100%">
                        @foreach ($unitRawatJalan as $rawatJalanUnit)
                          <option value="{{ $rawatJalanUnit->id }}">{{ $rawatJalanUnit->unit }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                </div>

                <div class="col-md-6 col-12">
                  <div class="form-group form-inline penanggung_jawab_form">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Nama Penanggung Jawab</label>
                    <div class="col-md-8 p-0">
                      <input type="text" id="penanggung_jawab_nama" name="penanggung_jawab_nama" class="form-control input-full" value="" placeholder="Penanggung Jawab">
                    </div>
                  </div>
                  <div class="form-group form-inline penanggung_jawab_form">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Hubungan Dengan Pasien</label>
                    <div class="col-md-8 p-0">
                      <input type="text" id="penanggung_jawab_hubungan" name="penanggung_jawab_hubungan" class="form-control input-full" value="" placeholder="Hubungan Dengan Pasien">
                    </div>
                  </div>
                  <div class="form-group form-inline penanggung_jawab_form">
                    <label class="col-md-4 col-form-label" style="text-align: left;">KTP</label>
                    <div class="col-md-8 p-0">
                      <input type="text" id="penanggung_jawab_ktp" name="penanggung_jawab_ktp" class="form-control input-full" value="" placeholder="KTP">
                    </div>
                  </div>
                  <div class="form-group form-inline penanggung_jawab_form">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Umur</label>
                    <div class="col-md-8 p-0">
                      <input tyoption_igdpe="number" id="penanggung_jawab_umur" name="penanggung_jawab_umur" class="form-control input-full" value="0" placeholder="Umur">
                    </div>
                  </div>
                  <div class="form-group form-inline penanggung_jawab_form">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Pekerjaan</label>
                    <div class="col-md-8 p-0">
                      <input type="text" id="penanggung_jawab_pekerjaan" name="penanggung_jawab_pekerjaan" class="form-control input-full" value="" placeholder="Pekerjaan">
                    </div>
                  </div>
                  <div class="form-group form-inline penanggung_jawab_form">
                    <label class="col-md-4 label-control" style="text-align: left;">Alamat</label>
                    <div class="col-md-8 p-0">
                      <textarea id="penanggung_jawab_alamat" name="penanggung_jawab_alamat" rows="3" class="form-control input-full" placeholder="Alamat" style="height: 88px !important;"></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row" id="button-action" style="display: none;">
              <div class="col-md-6">
                <div class="form-group form-inline">
                  <div class="btn-group" style="margin-top: 20px;">
                    <button id="btn-batal" type="button" class="btn btn-lg btn-warning">Batal</button>
                    <button id="btn-simpan" type="button" class="btn btn-lg btn-success btn-info-klinik-integrasi">Simpan</button>
                    <button id="btn-simpan-pasien-luar" type="button" class="btn btn-lg btn-success btn-info-klinik-integrasi">Simpan</button>
                  </div>
                </div>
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
    <div class="modal-content">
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

<div class="modal" id="modal-faskes-perujuk">
  <div class="modal-dialog">
      <div class="modal-content">
          <div id="header-modal" class="modal-header">
              <h4 class="modal-title" id="modal-title">Tambah Faskes Perujuk</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span>
              </button>
          </div>
          <div class="modal-body">
              <form id="form-detail-faskes-perujuk" data-parsley-validate method="POST" action="{{ url('faskesEksternal/store') }}">
                  {{ csrf_field() }} {{ method_field('POST') }}
                  <div class="row">
                    <div class="col-md-12">
                        <input id="id" name="id" type="hidden">

                        <div class="form-group form-inline">
                            <label class="col-md-4 col-form-label" style="text-align: left;">Nama</label>
                            <div class="col-md-8 p-0">
                                <input type="text" id="nama" name="nama" class="form-control input-full required"
                                    placeholder="Nama" required data-parsley-errors-messages-disabled>
                            </div>
                        </div>
                        <div class="form-group form-inline">
                            <label class="col-md-4 col-form-label" style="text-align: left;">Alamat</label>
                            <div class="col-md-8 p-0">
                                <textarea rows="3" id="alamat" name="alamat"
                                    class="form-control input-full required" placeholder="Alamat" required
                                    data-parsley-errors-messages-disabled></textarea>
                            </div>
                        </div>
                        <div class="form-group form-inline">
                            <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
                            <div class="col-md-8 p-0">
                                <input type="text" id="telepon" name="telepon"
                                    class="form-control input-full required" placeholder="Telepon" required
                                    data-parsley-errors-messages-disabled>
                            </div>
                        </div>
                    </div>
                  </div>
              </form>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Kembali</button>
              <button id="btn-simpan-faskes-perujuk" type="button" class="btn btn-primary">Simpan</button>
          </div>
      </div>
  </div>
</div>

<div class="modal" id="modal-dokter-perujuk">
  <div class="modal-dialog">
      <div class="modal-content">
          <div id="header-modal" class="modal-header">
              <h4 class="modal-title" id="modal-title">Tambah Dokter Perujuk</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span>
              </button>
          </div>
          <div class="modal-body">
              <form id="form-detail-dokter-perujuk" data-parsley-validate method="POST" action="{{ url('dokterEksternal/store') }}">
                  {{ csrf_field() }} {{ method_field('POST') }}
                  <div class="row">
                    <div class="col-md-12">
                        <input id="id" name="id" type="hidden">

                        <div class="form-group form-inline">
                            <label class="col-md-4 col-form-label" style="text-align: left;">Nama</label>
                            <div class="col-md-8 p-0">
                                <input type="text" id="nama" name="nama"
                                    class="form-control input-full required" placeholder="Nama" required
                                    data-parsley-errors-messages-disabled>
                            </div>
                        </div>
                        <div class="form-group form-inline">
                            <label class="col-md-4 col-form-label" style="text-align: left;">Alamat</label>
                            <div class="col-md-8 p-0">
                                <textarea row="2" id="alamat" name="alamat" class="form-control input-full required" placeholder="Alamat" required
                                    data-parsley-errors-messages-disabled></textarea>
                            </div>
                        </div>
                        <div class="form-group form-inline">
                            <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
                            <div class="col-md-8 p-0">
                                <input type="text" id="telepon" name="telepon"
                                    class="form-control input-full required" placeholder="Telepon" required data-parsley-errors-messages-disabled>
                            </div>
                        </div>
                    </div>
                  </div>
              </form>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Kembali</button>
              <button id="btn-simpan-dokter-perujuk" type="button" class="btn btn-primary">Simpan</button>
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
<!-- javascript body here -->

<script type="text/javascript">
// btn simpanProvinsi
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
// btn simpanKota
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
// btn simpanKecamatan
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
// btn simpanKelurahan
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

  //button tambah provinsi, menampilkan modal
  $('#btn-tambahProvinsi').on('click', function () {
        $('#header-modal').css('background-color', '#31CE36');
        $('#header-modal').css('color', '#fff');
        $('#modal-title').html('Tambah Provinsi');
        $('#form-tambahProvinsi')[0].reset();
        $('#form-tambahProvinsi').parsley().validate();
        $('#provinsiModal').modal('show');
    });

  //button tambah kota, menampilkan modal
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

  //button tambah kecamatan, menampilkan modal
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

  //button tambah kelurahan, menampilkan modal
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

    function checkSaldo (saldo) {
      if ( saldo < 500000 ) {
        var notification =  '<div class="form-check">' +
                              '<label class="form-check-label">' +
                                '<input class="form-check-input" id="ignore_saldo" name="ignore_saldo" type="checkbox" onclick="ignoreSaldo();">' +
                                '<span class="form-check-sign">Lanjutkan pendaftaran tanpa saldo</span>' +
                              '</label>' +
                            '</div><br>' +
                            '<div class="alert alert-danger" id="dangerAlert" style="width">'+
                              '<button type="button" class="close" data-dismiss="alert" aria-label="Close">'+
                                '<span aria-hidden="true">×</span>'+
                              '</button>'+
                              '<i class="glyphicon glyphicon-alert myicon-right"></i> saldo dibawah Rp. 500.000 tidak dapat mendaftarkan pasien <br><br>'+
                            '</div>';

        $('.btn-info-klinik-integrasi').prop("disabled", true);
        $('.info-detail-pasien').css('display', 'none');
        $('.info-detail-pasien').prop('disabled', true);

      } else {
        var notification = '';

        $('.btn-info-klinik-integrasi').prop("disabled", false);
        $('.info-detail-pasien').css('display', 'block');
        $('.info-detail-pasien').prop('disabled', false);
      };

      return notification;
    }

    function ignoreSaldo() {
      if ($('#ignore_saldo').is(':checked')) {
        $('.btn-info-klinik-integrasi').prop("disabled", false);
        $('.info-detail-pasien').css('display', 'block');
        $('.info-detail-pasien').prop('disabled', false);
      } else {
        $('.btn-info-klinik-integrasi').prop("disabled", true);
        $('.info-detail-pasien').css('display', 'none');
        $('.info-detail-pasien').prop('disabled', true);
      }
    }

    $('#mahasiswa_id').on('change', function() {
      if ($(this).val() != null) {
        $.ajax({
                url: "{{ url('master/getDetailMahasiswa?id=') }}" + $(this).val(),
                type: "get",
                success: function (response) {
                  var infoMahasiswa = '<span style="display: inline-block; min-width: 50px;">NIM</span>: ' + response.username + '<br>' +
                    '<span style="display: inline-block; min-width: 50px;">Nama</span>: ' + response.name + '<br>' +
                    '<span style="display: inline-block; min-width: 50px;">Email</span>: ' + response.email + '<br>' +
                    '<span style="display: inline-block; min-width: 50px;">Saldo</span>: ' + numeral(response.deposit).format('0,0') + '<br><br>';
                  var notification = checkSaldo(response.deposit);

                  $('#infoMahasiswa').html(infoMahasiswa + notification);
                  if(response.tunggakan_kunjungan.length) {
                    swal({
                      title: "Masih ada data kunjungan yang belum lunas!",
                      text: "Dokter Gigi Muda atas nama " + response.name + " Masih Ada Kunjungan yang Belum Terbayarkan, Mohon untuk Melakukan Pembayaran Terlebih Dahulu, Terima Kasih",
                      type: 'error',
                      icon: 'error',
                    });
                  };
                }
              });
      } else {
        var infoMahasiswa = '';
        var notification = '';

        $('#infoMahasiswa').html(infoMahasiswa + notification);
      }
    });

    $('.select2').select2({
        placeholder: {
            text: 'Select an option',
            allowClear: true
        }
    });

    $(document).ready(function () {
        $('#instalasi_id').val("{{ $id }}");
        setListPemeriksaanRadiologi($('#rujukan_jenis_tarif_id').val());
    });

    $('#option_unit').hide();
    $('#option_igd').hide();
    $('.penanggung_jawab_form').hide();
    identitasOption();

    $('#option_teknik_radiologi').hide();

    $('.select2').val(null).trigger('change');

    $('#ktp').on('change', function () {
        if ($(this).val() != '') {
            $.ajax({
                url: "{{ url('pendaftaran/checkKtp?id=') }}" + $(this).val(),
                type: "get",
                success: function (response) {
                    if (response.status == true) {
                        $('#ktp_icon').html(response.note);
                    } else {
                        $('#ktp_icon').html(response.note);
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                }
            });
        } else {
            $('#ktp_icon').html('');
        }
    });

    $('#sim').on('change', function () {
        if ($(this).val() != '') {
            $.ajax({
                url: "{{ url('pendaftaran/checkSim?id=') }}'" + $(this).val(),
                type: "get",
                success: function (response) {
                    if (response.status == true) {
                        $('#sim_icon').html(response.note);
                    } else {
                        $('#sim_icon').html(response.note);
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                }
            });
        } else {
            $('#sim_icon').html('');
        }
    });

    $('#passport').on('change', function () {
        if ($(this).val() != '') {
            $.ajax({
                url: "{{ url('pendaftaran/checkPassport?id=') }}" + $(this).val(),
                type: "get",
                success: function (response) {
                    if (response.status == true) {
                        $('#passport_icon').html(response.note);
                    } else {
                        $('#passport_icon').html(response.note);
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                }
            });
        } else {
            $('#passport_icon').html('');
        }
    });

    $('#btn-simpan').on('click', function () {
        swal({
            title: "Simpan data pendaftaran?",
            // text: "Simpan data pendaftaran?",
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
                                if (m < 0 || (m === 0 && today.getDate() < birthDate
                                        .getDate())) {
                                    age--;
                                }
                                return age;
                            }

                            var no_pendaftaran = response.data.nomor_pendaftaran.slice(7,
                                11);
                            var tahun = response.data.created_at.slice(0, 4);
                            var bulan = response.data.created_at.slice(5, 7);
                            var hari = response.data.created_at.slice(8, 10);
                            var tgl_pendaftaran = hari + "-" + bulan + "-" + tahun;
                            var alamat = response.data.pasien.alamat;
                            var alergi = response.data.pasien.alergi;

                            var jenis_kelamin = response.data.pasien.kelamin;
                            var icon_jenis_kelamin = "";
                            if (jenis_kelamin == "Laki-laki") {
                                icon_jenis_kelamin =
                                    "<i class='icon-symbol-male'> </i> &nbsp;&nbsp;";
                            } else {
                                icon_jenis_kelamin =
                                    "<i class='icon-symbol-female'> </i> &nbsp;&nbsp;";
                            }
                            var kelurahan_id = response.data.pasien.kelurahan_id;
                            var kelurahan = response.data.pasien.kelurahan_nama;
                            var kecamatan = response.data.pasien.kecamatan_nama;
                            var kota = response.data.pasien.kota_nama;
                            var provinsi = response.data.pasien.provinsi_nama;
                            var status_menikah = response.data.pasien.status_pernikahan;
                            var icon_nikah = "";
                            if (status_menikah == "Belum Menikah") {
                                icon_nikah =
                                    "<i class='flaticon-like-1'> </i> &nbsp;&nbsp;";
                            } else {
                                icon_nikah =
                                    "<i class='fas fa-heart' style='color: red;'> </i> &nbsp;&nbsp;";
                            }

                            $('.nomor-pendaftaran').html(
                                "<i class='fas fa-list-ol'></i>  &nbsp;&nbsp;" +
                                no_pendaftaran);
                            $('.tanggal-pendaftaran').html(
                                "<i class='icon-calendar'></i> &nbsp;&nbsp;" +
                                tgl_pendaftaran);
                            $('.no-rm').html(
                                "<strong> <i class='icon-notebook'></i>&nbsp;&nbsp;" +
                                response.data.pasien.nomor_rm + "</strong>");
                            $('.nama-pasien').html(
                                "<i class='icon-user'></i> &nbsp;&nbsp;" + response.data
                                .pasien.nama);
                            $('.umur').html("<i class='icon-present'></i> &nbsp;&nbsp;" +
                                getAge(response.data.pasien.tanggal_lahir) + " tahun");
                            $('.kelamin').html(icon_jenis_kelamin + "" + response.data
                                .pasien.kelamin);
                            $('.status-nikah').html(icon_nikah + "" + response.data.pasien
                                .status_pernikahan);
                            $('.telp').html("<i class='icon-phone'></i> &nbsp;&nbsp;" +
                                response.data.pasien.telp);

                            var isradiologi = (response.data.instalasi_id == 5) ? 'cetakformulirRadiologi' : 'cetakformulir';

                            if(kecamatan){
                              $(".alamat").html(
                                "<i class='icon-map'></i> &nbsp;&nbsp;" +
                                alamat +
                                ", " +
                                kelurahan +
                                ", " +
                                kecamatan +
                                ", " +
                                kota +
                                ", " +
                                provinsi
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

    $('#btn-simpan-pasien-luar').on('click', function () {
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
                    url: "{{ url('pendaftaran/createLuar') }}",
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
                                if (m < 0 || (m === 0 && today.getDate() < birthDate
                                        .getDate())) {
                                    age--;
                                }
                                return age;
                            }

                            var no_pendaftaran = response.data.nomor_pendaftaran.slice(7, 11);
                            var tahun = response.data.created_at.slice(0, 4);
                            var bulan = response.data.created_at.slice(5, 7);
                            var hari = response.data.created_at.slice(8, 10);
                            var tgl_pendaftaran = hari + "-" + bulan + "-" + tahun;
                            var alamat = response.data.pasien.alamat;
                            var jenis_kelamin = response.data.pasien.kelamin;

                            var icon_jenis_kelamin = "";
                            if (jenis_kelamin == "Laki-laki") {
                                icon_jenis_kelamin =
                                    "<i class='icon-symbol-male'> </i> &nbsp;&nbsp;";
                            } else {
                                icon_jenis_kelamin =
                                    "<i class='icon-symbol-female'> </i> &nbsp;&nbsp;";
                            }

                            $('.nomor-pendaftaran').html(
                                "<i class='fas fa-list-ol'></i>  &nbsp;&nbsp;" +
                                no_pendaftaran);
                            $('.tanggal-pendaftaran').html(
                                "<i class='icon-calendar'></i> &nbsp;&nbsp;" +
                                tgl_pendaftaran);
                            $('.no-rm').html(
                                "<strong> <i class='icon-notebook'></i>&nbsp;&nbsp;"+ response.data.pasien.nomor_rm +"</strong>");
                            $('.nama-pasien').html(
                                "<i class='icon-user'></i> &nbsp;&nbsp;" + response.data
                                .pasien.nama);
                            $('.umur').html("<i class='icon-present'></i> &nbsp;&nbsp;" +
                                getAge(response.data.pasien.tanggal_lahir) + " tahun");
                            $('.kelamin').html(icon_jenis_kelamin + "" + response.data
                                .pasien.kelamin);
                            $('.status-nikah').html("<i class='flaticon-like-1'> </i> &nbsp;&nbsp;-");
                            $('.telp').html("<i class='icon-phone'></i> &nbsp;&nbsp;" +
                                response.data.pasien.telepon);

                            var isradiologi = (response.data.instalasi_id == 5) ? 'cetakformulirRadiologi' : 'cetakformulir';

                            $('.modal-footer').html("<div class='btn-group'> " +
                                "<a href='/pendaftaran/cetaklabel/" + response.data.pasien.id +"/luar' class='btn btn-info ml-auto' target='_blank'>" +
                                  "<i class='icon-printer'> </i>&nbsp;&nbsp;Cetak Label</a>" +
                                "<a href='/pendaftaran/cetakkartu/" + response.data.pasien.id +"/luar' class='btn btn-success' target='_blank'>" +
                                  "<i class='icon-printer'> </i>&nbsp;&nbsp;Cetak Kartu</a>" +
                                "<a href='/pendaftaran/" + isradiologi + "/" + response.data.id + "' class='btn btn-warning' target='_blank'>" +
                                  "<i class='icon-printer'> </i>&nbsp;&nbsp;Cetak Formulir</a>" +
                                "<a onclick='window.location.reload()' class='btn btn-danger mr-auto'>" +
                                  "<i class='icon-action-undo'></i>&nbsp;&nbsp;Kembali</a>" +
                                "</div>");

                            $('#modal-detail').modal({
                                backdrop: 'static',
                                keyboard: false
                            }, 'show');

                            window.open("{{ url('pendaftaran') }}/" + isradiologi + '/' + response.data.id);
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

    //button tambah faskes dan dokter perujuk, menampilkan modal
    $('#btn-tambah-faskes-perujuk').on('click', function () {
        $('#header-modal').css('background-color', '#31CE36');
        $('#header-modal').css('color', '#fff');
        $('#modal-title').html('Tambah Faskes Perujuk');
        $('#btn-simpan').html('Simpan');
        $('#btn-simpan').attr('class', 'btn btn-success');
        $('#form-detail-faskes-perujuk')[0].reset();
        $('#form-detail-faskes-perujuk').parsley().validate();
        $('#btn-simpan').attr('disabled', 'disabled');
        $('#modal-faskes-perujuk').modal('show');
    });

    $('#btn-tambah-dokter-perujuk').on('click', function () {
        $('#header-modal').css('background-color', '#31CE36');
        $('#header-modal').css('color', '#fff');
        $('#modal-title').html('Tambah Dokter Perujuk');
        $('#btn-simpan').html('Simpan');
        $('#btn-simpan').attr('class', 'btn btn-success');
        $('#form-detail-dokter-perujuk')[0].reset();
        $('#form-detail-dokter-perujuk').parsley().validate();
        $('#btn-simpan').attr('disabled', 'disabled');
        $('#modal-dokter-perujuk').modal('show');
    });


    $('#instalasi_id').ready(function () {
        // Search riwayat pasien Oral Screening
        alertOralScreening();
        instalasi_option();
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
                                '<div class="alert alert-success" role="alert" style="width: 100%;"> ' +
                                '<span data-notify="icon" class="fa fa-bell"></span>' +
                                '<strong style="padding-left: 40px;">Pasien terakhir melakukan Oral Screening'+
                                    '<p style="padding-left:40px;">tanggal : ' +
                                create_tanggal_indo(response.data['datetime']) + '</strong>' +
                                '</div>';
                                $('#oral_screening').removeAttr('checked');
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

    $('#unit_id').on('change', function () {
      onUnitChange();
    });

    function onUnitChange() {
      switch ($('#unit_id').val()) {
        case '1':
          $('#option_teknik_radiologi').show();
          break;
        default:
          $('#option_teknik_radiologi').hide();
          break;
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

    function instalasi_option() {
      switch ($('#instalasi_id').val()) {
        case '1':
          $('#option_igd').show();
          $('#igd_type').prop("disabled", false);
          $('#option_unit').hide();
          $('.info-klinik-integrasi').css("display", 'none');
          $('.info-klinik-integrasi').prop("disabled", true);
          $('#rawat_jalan').prop("disabled", true);
          $('#rawat_inap').prop("disabled", true);
          $('#klinik_integrasi').prop("disabled", true);
          $('#radiologi').prop("disabled", true);
          break;
        case '2':
          $('#option_igd').hide();
          $('#igd_type').prop("disabled", true);
          $('#option_unit').show();
          $('.info-klinik-integrasi').css("display", 'none');
          $('.info-klinik-integrasi').prop("disabled", true);
          $('#rawat_jalan').prop("disabled", false);
          $('#rawat_inap').prop("disabled", true);
          $('#klinik_integrasi').prop("disabled", true);
          $('#radiologi').prop("disabled", true);
          break;
        case '3':
          $('#unit_id').val('2').trigger('change');
          $('#option_igd').hide();
          $('#option_unit').hide();
          $('.info-klinik-integrasi').css("display", 'none');
          $('.info-klinik-integrasi').prop("disabled", true);
          $('#igd_type').prop("disabled", true);
          $('#rawat_jalan').prop("disabled", true);
          $('#rawat_inap').prop("disabled", false);
          $('#klinik_integrasi').prop("disabled", true);
          $('#radiologi').prop("disabled", true);
          break;
        case '4':
          $('#unit_id').val('2').trigger('change');
          $('#option_igd').hide();
          $('#option_unit').hide();
          $('#igd_type').prop("disabled", true);
          $('.btn-info-klinik-integrasi').prop("disabled", true);
          $('.info-detail-pasien').css('display', 'none');
          $('.info-detail-pasien').prop('disabled', true);
          $('#rawat_jalan').prop("disabled", true);
          $('#rawat_inap').prop("disabled", true);
          $('#klinik_integrasi').prop("disabled", false);
          $('#radiologi').prop("disabled", true);
          break;
        case '5':
          $('#option_igd').hide();
          $('#igd_type').prop("disabled", true);
          $('#option_unit').hide();
          $('.info-klinik-integrasi').css("display", 'none');
          $('.info-klinik-integrasi').prop("disabled", true);
          $('#rawat_jalan').prop("disabled", true);
          $('#rawat_inap').prop("disabled", true);
          $('#klinik_integrasi').prop("disabled", true);
          $('#radiologi').prop("disabled", false);
          $('#instalasi_pasien_luar').val('true');
          $('#instalasi_pasien_luar').prop('disabled', false);
          break;
        case '':
          $('#option_igd').hide();
          $('#option_unit').hide();
          $('.info-klinik-integrasi').css("display", 'none');
          $('#igd_type').prop("disabled", true);
          $('#rawat_jalan').prop("disabled", true);
          $('#rawat_inap').prop("disabled", true);
          $('#klinik_integrasi').prop("disabled", true);
          $('#radiologi').prop("disabled", true);
          break;
        default:
          $('#option_igd').hide();
          $('#option_unit').hide();
      }
    }

    $('#pasien_id').on('change', function () {
      writeInformationPasien();
      alertOralScreening();
    });

    $('#pills-home-tab').click(function(){
        $('#pasien_id').empty();
        alertOralScreening();
    });

    $('#pills-profile-tab').click(function(){
        $('#informasi1').empty();
        $('#informasi2').empty();
    })

    $('#mahasiswa_id').select2({
        ajax: {
            url: '{{ url("master/optionMahasiswa") }}',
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
        placeholder: '-- Pilih Nama Mahasiswa --',
        minimumInputLength: 0,
        templateResult: formatRepoMahasiswa,
        templateSelection: formatRepoMahasiswaSelection
    });

    function formatRepoMahasiswa(repo) {
      if (repo.loading) {
            return repo.text;
        }

        var $container = $(
            "<div class='select2-result-repository clearfix'>" +
            "<div class='select2-result-repository__meta'>" +
            "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
            "<div class='select2-result-repository__statistics'>" +
            "<div class='select2-result-repository__number'>NIM: </div>" +
            "<div class='select2-result-repository__money'><i class='fas fa-money-bill'></i> </div>" +
            "</div>" +
            "</div>" +
            "</div>"
        );

        $container.find(".select2-result-repository__title").text(repo.name);
        $container.find(".select2-result-repository__number").append(repo.username);
        $container.find(".select2-result-repository__money").append(numeral(repo.deposit).format('0,0'));

        return $container;
    }

    function formatRepoMahasiswaSelection(repo) {
      return repo.name || repo.name;
    }

    $('#supervisor_id').select2({
        ajax: {
            url: '{{ url("master/optionDokter") }}',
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
        placeholder: '-- Pilih Nama Supervisor --',
        minimumInputLength: 0,
        templateResult: formatRepoSupervisor,
        templateSelection: formatRepoSupervisorSelection
    });

    function formatRepoSupervisor(repo) {
      if (repo.loading) {
            return repo.text;
        }

        var $container = $(
            "<div class='select2-result-repository clearfix'>" +
            "<div class='select2-result-repository__meta'>" +
            "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
            "<div class='select2-result-repository__statistics'>" +
            "<div class='select2-result-repository__username'> </div>" +
            "</div>" +
            "</div>" +
            "</div>"
        );

        $container.find(".select2-result-repository__title").text(repo.name);

        return $container;
    }

    function formatRepoSupervisorSelection(repo) {
      return repo.name || repo.name;
    }

    $('#pasien_id').select2({
        ajax: {
            url: $('#source-data-pasien').val(),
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

    function identitasOption() {
        $('#ktp').val('');
        $('#sim').val('');
        $('#passport').val('');
        switch ($('#identitas').val()) {
            case 'KTP':
                $('#identitas-ktp').show();
                $('#identitas-sim').hide();
                $('#identitas-passport').hide();
                break;

            case 'SIM':
                $('#identitas-ktp').hide();
                $('#identitas-sim').show();
                $('#identitas-passport').hide();
                break;

            case 'Passport':
                $('#identitas-ktp').hide();
                $('#identitas-sim').hide();
                $('#identitas-passport').show();
                break;

            default:
                $('#identitas-ktp').show();
                $('#identitas-sim').hide();
                $('#identitas-passport').hide();
                break;
        }
    };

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

    function getUmur(dateString) {
        var today = new Date();
        var birthDate = $(dateString).val();
        var tahun = birthDate.slice(6,10);
        var hari  = birthDate.slice(0,2);
        var bulan = birthDate.slice(3,5);
        birthDate = tahun +"-"+ bulan +"-"+ hari;
        birthDate = new Date(birthDate);
        var age = today.getFullYear() - birthDate.getFullYear();
        var m = today.getMonth() - birthDate.getMonth();

        if ( m < 0 || ( m === 0 && today.getDate() < birthDate.getDate() ) ) {
            age--;
        }
        $('#informasi_umur').html('Umur : ' + age + ' Tahun.');
    }

    $(function() {
      @if($id == 4)
        $('#field-pendaftaran-klinik-integrasi').show();
        $('#field-pendaftaran-radiologi').hide();
        $('#btn-simpan-pasien-luar').hide();
      @elseif($id == 5)
        $('#pasienType').val('pasien_luar');
        $('#field-pendaftaran').show();
        $('#field-pendaftaran-rawat').hide();
        $('#field-pendaftaran-radiologi').show();
        $('#btn-simpan').hide();
        $('#btn-simpan-pasien-luar').show();
      @else
        $('#field-pendaftaran').show();
        $('#field-pendaftaran-radiologi').hide();
        $('#btn-simpan').show();
        $('#btn-simpan-pasien-luar').hide();
      @endif
      $('#button-action').show();
    });

    function switchSource(from) {
      if(from.value == 'lama') {
        $('#source-data-pasien').val("{{ url('master/optionPasienLama') }}");
        $('#source-get-data-pasien').val("{{ url('master/getDetailPasienLama?id=') }}");
      } else if (from.value == 'baru') {
        @if($id == '5')
        $('#source-data-pasien').val("{{ url('master/optionPasienLuar') }}");
        $('#source-get-data-pasien').val("{{ url('master/getDetailPasienLuar?id=') }}");
        @else
        $('#source-data-pasien').val("{{ url('master/optionPasien') }}");
        $('#source-get-data-pasien').val('{{ url("master/getDetailPasien?id=") }}');
        @endif
      } else if (from.value = 'integrasi') {
        $('#source-data-pasien').val("{{ url('master/optionPasienLama') }}");
        $('#source-get-data-pasien').val("{{ url('master/getDetailPasienLama?id=') }}");
      }
      $('#pasien_id').select2('destroy');
      //reinitialize select2
      $('#pasien_id').select2({
        ajax: {
            url: $('#source-data-pasien').val(),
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
        placeholder: '-- Pilih Nama Pasien --',
        minimumInputLength: 0,
        templateResult: formatRepo,
        templateSelection: formatRepoSelection
      });
      $('#informasi1').empty();
      $('#informasi2').empty();
    }

    $('#faskes_perujuk').select2({
      ajax: {
          url: "{{ url('faskesEksternal/get_list') }}",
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
      placeholder: '-- Pilih Faskes Perujuk --',
      minimumInputLength: 0,
    })

    $('#dokter_perujuk').select2({
      ajax: {
          url: "{{ url('dokterEksternal/get_list') }}",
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
      placeholder: '-- Pilih Dokter Perujuk --',
      minimumInputLength: 0,
    })

    function setListPemeriksaanRadiologi(tarifJenis) {
      $('.jenis_pemeriksaan_radiologi').select2({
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
            cache: true
        },
        placeholder: '-- Jenis Pemeriksaan Radiologi --',
        minimumInputLength: 0,
        templateResult: formatRepoRadiologi,
      }).on('change', function () {
        var data = $(this).find('option:selected').text();
        $('#radiologi_nama').val(data);
      });

      function formatRepoRadiologi(repo) {
        if (repo.loading) {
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

        $container.find(".select2-result-repository__title").text(repo.text);
        $container.find(".select2-result-repository__address").append(' Rp ' + numeral(repo.tarif_pembulatan).format('0,0'));

        return $container;
      }
    }

    $('#btn-simpan-faskes-perujuk').on('click', function () {
      if ($('#form-detail-faskes-perujuk').parsley().validate() == true) {
          $('#overlay').show();
          $('#form-detail-faskes-perujuk').ajaxForm({
              success: function (response) {
                  if (response.status == true) {
                      swal({
                          title: response.message,
                          type: 'success',
                          icon: 'success'
                      });
                      $('#form-detail-faskes-perujuk')[0].reset();
                      $('#modal-faskes-perujuk').modal('hide');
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

      $('#btn-simpan-dokter-perujuk').on('click', function () {
        if ($('#form-detail-dokter-perujuk').parsley().validate() == true) {
            $('#overlay').show();
            $('#form-detail-dokter-perujuk').ajaxForm({
                success: function (response) {
                    if (response.status == true) {
                        swal({
                            title: response.message,
                            type: 'success',
                            icon: 'success'
                        });
                        $('#form-detail-dokter-perujuk')[0].reset();
                        $('#modal-dokter-perujuk').modal('hide');
                    } else {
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
                        title: $('.modal-title').html(),
                        type: 'error',
                        icon: 'error',
                        text: 'Harap isi nomor telepon dengan angka.'
                    });
                    $('#overlay').hide();
                }
            }).submit();
          }
        });

        $('#ktp_luar').on('change', function () {
          if ($(this).val() != '') {
              $.ajax({
                  url: "{{ url('pendaftaran/checkKtpLuar?id=') }}" + $(this).val(),
                  type: "get",
                  success: function (response) {
                    console.log(response);
                      if (response.status == true) {
                          $('#ktp_luar_icon').html(response.note);
                      } else {
                          $('#ktp_luar_icon').html(response.note);
                      }
                  },
                  error: function (jqXHR, textStatus, errorThrown) {
                      console.log(textStatus, errorThrown);
                  }
              });
          } else {
              $('#ktp_luar_icon').html('');
          }
      });

      function showHideJenisInstalasiLuar(obj) {
        const INSTALASI_ID_RADIOLOGI = 5;
        const INSTALASI_ID_RAWAT_JALAN = 2;

        if ($(obj).val() == 'Radiologi') {
          $('#option_jenis_pemeriksaan_radiologi').show();
          $('#option_unit_luar').hide();
          $('.jenis_pemeriksaan_radiologi').prop('disabled', false);
          $('#rawat_jalan_luar').prop('disabled', true);
          $('#instalasi_id_kunjungan').val(INSTALASI_ID_RADIOLOGI);
          $('#radiologi').prop("disabled", false);
          $('#unit_id_luar').prop("disabled", true);
        } else {
          $('#option_jenis_pemeriksaan_radiologi').hide();
          $('#option_unit_luar').show();
          $('.jenis_pemeriksaan_radiologi').prop('disabled', true);
          $('#rawat_jalan_luar').prop('disabled', false);
          $('#instalasi_id_kunjungan').val(INSTALASI_ID_RAWAT_JALAN);
          $('#radiologi').prop("disabled", true);
          $('#unit_id_luar').prop("disabled", false);
        }
      }

      $('#btn-tambah-new-pemeriksaan-radiologi').on('click', function() {
        $('#field-pemeriksaan-radiologi').append(`
          <div class="col-md-12 p-0" style="display:flex;">
            <div class="col-md-4" style="margin-bottom: 10px;"></div>
            <div class="col-md-6 p-0" id="" style="margin-bottom: 10px;">
              <select id="jenis_pemeriksaan_radiologi" name="jenis_pemeriksaan_radiologi[]" class="form-control-sm select2 jenis_pemeriksaan_radiologi" style="width: 100%">
              </select>
            </div>
            <button type="button" class="btn btn-sm btn-danger ml-2 btn-delete-pemeriksaan-radiologi" style="height: 40px; margin-bottom: 10px;"><i class="fas fa-trash"></i></button>
          </div>
        `);
        setListPemeriksaanRadiologi($('#rujukan_jenis_tarif_id').val());
      });

      $(document).on('click', '.btn-delete-pemeriksaan-radiologi', function() {
        $(this).parent().remove();
      })
</script>
@endpush
