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
                        Langkah 1
                    </h3>
                    <fieldset>
                        <div>
                            <div class="row justify-content-md-center">
                                <div class="col-md-7">
                                    <div class="form-group form-inline">
                                        <div class="title-field col-md-12 text-center">Silahkan isi nomor KTP / SIM / PASSPORT</div>
                                        <div class="col-md-12 p-0">
                                            <div class="input-group">
                                                <input type="number" id="nik_pasien" name="nik_pasien" class="form-control" placeholder="KTP / SIM / PASSPORT" aria-label="" aria-describedby="basic-addon1">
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
                                        <div class="informasi_pasien"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- nik telah terdaftar -->
                            <div class="nik_telah_terdaftar" style="display: none;">
                                <div class="row justify-content-md-center" style="margin-top:30px;">
                                    <div class="col-md-7">
                                        <div class="title-field">Biodata Saudara telah terdaftar pada poli/unit:</div>
                                        <div class="informasi_pasien"></div>
                                        <div class="title-field">Klik Selanjutnya untuk mencetak kartu pendaftaran</div>
                                    </div>
                                </div>
                            </div>
                            

                        </div>
                    </fieldset>
        
                    <h3 id="test">
                        Langkah 2
                    </h3>
                    <fieldset>
                        <!-- nik telah tercatat -->
                        <div class="nik_telah_tercatat" style="display: none;">
                            <div class="row justify-content-md-center" style="margin-top:30px;">
                                <div class="col-md-7">
                                    <div class="title-field text-center">Informasi Pasien</div>
                                    <div class="informasi_pasien"></div>
                                    <div class="title-field text-center">Pilih Poli atau unit:</div>
                                    <div class="col-md-12 p-0">
                                        <select id="unit_id" name="unit_id" class="unit_id form-control select2" style="width: 100%;">
                                            @foreach($unit as $unitList)
                                                <option value="{{ $unitList->id }}">{{ $unitList->unit }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- nik belum tercatat -->
                        <div class="nik_belum_tercatat" style="display: none;">
                            <div class="title-field text-center">Formulir Pendaftaran Pasien Baru</div>
                            <div class="title-field text-left" style="margin-left: 4px;">Data Diri</div>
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
                                    <input type="text" id="tanggal_lahir" name="tanggal_lahir" class="form-control input-full tanggal" placeholder="Tanggal Lahir" value="{{ date('d-m-Y') }}" onchange="getUmur(this);">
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
                            <div class="title-field text-left" style="margin-left: 4px;">Pilih Poli atau Unit</div>
                            <div class="form-group form-inline form-pasien-baru" id="master_unit">
                                <label class="col-md-4 col-form-label pl-0 pl-0" style="text-align: left;">Poli / Unit</label>
                                <div class="col-md-8 p-0">
                                    <select id="unit_id" name="unit_id" class="unit_id form-control select2" style="width: 100%;">
                                        @foreach($unit as $unitList)
                                            <option value="{{ $unitList->id }}">{{ $unitList->unit }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </fieldset>
        
                    <h3 id="test">
                        Langkah 3
                    </h3>
                    <fieldset>
                        <!-- nik telah tercatat -->
                        <div class="nik_telah_tercatat" style="display: none;">
                            <div class="row justify-content-md-center">
                                <div class="col-md-7">
                                    <div class="title-field text-center">Pastikan data yang saudara isi sudah benar:</div>
                                    <div class="informasi_pasien"></div>
                                    <div class="title-field text-center">melakukan pendaftaran untuk poli atau unit:</div>
                                    <div class="btn btn-status poli_unit">DSC - Anak</div>
                                </div>
                            </div>
                        </div>
                        <!-- nik belum tercatat -->
                        <div class="nik_belum_tercatat" style="display: none;">
                            <div class="row justify-content-md-center">
                                <div class="col-md-7">
                                    <div class="title-field text-center">Pastikan data yang saudara isi sudah benar:</div>
                                    <div> 
                                        <table> 
                                            <tbody>
                                                <tr>
                                                    <td class="title">KTP/SIM/PASSPOR</td>
                                                    <td><div class="nik_pasien"></div></td>
                                                </tr>
                                                <tr>
                                                    <td class="title">Nama Lengkap</td>
                                                    <td><div class="nama"></div></td>
                                                </tr>
                                                <tr>
                                                    <td class="title">Jenis Kelamin</td>
                                                    <td><div class="kelamin">Laki-laki</div></td>
                                                </tr>
                                                <tr>
                                                    <td class="title">Status Pernikahan</td>
                                                    <td><div class="status_pernikahan">Belum Menikah</div></td>
                                                </tr>
                                                <tr>
                                                    <td class="title">Tanggal Lahir</td>
                                                    <td><div class="tanggal_lahir">05-07-2020</div></td>
                                                </tr>
                                                <tr>
                                                    <td class="title">Alamat</td>
                                                    <td><div class="alamat"></div></td>
                                                </tr>
                                                <tr>
                                                    <td><div class="title">Golongan Darah</div></td>
                                                    <td><div class="golongan_darah">Tidak Tahu</div></td>
                                                </tr>
                                                <tr>
                                                    <td><div class="title">Agama</div></td>
                                                    <td><div class="agama">Islam</div></td>
                                                </tr>
                                                <tr>
                                                    <td><div class="title">Provinsi</div></td>
                                                    <td><div class="provinsi_id"></div></td>
                                                </tr>
                                                <tr>
                                                    <td><div class="title">Kota</div></td>
                                                    <td><div class="kota_id"></div></td>
                                                </tr>
                                                <tr>
                                                    <td><div class="title">Kecamatan</div></td>
                                                    <td><div class="kecamatan_id"></div></td>
                                                </tr>
                                                <tr>
                                                    <td><div class="title">Kelurahan</div></td>
                                                    <td><div class="kelurahan_id"></div></td>
                                                </tr>
                                                <tr>
                                                    <td><div class="title">No Telepon</div></td>
                                                    <td><div class="telp"></div></td>
                                                </tr>
                                                <tr>
                                                    <td><div class="title">Pendidikan Terakhir</div></td>
                                                    <td><div class="pendidikan_id">Tidak/Belum Sekolah</div></td>
                                                </tr>
                                                <tr>
                                                    <td><div class="title">Pekerjaan</div></td>
                                                    <td><div class="pekerjaan_id">Tidak/Belum Bekerja</div></td>
                                                </tr>
                                                <tr>
                                                    <td><div class="title">Alergi</div></td>
                                                    <td><div class="alergi"></div></td>
                                                </tr>
                                            </tbody> 
                                        </table> 
                                    </div>
                                    <div class="title-field text-center">Melakukan pendaftaran untuk poli/unit:</div>
                                    <div class="btn btn-status poli_unit">DSC - Anak</div>
                                </div>
                            </div>
                        </div>
                    </fieldset>

                    
                    <div class="actions-btn clearfix test">
                        <a id="btn-Selanjutnya" class="btn btn-Selanjutnya" onclick="cetak();" style="display:none;">
                            Selanjutnya
                        </a>
                    </div>
                </form>    
            </div>
            
            <div id="pendaftaran-success" class="text-center signup-form" style="display: none;">
                <div class="row justify-content-md-center">
                    <div class="col-md-7">
                        <div style="font-weight:bold">Pendaftaran Berhasil</div>
                        <div style="margin:20px 0px;">Selamat, Saudara berhasil melakukan Pendaftaran dengan nomor pendaftaran</div>
                        <div class="informasi_pendaftaran"></div>
                        <div>
                            <a class="btn btn-selesai" onclick="reload();">
                                Selesai
                            </a>
                        </div>
                    </div>
                </div>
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

    $('#nik_pasien').on('keyup', function () {
        $('.actions').css('display', 'none');
        $('.nik_telah_tercatat').css('display', 'none');
        $('.nik_belum_tercatat').css('display', 'none');
        $('.nik_telah_terdaftar').css('display', 'none');
        $('#btn-Selanjutnya').css('display', 'none');
    });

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
                            var log_daftar  = '<div class="title_pendaftaran">'+ response.data.nomor_pendaftaran +'</div>' +
                                              '<a href="/pendaftaranOnline/cetak?id='+response.data.id+'" style="text-decoration: none;"><div class="btn btn-status" style="margin:20px 0px;">Cetak Kartu Pendaftaran</div></a>';
                
                            $('.informasi_pendaftaran').html(log_daftar);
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

    $('#btn-cari').on('click', function() {
        $('#overlay').show();
            $.ajax({
                type:   'ajax',
                method: 'get',
                url:    '{{ url("/pendaftaranOnline/cari") }}',
                data:   {
                    "id": $('#nik_pasien').val()
                },
                async: true,
                dataType: 'json',
                success: function (response) {
                    $('#overlay').hide();
                    if ( response.status == true ) {
                        var informasi       =   '<input type="hidden" id="pasien_id" name="pasien_id" value="' + response.data.id + '"/>' + 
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

                        for (let i = 0; i < response.data.log_pendaftaran_today.length; i++) {
                                var log_daftar  = '<div class="title_pendaftaran">'+ response.data.log_pendaftaran_today[i].nomor_pendaftaran +'</div>' +
                                                  '<a href="/pendaftaranOnline/cetak?id='+response.data.log_pendaftaran_today[i].id+'" style="text-decoration: none;"><div class="btn btn-status" style="margin:20px 0px;">Cetak Kartu Pendaftaran</div></a>';
                        }

                        $('.informasi_pasien').html(informasi);
                        $('.informasi_pendaftaran').html(log_daftar);
                        if (response.data.log_pendaftaran_today.length==0) {
                            status_tercatat();
                        } else {
                            status_terdaftar();
                        }

                    } else {
                        var informasi       = '<div class="title-field"> Klik Selanjutnya untuk mengisi formulir Pasien baru </div>';
                        $('.informasi_pasien').html(informasi);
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

    var biodata = [
        { name : 'nik_pasien', type  : 'text'}, 
        { name : 'nama', type  : 'text'},
        { name : 'kelamin', type  : 'radio'},
        { name : 'status_pernikahan', type  : 'radio'},
        { name : 'tanggal_lahir', type  : 'text'},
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
        { name : 'alergi' , type  : 'text'}
    ];

    $.each(biodata, function( index, value ) {
        
        if ( value.type == 'text' ) {

            $('#'+ value.name).on('change', function() {
                $('.'+ value.name).html($(this).val());
            })

        } else if ( value.type == 'select2' ) {

            $('#'+ value.name).change( function() {
                var selected = $('#'+ value.name).select2('data');
                if(selected) {
                    $('.'+ value.name).html(selected[0].nama);
                }
            })

        } else if ( value.type == 'select' ) {

            $('#'+ value.name).change( function() {
                var selected = $('#'+ value.name).select2('data');
                if(selected) {
                    $('.'+ value.name).html(selected[0].text);
                }
            })

        } else {

            $('input[name='+ value.name + ']').click( function() {
                $('.'+ value.name).html($(this).val());
            })

        }
    }); 

    $('.unit_id').on('change', function() {
        console.log($(this).select2('data')[0].text);
        $('.poli_unit').html($(this).select2('data')[0].text);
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

    function cetak() {
        $('#pendaftaran-success').css('display', 'block');
        $('#pendaftaran-online').css('display', 'none');
    }

    function reload() {
        location.reload();
    }
</script>

<script type="text/javascript">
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
        if (m < 0 || (m === 0 && today.getDate() < birthDate
                .getDate())) {
            age--;
        }
        $('#informasi_umur').html('Umur : ' + age + ' Tahun.'); 
    }

    function simpanPendaftaran() {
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
                var dataForm = $("#form-pendaftaran-online").serialize();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ url('/pendaftaranOnline/create') }}",
                    type: "post",
                    data: dataForm,
                    success: function (response) {
                        idPendaftaran = response.data.id;
                        $('#overlay').hide();
                        if (response.status == true) {      
                            swal({
                                title: response.message,
                                text: response.note,
                                type: 'success',
                                icon: 'success',
                            });

                            $('#btn-cari').trigger('click');
                        } else {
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
    }

</script>    
@endpush
