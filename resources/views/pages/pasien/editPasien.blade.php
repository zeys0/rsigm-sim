@extends('layouts.master')

@section('css')
<!-- code css here -->
<style>
</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Edit Pasien</h2>
                <h5 class="text-white op-7 mb-3">Halaman untuk mengubah data diri pasien</h5>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <form action="{{url('admin/pasien/update/'. $pasien->id)}}" method="post" id="form_edit">
                        @csrf
                        @method('put')
                        <input type="text" value="{{$pasien->id}}" name="id" hidden>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Nomor RM</label>
                                    <div class="col-md-8 p-0">
                                        <input type="text" id="nomor_rm" name="nomor_rm" class="form-control required input-full"
                                            value="{{$pasien->nomor_rm}}" readonly="readonly" placeholder="Nomor RM">
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Nama Pasien</label>
                                    <div class="col-md-8 p-0">
                                        <input type="text" id="nama" name="nama" class="form-control required input-full"
                                            value="{{$pasien->nama}}" placeholder="Nama Pasien">
                                    </div>
                                </div>
                                @if($pasien->ktp != null)
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">KTP</label>
                                    <div class="col-md-8 p-0">
                                        <input type="text" id="identitas" name="ktp" class="form-control input-full"
                                            value="{{$pasien->ktp}}" placeholder="Nomor KTP">
                                    </div>
                                </div>
                                @endif
                                @if($pasien->sim != null)
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">SIM</label>
                                    <div class="col-md-8 p-0">
                                        <input type="text" id="identitas" name="sim" class="form-control input-full"
                                            value="{{$pasien->sim}}" placeholder="Nomor SIM">
                                    </div>
                                </div>
                                @endif
                                @if($pasien->passport != null)
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Passport</label>
                                    <div class="col-md-8 p-0">
                                        <input type="text" id="identitas" name="passport" class="form-control input-full"
                                            value="{{$pasien->passport}}" placeholder="Nomor Passport">
                                    </div>
                                </div>
                                @endif
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Jenis
                                        Kelamin</label>
                                    <div class="col-md-8 p-0">
                                        <div class="form-check" style="justify-content: left;">
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="kelamin" name="kelamin"
                                                    value="Laki-laki" @if($pasien->kelamin == 'Laki-laki')
                                                checked="checked" @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Laki-laki</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="kelamin" name="kelamin"
                                                    value="Perempuan" @if($pasien->kelamin == 'Perempuan')
                                                checked="checked" @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Perempuan</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Status
                                        Pernikahan</label>
                                    <div class="col-md-8 p-0">
                                        <div class="form-check" style="justify-content: left;">
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="status_pernikahan"
                                                    name="status_pernikahan" value="Belum Menikah"
                                                    @if($pasien->status_pernikahan == 'Belum Menikah' || $pasien->status_pernikahan == 1) checked="checked"
                                                @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Belum Menikah</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="status_pernikahan"
                                                    name="status_pernikahan" value="Sudah Menikah"
                                                    @if($pasien->status_pernikahan == 'Sudah Menikah' || $pasien->status_pernikahan == 2) checked="checked"
                                                @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Sudah Menikah</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal
                                        Lahir</label>
                                    <div class="col-md-8 p-0">
                                        <input type="text" id="tanggal_lahir" name="tanggal_lahir"
                                            class="form-control required input-full tanggal" placeholder="Tanggal Lahir"
                                            value="{{ date('d-m-Y', strtotime($pasien->tanggal_lahir )) }}"
                                            onchange="hitung_usia()">
                                        <p class="mt-1">Usia: <b><span id="usia"></span> tahun</b></p>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Golongan
                                        Darah</label>
                                    <div class="col-md-8 p-0">
                                        <div class="form-check" style="justify-content: left;">
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="golongan_darah"
                                                    name="golongan_darah" value="A" @if($pasien->golongan_darah == 'A')
                                                checked="checked" @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;A</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="golongan_darah"
                                                    name="golongan_darah" value="B" @if($pasien->golongan_darah == 'B')
                                                checked="checked" @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;B</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="golongan_darah"
                                                    name="golongan_darah" value="AB" @if($pasien->golongan_darah ==
                                                'AB')
                                                checked="checked" @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;AB</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="golongan_darah"
                                                    name="golongan_darah" value="O" @if($pasien->golongan_darah == 'O')
                                                checked="checked" @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;O</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="golongan_darah"
                                                    name="golongan_darah" value="Tidak Tahu" @if($pasien->golongan_darah
                                                == 'Tidak Tahu')
                                                checked="checked" @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Tidak Tahu</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Agama</label>
                                    <div class="col-md-8 p-0">
                                        <select id="agama" name="agama"
                                            class="form-group input-full required select2 custom-select"
                                            style="width: 100%;">
                                            <option value="Islam" @if($pasien->agama == 'Islam') selected @endif>Islam
                                            </option>
                                            <option value="Kristen" @if($pasien->agama == 'Kristen') selected
                                                @endif>Kristen</option>
                                            <option value="Khatolik" @if($pasien->agama == 'Khatolik') selected
                                                @endif>Khatolik</option>
                                            <option value="Hindu" @if($pasien->agama == 'Hindu') selected @endif>Hindu
                                            </option>
                                            <option value="Budha" @if($pasien->agama == 'Budha') selected @endif>Budha
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Provinsi</label>
                                    <div class="col-md-8 p-0">
                                        <select id="provinsi_id" name="provinsi_id"
                                            class="form-group input-full required" style="width: 100%;"> </select>
                                            <input type="hidden" id="provinsi_nama" name="provinsi_nama" class="form-control input-full" value="{{$pasien->ktp}}">
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Kota</label>
                                    <div class="col-md-8 p-0">
                                        <select id="kota_id" name="kota_id" class="form-group input-full required"
                                            style="width: 100%;"> </select>
                                        <input type="hidden" id="kota_nama" name="kota_nama" class="form-control input-full" value="{{$pasien->ktp}}">
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Kecamatan</label>
                                    <div class="col-md-8 p-0">
                                        <select id="kecamatan_id" name="kecamatan_id"
                                            class="form-group input-full required" style="width: 100%;"> </select>
                                        <input type="hidden" id="kecamatan_nama" name="kecamatan_nama" class="form-control input-full" value="{{$pasien->ktp}}">
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Kelurahan</label>
                                    <div class="col-md-8 p-0">
                                        <select id="kelurahan_id" name="kelurahan_id"
                                            class="form-group input-full required" style="width: 100%;"> </select>
                                        <input type="hidden" id="kelurahan_nama" name="kelurahan_nama" class="form-control input-full" value="{{$pasien->ktp}}">
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Alamat</label>
                                    <div class="col-md-8 p-0">
                                        <textarea id="alamat" name="alamat" rows="2" class="form-control input-full"
                                            placeholder="Alamat">{{$pasien->alamat}}</textarea>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
                                    <div class="col-md-8 p-0">
                                        <input type="text" id="telp" name="telp" class="form-control input-full"
                                            placeholder="Telepon" value="{{$pasien->telp}}">
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Ras Pasien</label>
                                    <div class="col-md-8 p-0">
                                        <select id="ras_id" name="ras_id"
                                            class="form-group input-full required select2 custom-select"
                                            style="width: 100%;">
                                            <option value="0" @if($pasien->ras_id == 0) selected="selected" @endif>PILIH RAS</option>
                                            @foreach($rasList as $ras)
                                            <option value="{{ $ras->id }}" @if($ras->id ==
                                                $pasien->ras_id) selected="selected"
                                                @endif>{{ $ras->ras }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Pendidikan
                                        Terakhir</label>
                                    <div class="col-md-8 p-0">
                                        <select id="pendidikan_id" name="pendidikan_id"
                                            class="form-group input-full required select2 custom-select"
                                            style="width: 100%;">
                                            @foreach($pendidikanList as $pendidikan)
                                            <option value="{{ $pendidikan->id }}" @if($pendidikan->id ==
                                                $pasien->pendidikan_id) selected="selected"
                                                @endif>{{ $pendidikan->pendidikan }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Pekerjaan</label>
                                    <div class="col-md-8 p-0">
                                        <select id="pekerjaan_id" name="pekerjaan_id"
                                            class="form-group input-full required select2 custom-select"
                                            style="width: 100%;">
                                            @foreach($pekerjaanList as $pekerjaan)
                                            <option value="{{ $pekerjaan->id }}" @if($pekerjaan->id ==
                                                $pasien->pekerjaan_id) selected="selected"
                                                @endif>{{ $pekerjaan->pekerjaan }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Alergi</label>
                                    <div class="col-md-8 p-0">
                                        <textarea id="alergi" name="alergi" rows="2" class="required form-control input-full"
                                            placeholder="Alergi">{{$pasien->alergi}}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group form-inline">
                                    <div class="btn-group" style="margin-top: 20px;">
                                        <a id="btn-batal" href="{{url('admin/pasien')}}"
                                            class="btn btn-lg btn-warning">Batal</a>
                                        <button id="btn-simpan" type="button"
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
<script>
    $(document).ready(function () {
        $('#provinsi_id').append('<option value="{{ $pasien->provinsi_id }}" title="{{ $pasien->provinsi_nama }}">{{ $pasien->provinsi_nama }}</option>');
        $('#kota_id').append('<option value="{{ $pasien->kota_id }}" title="{{ $pasien->kota_nama }}">{{ $pasien->kota_nama }}</option>');
        $('#kecamatan_id').append('<option value="{{ $pasien->kecamatan_id }}" title="{{ $pasien->kecamatan_nama }}">{{ $pasien->kecamatan_nama }}</option>');
        $('#kelurahan_id').append('<option value="{{ $pasien->kelurahan_id }}" title="{{ $pasien->kelurahan_nama }}">{{ $pasien->kelurahan_nama }}</option>');
        $('#provinsi_id').val("{{ $pasien->provinsi_id }}").trigger('change');
        $('#kota_id').val("{{ $pasien->kota_id }}").trigger('change');
        $('#kecamatan_id').val("{{ $pasien->kecamatan_id }}").trigger('change');
        $('#kelurahan_id').val("{{ $pasien->kelurahan_id }}").trigger('change');
    });

    $('.tanggal').datepicker({
        format: "dd-mm-yyyy",
        autoclose: true
    });

    function hitung_usia() {
        let today = new Date();
        let tglLahir = $('#tanggal_lahir').val().split('-');
        let tglFormated = new Date(tglLahir[2] + '-' + tglLahir[1] + '-' + tglLahir[0]);
        const age = Math.floor((today - tglFormated) / (365.25 * 24 * 60 * 60 * 1000));
        $('#usia').html(age);
    }

    $(document).ready(function () {
        hitung_usia();
    })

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
            "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
            "<div class='select2-result-repository__address'><i class='icon-map'></i> </div>" +
            "</div>" +
            "</div>" +
            "</div>"
        );

        $container.find(".select2-result-repository__title").text(repo.nama);
        $container.find(".select2-result-repository__address").append('PROVINSI : ' + repo.wilayah_provinsi
            .nama);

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
            "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
            // "<div class='select2-result-repository__statistics'>" +
            "<div class='select2-result-repository__address'><i class='icon-map'></i> </div>" +
            "<div class='select2-result-repository__birthday'><i class='icon-present'></i> </div>" +
            // "<div class='select2-result-repository__phone'><i class='icon-note'></i> </div>" +
            "</div>" +
            "</div>" +
            "</div>"
        );

        $container.find(".select2-result-repository__title").text(repo.nama);
        $container.find(".select2-result-repository__address").append('PROVINSI : ' + repo.wilayah_kota
            .wilayah_provinsi
            .nama);
        $container.find(".select2-result-repository__birthday").append('KOTA : ' + repo.wilayah_kota.nama);
        // $container.find(".select2-result-repository__phone").append(repo.nomor_rm);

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
    }).on('change', function () {
        var data = $(this).find('option:selected').text();
        $('#kelurahan_nama').val(data);
        console.log($('#kelurahan_nama').val());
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
        $container.find(".select2-result-repository__birthday").append('KOTA : ' + repo.wilayah_kecamatan
            .wilayah_kota
            .nama);
        $container.find(".select2-result-repository__phone").append('KECAMATAN : ' + repo.wilayah_kecamatan
            .nama);

        return $container;
    }

    function formatRepoSelection(repo) {
        return repo.nama || repo.text;
    }

    $('#btn-simpan').on('click', function () {
        if (validate()) {
            swal({
                title: "Simpan data pasien?",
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
                    var dataForm = $("#form_edit").serialize();
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: "{{ url('admin/pasien/update/'. $pasien->id) }}",
                        type: "post",
                        data: dataForm,
                        success: function(res) {
                            location.replace("{{url('admin/pasien')}}");
                        },
                        error: function(res) {
                            var errors = JSON.parse(res.responseText);
                            var messageError = '';
                            $.each(errors.errors, function(idx, val) {
                                messageError += val[0] + '. ';
                            });
                            swal({
                                title: errors.message,
                                text: messageError,
                                type: "error",
                                icon: "error",
                            })
                        }
                    });
                } else {
                    $('#overlay').hide();
                    swal.close();
                }
            });
        } else {
            swal({
                title: "Pastikan semua data telah terisi dengan baik",
                type: "error",
                icon: "error",
            })
        }
    });

    function validate() {
        var validated = true;
        $('.required').each(function (i, el) {
            var data = $(el).val();
            var len = data.length;
            if (len<1) {
                validated = false;
            }
        });

        return validated;
    }

</script>
@endpush
