@extends('layouts.apps_pendaftaran')

@section('css')
	<style>
        .displayElement {
            display: '';
        }
        .hideElement {
            display: none;
        }
    </style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Pendaftaran Online</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <form id="form-pendaftaran-online" data-parsley-validate method="POST" action="{{ url('/pendaftaranOnline/create') }}">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label pl-0" style="text-align: left;">KTP / SIM / PASSPORT</label>
                                    <div class="col-md-8 p-0">
                                        <div class="input-group">
                                            <input type="text" id="nik_pasien" name="nik_pasien" class="form-control" placeholder="KTP / SIM / PASSPORT" aria-label="" aria-describedby="basic-addon1">
                                            <div class="input-group-prepend">
                                                <button id="btn-cari" class="btn btn-success btn-border" type="button">Cari Data</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <div id="informasi_pasien" style="font-size: 16px; width: 100%;">
                                    </div>
                                </div>
                                <div class="form-group form-inline form-pasien-baru hideElement">
                                    <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Nama Pasien</label>
                                    <div class="col-md-8 p-0">
                                        <input type="text" id="nama" name="nama" class="form-control input-full" value="" placeholder="Nama Pasien">
                                    </div>
                                </div>
                                <div class="form-group form-inline form-pasien-baru hideElement">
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
                                <div class="form-group form-inline form-pasien-baru hideElement">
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
                                <div class="form-group form-inline form-pasien-baru hideElement">
                                    <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Tanggal Lahir</label>
                                    <div class="col-md-8 p-0">
                                        <input type="text" id="tanggal_lahir" name="tanggal_lahir" class="form-control input-full tanggal" placeholder="Tanggal Lahir" value="{{ date('d-m-Y') }}" onchange="getUmur(this);">
                                        <span id="informasi_umur" style="font-weight: bold; color: green;">Umur : 0 Tahun.</span>
                                    </div>
                                </div>
                                <div class="form-group form-inline form-pasien-baru hideElement">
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
                                <div class="form-group form-inline form-pasien-baru hideElement">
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
                                <div class="form-group form-inline form-pasien-baru hideElement">
                                    <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Provinsi</label>
                                    <div class="col-md-8 p-0">
                                        <select id="provinsi_id" name="provinsi_id" class="form-group input-full required" style="width: 100%;">
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group form-inline form-pasien-baru hideElement">
                                    <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Kota</label>
                                    <div class="col-md-8 p-0">
                                        <select id="kota_id" name="kota_id" class="form-group input-full required" style="width: 100%;">
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group form-inline form-pasien-baru hideElement">
                                    <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Kecamatan</label>
                                    <div class="col-md-8 p-0">
                                        <select id="kecamatan_id" name="kecamatan_id" class="form-group input-full required" style="width: 100%;">
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group form-inline form-pasien-baru hideElement">
                                    <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Kelurahan</label>
                                    <div class="col-md-8 p-0">
                                        <select id="kelurahan_id" name="kelurahan_id" class="form-group input-full required" style="width: 100%;">
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group form-inline form-pasien-baru hideElement">
                                    <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Alamat</label>
                                    <div class="col-md-8 p-0">
                                        <textarea id="alamat" name="alamat" rows="2" class="form-control input-full" placeholder="Jalan Kaligawe Raya No 4"></textarea>
                                    </div>
                                </div>
                                <div class="form-group form-inline form-pasien-baru hideElement">
                                    <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Telepon</label>
                                    <div class="col-md-8 p-0">
                                        <input type="text" id="telp" name="telp" class="form-control input-full" placeholder="081234******" value="">
                                    </div>
                                </div>
                                <div class="form-group form-inline form-pasien-baru hideElement">
                                    <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Pendidikan Terakhir</label>
                                    <div class="col-md-8 p-0">
                                        <select id="pendidikan_id" name="pendidikan_id" class="form-group input-full required select2" style="width: 100%;">
                                            @foreach($pendidikanList as $pendidikan)
                                                <option value="{{ $pendidikan->id }}">{{ $pendidikan->pendidikan }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group form-inline form-pasien-baru hideElement">
                                    <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Pekerjaan</label>
                                    <div class="col-md-8 p-0">
                                        <select id="pekerjaan_id" name="pekerjaan_id" class="form-group input-full required select2" style="width: 100%;">
                                            @foreach($pekerjaanList as $pekerjaan)
                                                <option value="{{ $pekerjaan->id }}">{{ $pekerjaan->pekerjaan }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group form-inline form-pasien-baru hideElement">
                                    <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Alergi</label>
                                    <div class="col-md-8 p-0">
                                        <textarea id="alergi" name="alergi" rows="2" class="form-control input-full" placeholder="Alergi"></textarea>
                                    </div>
                                </div>
                                <div class="form-group form-inline form-pasien-baru hideElement" id="master_unit">
                                    <label class="col-md-4 col-form-label pl-0 pl-0" style="text-align: left;">Poli / Unit</label>
                                    <div class="col-md-8 p-0">
                                        <select id="unit_id" name="unit_id" class="form-control select2" style="width: 100%;">
                                            @foreach($unit as $unitList)
                                                <option value="{{ $unitList->id }}">{{ $unitList->unit }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group form-inline hideElement" id="div-btn-daftar-lama">
                                    <button type="button" id="btn-daftar-lama" class="btn btn-success" style="width: 100%">Mendaftar</button>
                                </div>
                                <div class="form-group form-inline form-pasien-baru hideElement" id="div-btn-daftar-baru">
                                    <button type="button" id="btn-daftar-baru" class="btn btn-success" style="width: 100%">Pendaftaran Pasien Baru</button>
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
<script type="text/javascript">
    var idPendaftaran; 
    $('.select2').select2();
    $(document).ready(function () {
        $('#btn-cari').on('click', function() {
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
                    if (response.status==true) {
                        var informasi       = '<input type="hidden" id="pasien_id" name="pasien_id" value="' + response.data.id + '"/>' + 
                                            '<input type="hidden" id="nomor_rm" name="nomor_rm" value="' + response.data.nomor_rm + '"/>' + 
                                            '<b>' + response.data.nama + '</b><br>' +
                                            'Jenis Kelamin : ' + response.data.kelamin + '<br>' +
                                            'Tanggal Lahir : ' + create_tanggal_indo(response.data.tanggal_lahir) + '<br>' +
                                            'Alamat : ' + response.data.alamat + '<br>';
                        var log_daftar      = '';
                        console.log(response);
                        for (let i = 0; i < response.data.log_pendaftaran_today.length; i++) {
                            var log_daftar  = log_daftar + 
                                            '<div style="border: solid 1px #7d7777; text-align: center; padding: 5px; margin: 5px 0px; border-radius: 5px;">' +
                                                'Nomor Pendaftaran<br>' +
                                                '<b>' + response.data.log_pendaftaran_today[i].nomor_pendaftaran + '</b>' +
                                                '<a href="/pendaftaranOnline/cetak?id='+response.data.log_pendaftaran_today[i].id+'" class="btn btn-primary mb-2" style="width: 100%;">Cetak</a>' +
                                            '</div>';
                        }
                        $('#informasi_pasien').html(informasi + log_daftar);

                        if (response.data.log_pendaftaran_today.length==0) {
                            $('#div-btn-daftar-lama').removeClass('hideElement');
                            $('#div-btn-daftar-lama').addClass('displayElement');
                            $('#div-btn-daftar-baru').removeClass('displayElement');
                            $('#div-btn-daftar-baru').addClass('hideElement');
                            $('.form-pasien-baru').removeClass('displayElement');
                            $('.form-pasien-baru').addClass('hideElement');
                            $('#master_unit').removeClass('hideElement');
                            $('#master_unit').addClass('displayElement');
                        } else {
                            $('#div-btn-daftar-lama').removeClass('displayElement');
                            $('#div-btn-daftar-lama').addClass('hideElement');
                            $('#div-btn-daftar-baru').removeClass('displayElement');
                            $('#div-btn-daftar-baru').addClass('hideElement');
                            $('.form-pasien-baru').removeClass('displayElement');
                            $('.form-pasien-baru').addClass('hideElement');
                            $('#master_unit').removeClass('displayElement');
                            $('#master_unit').addClass('hideElement');
                        }
                    } else {
                        var informasi   = '<b style="color: red;">Belum pernah terdaftar.</b>';
                        $('#informasi_pasien').html(informasi);
                        $('.form-pasien-baru').removeClass('hideElement');
                        $('.form-pasien-baru').addClass('displayElement');
                        $('#div-btn-daftar-baru').removeClass('hideElement');
                        $('#div-btn-daftar-baru').addClass('displayElement');
                        $('#div-btn-daftar-lama').removeClass('displayElement');
                        $('#div-btn-daftar-lama').addClass('hideElement');
                        $('#master_unit').removeClass('hideElement');
                        $('#master_unit').addClass('displayElement');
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

        $('#btn-daftar-lama').on('click', function(){
            simpanPendaftaran();
        });

        $('#btn-daftar-baru').on('click', function(){
            simpanPendaftaran();
        });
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
                        $('#overlay').hide();
                        if (response.status == true) {      
                            idPendaftaran = response.data.id;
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
