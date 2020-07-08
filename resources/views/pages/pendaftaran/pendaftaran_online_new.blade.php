@extends('layouts.apps_pendaftaran')

@section('css')
    <link href="{{ asset('assets/plugins/stepper-wizard/step-wizard.css') }}" rel="stylesheet">
	<style>
        .displayElement {
            display: '';
        }
        .hideElement {
            display: none;
        }
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            /* display: none; <- Crashes Chrome on hover */
            -webkit-appearance: none;
            margin: 0; /* <-- Apparently some margin are still there even though it's hidden */
        }
    </style>
@endsection

@section('body')
    <div class="main">
        <div class="container">
            <div style="padding-top:30px;">
                <h2>Pendaftaran Online Pasien</h2>
                <h2>RSIGM Sultan Agung Semarang</h2>
            </div>
            <div id="pendaftaran-online">
                <form method="POST" id="signup-form" class="signup-form" enctype="multipart/form-data">
                    <h3 id="test">
                        Daftar Pasien <span class="img"></span>
                    </h3>
                    <fieldset data-step="0">
                        <div>
                            <h2 class="text-center mb-5">Saudara Sebagai?</h2>
                            <div class="row justify-content-md-center">
                                <div class="col-md-2"></div>
                                <div class="col-md-3 text-center">
                                    <div class="card">
                                        <!-- <div class="card-body">
                                            <i id="check-pasien-lama" class="text-success" style="font-size: 20px;"></i>
                                        </div> -->
                                        <div class="card-footer">
                                            <button role="menuitem" class="btn btn-primary" id="saya-pasien-lama" type="button">Saya Pasien Lama</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2"></div>
                                <div class="col-md-3 text-center">
                                    <div class="card">
                                        <!-- <div class="card-body">
                                            <i id="check-pasien-baru" class="text-success" style="font-size: 20px;"></i>
                                        </div> -->
                                        <div class="card-footer">
                                            <button class="btn btn-primary" id="saya-pasien-baru" type="button">Saya Pasien Baru</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2"></div>
                            </div>
                        </div>
                    </fieldset>

                    <h3 id="test">
                        Biodata Pasien <span class="img"></span>
                    </h3>
                    <fieldset data-step="1">
                        <div class="bagian-pasien-lama" style="display: none">
                            <div class="row justify-content-md-center">
                                <div class="col-md-7">
                                    <div class="form-group form-inline">
                                        <div class="title-field col-md-12 text-center">Silahkan isi nomor KTP / SIM / PASSPORT Saudara</div>
                                        <div class="col-md-12 p-0">
                                            <div class="input-group">
                                                <input type="number" id="nik_pasien_lama" name="nik_pasien" class="form-control" placeholder="KTP / SIM / PASSPORT" aria-label="" aria-describedby="basic-addon1">
                                                <div class="input-group-prepend">
                                                    <button id="btn-cari" class="btn btn-purple" type="button">Cari Data</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- nik telah tercatat -->
                            <div class="nik_telah_tercatat" style="display: none;">
                                <div class="row justify-content-md-center" style="margin-top:30px; ">
                                    <div class="col-md-7">
                                        <div class="title-field">Saudara telah tercatat sebagai pasien di RSIGM Sultan Agung Semarang</div>
                                        <div class="informasi_pasien"></div>
                                        <div class="title-field">Klik Selanjutnya untuk memilih Poli/Unit</div>
                                    </div>
                                </div>
                            </div>

                            <!-- nik belum tercatat -->
                            <div class="nik_belum_tercatat" style="display: none;">
                                <div class="row justify-content-md-center" style="margin-top:30px;">
                                    <div class="col-md-7">
                                        <div class="title-field">Saudara belum tercatat sebagai pasien di RSIGM Sultan Agung Semarang</div>
                                        <div class="title-field">Silahkan kembali dan pilih menu 'Saya Pasien Baru'</div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- nik telah terdaftar -->
                            <div class="nik_telah_terdaftar" style="display: none;">
                                <div class="row justify-content-md-center" style="margin-top:30px;">
                                    <div class="col-md-7">
                                        <div class="title-field">Biodata Saudara telah terdaftar</div>
                                        <div class="informasi_pasien"></div>
                                        <h5 class="mt-5">Melakukan pendaftaran untuk poli/ unit</h5>
                                        <div class="bg-info p-2 text-center"><span class="text-white" id="konfirmasi-lama-terdaftar-unit_id"></span></div>
                                        <h5 class="mt-3">Pada Tanggal</h5>
                                        <div class="bg-info p-2 text-center"><span class="text-white" id="konfirmasi-lama-terdaftar-tanggal_kunjungan"></span></div>
                                        <div class="title-field">Klik Selanjutnya untuk mencetak kartu pendaftaran</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bagian-pasien-baru" style="display: none;">
                            <h2 class="text-center mb-5">Formulir Pendaftaran Pasien Baru</h2>
                            <div class="form-pendaftaran">
                                <h4 class="text-left" style="margin-left: 4px;">Data Diri</h4>
                                <div class="form-group form-inline form-pasien-baru form-error">
                                    <label class="col-md-4 col-form-label pl-0" style="text-align: left;">KTP / SIM / PASSPORT</label>
                                    <div class="col-md-8 p-0">
                                        <small id="error-saat-terdaftar" class="text-danger"></small><br>
                                        <input type="text" id="nik_pasien" name="nik_pasien" class="form-control input-full" value="" placeholder="KTP / SIM / PASSPORT">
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
                                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control input-full tanggal" placeholder="Tanggal Lahir" value="{{ date('d-m-Y') }}" onchange="getUmur();">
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
                    </fieldset>

                    <h3 id="test">
                        Pilih Unit / Poli <span class="img"></span>
                    </h3>
                    <fieldset data-step="2">
                        <div class="field-3-pasien-baru" style="display: none;">
                            <h2 class="text-center mb-5">Pilih Unit/ Poli dan Tanggal Kunjungan</h2>
                            <div style="padding: 0 6em">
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
                                        <input type="date" class="form-control input-full" name="tanggal_kunjungan" placeholder="Tanggal Kunjungan" id="tanggal_kunjungan" required value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <h3 id="test">
                        Konfirmasi Pendaftaran <span class="img"></span>
                    </h3>
                    <fieldset data-step="3">
                        <div class="field-4-pasien-baru" style="display : none">
                            <h2 class="text-center mb-2">Halaman Konfirmasi</h2>
                            <h4 class="text-center mb-5">Pastikan data yang saudara isi benar</h4>
                            <div style="padding: 0 6em">
                                <div class="row">
                                    <div class="col-2"></div>
                                    <div class="col-8">
                                        <table>
                                            <tr>
                                                <td>KTP/ SIM/ PASSPORT</td>
                                                <td id="konfirmasi-nik_pasien">:</td>
                                            </tr>
                                            <tr>
                                                <td>Nama Pasien</td>
                                                <td id="konfirmasi-nama">:</td>
                                            </tr>
                                            <tr>
                                                <td>Jenis Kelamin</td>
                                                <td id="konfirmasi-kelamin">:</td>
                                            </tr>
                                            <tr>
                                                <td>Status Pernikahan</td>
                                                <td id="konfirmasi-status_pernikahan">:</td>
                                            </tr>
                                            <tr>
                                                <td>Tanggal Lahir</td>
                                                <td id="konfirmasi-tanggal_lahir">:</td>
                                            </tr>
                                            <tr>
                                                <td>Golongan Darah</td>
                                                <td id="konfirmasi-golongan_darah">:</td>
                                            </tr>
                                            <tr>
                                                <td>Agama</td>
                                                <td id="konfirmasi-agama">:</td>
                                            </tr>
                                            <tr>
                                                <td>Provinsi</td>
                                                <td id="konfirmasi-provinsi-pasien">:</td>
                                            </tr>
                                            <tr>
                                                <td>Kota</td>
                                                <td id="konfirmasi-kota-pasien">:</td>
                                            </tr>
                                            <tr>
                                                <td>Kecamatan</td>
                                                <td id="konfirmasi-kecamatan-pasien">:</td>
                                            </tr>
                                            <tr>
                                                <td>Kelurahan</td>
                                                <td id="konfirmasi-kelurahan-pasien">:</td>
                                            </tr>
                                            <tr>
                                                <td>Alamat</td>
                                                <td id="konfirmasi-alamat">:</td>
                                            </tr>
                                            <tr>
                                                <td>Telepon</td>
                                                <td id="konfirmasi-telp">:</td>
                                            </tr>
                                            <tr>
                                                <td>Pendidikan Terakhir</td>
                                                <td id="konfirmasi-pendidikan_id">:</td>
                                            </tr>
                                            <tr>
                                                <td>Pekerjaan</td>
                                                <td id="konfirmasi-pekerjaan_id">:</td>
                                            </tr>
                                            <tr>
                                                <td>Alergi</td>
                                                <td id="konfirmasi-alergi">:</td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-2"></div>
                                </div>
                                <h5 class="mt-5">Melakukan pendaftaran untuk poli/ unit</h5>
                                <div class="bg-info p-2 text-center"><span class="text-white" id="konfirmasi-unit_id"></span></div>
                                <h5 class="mt-3">Pada Tanggal</h5>
                                <div class="bg-info p-2 text-center"><span class="text-white" id="konfirmasi-tanggal_kunjungan"></span></div>
                            </div>
                        </div>
                        <div class="field-4-pasien-lama" style="display: none;">
                            <h2 class="text-center mb-2">Halaman Konfirmasi</h2>
                            <h4 class="text-center mb-5">Pastikan data yang saudara isi benar</h4>
                            <div style="padding: 0 6em">
                                <div class="row">
                                    <div class="col-2"></div>
                                    <div class="col-8">
                                        <table>
                                            <tr>
                                                <td>Nama Lengkap</td>
                                                <td id="konfirmasi-lama-nama"></td>
                                            </tr>
                                            <tr>
                                                <td>Jenis Kelamin</td>
                                                <td id="konfirmasi-lama-kelamin"></td>
                                            </tr>
                                            <tr>
                                                <td>Tanggal Lahir</td>
                                                <td id="konfirmasi-lama-tanggal_lahir"></td>
                                            </tr>
                                            <tr>
                                                <td>Alamat</td>
                                                <td id="konfirmasi-lama-alamat"></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-2"></div>
                                </div>
                                <h5 class="mt-5">Melakukan pendaftaran untuk poli/ unit</h5>
                                <div class="bg-info p-2 text-center"><span class="text-white" id="konfirmasi-lama-unit_id"></span></div>
                                <h5 class="mt-3">Pada Tanggal</h5>
                                <div class="bg-info p-2 text-center"><span class="text-white" id="konfirmasi-lama-tanggal_kunjungan"></span></div>
                            </div>
                        </div>
                    </fieldset>
                </form>
            </div>
            <div id="pendaftaran-success" class="text-center signup-form" style="display: none;">
                <div class="row justify-content-md-center">
                    <div class="col-md-7">
                        <h2 style="font-weight:bold">Pendaftaran Berhasil</h2>
                        <div style="margin:20px 0px;">Selamat, Saudara berhasil melakukan Pendaftaran dengan nomor pendaftaran</div>
                        <div class="informasi_pendaftaran_nomor"></div>
                        <div style="margin:20px 0px;">Pada Poli/ Unit</div>
                        <div class="informasi_pendaftaran_poli"></div>
                        <div style="margin:20px 0px;">Tanggal</div>
                        <div class="informasi_pendaftaran_tanggal"></div>
                        <div class="informasi_pendaftaran_button"></div>
                        <div>
                            <a class="btn btn-selesai" onclick="reload();">
                                Selesai
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="actions-btn clearfix test" style="padding-bottom: 5em;">
                <a id="btn-Selanjutnya" class="btn btn-Selanjutnya" onclick="cetak();" style="display:none;">
                    Selanjutnya
                </a>
            </div>
        </div>
    </div>
