@extends('layouts.apps_pendaftaran')

@push('css')
<style>
    .displayElement {
        display: 'block !important';
    }
    .hideElement {
        display: 'none !important';
    }
</style>
@endpush

@section('body')
    <div class="main" style="padding-top: 50px">
        <div class="container" id="pendaftaran-online" style="display: block;">
            <form action="" method="POST" id="form-pendaftaran">
                <div class="row d-flex justify-content-md-center">
                    <div class="col-md-10">
                        <div class="card">
                            <div class="card-body p-5">
                                <h2 class="text-center" style="font-weight: 600;">Pendaftaran Online Pasien<br>RSIGM Sultan Agung Semarang</h2>
                                <div class="container mt-5">
                                    <div class="text-center mb-5">
                                        <ul class="nav nav-tabs nav-secondary justify-content-center nav-fill" id="form-wizard" role="tablist">
                                            <li class="nav-item">
                                                <h4 style="font-weight: 600;" class="nav-link active" id="steps-1" data-pos='1' data-toggle="pill" href="#tab1" aria-controls="1" aria-selected="true">Daftar Pasien</h4>
                                            </li>
                                            <li class="nav-item">
                                                <h4 style="font-weight: 600;" class="nav-link" id="steps-2" data-pos='2' data-toggle="pill" href="#tab2" aria-controls="2" aria-selected="false">Biodata Pasien</h4>
                                            </li>
                                            <li class="nav-item">
                                                <h4 style="font-weight: 600;" class="nav-link" id="steps-3" data-pos='3' data-toggle="pill" href="#tab3" aria-controls="3" aria-selected="false">Pilih Poli/Unit</h4>
                                            </li>
                                            <li class="nav-item">
                                                <h4 style="font-weight: 600;" class="nav-link" id="steps-4" data-pos='4' data-toggle="pill" href="#tab4" aria-controls="4" aria-selected="false">Konfirmasi Pendaftaran</h4>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="tab-content mt-2 mb-3" id="steps-tab">

                                        <div class="tab-pane show active" id="tab1" role="tabpanel" aria-labelledby="pills-home-tab">
                                            <h3 class="text-center mb-5" style="font-weight: 600;">Saudara Sebagai?</h3>
                                            <div class="row d-flex justify-content-md-center">
                                                <div class="col-md-4 text-center">
                                                    <button class="btn btn-primary" style="margin: 10px 0" id="btn-pasien-lama" type="button">Saya Pasien Lama</button>
                                                </div>
                                                <div class="col-md-4 text-center">
                                                    <button class="btn btn-primary" style="margin: 10px 0" id="btn-pasien-baru" type="button">Saya Pasien Baru</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane" id="tab2" role="tabpanel" aria-labelledby="pills-profile-tab">

                                            <!-- Pasien lama -->
                                            <div class="row d-flex justify-content-md-center" id="tab2-pasien-lama" style="display: none !important;">
                                                <div class="col-md-10">
                                                    <h2 class="title-field col-md-12 text-center" style="font-weight: 600;">Silahkan isi nomor KTP / SIM / PASSPORT Saudara</h2>
                                                    <div class="form-group form-inline">
                                                        <div class="col-md-12 p-0">
                                                            <div class="input-group">
                                                                <input type="number" id="nik_pasien_lama" name="nik_pasien_lama" class="form-control" placeholder="KTP / SIM / PASSPORT" aria-label="" aria-describedby="basic-addon1">
                                                                <div class="input-group-prepend">
                                                                    <button id="btn-cari" class="btn btn-primary" type="button">Cari Data</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- NIK TELAH TERCATAT -->
                                                <div class="col-md-12">
                                                    <div class="nik_telah_tercatat" style="display: none;">
                                                        <div class="row justify-content-md-center" style="margin-top:30px; ">
                                                            <div class="col-md-7">
                                                                <h5 class="title-field text-center">Saudara telah tercatat sebagai pasien di RSIGM Sultan Agung Semarang</h5>
                                                                <div class="informasi_pasien my-3"></div>
                                                                <h5 class="title-field text-center">Klik Selanjutnya untuk memilih Poli/Unit</h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- NIK BELUM TERCATAT -->
                                                <div class="col-md-12">
                                                    <div class="nik_belum_tercatat" style="display: none;">
                                                        <div class="row justify-content-md-center" style="margin-top:30px; ">
                                                            <div class="col-md-7">
                                                                <h5 class="title-field text-center">Saudara belum tercatat sebagai pasien di RSIGM Sultan Agung Semarang</h5>
                                                                <h5 class="title-field text-center">Silahkan kembali dan pilih menu 'Saya Pasien Baru'</h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- NIK TELAH TERDAFTAR -->
                                                <div class="col-md-12">
                                                    <div class="nik_telah_terdaftar" style="display: none;">
                                                        <div class="row justify-content-md-center" style="margin-top:30px; ">
                                                            <div class="col-md-7">
                                                                <h5 class="title-field text-center">Biodata Saudara telah terdaftar</h5>
                                                                <div class="informasi_pasien mt-3"></div>
                                                                <h5 class="mt-5">Melakukan pendaftaran untuk poli/ unit</h5>
                                                                <div class="bg-info p-2 text-center"><span class="text-white" id="konfirmasi-lama-terdaftar-unit_id"></span></div>
                                                                <h5 class="mt-3">Pada Tanggal</h5>
                                                                <div class="bg-info p-2 text-center"><span class="text-white" id="konfirmasi-lama-terdaftar-tanggal_kunjungan"></span></div>
                                                                <h5 class="title-field mt-3 text-center">Klik Selanjutnya untuk mencetak kartu pendaftaran</h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <!-- Pasien baru -->
                                            <div class="row d-flex justify-content-md-center" id="tab2-pasien-baru" style="display: none !important;">
                                                <div class="col-md-10">
                                                    <h2 class="text-center" style="font-weight: 600;">Formulir Pendaftaran Pasien Baru</h2>
                                                    <h2 style="font-weight: 600">Data diri</h2>
                                                    <div class="form-group form-inline form-pasien-baru form-error">
                                                        <label class="col-md-4 col-form-label pl-0" style="text-align: left;">KTP / SIM / PASSPORT</label>
                                                        <div class="col-md-8 p-0">
                                                            <input type="text" id="nik_pasien" name="nik_pasien" class="form-control input-full" value="" placeholder="KTP / SIM / PASSPORT">
                                                            <small id="error-saat-terdaftar" class="text-danger"></small><br>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-inline form-pasien-baru form-error">
                                                        <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Nama Pasien</label>
                                                        <div class="col-md-8 p-0">
                                                            <input type="text" id="nama" name="nama" class="form-control input-full" value="" placeholder="Nama Pasien">
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-inline form-pasien-baru form-error">
                                                        <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Jenis Kelamin</label>
                                                        <div class="col-md-8 p-0">
                                                            <div class="form-check" style="justify-content: left;">
                                                                <label class="form-radio-label">
                                                                    <input class="form-radio-input" type="radio" id="kelamin" name="kelamin" value="Laki-laki" checked="checked">
                                                                    <span class="form-radio-sign"> &nbsp;&nbsp;Laki-laki</span>
                                                                </label>
                                                                <label class="form-radio-label">
                                                                    <input class="form-radio-input" type="radio" id="kelamin" name="kelamin" value="Perempuan">
                                                                    <span class="form-radio-sign"> &nbsp;&nbsp;Perempuan</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-inline form-pasien-baru">
                                                        <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Status Pernikahan</label>
                                                        <div class="col-md-8 p-0">
                                                            <div class="form-check" style="justify-content: left;">
                                                                <label class="form-radio-label">
                                                                    <input class="form-radio-input" type="radio" id="status_pernikahan" name="status_pernikahan" value="Belum Menikah" checked="checked">
                                                                    <span class="form-radio-sign"> &nbsp;&nbsp;Belum Menikah</span>
                                                                </label>
                                                                <label class="form-radio-label">
                                                                    <input class="form-radio-input" type="radio" id="status_pernikahan" name="status_pernikahan" value="Sudah Menikah">
                                                                    <span class="form-radio-sign"> &nbsp;&nbsp;Sudah Menikah</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-inline form-pasien-baru">
                                                        <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Tanggal Lahir</label>
                                                        <div class="col-md-8 p-0">
                                                            <input type="text" id="tanggal_lahir" name="tanggal_lahir" class="form-control input-full tanggal-lahir" autocomplete="off" placeholder="Tanggal Lahir" onchange="getUmur();">
                                                            <span id="informasi_umur" style="font-weight: bold; color: green;">Umur : 0 Tahun.</span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-inline form-pasien-baru">
                                                        <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Golongan Darah</label>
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
                                                                    <input class="form-radio-input" type="radio" id="golongan_darah" name="golongan_darah" value="Tidak Tahu" checked="checked">
                                                                    <span class="form-radio-sign"> &nbsp;&nbsp;Tidak Tahu</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-inline form-pasien-baru">
                                                        <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Agama</label>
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
                                                    <div class="form-group form-inline form-pasien-baru">
                                                        <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Provinsi</label>
                                                        <div class="col-md-8 p-0">
                                                            <select id="provinsi_id" name="provinsi_id" class="form-group input-full required" style="width: 100%;">
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-inline form-pasien-baru">
                                                        <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Kota</label>
                                                        <div class="col-md-8 p-0">
                                                            <select id="kota_id" name="kota_id" class="form-group input-full required" style="width: 100%;">
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-inline form-pasien-baru">
                                                        <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Kecamatan</label>
                                                        <div class="col-md-8 p-0">
                                                            <select id="kecamatan_id" name="kecamatan_id" class="form-group input-full required" style="width: 100%;">
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-inline form-pasien-baru">
                                                        <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Kelurahan</label>
                                                        <div class="col-md-8 p-0">
                                                            <select id="kelurahan_id" name="kelurahan_id" class="form-group input-full required" style="width: 100%;">
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-inline form-pasien-baru">
                                                        <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Alamat</label>
                                                        <div class="col-md-8 p-0">
                                                            <textarea id="alamat" name="alamat" rows="2" class="form-control input-full" placeholder="Jalan Kaligawe Raya No 4"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-inline form-pasien-baru">
                                                        <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Telepon</label>
                                                        <div class="col-md-8 p-0">
                                                            <input type="text" id="telp" name="telp" class="form-control input-full" placeholder="081234******" value="">
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-inline form-pasien-baru">
                                                        <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Pendidikan Terakhir</label>
                                                        <div class="col-md-8 p-0">
                                                            <select id="pendidikan_id" name="pendidikan_id" class="form-group input-full required select2" style="width: 100%;">
                                                                @foreach($pendidikanList as $pendidikan)
                                                                    <option value="{{ $pendidikan->id }}">{{ $pendidikan->pendidikan }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-inline form-pasien-baru">
                                                        <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Pekerjaan</label>
                                                        <div class="col-md-8 p-0">
                                                            <select id="pekerjaan_id" name="pekerjaan_id" class="form-group input-full required select2" style="width: 100%;">
                                                                @foreach($pekerjaanList as $pekerjaan)
                                                                    <option value="{{ $pekerjaan->id }}">{{ $pekerjaan->pekerjaan }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-inline form-pasien-baru">
                                                        <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Alergi</label>
                                                        <div class="col-md-8 p-0">
                                                            <textarea id="alergi" name="alergi" rows="2" value="-" class="form-control input-full" placeholder="Alergi"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane" id="tab3" role="tabpanel" aria-labelledby="pills-contact-tab">
                                            <div class="row d-flex justify-content-md-center" id="tab3-pasien" style="display: none !important;">
                                                <div class="col-md-10">
                                                    <h2 class="text-center" style="font-weight: 600;">Pilih Unit/ Poli dan Tanggal Kunjungan</h2>
                                                    <div class="form-group form-inline form-pasien-baru" id="master_unit">
                                                        <label class="col-md-4 col-form-label pl-0 pl-0" style="text-align: left;">Poli / Unit</label>
                                                        <div class="col-md-8 p-0">
                                                            <select id="unit_id" name="unit_id" class="form-control select2" style="width: 100%;">
                                                                @foreach($unit as $unitList)
                                                                    <option value="{{ $unitList->id }}">{{ $unitList->unit }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-inline form-pasien-baru">
                                                        <label class="col-md-4 col-form-label pl-0 pl-0" style="text-align: left;">Tanggal Kunjungan</label>
                                                        <div class="col-md-8 p-0">
                                                            <input type="date" class="form-control input-full" name="tanggal_kunjungan" placeholder="Tanggal Kunjungan" id="tanggal_kunjungan" required value="{{ date('Y-m-d', strtotime(now())) }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane" id="tab4" role="tabpanel" aria-labelledby="pills-contact-tab">

                                            <!-- Pasien baru -->
                                            <div class="row d-flex justify-content-md-center" id="tab4-pasien-baru" style="display: none !important;">
                                                <div class="col-md-10">
                                                    <h2 class="text-center" style="font-weight: 600;">Halaman Konfirmasi</h2>
                                                    <h5 class="text-center mb-5">Pastikan data yang saudara isi benar</h5>
                                                    <div class="row">
                                                        <div class="col-md-10">
                                                            <table>
                                                                <tr>
                                                                    <td style="font-size: 16px">KTP/ SIM/ PASSPORT</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-nik_pasien">:</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Nama Pasien</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-nama">:</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Jenis Kelamin</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-kelamin">:</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Status Pernikahan</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-status_pernikahan">:</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Tanggal Lahir</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-tanggal_lahir">:</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Golongan Darah</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-golongan_darah">:</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Agama</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-agama">:</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Provinsi</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-provinsi_id-pasien">:</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Kota</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-kota_id-pasien">:</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Kecamatan</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-kecamatan_id-pasien">:</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Kelurahan</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-kelurahan_id-pasien">:</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Alamat</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-alamat">:</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Telepon</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-telp">:</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Pendidikan Terakhir</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-pendidikan_id">:</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Pekerjaan</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-pekerjaan_id">:</td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Alergi</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-alergi">:</td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <h5 class="mt-5">Melakukan pendaftaran untuk poli/ unit</h5>
                                                    <div class="bg-info p-2 text-center"><span class="text-white" id="konfirmasi-unit_id"></span></div>
                                                    <h5 class="mt-3">Pada Tanggal</h5>
                                                    <div class="bg-info p-2 text-center"><span class="text-white" id="konfirmasi-tanggal_kunjungan"></span></div>
                                                </div>
                                            </div>

                                            <!-- Pasien lama -->
                                            <div class="row d-flex justify-content-md-center" id="tab4-pasien-lama" style="display: none !important;">
                                                <div class="col-md-10">
                                                    <h2 class="text-center" style="font-weight: 600;">Halaman Konfirmasi</h2>
                                                    <h5 class="text-center mb-5">Pastikan data yang saudara isi benar</h5>
                                                    <div class="row">
                                                        <div class="col-md-8">
                                                            <table>
                                                                <tr>
                                                                    <td style="font-size: 16px">Nama Lengkap</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-lama-nama"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Jenis Kelamin</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-lama-kelamin"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Tanggal Lahir</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-lama-tanggal_lahir"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="font-size: 16px">Alamat</td>
                                                                    <td style="font-size: 16px" id="konfirmasi-lama-alamat"></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <h5 class="mt-5">Melakukan pendaftaran untuk poli/ unit</h5>
                                                    <div class="bg-info p-2 text-center"><span class="text-white" id="konfirmasi-lama-unit_id"></span></div>
                                                    <h5 class="mt-3">Pada Tanggal</h5>
                                                    <div class="bg-info p-2 text-center"><span class="text-white" id="konfirmasi-lama-tanggal_kunjungan"></span></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer py-5" style="display: block;">
                                <div class="row d-flex justify-content-md-center">
                                    <div class="col-md-10">
                                        <button class="btn btn-default float-left" id="btn-prev" style="display: none;" type="button">Sebelumnya</button>
                                        <button class="btn btn-success float-right" id="btn-next" style="display: none;" type="button">Selanjutnya</button>
                                        <button class="btn btn-success float-right" id="btn-daftar" style="display: none;" type="button">Selesai</button>
                                        <button class="btn btn-success float-right" id="btn-cetak" style="display: none;" type="button">Selanjutnya</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="container" id="pendaftaran-success" style="display: none;">
            <div class="row d-flex justify-content-md-center">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body text-center p-5">
                            <h2 style="font-weight:600">Pendaftaran Berhasil</h2>
                            <p style="margin:20px 0px;font-size: 16px;" class="text-center">Selamat, Saudara berhasil melakukan Pendaftaran dengan nomor pendaftaran</p>
                            <div class="informasi_pendaftaran_nomor"></div>
                            <p style="margin:20px 0px; font-size: 16px;">Pada Poli/ Unit</p>
                            <div class="informasi_pendaftaran_poli"></div>
                            <p style="margin:20px 0px;font-size: 16px;">Tanggal</p>
                            <div class="informasi_pendaftaran_tanggal"></div>
                            <div class="informasi_pendaftaran_button"></div>
                        </div>
                        <div class="card-footer text-center">
                            <a class="btn btn-default" onclick="reload();">
                                Selesai
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="preloader" class="text-center" style="display: none;">
        <img src="{{url('assets/img/favicon-min.png')}}" class="star-preloader">
    </div>
@endsection

@push('javascript')
<script>
    
    function allowTab(curPos)
    {
        $('#steps-1').addClass('text-success');
        $('#steps-' + (curPos - 1)).addClass('text-success');
        $('#steps-' + (curPos + 1)).removeClass('text-success');

        $('#steps-' + (curPos - 1)).prop('disabled', false);
        $('#steps-' + (curPos + 1)).prop('disabled', true);
        $('#steps-' + (curPos + 2)).prop('disabled', true);
        $('#steps-' + (curPos + 3)).prop('disabled', true);
    }

    $('#btn-prev').on('click', function() {
        var curPos = $('ul#form-wizard li h4.active').data('pos');
        if(curPos != 1) {
            if (curPos == 2) {
                $('#btn-prev').hide();
                $('#btn-next').hide();
                $('#form-pendaftaran')[0].reset();
            }
            --curPos;
            $('#steps-' + curPos).tab('show');
            $('#btn-daftar').hide();
            // $('#btn-next').show();
            $('#btn-cetak').hide();

        }

        allowTab(curPos);
    });

    $('#btn-next').on('click', function() {
        var curPos = $('ul#form-wizard li h4.active').data('pos');
        if(curPos != 4) {
            if (curPos == 3) {
                $('#btn-next').hide();
                $('#btn-daftar').show();
            } else {
                $('#btn-daftar').hide();
                $('#btn-next').show();
            }
            ++curPos;
            $('#steps-' + curPos).tab('show');
            $('#btn-cetak').hide();
        }
        allowTab(curPos);
    });

    $(document).ready(function () {
        $('#preloader').hide();
        allowTab(1);
    });

    $('#btn-pasien-lama').on('click', function() {
        $('#tab2-pasien-lama').attr('style', 'display: block');
        $('#tab3-pasien').attr('style', 'display: block');
        $('#tab4-pasien-lama').attr('style', 'display: block');
        $('#tab2-pasien-baru').attr('style', 'display: none !important');
        $('#tab4-pasien-baru').attr('style', 'display: none !important');
        $('#steps-2').tab('show');
        $('#btn-prev').show();
    })

    $('#btn-pasien-baru').on('click', function() {
        $('#tab2-pasien-lama').attr('style', 'display: none !important');
        $('#tab3-pasien').attr('style', 'display: block');
        $('#tab4-pasien-lama').attr('style', 'display: none !important');
        $('#tab2-pasien-baru').attr('style', 'display: block');
        $('#tab4-pasien-baru').attr('style', 'display: block');
        $('#steps-2').tab('show');
        $('#btn-prev').show();
        $('#btn-next').show();
    })

    

</script>

<script>
    
    var idPendaftaran; 
    $('.select2').select2();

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
    });

    function formatRepoWilayahProvinsi(repo) {
        if (repo.loading) {
            return repo.text;
        }

        var $container = $(
            "<div class='select2-result-repository clearfix'>" +
            "<div class='select2-result-repository__meta'>" +
            "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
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
    });

    function formatRepoWilayahKota(repo) {
        if (repo.loading) {
            return repo.text;
        }

        var $container = $(
            "<div class='select2-result-repository clearfix'>" +
            "<div class='select2-result-repository__meta'>" +
            "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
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
    });

    function formatRepoWilayahKecamatan(repo) {
        if (repo.loading) {
            return repo.text;
        }

        var $container = $(
            "<div class='select2-result-repository clearfix'>" +
            "<div class='select2-result-repository__meta'>" +
            "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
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
    });

    function formatRepoWilayahKelurahan(repo) {
        if (repo.loading) {
            return repo.text;
        }

        var $container = $(
            "<div class='select2-result-repository clearfix'>" +
            "<div class='select2-result-repository__meta'>" +
            "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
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

    function getUmur() {
        var today = new Date();
        var birthDate = $('#tanggal_lahir').val();
        
        var tahun = birthDate.slice(0,4);
        var hari  = birthDate.slice(8,11);
        var bulan = birthDate.slice(5,7);
        birthDate = tahun +"-"+ bulan +"-"+ hari;
        birthDate = new Date(birthDate);
        var age = today.getFullYear() - birthDate.getFullYear();
        var m = today.getMonth() - birthDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }
        $('#informasi_umur').html('Umur : ' + age + ' Tahun.'); 
    }
</script>

<script>
    $('#btn-cari').on('click', function() {
        $('#overlay').show();
            $.ajax({
                type: 'ajax',
                method: 'get',
                url: '{{ url("/pendaftaranOnline/cari") }}',
                data: {
                    "id": $('#nik_pasien_lama').val()
                },
                async: true,
                dataType: 'json',
                success: function (response) {
                    $('#overlay').hide();
                    console.log(response);
                    if ( response.status == true ) {
                        var informasi = '<input type="hidden" id="pasien_id" name="pasien_id" value="' + response.data.id + '"/>' + 
                        '<input type="hidden" id="nomor_rm" name="nomor_rm" value="' + response.data.nomor_rm + '"/>' +
                        '<div>' + '<table>' + '<tbody>' +
                            '<tr>' +
                                '<td style="font-size: 16px" class="title">Nama Lengkap</td>' +
                                '<td style="font-size: 16px">: '+ response.data.nama +'</td>' +
                            '</tr>' +
                            '<tr>' +
                                '<td style="font-size: 16px" class="title">Jenis Kelamin</td>' +
                                '<td style="font-size: 16px">: '+ response.data.kelamin +'</td>' +
                            '</tr>' +
                            '<tr>' +
                                '<td style="font-size: 16px" class="title">Tanggal Lahir</td>' +
                                '<td style="font-size: 16px">: '+ response.data.tanggal_lahir +'</td>' +
                            '</tr>' +
                            '<tr>' +
                                '<td style="font-size: 16px" class="title">Alamat</td>' +
                                '<td style="font-size: 16px">: '+ response.data.alamat +'</td>' +
                            '</tr>' +
                        '</tbody>' + '</table>' + '</div>';
                        
                        var log_daftar      = '';
                        var tombol_kartu      = '';

                        $('#konfirmasi-lama-nama').html(": " + response.data.nama);
                        $('#konfirmasi-lama-kelamin').html(": " + response.data.kelamin);
                        $('#konfirmasi-lama-tanggal_lahir').html(": " + response.data.tanggal_lahir);
                        $('#konfirmasi-lama-alamat').html(": " + response.data.alamat);

                        for (let i = 0; i < response.data.log_pendaftaran_today.length; i++) {
                                var log_daftar  = '<h3 style="font-weight: 600">'+
                                    response.data.log_pendaftaran_today[i].nomor_pendaftaran +
                                    '</h3>';

                                var informasi_tanggal  = '<h3 style="font-weight: 600">'+
                                    response.data.log_pendaftaran_today[i].datetime.substr(0,10) +
                                    '</h3>';

                                var informasi_poli  = '<h3 style="font-weight: 600">'+
                                    response.data.log_pendaftaran_today[i].master_unit.deskripsi +
                                    '</h3>';

                                var tombol_kartu = '<div class="row d-flex justify-content-md-center">' +
                                    '<div class="col-md-4">' +
                                        '<a href="/pendaftaranOnline/cetak?dl=true&id='+response.data.log_pendaftaran_today[i].id+'" style="text-decoration: none;"><div class="btn btn-success" style="margin:20px 0px;">Unduh Kartu Pendaftaran</div></a>'+
                                    '</div>'+
                                    '<div class="col-md-4">'+
                                        '<a href="/pendaftaranOnline/cetak?id='+response.data.log_pendaftaran_today[i].id+'" style="text-decoration: none;" target="_blank"><div class="btn btn-success" style="margin:20px 0px;">Cetak Kartu Pendaftaran</div></a>'+
                                    '</div>';
                        }

                        $('.informasi_pasien').html(informasi);
                        $('.informasi_pendaftaran_tanggal').html(informasi_tanggal);
                        $('.informasi_pendaftaran_poli').html(informasi_poli);
                        $('.informasi_pendaftaran_nomor').html(log_daftar);
                        $('.informasi_pendaftaran_button').html(tombol_kartu);
                        
                        if (response.data.log_pendaftaran_today.length==0) {
                            status_tercatat();
                        } else {
                            $('#konfirmasi-lama-terdaftar-unit_id').html(response.data.log_pendaftaran_today[0].master_unit.deskripsi);
                            $('#konfirmasi-lama-terdaftar-tanggal_kunjungan').html(response.data.log_pendaftaran_today[0].datetime.substr(0,10));
                            $('#selanjutnya-btn').css('display', 'block');
                            status_terdaftar();
                        }

                    } else {
                        status_belum_tercatat();
                    }

                },
                error: function () {
                    $('#overlay').hide();
                    swal({
                        title: response.message,
                        type: 'error',
                        icon: 'error'
                    });
                }

            }); 
    });

    function status_tercatat() {
        $('#btn-next').show();
        $('#btn-prev').show();
        $('#btn-cetak').hide();
        $('.nik_telah_tercatat').css('display', 'block');
        $('.nik_telah_tercatat :input').attr("disabled", false);
        $('.nik_belum_tercatat').css('display', 'none');
        $('.nik_belum_tercatat :input').attr("disabled", true);
        $('.nik_telah_terdaftar').css('display', 'none');
        $('#btn-Selanjutnya').css('display', 'none');
    }

    function status_belum_tercatat() {
        $('#btn-next').hide();
        $('#btn-prev').show();
        $('#btn-cetak').hide();
        $('.nik_telah_tercatat').css('display', 'none');
        $('.nik_belum_tercatat').css('display', 'block');
        $('.nik_belum_tercatat :input').attr("disabled", false);
        $('.nik_telah_terdaftar').css('display', 'none');
    }

    function status_terdaftar() {
        $('#btn-next').hide();
        $('#btn-prev').show();
        $('#btn-cetak').show();
        $('.nik_telah_tercatat').css('display', 'none');
        $('.nik_telah_tercatat :input').attr("disabled", true);
        $('.nik_belum_tercatat').css('display', 'none');
        $('.nik_belum_tercatat :input').attr("disabled", true);
        $('.nik_telah_terdaftar').css('display', 'block');
    }

    $(document).ready(function() {
        var biodata = [
            { name : 'nik_pasien', type  : 'text'}, 
            { name : 'nama', type  : 'text'},
            { name : 'kelamin', type  : 'radio'},
            { name : 'status_pernikahan', type  : 'radio'},
            { name : 'tanggal_lahir', type  : 'date'},
            { name : 'alamat', type  : 'text'},
            { name : 'golongan_darah', type  : 'radio'},
            { name : 'agama', type  : 'select'},
            { name : 'provinsi_id', type  : 'select2'},
            { name : 'kota_id', type  : 'select2'},
            { name : 'kecamatan_id', type  : 'select2'},
            { name : 'kelurahan_id', type  : 'select2'},
            { name : 'telp', type  : 'text'},
            { name : 'pendidikan_id', type  : 'select'},
            { name : 'pekerjaan_id', type  : 'select'},
            { name : 'alergi' , type  : 'text'},
            { name : 'tanggal_kunjungan', type : 'date'},
            { name : 'unit_id', type : 'select'}
        ];

        function updateKonfirmasi()
        {
            $('#konfirmasi-kelamin').html(": " + $('#kelamin').val());
            $('#konfirmasi-status_pernikahan').html(": " + $('#status_pernikahan').val());
            $('#konfirmasi-agama').html(": " + $('#agama').val());
            $('#konfirmasi-golongan_darah').html(": " + $('#golongan_darah').val());
            $('#konfirmasi-pendidikan_id').html(": " + $('#pendidikan_id option:selected').text());
            $('#konfirmasi-pekerjaan_id').html(": " + $('#pekerjaan_id option:selected').text());
            $('#konfirmasi-unit_id').html($('#unit_id option:selected').text());
            $('#konfirmasi-lama-unit_id').html($('#unit_id option:selected').text());
            $('#konfirmasi-tanggal_kunjungan').html($('#tanggal_kunjungan').val());
            $('#konfirmasi-lama-tanggal_kunjungan').html($('#tanggal_kunjungan').val());
        }

        $.each(biodata, function( index, value ) {
            
            if ( value.type == 'text' ) {
                $('#'+ value.name).on('keyup', function() {
                    $('.'+ value.name).html($(this).val());
                    $('#konfirmasi-'+ value.name).html(": " + $(this).val());
                })
            } else if ( value.type == 'select2' ) {
                $('#'+ value.name).change( function() {
                    var selected = $('#'+ value.name).select2('data');
                    if(selected) {
                        $('.'+ value.name).html(selected[0].nama);
                        $('#konfirmasi-'+ value.name + '-pasien').html(": " + selected[0].nama);
                    }
                })
            } else if ( value.type == 'select' ) {
                $('#'+ value.name).change( function() {
                    var selected = $('#'+ value.name).select2('data');
                    if(selected) {
                        $('.'+ value.name).html(selected[0].text);
                        if (value.name != 'unit_id') {
                            $('#konfirmasi-' + value.name).html(": " + selected[0].text);
                        } else {
                            $('#konfirmasi-' + value.name).html(selected[0].text);
                            $('#konfirmasi-lama-' + value.name).html(selected[0].text);
                        }
                    }
                })
            } else if ( value.type == 'date') {
                $('#' + value.name).change(function() {
                    if (value.name != 'tanggal_kunjungan') {
                        $('#konfirmasi-' + value.name).html(": " + $(this).val());
                    } else {
                        $('#konfirmasi-' + value.name).html($(this).val());
                        $('#konfirmasi-lama-' + value.name).html($(this).val());
                    }
                })
            } else {
                $('input[name='+ value.name + ']').click( function() {
                    $('.'+ value.name).html($(this).val());
                    $('#konfirmasi-'+ value.name).html(": " + $(this).val());
                })
            }
            updateKonfirmasi();
        }); 

        $('#nik_pasien').on('change', function() {
            $.ajax({
                url: "{{ url('pendaftaranOnline/cari') }}",
                method: 'get',
                data: {
                    id: $(this).val(),
                },
                success: function(response) {
                    if(response.status) {
                        $('#btn-next').css('display', 'none');
                        $('#error-saat-terdaftar').html('No identitas sudah terdaftar');
                    } else {
                        $('#btn-next').css('display', '');
                        $('#error-saat-terdaftar').html('');
                    }
                }
            });
        });
    })
</script>

<script>
    function cetak() {
        $('#pendaftaran-success').css('display', 'block');
        $('#pendaftaran-online').css('display', 'none');
    }

    function reload() {
        window.location.reload();
    }

    $('#btn-cetak').on('click', function() {
        cetak();
    });

    $('#btn-daftar').on('click', function () {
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
                        var dataForm = $("#form-pendaftaran").serialize();
                        $.ajax({
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        url: "pendaftaranOnline/create",
                        type: "post",
                        data: dataForm,
                        success: function (response) {
                            if (response.status == true) {
                                $('#overlay').hide();
                                var log_daftar  = '<div class="title_pendaftaran">'+
                                        response.data.nomor_pendaftaran +
                                    '</div>';
                                var informasi_tanggal  = '<div class="title_pendaftaran">'+
                                        response.data.datetime +
                                    '</div>';
                                var informasi_poli  = '<div class="title_pendaftaran">'+
                                        $('#unit_id').select2('data')[0].text +
                                    '</div>';

                                var tombol_kartu = '<div class="row">'+
                                    '<div class="col">'+
                                        '<a href="/pendaftaranOnline/cetak?dl=true&id='+response.data.id+'" style="text-decoration: none;"><div class="btn btn-status" style="margin:20px 0px;">Download Kartu Pendaftaran</div></a>'+
                                    '</div>'+
                                    '<div class="col">'+
                                        '<a href="/pendaftaranOnline/cetak?id='+response.data.id+'" style="text-decoration: none;" target="_blank"><div class="btn btn-status" style="margin:20px 0px;">Cetak Kartu Pendaftaran</div></a>'+
                                    '</div></div>';
                    
                                $('.informasi_pendaftaran_tanggal').html(informasi_tanggal);
                                $('.informasi_pendaftaran_poli').html(informasi_poli);
                                $('.informasi_pendaftaran_nomor').html(log_daftar);
                                $('.informasi_pendaftaran_button').html(tombol_kartu);
                                cetak();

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

    $('.tanggal-lahir').datepicker({
        format: "yyyy-mm-dd",
        startView:"years",
        autoclose: true
    });
    $('.tanggal').datepicker({
        format: "yyyy-mm-dd",
        autoclose: true
    });
</script>
@endpush