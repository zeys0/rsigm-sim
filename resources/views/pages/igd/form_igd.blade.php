@extends('layouts.master_a')

@section('css')
<!-- code css here -->
<link href="https://unpkg.com/bootstrap-datepicker@1.9.0/dist/css/bootstrap-datepicker3.min.css" rel="stylesheet">
<style>
    .input-group-text {
        min-width: 80px;
        text-align: center;
    }
</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Form IGD Dental</h2>
                <h5 class="text-white op-7 mb-3">Transaksi Pencatatan IGD Dental - RSIGM Sultan Agung</h5>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    @if (session('info'))
    <div class="alert alert-success alert-dismissible" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="padding-right:30px;"><span
                aria-hidden="true">&times;</span></button>
        {!! session('info') !!}
    </div>
    @endif
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <form id="form_pendaftaran" method="POST" action="{{ url('igd/update') }}">
                        {{ csrf_field() }} {{ method_field('POST') }}
                        <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist"
                            style="padding-left: 20px;">
                            <li class="nav-item" style="background-color: white;">
                                <a class="nav-link active" id="btn-tab-1" data-toggle="pill" href="#area-tab-1"
                                    role="tab">
                                    1. Identitas
                                </a>
                            </li>
                            <li class="nav-item" style="background-color: white;">
                                <a class="nav-link" id="btn-tab-2" data-toggle="pill" href="#area-tab-2" role="tab">
                                    2. Keluhan Utama
                                </a>
                            </li>
                            <li class="nav-item" style="background-color: white;">
                                <a class="nav-link" id="btn-tab-3" data-toggle="pill" href="#area-tab-3" role="tab">
                                    3. Riwayat Penyakit
                                </a>
                            </li>
                            <li class="nav-item" style="background-color: white;">
                                <a class="nav-link" id="btn-tab-4" data-toggle="pill" href="#area-tab-4" role="tab">
                                    4. Pemeriksaan
                                </a>
                            </li>
                            <li class="nav-item" style="background-color: white;">
                                <a class="nav-link" id="btn-tab-5" data-toggle="pill" href="#area-tab-5" role="tab">
                                    5. Skala Nyeri
                                </a>
                            </li>
                            <li class="nav-item" style="background-color: white;">
                                <a class="nav-link" id="btn-tab-6" data-toggle="pill" href="#area-tab-6" role="tab">
                                    6. Skala Psikologi
                                </a>
                            </li>
                            <li class="nav-item" style="background-color: white;">
                                <a class="nav-link" id="btn-tab-7" data-toggle="pill" href="#area-tab-7" role="tab">
                                    7. Resiko Jatuh
                                </a>
                            </li>
                            <li class="nav-item" style="background-color: white;">
                                <a class="nav-link" id="btn-tab-8" data-toggle="pill" href="#area-tab-8" role="tab">
                                    8. Status Lokalis
                                </a>
                            </li>
                            <li class="nav-item" style="background-color: white;">
                                <a class="nav-link" id="btn-tab-9" data-toggle="pill" href="#area-tab-9" role="tab">
                                    9. Evaluasi
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content mt-2 mb-3" id="pills-tabContent"
                            style="border: 1px solid #ebedf2; margin-top: -24px !important; padding-top: 30px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                            <!-- 1. Identitas -->
                            <div class="tab-pane fade show active" id="area-tab-1" role="tabpanel"
                                style="min-height: 300px;">
                                <div class="row">
                                    <div class="col-md-6">
                                        @include('components.forms.input', [
                                            'label' => 'Nomor RM',
                                            'placeholder' => 'Nomor RM',
                                            'name' => 'nomor_rm',
                                            'value' => $dataIgd->pasien->nomor_rm,
                                            'readonly' => true,
                                        ])
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Nomor
                                                RM</label>
                                            <div class="col-md-8">
                                                <input type="hidden" id="igd_id" name="igd_id"
                                                    value="{{ $dataIgd->id }}">
                                                <input type="text" id="nomor_rm" name="nomor_rm"
                                                    class="form-control input-full"
                                                    value="{{ $dataIgd->pasien->nomor_rm }}" placeholder="Nomor RM"
                                                    readonly>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Nama
                                                Pasien</label>
                                            <div class="col-md-8">
                                                <input type="text" id="nama" name="nama" class="form-control input-full"
                                                    value="{{ $dataIgd->pasien->nama }}" placeholder="Nama Pasien"
                                                    readonly>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Alamat
                                                Lengkap</label>
                                            <div class="col-md-8">
                                                <textarea id="alamat" name="alamat" rows="5"
                                                    class="form-control input-full" placeholder="Alamat Lengkap"
                                                    readonly>{{ $dataIgd->pasien->alamat }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label"
                                                style="text-align: left;">Agama</label>
                                            <div class="col-md-8">
                                                <select id="agama" name="agama"
                                                    class="form-group input-full required select2" style="width: 100%;"
                                                    disabled="disabled">
                                                    <option value="Islam">Islam</option>
                                                    <option value="Kristen">Kristen</option>
                                                    <option value="Khatolik">Khatolik</option>
                                                    <option value="Hindu">Hindu</option>
                                                    <option value="Budha">Budha</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Golongan
                                                Darah</label>
                                            <div class="col-md-8">
                                                <div class="form-check" style="justify-content: left;">
                                                    <label class="form-radio-label">
                                                        <input class="form-radio-input" type="radio" id="golongan_darah"
                                                            name="golongan_darah" value="A"
                                                            {{ $dataIgd->pasien->golongan_darah=='A' ? 'checked="checked"' : '' }}
                                                            disabled="disabled">
                                                        <span class="form-radio-sign"> &nbsp;&nbsp;A</span>
                                                    </label>
                                                    <label class="form-radio-label">
                                                        <input class="form-radio-input" type="radio" id="golongan_darah"
                                                            name="golongan_darah" value="B"
                                                            {{ $dataIgd->pasien->golongan_darah=='B' ? 'checked="checked"' : '' }}
                                                            disabled="disabled">
                                                        <span class="form-radio-sign"> &nbsp;&nbsp;B</span>
                                                    </label>
                                                    <label class="form-radio-label">
                                                        <input class="form-radio-input" type="radio" id="golongan_darah"
                                                            name="golongan_darah" value="AB"
                                                            {{ $dataIgd->pasien->golongan_darah=='AB' ? 'checked="checked"' : '' }}
                                                            disabled="disabled">
                                                        <span class="form-radio-sign"> &nbsp;&nbsp;AB</span>
                                                    </label>
                                                    <label class="form-radio-label">
                                                        <input class="form-radio-input" type="radio" id="golongan_darah"
                                                            name="golongan_darah" value="O"
                                                            {{ $dataIgd->pasien->golongan_darah=='O' ? 'checked="checked"' : '' }}
                                                            disabled="disabled">
                                                        <span class="form-radio-sign"> &nbsp;&nbsp;O</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal
                                                Lahir</label>
                                            <div class="col-md-8">
                                                <input type="text" id="tanggal_lahir" name="tanggal_lahir"
                                                    class="form-control input-full tanggal" placeholder="Tanggal Lahir"
                                                    value="{{ date('d-m-Y', strtotime($dataIgd->pasien->tanggal_lahir)) }}"
                                                    disabled="disabled">
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Jenis
                                                Kelamin</label>
                                            <div class="col-md-8">
                                                <div class="form-check" style="justify-content: left;">
                                                    <label class="form-radio-label">
                                                        <input class="form-radio-input" type="radio" id="kelamin"
                                                            name="kelamin" value="Laki-laki"
                                                            {{ $dataIgd->pasien->kelamin=='Laki-laki' ? 'checked="checked"' : '' }}
                                                            disabled="disabled">
                                                        <span class="form-radio-sign"> &nbsp;&nbsp;Laki-laki</span>
                                                    </label>
                                                    <label class="form-radio-label">
                                                        <input class="form-radio-input" type="radio" id="kelamin"
                                                            name="kelamin" value="Perempuan"
                                                            {{ $dataIgd->pasien->kelamin=='Perempuan' ? 'checked="checked"' : '' }}
                                                            disabled="disabled">
                                                        <span class="form-radio-sign"> &nbsp;&nbsp;Perempuan</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Status
                                                Pernikahan</label>
                                            <div class="col-md-8">
                                                <div class="form-check" style="justify-content: left;">
                                                    <label class="form-radio-label">
                                                        <input class="form-radio-input" type="radio"
                                                            id="status_pernikahan" name="status_pernikahan"
                                                            value="Belum Menikah"
                                                            {{ $dataIgd->pasien->status_pernikahan=='Belum Menikah' ? 'checked="checked"' : '' }}
                                                            disabled="disabled">
                                                        <span class="form-radio-sign"> &nbsp;&nbsp;Belum Menikah</span>
                                                    </label>
                                                    <label class="form-radio-label">
                                                        <input class="form-radio-input" type="radio"
                                                            id="status_pernikahan" name="status_pernikahan"
                                                            value="Sudah Menikah"
                                                            {{ $dataIgd->pasien->status_pernikahan=='Sudah Menikah' ? 'checked="checked"' : '' }}
                                                            disabled="disabled">
                                                        <span class="form-radio-sign"> &nbsp;&nbsp;Sudah Menikah</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label"
                                                style="text-align: left;">Pekerjaan</label>
                                            <div class="col-md-8">
                                                <input type="text" id="pekerjaan" name="pekerjaan"
                                                    class="form-control input-full" placeholder="Pekerjaan"
                                                    value="{{ $dataIgd->pasien->pekerjaan }}" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label"
                                                style="text-align: left;">Telepon</label>
                                            <div class="col-md-8">
                                                <input type="text" id="telp" name="telp" class="form-control input-full"
                                                    placeholder="Telepon" value="{{ $dataIgd->pasien->telp }}" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">KTP</label>
                                            <div class="col-md-8">
                                                <div class="input-icon">
                                                    <input type="pokok" id="ktp" name="ktp"
                                                        class="form-control input-full" placeholder="KTP"
                                                        value="{{ $dataIgd->pasien->ktp }}" readonly>
                                                    <span id="ktp_icon" class="input-icon-addon"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">SIM</label>
                                            <div class="col-md-8">
                                                <div class="input-icon">
                                                    <input type="text" id="sim" name="sim"
                                                        class="form-control input-full" placeholder="SIM"
                                                        value="{{ $dataIgd->pasien->sim }}" readonly>
                                                    <span id="sim_icon" class="input-icon-addon"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label"
                                                style="text-align: left;">Passport</label>
                                            <div class="col-md-8">
                                                <div class="input-icon">
                                                    <input type="text" id="passport" name="passport"
                                                        class="form-control input-full" placeholder="Passport"
                                                        value="{{ $dataIgd->pasien->passport }}" readonly>
                                                    <span id="passport_icon" class="input-icon-addon"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label"
                                                style="text-align: left;">Alergi</label>
                                            <div class="col-md-8">
                                                <textarea id="alergi" name="alergi" rows="5"
                                                    class="form-control input-full" placeholder="Alergi"
                                                    readonly>{{ $dataIgd->pasien->alergi }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Keluhan Utama -->
                            <div class="tab-pane fade" id="area-tab-2" role="tabpanel" style="min-height: 300px;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Keluhan
                                                Utama</label>
                                            <div class="col-md-8">
                                                <textarea id="keluhan_utama" name="keluhan_utama" rows="6"
                                                    class="form-control input-full"
                                                    placeholder="Keluhan Utama">{{ $dataIgd->keluhan_utama }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. Riwayat Penyakit -->
                            <div class="tab-pane fade" id="area-tab-3" role="tabpanel" style="min-height: 300px;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-inline form-check">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Riwayat
                                                Penyakit</label>
                                            <div class="col-md-8">
                                                <label class="form-check-label float-left col-12 row">
                                                    <input type="checkbox" id="riwayat_penyakit_tidak_ada"
                                                        name="riwayat_penyakit_tidak_ada" class="form-check-input"
                                                        {{ $information->riwayat_penyakit_tidak_ada=='on' ? 'checked="checked" ' : '' }}>
                                                    <span class="form-check-sign">Tidak Ada</span>
                                                </label>
                                                <label class="form-check-label float-left col-12 row">
                                                    <input type="checkbox" id="riwayat_penyakit_hipertensi"
                                                        name="riwayat_penyakit_hipertensi" class="form-check-input"
                                                        {{ $information->riwayat_penyakit_hipertensi=='on' ? 'checked="checked" ' : '' }}>
                                                    <span class="form-check-sign">Hipertensi</span>
                                                </label>
                                                <label class="form-check-label float-left col-12 row">
                                                    <input type="checkbox" id="riwayat_penyakit_jantung"
                                                        name="riwayat_penyakit_jantung" class="form-check-input"
                                                        {{ $information->riwayat_penyakit_jantung=='on' ? 'checked="checked" ' : '' }}>
                                                    <span class="form-check-sign">Jantung</span>
                                                </label>
                                                <label class="form-check-label float-left col-12 row">
                                                    <input type="checkbox" id="riwayat_penyakit_paruparu"
                                                        name="riwayat_penyakit_paruparu" class="form-check-input"
                                                        {{ $information->riwayat_penyakit_paruparu=='on' ? 'checked="checked" ' : '' }}>
                                                    <span class="form-check-sign">Paru-paru</span>
                                                </label>
                                                <label class="form-check-label float-left col-12 row">
                                                    <input type="checkbox" id="riwayat_penyakit_ginjal"
                                                        name="riwayat_penyakit_ginjal" class="form-check-input"
                                                        {{ $information->riwayat_penyakit_ginjal=='on' ? 'checked="checked" ' : '' }}>
                                                    <span class="form-check-sign">Ginjal</span>
                                                </label>
                                                <label class="form-check-label float-left col-12 row">
                                                    <input type="checkbox" id="riwayat_penyakit_lainnya"
                                                        name="riwayat_penyakit_lainnya" class="form-check-input"
                                                        {{ $information->riwayat_penyakit_lainnya=='on' ? 'checked="checked" ' : '' }}>
                                                    <span class="form-check-sign">Lainnya</span>
                                                </label>
                                                <input type="text" id="riwayat_penyakit_lainnya_desc"
                                                    name="riwayat_penyakit_lainnya_desc" class="form-control input-full"
                                                    value="{{ $information->riwayat_penyakit_lainnya_desc }}"
                                                    placeholder="Lainnya">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 4. Pemeriksaan Umum -->
                            <div class="tab-pane fade" id="area-tab-4" role="tabpanel" style="min-height: 300px;">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card" style="box-shadow: none; margin-bottom: 0px;">
                                            <div class="card-header">
                                                <div class="card-title">UMUM</div>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-4 col-lg-4 col-12">
                                                        <div class="form-group form-inline"
                                                            style="text-align: center; font-weight: bold; font-size: 16px;">
                                                            TRIAGE I - EMEREGENCY
                                                        </div>
                                                        <div class="form-group form-inline">
                                                            <label class="col-md-4 col-form-label"
                                                                style="text-align: left;">Tensi</label>
                                                            <div class="col-md-8">
                                                                <div class="input-group">
                                                                    <input type="text" id="pemeriksaan_umum_1_tensi"
                                                                        name="pemeriksaan_umum_1_tensi"
                                                                        class="form-control rupiah" placeholder="Tensi"
                                                                        value="{{ $information->pemeriksaan_umum_1_tensi }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">mmgh</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group form-inline">
                                                            <label class="col-md-4 col-form-label"
                                                                style="text-align: left;">Nadi</label>
                                                            <div class="col-md-8">
                                                                <div class="input-group">
                                                                    <input type="text" id="pemeriksaan_umum_1_nadi"
                                                                        name="pemeriksaan_umum_1_nadi"
                                                                        class="form-control rupiah" placeholder="Nadi"
                                                                        value="{{ $information->pemeriksaan_umum_1_nadi }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">x/mnt</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group form-inline">
                                                            <label class="col-md-4 col-form-label"
                                                                style="text-align: left;">RR</label>
                                                            <div class="col-md-8">
                                                                <div class="input-group">
                                                                    <input type="text" id="pemeriksaan_umum_1_rr"
                                                                        name="pemeriksaan_umum_1_rr"
                                                                        class="form-control rupiah" placeholder="RR"
                                                                        value="{{ $information->pemeriksaan_umum_1_rr }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">x/mnt</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group form-inline">
                                                            <label class="col-md-4 col-form-label"
                                                                style="text-align: left;">Suhu</label>
                                                            <div class="col-md-8">
                                                                <div class="input-group">
                                                                    <input type="text" id="pemeriksaan_umum_1_suhu"
                                                                        name="pemeriksaan_umum_1_suhu"
                                                                        class="form-control rupiah" placeholder="Nadi"
                                                                        value="{{ $information->pemeriksaan_umum_1_suhu }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">&#176C</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 col-lg-4 col-12">
                                                        <div class="form-group form-inline"
                                                            style="text-align: center; font-weight: bold; font-size: 16px;">
                                                            TRIAGE II - URGENTS
                                                        </div>
                                                        <div class="form-group form-inline">
                                                            <label class="col-md-4 col-form-label"
                                                                style="text-align: left;">Tensi</label>
                                                            <div class="col-md-8">
                                                                <div class="input-group">
                                                                    <input type="text" id="pemeriksaan_umum_2_tensi"
                                                                        name="pemeriksaan_umum_2_tensi"
                                                                        class="form-control" placeholder="Tensi"
                                                                        value="{{ $information->pemeriksaan_umum_2_tensi }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">mmgh</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group form-inline">
                                                            <label class="col-md-4 col-form-label"
                                                                style="text-align: left;">Nadi</label>
                                                            <div class="col-md-8">
                                                                <div class="input-group">
                                                                    <input type="text" id="pemeriksaan_umum_2_nadi"
                                                                        name="pemeriksaan_umum_2_nadi"
                                                                        class="form-control" placeholder="Nadi"
                                                                        value="{{ $information->pemeriksaan_umum_2_nadi }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">x/mnt</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group form-inline">
                                                            <label class="col-md-4 col-form-label"
                                                                style="text-align: left;">RR</label>
                                                            <div class="col-md-8">
                                                                <div class="input-group">
                                                                    <input type="text" id="pemeriksaan_umum_2_rr"
                                                                        name="pemeriksaan_umum_2_rr"
                                                                        class="form-control" placeholder="RR"
                                                                        value="{{ $information->pemeriksaan_umum_2_rr }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">x/mnt</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group form-inline">
                                                            <label class="col-md-4 col-form-label"
                                                                style="text-align: left;">Suhu</label>
                                                            <div class="col-md-8">
                                                                <div class="input-group">
                                                                    <input type="text" id="pemeriksaan_umum_2_suhu"
                                                                        name="pemeriksaan_umum_2_suhu"
                                                                        class="form-control" placeholder="Nadi"
                                                                        value="{{ $information->pemeriksaan_umum_2_suhu }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">&#176C</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 col-lg-4 col-12">
                                                        <div class="form-group form-inline"
                                                            style="text-align: center; font-weight: bold; font-size: 16px;">
                                                            TRIAGE III - ROUTINE CARE
                                                        </div>
                                                        <div class="form-group form-inline">
                                                            <label class="col-md-4 col-form-label"
                                                                style="text-align: left;">Tensi</label>
                                                            <div class="col-md-8">
                                                                <div class="input-group">
                                                                    <input type="text" id="pemeriksaan_umum_3_tensi"
                                                                        name="pemeriksaan_umum_3_tensi"
                                                                        class="form-control" placeholder="Tensi"
                                                                        value="{{ $information->pemeriksaan_umum_3_tensi }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">mmgh</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group form-inline">
                                                            <label class="col-md-4 col-form-label"
                                                                style="text-align: left;">Nadi</label>
                                                            <div class="col-md-8">
                                                                <div class="input-group">
                                                                    <input type="text" id="pemeriksaan_umum_3_nadi"
                                                                        name="pemeriksaan_umum_3_nadi"
                                                                        class="form-control" placeholder="Nadi"
                                                                        value="{{ $information->pemeriksaan_umum_3_nadi }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">x/mnt</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group form-inline">
                                                            <label class="col-md-4 col-form-label"
                                                                style="text-align: left;">RR</label>
                                                            <div class="col-md-8">
                                                                <div class="input-group">
                                                                    <input type="text" id="pemeriksaan_umum_3_rr"
                                                                        name="pemeriksaan_umum_3_rr"
                                                                        class="form-control" placeholder="RR"
                                                                        value="{{ $information->pemeriksaan_umum_3_rr }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">x/mnt</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group form-inline">
                                                            <label class="col-md-4 col-form-label"
                                                                style="text-align: left;">Suhu</label>
                                                            <div class="col-md-8">
                                                                <div class="input-group">
                                                                    <input type="text" id="pemeriksaan_umum_3_suhu"
                                                                        name="pemeriksaan_umum_3_suhu"
                                                                        class="form-control" placeholder="Nadi"
                                                                        value="{{ $information->pemeriksaan_umum_3_suhu }}">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text">&#176C</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="card" style="box-shadow: none; margin-bottom: 0px;">
                                            <div class="card-header">
                                                <div class="card-title">EXTRA ORAL</div>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-4 col-lg-4 col-12">
                                                        <div class="form-group form-inline"
                                                            style="text-align: center; font-weight: bold; font-size: 16px;">
                                                            TRIAGE I - EMEREGENCY
                                                        </div>
                                                        <div class="form-group form-check">
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_extra_oral_1_laserasih_fasial"
                                                                    name="pemeriksaan_extra_oral_1_laserasih_fasial"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_extra_oral_1_laserasih_fasial=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Laserasih fasial</span>
                                                            </label>
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_extra_oral_1_laserasih_pembengkakan"
                                                                    name="pemeriksaan_extra_oral_1_laserasih_pembengkakan"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_extra_oral_1_laserasih_pembengkakan=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Pembengkakan</span>
                                                            </label>
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_extra_oral_1_laserasih_pendarahan"
                                                                    name="pemeriksaan_extra_oral_1_laserasih_pendarahan"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_extra_oral_1_laserasih_pendarahan=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Pendarahan</span>
                                                            </label>
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_extra_oral_1_laserasih_trimus"
                                                                    name="pemeriksaan_extra_oral_1_laserasih_trimus"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_extra_oral_1_laserasih_trimus=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Trimus >1 jari</span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 col-lg-4 col-12">
                                                        <div class="form-group form-inline"
                                                            style="text-align: center; font-weight: bold; font-size: 16px;">
                                                            TRIAGE II - URGENTS
                                                        </div>
                                                        <div class="form-group form-check">
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_extra_oral_2_laserasih_fasial"
                                                                    name="pemeriksaan_extra_oral_2_laserasih_fasial"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_extra_oral_2_laserasih_fasial=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Laserasih fasial</span>
                                                            </label>
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_extra_oral_2_laserasih_pembengkakan"
                                                                    name="oral_secreening" class="form-check-input"
                                                                    {{ $information->pemeriksaan_extra_oral_2_laserasih_pembengkakan=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Pembengkakan</span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 col-lg-4 col-12">
                                                        <div class="form-group form-inline"
                                                            style="text-align: center; font-weight: bold; font-size: 16px;">
                                                            TRIAGE III - ROUTINE CARE
                                                        </div>
                                                        <div class="form-group form-check">
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox" id="pemeriksaan_extra_oral_3_tak"
                                                                    name="pemeriksaan_extra_oral_3_tak"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_extra_oral_3_tak=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">TAK</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="card" style="box-shadow: none; margin-bottom: 0px;">
                                            <div class="card-header">
                                                <div class="card-title">INTRA ORAL</div>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-4 col-lg-4 col-12">
                                                        <div class="form-group form-inline"
                                                            style="text-align: center; font-weight: bold; font-size: 16px;">
                                                            TRIAGE I - EMEREGENCY
                                                        </div>
                                                        <div class="form-group form-check">
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_intra_oral_1_luxasi_gigi"
                                                                    name="pemeriksaan_extra_oral_1_laserasih_fasial"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_intra_oral_1_luxasi_gigi=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Luxasi gigi</span>
                                                            </label>
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_intra_oral_1_pupul_terbuka"
                                                                    name="pemeriksaan_intra_oral_1_pupul_terbuka"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_intra_oral_1_pupul_terbuka=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Pupil Terbuka</span>
                                                            </label>
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_intra_oral_1_pendarahan"
                                                                    name="pemeriksaan_intra_oral_1_pendarahan"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_intra_oral_1_pendarahan=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Pendarahan</span>
                                                            </label>
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_intra_oral_1_trimus"
                                                                    name="pemeriksaan_intra_oral_1_trimus"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_intra_oral_1_trimus=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Trimus >1 jari</span>
                                                            </label>
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_intra_oral_1_lainnya"
                                                                    name="pemeriksaan_intra_oral_1_lainnya"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_intra_oral_1_lainnya=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Lain-lainnya</span>
                                                            </label>
                                                            <input type="text"
                                                                id="pemeriksaan_intra_oral_1_lainnya_desc"
                                                                name="pemeriksaan_intra_oral_1_lainnya_desc"
                                                                class="form-control input-full"
                                                                value="{{ $information->pemeriksaan_intra_oral_1_lainnya_desc }}"
                                                                placeholder="Lainnya">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 col-lg-4 col-12">
                                                        <div class="form-group form-inline"
                                                            style="text-align: center; font-weight: bold; font-size: 16px;">
                                                            TRIAGE II - URGENTS
                                                        </div>
                                                        <div class="form-group form-check">
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_intra_oral_2_luxasi_gigi"
                                                                    name="pemeriksaan_intra_oral_2_luxasi_gigi"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_intra_oral_2_luxasi_gigi=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Luxasi gigi</span>
                                                            </label>
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_intra_oral_2_pupil_terbuka"
                                                                    name="pemeriksaan_intra_oral_2_pupil_terbuka"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_intra_oral_2_pupil_terbuka=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Pupil Terbuka</span>
                                                            </label>
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_intra_oral_2_pendarahan"
                                                                    name="pemeriksaan_intra_oral_2_pendarahan"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_intra_oral_2_pendarahan=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Pendarahan masiv pas
                                                                    eco</span>
                                                            </label>
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_intra_oral_2_trauma"
                                                                    name="pemeriksaan_intra_oral_2_trauma"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_intra_oral_2_trauma=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Trauma dental mayor</span>
                                                            </label>
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_intra_oral_2_lainnya"
                                                                    name="pemeriksaan_intra_oral_2_lainnya"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_intra_oral_2_lainnya=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Lain-lainnya</span>
                                                            </label>
                                                            <input type="text"
                                                                id="pemeriksaan_intra_oral_2_lainnya_desc"
                                                                name="pemeriksaan_intra_oral_2_lainnya_desc"
                                                                class="form-control input-full"
                                                                value="{{ $information->pemeriksaan_intra_oral_2_lainnya_desc }}"
                                                                placeholder="Lainnya">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 col-lg-4 col-12">
                                                        <div class="form-group form-inline"
                                                            style="text-align: center; font-weight: bold; font-size: 16px;">
                                                            TRIAGE III - ROUTINE CARE
                                                        </div>
                                                        <div class="form-group form-check">
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_intra_oral_3_karies"
                                                                    name="pemeriksaan_intra_oral_3_karies"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_intra_oral_3_karies=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Karies dental dengan
                                                                    nyeri</span>
                                                            </label>
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_intra_oral_3_trauma"
                                                                    name="pemeriksaan_intra_oral_3_trauma"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_intra_oral_3_trauma=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Trauma dental minor</span>
                                                            </label>
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_intra_oral_3_pendarahan"
                                                                    name="pemeriksaan_intra_oral_3_pendarahan"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_intra_oral_3_pendarahan=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Pendarahan post exo</span>
                                                            </label>
                                                            <label class="form-check-label float-left col-12 row">
                                                                <input type="checkbox"
                                                                    id="pemeriksaan_intra_oral_3_lainnya"
                                                                    name="pemeriksaan_intra_oral_3_lainnya"
                                                                    class="form-check-input"
                                                                    {{ $information->pemeriksaan_intra_oral_3_lainnya=='on' ? 'checked="checked" ' : '' }}>
                                                                <span class="form-check-sign">Lain-lainnya</span>
                                                            </label>
                                                            <input type="text"
                                                                id="pemeriksaan_intra_oral_3_lainnya_desc"
                                                                name="pemeriksaan_intra_oral_3_lainnya_desc"
                                                                class="form-control input-full"
                                                                value="{{ $information->pemeriksaan_intra_oral_3_lainnya_desc }}"
                                                                placeholder="Lainnya">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 5. Skala Nyeri  -->
                            <div class="tab-pane fade" id="area-tab-5" role="tabpanel" style="min-height: 300px;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Apakah
                                                Merasa Nyeri</label>
                                            <div class="col-md-8">
                                                <div class="form-check" style="justify-content: left;">
                                                    <label class="form-radio-label">
                                                        <input class="form-radio-input" type="radio"
                                                            id="skala_nyeri_terasa" name="skala_nyeri_terasa"
                                                            value="Tidak"
                                                            {{ $information->skala_nyeri_terasa=='Tidak' ? 'checked="checked"' : '' }}>
                                                        <span class="form-radio-sign"> &nbsp;&nbsp;Tidak</span>
                                                    </label>
                                                    <label class="form-radio-label">
                                                        <input class="form-radio-input" type="radio"
                                                            id="skala_nyeri_terasa" name="skala_nyeri_terasa" value="Ya"
                                                            {{ $information->skala_nyeri_terasa=='Ya' ? 'checked="checked"' : '' }}>
                                                        <span class="form-radio-sign"> &nbsp;&nbsp;Ya</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Tingkat
                                                Nyeri (1 s/d 10)</label>
                                            <div class="col-md-8">
                                                <input type="text" id="skala_nyeri_angka" name="skala_nyeri_angka"
                                                    class="form-control input-full" placeholder="Tingkat Nyeri"
                                                    value="{{ $information->skala_nyeri_angka }}">
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label"
                                                style="text-align: left;">Lokasi</label>
                                            <div class="col-md-8">
                                                <input type="text" id="skala_nyeri_lokasi" name="skala_nyeri_lokasi"
                                                    class="form-control input-full" placeholder="Lokasi"
                                                    value="{{ $information->skala_nyeri_terasa }}">
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label"
                                                style="text-align: left;">Durasi</label>
                                            <div class="col-md-8">
                                                <input type="text" id="skala_nyeri_durasi" name="skala_nyeri_durasi"
                                                    class="form-control input-full" placeholder="Durasi"
                                                    value="{{ $information->skala_nyeri_durasi }}">
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label"
                                                style="text-align: left;">Frekuensi</label>
                                            <div class="col-md-8">
                                                <input type="text" id="skala_nyeri_frekuensi"
                                                    name="skala_nyeri_frekuensi" class="form-control input-full"
                                                    placeholder="Frekuensi"
                                                    value="{{ $dataIgd->skala_nyeri_frekuensi }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 6. Riwayat Penyakit -->
                            <div class="tab-pane fade" id="area-tab-6" role="tabpanel" style="min-height: 300px;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-inline form-check">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Skala
                                                Psikologi</label>
                                            <div class="col-md-8">
                                                <label class="form-check-label float-left col-12 row">
                                                    <input type="checkbox" id="skala_psikologi_marah"
                                                        name="skala_psikologi_marah" class="form-check-input"
                                                        {{ $information->skala_psikologi_marah=='on' ? 'checked="checked" ' : '' }}>
                                                    <span class="form-check-sign">Marah</span>
                                                </label>
                                                <label class="form-check-label float-left col-12 row">
                                                    <input type="checkbox" id="skala_psikologi_cemas"
                                                        name="skala_psikologi_cemas" class="form-check-input"
                                                        {{ $information->skala_psikologi_cemas=='on' ? 'checked="checked" ' : '' }}>
                                                    <span class="form-check-sign">Cemas</span>
                                                </label>
                                                <label class="form-check-label float-left col-12 row">
                                                    <input type="checkbox" id="skala_psikologi_gelisah"
                                                        name="skala_psikologi_gelisah" class="form-check-input"
                                                        {{ $information->skala_psikologi_gelisah=='on' ? 'checked="checked" ' : '' }}>
                                                    <span class="form-check-sign">Gelisah</span>
                                                </label>
                                                <label class="form-check-label float-left col-12 row">
                                                    <input type="checkbox" id="skala_psikologi_takut"
                                                        name="skala_psikologi_takut" class="form-check-input"
                                                        {{ $information->skala_psikologi_takut=='on' ? 'checked="checked" ' : '' }}>
                                                    <span class="form-check-sign">Takut</span>
                                                </label>
                                                <label class="form-check-label float-left col-12 row">
                                                    <input type="checkbox" id="skala_psikologi_tidak_masalah"
                                                        name="skala_psikologi_tidak_masalah" class="form-check-input"
                                                        {{ $information->skala_psikologi_tidak_masalah=='on' ? 'checked="checked" ' : '' }}>
                                                    <span class="form-check-sign">Tidak Masalah</span>
                                                </label>
                                                <label class="form-check-label float-left col-12 row">
                                                    <input type="checkbox" id="skala_psikologi_bunuh_diri"
                                                        name="skala_psikologi_bunuh_diri" class="form-check-input"
                                                        {{ $information->skala_psikologi_bunuh_diri=='on' ? 'checked="checked" ' : '' }}>
                                                    <span class="form-check-sign">Kecenderungan Bunuh Diri</span>
                                                </label>
                                                <label class="form-check-label float-left col-12 row">
                                                    <input type="checkbox" id="skala_psikologi_depresi"
                                                        name="skala_psikologi_depresi" class="form-check-input"
                                                        {{ $information->skala_psikologi_depresi=='on' ? 'checked="checked" ' : '' }}>
                                                    <span class="form-check-sign">Depresi</span>
                                                </label>
                                                <label class="form-check-label float-left col-12 row">
                                                    <input type="checkbox" id="skala_psikologi_lainnya"
                                                        name="skala_psikologi_lainnya" class="form-check-input"
                                                        {{ $information->skala_psikologi_lainnya=='on' ? 'checked="checked" ' : '' }}>
                                                    <span class="form-check-sign">Lain-lainnya</span>
                                                </label>
                                                <input type="text" id="skala_psikologi_lainnya_desc"
                                                    name="skala_psikologi_lainnya_desc" class="form-control input-full"
                                                    value="{{ $information->skala_psikologi_lainnya_desc }}"
                                                    placeholder="Lainnya">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 7. Resiko Jatuh  -->
                            <div class="tab-pane fade" id="area-tab-7" role="tabpanel" style="min-height: 300px;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Resiko
                                                Jatuh</label>
                                            <div class="col-md-8">
                                                <div class="form-check" style="justify-content: left;">
                                                    <label class="form-radio-label">
                                                        <input class="form-radio-input" type="radio" id="resiko_jatuh"
                                                            name="resiko_jatuh" value="Ya"
                                                            {{ $information->resiko_jatuh=='Ya' ? 'checked="checked"' : '' }}>
                                                        <span class="form-radio-sign"> &nbsp;&nbsp;Rendah</span>
                                                    </label>
                                                    <label class="form-radio-label">
                                                        <input class="form-radio-input" type="radio" id="resiko_jatuh"
                                                            name="resiko_jatuh" value="Tidak"
                                                            {{ $information->resiko_jatuh=='Ya' ? 'checked="checked"' : '' }}>
                                                        <span class="form-radio-sign"> &nbsp;&nbsp;Tinggi</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label"
                                                style="text-align: left;">Alergi</label>
                                            <div class="col-md-8">
                                                <textarea id="resiko_jatuh_alergi" name="resiko_jatuh_alergi" rows="3"
                                                    class="form-control input-full"
                                                    placeholder="Alergi">{{ $information->resiko_jatuh_alergi }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Tinggi
                                                Badan</label>
                                            <div class="col-md-8">
                                                <input type="text" id="resiko_jatuh_tinggi_badan"
                                                    name="resiko_jatuh_tinggi_badan" class="form-control input-full"
                                                    placeholder="Tinggi Badan"
                                                    value="{{ $information->resiko_jatuh_tinggi_badan }}">
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-4 col-form-label" style="text-align: left;">Berat
                                                Badan</label>
                                            <div class="col-md-8">
                                                <input type="text" id="resiko_jatuh_berat_badan"
                                                    name="resiko_jatuh_berat_badan" class="form-control input-full"
                                                    placeholder="Berat Badan"
                                                    value="{{ $information->resiko_jatuh_berat_badan }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 8. Status Lokalis  -->
                            <div class="tab-pane fade" id="area-tab-8" role="tabpanel" style="min-height: 300px;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-inline">
                                            <label class="col-12 col-form-label"
                                                style="text-align: left;">Diagnosa</label>
                                            <div class="col-12">
                                                <textarea id="status_lokalis_diagnosa" name="status_lokalis_diagnosa"
                                                    rows="5" class="form-control input-full"
                                                    placeholder="Diagnosa">{{ $information->status_lokalis_diagnosa }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-inline">
                                            <label class="col-12 col-form-label" style="text-align: left;">Rencana
                                                Bekerja</label>
                                            <div class="col-12">
                                                <textarea id="status_lokalis_rencana_bekerja"
                                                    name="status_lokalis_rencana_bekerja" rows="5"
                                                    class="form-control input-full"
                                                    placeholder="Rencana Bekerja">{{ $information->status_lokalis_rencana_bekerja }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 9. Evaluasi  -->
                            <div class="tab-pane fade" id="area-tab-9" role="tabpanel" style="min-height: 300px;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group form-inline">
                                            <label class="col-12 col-form-label"
                                                style="text-align: left;">Evaluasi</label>
                                            <div class="col-12">
                                                <textarea id="evaluasi_hasil" name="evaluasi_hasil" rows="8"
                                                    class="form-control input-full"
                                                    placeholder="Evaluasi">{{ $information->evaluasi_hasil }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group form-inline">
                                    <div class="btn-group" style="margin-top: 20px;">
                                        <button id="btn-batal" type="button"
                                            class="btn btn-lg btn-warning">Batal</button>
                                        <button id="btn-simpan" type="submit"
                                            class="btn btn-lg btn-success">Simpan</button>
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
@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
    instalasi_option();

    $('#tanggal_lahir').datepicker({
        format: "dd-mm-yyyy",
        autoclose: true,
        orientation: "bottom"
    });

    $('.select2').select2({
        placeholder: {
            text: 'Select an option',
            allowClear: true
        }
    });

    $('.select2').val(null).trigger('change');
    $('#agama').val('{{ $dataIgd->pasien->agama }}').trigger('change');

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

    // $('#btn-simpan').on('click', function () {
    //     swal({
    //         title: "Simpan data pendaftaran?",
    //         // text: "Simpan data pendaftaran?",
    //         type: "info",
    //         icon: "info",
    //         showCancelButton: true,
    //         showLoaderOnConfirm: true,
    //         buttons: {
    //             cancel: {
    //                 visible: true,
    //                 text: 'Tidak',
    //                 className: 'btn btn-warning'
    //             },
    //             confirm: {
    //                 text: 'Simpan',
    //                 className: 'btn btn-success'
    //             }
    //         }
    //     }).then((Confirm) => {
    //         if (Confirm) {
    //             var dataForm = $("#form_pendaftaran").serialize();
    //             $.ajax({
    //                 headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
    //                 url: "{{ url('pendaftaran/create') }}",
    //                 type: "post",
    //                 data: dataForm,
    //                 success: function (response) {
    //                     if (response.status == true) {
    //                         swal({
    //                             title: response.message,
    //                             type: "success",
    //                             icon: "success",
    //                             showCancelButton: false,
    //                             showLoaderOnConfirm: true,
    //                             buttons: {
    //                                 confirm: {
    //                                     text: 'Ok',
    //                                     className: 'btn btn-info'
    //                                 }
    //                             }
    //                         }).then((Confirm) => {
    //                             if (Confirm) {
    //                                 location.replace('{{ url("pendaftaran") }}');
    //                             }
    //                         });
    //                     } else {
    //                         swal({
    //                             title: response.message,
    //                             type: 'error',
    //                             icon: 'error'
    //                         });
    //                     }
    //                 },
    //                 error: function (jqXHR, textStatus, errorThrown) {
    //                     console.log(textStatus, errorThrown);
    //                 }
    //             });
    //         } else {
    //             swal.close();
    //         }
    //     });
    // });

    $('#instalasi_id').on('change', function () {
        // Search riwayat pasien Oral Screening
        var alertMessage = '';
        if ($('#instalasi_id').val() != 1 && $('#instalasi_id').val() != null) {
            if ($('#pasien_id').val() != null) {
                $.ajax({
                    url: "{{ url('pendaftaran/getLastRiwayatPasien?id=') }}" + $('#pasien_id').val(),
                    type: "get",
                    success: function (response) {
                        if (response.status == false) {
                            if (response.data == null) {
                                alertMessage = '<div class="alert alert-warning" role="alert" style="width: 100%;"> ' +
                                    '<span data-notify="icon" class="fa fa-bell"></span>' +
                                    '<strong style="padding-left: 40px;">Pasien belum pernah melakukan Oral Screening.</strong>' +
                                    '</div>';
                            } else {
                                alertMessage = '<div class="alert alert-warning" role="alert" style="width: 100%;"> ' +
                                    '<span data-notify="icon" class="fa fa-bell"></span>' +
                                    '<strong style="padding-left: 40px;">Pasien terakhir melakukan Oral Screening pada tanggal : ' + create_tanggal_indo(response.data['datetime']) + '</strong>' +
                                    '</div>';
                            }

                            $('#alert_oral_screening').html(alertMessage);
                            $('#oral_secreening').attr('checked', 'checked');
                        } else {
                            alertMessage = '<div class="alert alert-success" role="alert" style="width: 100%;"> ' +
                                '<span data-notify="icon" class="fas fa-check"></span>' +
                                '<strong style="padding-left: 40px;">Pasien terakhir melakukan Oral Screening pada tanggal : ' + create_tanggal_indo(response.data['datetime']) + '</strong>' +
                                '</div>';
                            $('#alert_oral_screening').html(alertMessage);
                            $('#oral_secreening').removeAttr('checked');
                        }
                    }
                });
            } else {
                alertMessage = '<div class="m-alert m-alert--icon alert alert-warning" role="alert" style="width: 100%;"> ' +
                    '<div class="m-alert__icon">' +
                    '<i class="la la-warning"></i>' +
                    '</div>' +
                    '<div class="m-alert__text">' +
                    '<strong>Pasien Baru harus melakukan Oral Screening !</strong>' +
                    '</div>' +
                    '</div>';
                $('#alert_oral_screening').html(alertMessage);
                $('#oral_secreening').attr('checked', 'checked');
            }
        } else {
            alertMessage = '';
            $('#alert_oral_screening').html(alertMessage);
            $('#oral_secreening').removeAttr('checked');
        }

        instalasi_option();
    });

    $('#btn-batal').on('click', function () {
        location.reload();
    });

    function writeInformationPasien() {
        if ($('#pasien_id').val() != null) {
            $.ajax({
                url: "{{ url('master/getDetailPasien?id=') }}" + $('#pasien_id').val(),
                type: "get",
                success: function (response) {
                    var informasi1 = '<b>' + response.nama + '</b><br>' +
                        response.alamat + '<br>' +
                        response.agama + '<br>' +
                        'Gol. Darah : ' + response.golongan_darah + '<br>';
                    var informasi2 = create_tanggal_indo(response.tanggal_lahir) + '<br>' +
                        response.kelamin + '<br>' +
                        response.status_pernikahan + '<br>' +
                        response.telp + '<br>' +
                        'Alergi : ' + response.alergi;
                    $('#informasi1').html(informasi1);
                    $('#informasi2').html(informasi2);
                }
            });
        } else {
            var informasi1 = '<b>' + $('#nama').val() + '</b> (Pasien Baru)<br>' +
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
                $('#option_unit').hide();
                break;
            case '2':
                $('#option_igd').hide();
                $('#option_unit').show();
                break;
            case '3':
                $('#option_igd').hide();
                $('#option_unit').show();
                break;
            case '':
                $('#option_igd').hide();
                $('#option_unit').hide();
                break;
            default:
                $('#option_igd').hide();
                $('#option_unit').hide();
        }
    }

    $('#pasien_id').on('change', function () {
        writeInformationPasien();
        $('#instalasi_id').trigger('change');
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
        minimumInputLength: 3,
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
</script>
@endpush