@endsection
@push('javascript')
<script src="{{ asset('assets/plugins/stepper-wizard/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/plugins/stepper-wizard/additional-methods.min.js') }}"></script>
<script src="{{ asset('assets/plugins/stepper-wizard/jquery.steps.min.js') }}"></script>
<script src="{{ asset('assets/plugins/stepper-wizard/step-wizard.js') }}"></script>

<script>
    $(document).ready(function() {

        $('#saya-pasien-lama').on('click', function() {
            $('.field-4-pasien-baru').css('display', 'none');
            $('.bagian-pasien-baru').css('display', 'none');
            $('.bagian-pasien-lama').css('display', 'block');
            $('.field-3-pasien-baru').css('display', 'block');
            $('.field-4-pasien-lama').css('display', 'block');
            $('.signup-form').steps('next', {});
        });

        $('#saya-pasien-baru').on('click', function() {
            $('.bagian-pasien-lama').css('display', 'none');
            $('.field-4-pasien-lama').css('display', 'none');
            $('.bagian-pasien-baru').css('display', 'block');
            $('.field-3-pasien-baru').css('display', 'block');
            $('.field-4-pasien-baru').css('display', 'block');
            $('.actions').css('display', 'block');
            $('.signup-form').steps('next', {});
        });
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
        $('#konfirmasi-provinsi-pasien').html(": " + repo.nama);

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
        $('#konfirmasi-kota-pasien').html(": " + repo.nama);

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
        $('#konfirmasi-kecamatan-pasien').html(": " + repo.nama);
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
        $('#konfirmasi-kelurahan-pasien').html(": " + repo.nama);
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
                                '<td class="title">Nama Lengkap</td>' +
                                '<td>'+ response.data.nama +'</td>' +
                            '</tr>' +
                            '<tr>' +
                                '<td class="title">Jenis Kelamin</td>' +
                                '<td>'+ response.data.kelamin +'</td>' +
                            '</tr>' +
                            '<tr>' +
                                '<td class="title">Tanggal Lahir</td>' +
                                '<td>'+ response.data.tanggal_lahir +'</td>' +
                            '</tr>' +
                            '<tr>' +
                                '<td class="title">Alamat</td>' +
                                '<td>'+ response.data.alamat +'</td>' +
                            '</tr>' +
                        '</tbody>' + '</table>' + '</div>';
                        
                        var log_daftar      = '';
                        var tombol_kartu      = '';

                        $('#konfirmasi-lama-nama').html(": " + response.data.nama);
                        $('#konfirmasi-lama-kelamin').html(": " + response.data.kelamin);
                        $('#konfirmasi-lama-tanggal_lahir').html(": " + response.data.tanggal_lahir);
                        $('#konfirmasi-lama-alamat').html(": " + response.data.alamat);

                        for (let i = 0; i < response.data.log_pendaftaran_today.length; i++) {
                                var log_daftar  = '<div class="title_pendaftaran">'+
                                    response.data.log_pendaftaran_today[i].nomor_pendaftaran +
                                    '</div>';

                                var informasi_tanggal  = '<div class="title_pendaftaran">'+
                                    response.data.log_pendaftaran_today[i].datetime.substr(0,10) +
                                    '</div>';

                                var informasi_poli  = '<div class="title_pendaftaran">'+
                                    response.data.log_pendaftaran_today[i].master_unit.deskripsi +
                                    '</div>';

                                var tombol_kartu = '<div class="row">' +
                                    '<div class="col">' +
                                        '<a href="/pendaftaranOnline/cetak?dl=true&id='+response.data.log_pendaftaran_today[i].id+'" style="text-decoration: none;"><div class="btn btn-status" style="margin:20px 0px;">Download Kartu Pendaftaran</div></a>'+
                                    '</div>'+
                                    '<div class="col">'+
                                        '<a href="/pendaftaranOnline/cetak?id='+response.data.log_pendaftaran_today[i].id+'" style="text-decoration: none;" target="_blank"><div class="btn btn-status" style="margin:20px 0px;">Cetak Kartu Pendaftaran</div></a>'+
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
        $('.actions').css('display', 'block');
        $('.nik_telah_tercatat').css('display', 'block');
        $('.nik_telah_tercatat :input').attr("disabled", false);
        $('.nik_belum_tercatat').css('display', 'none');
        $('.nik_belum_tercatat :input').attr("disabled", true);
        $('.nik_telah_terdaftar').css('display', 'none');
        $('#btn-Selanjutnya').css('display', 'none');
    }

    function status_belum_tercatat() {
        $('a[href="#next"]').hide();
        $('.actions').css('display', 'block');
        $('.nik_telah_tercatat').css('display', 'none');
        $('.nik_belum_tercatat').css('display', 'block');
        $('.nik_belum_tercatat :input').attr("disabled", false);
        $('.nik_telah_terdaftar').css('display', 'none');
        $('#btn-Selanjutnya').css('display', 'none');
    }

    function status_terdaftar() {
        $('.actions').css('display', 'none');
        $('.nik_telah_tercatat').css('display', 'none');
        $('.nik_telah_tercatat :input').attr("disabled", true);
        $('.nik_belum_tercatat').css('display', 'none');
        $('.nik_belum_tercatat :input').attr("disabled", true);
        $('.nik_telah_terdaftar').css('display', 'block');
        $('#btn-Selanjutnya').css('display', 'block');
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
                        $('#konfirmasi-'+ value.name).html(": " + selected[0].nama);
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
                        $('a[href="#next"]').css('display', 'none');
                        $('#error-saat-terdaftar').html('No identitas sudah terdaftar');
                    } else {
                        $('a[href="#next"]').css('display', '');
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
        $('#btn-Selanjutnya').css('display', 'none');
    }

    function reload() {
        window.location.reload();
    }

    $('a[href="#finish"]').on('click', function () {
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
                        var dataForm = $("#signup-form").serialize();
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

    $('a[href="#previous"]').on('click', function () {
        if ($('.signup-form').steps('getCurrentIndex') == 0) {
            $('a[href="#next"]').show();
            $('.actions').css('display', 'none');
        }
    })
</script>
@endpush