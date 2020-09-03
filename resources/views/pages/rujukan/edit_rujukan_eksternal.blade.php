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
                <h2 class="text-white pb-2 fw-bold">Form Edit Rujukan Eksternal</h2>
                <h5 class="text-white op-7 mb-3">Transaksi Pencatatan Rujukan Eksternal Seluruh Pasien RSIGM Sultan
                    Agung</h5>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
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
                        <!-- <div class="col-md-4 col-12">
    <span style="width: 100%; position: absolute; bottom: 0px; right: 0px; text-align: right; font-size: 20px; font-weight: bold;">
      GrandTotal : Rp. 0
    </span>
  </div> -->
                    </div>
                    <form class="m-form m-form--label-align-left- m-form--state-" id="form_pendaftaran" method="POST"
                        action="{{ url('rujukanEksternal/update') }}">
                        {{ csrf_field() }} {{ method_field('POST') }}
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" value="{{$logRujukanEksternal->id}}" name="rujukan_id" hidden>
                                <!-- <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Pasien</label>
                                    <div class="col-md-8 p-0">
                                        <select id="pasien_id" name="pasien_id"
                                            class="form-group input-full required select2" style="width: 100%;">

                                        </select>
                                    </div>
                                </div> -->
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">RS Tujuan</label>
                                    <div class="col-md-8 p-0">
                                        <input type="text" id="faskes_tujuan" name="faskes_tujuan"
                                            class="form-control input-full"
                                            value="{{ $logRujukanEksternal->faskes_tujuan }}" placeholder="RS Tujuan">
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Dokter
                                        Pengirim</label>
                                    <div class="col-md-8 p-0">
                                        <select id="dokter_id" name="dokter_id" class="form-group input-full select2"
                                            style="width: 100%;">
                                            @foreach($dokterList as $dokter)
                                            <option value="{{$dokter->id}}" @if($dokter->id == $logRujukanEksternal->dokter_id) selected="selected" @endif>{{$dokter->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal
                                        Transfer</label>
                                    <div class="col-md-8 p-0">
                                        <input type="text" id="tanggal_rujukan" name="tanggal_rujukan"
                                            class="form-control input-full tanggal" placeholder="Tanggal Transfer"
                                            value="{{ date('d-m-Y', strtotime($logRujukanEksternal->datetime)) }}">
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Alasan
                                        Transfer</label>
                                    <div class="col-md-8 p-0">
                                        <div class="form-check" style="justify-content: left;">
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="alasan_rujukan"
                                                    name="alasan_rujukan" value="Alih Rawat"
                                                    @if($information->alasan_rujukan =="Alih Rawat" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Alih Rawat</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="alasan_rujukan"
                                                    name="alasan_rujukan" value="Fasilitas Penunjang"
                                                    @if($information->alasan_rujukan =="Fasilitas Penunjang" ) checked
                                                @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Fasilitas Penunjang</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Atas
                                        Rekomendasi</label>
                                    <div class="col-md-8 p-0">
                                        <div class="form-check" style="justify-content: left;">
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio"
                                                    id="atas_rekomendasi_rujukan" name="atas_rekomendasi_rujukan"
                                                    value="Advice Dokter" @if($information->atas_rekomendasi_rujukan
                                                =="Advice Dokter" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Advice Dokter</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio"
                                                    id="atas_rekomendasi_rujukan" name="atas_rekomendasi_rujukan"
                                                    value="Permintaan Pasien/Keluarga" @if($information->alasan_rujukan
                                                =="Permintaan Pasien/Keluarga" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Permintaan
                                                    Pasien/Keluarga</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio"
                                                    id="atas_rekomendasi_rujukan" name="atas_rekomendasi_rujukan"
                                                    value="Kondisi Klinis" @if($information->alasan_rujukan
                                                =="Kondisi Klinis" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Kondisi Klinis</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio"
                                                    id="atas_rekomendasi_rujukan" name="atas_rekomendasi_rujukan"
                                                    value="Lainnya" @if($information->alasan_rujukan
                                                =="Lainnya" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Lainnya</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Kategori
                                        Transfer</label>
                                    <div class="col-md-8 p-0">
                                        <div class="form-check" style="justify-content: left;">
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="kategori_rujukan"
                                                    name="kategori_rujukan" value="Level 0"
                                                    @if($information->kategori_rujukan
                                                =="Level 0" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Level 0</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="kategori_rujukan"
                                                    name="kategori_rujukan" value="Level 0,5"
                                                    @if($information->kategori_rujukan
                                                =="Level 0,5" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Level 0,5</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="kategori_rujukan"
                                                    name="kategori_rujukan" value="Level 1"
                                                    @if($information->kategori_rujukan
                                                =="Level 1" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Level 1</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="kategori_rujukan"
                                                    name="kategori_rujukan" value="Level 2"
                                                    @if($information->kategori_rujukan
                                                =="Level 2" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Level 2</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="kategori_rujukan"
                                                    name="kategori_rujukan" value="Level 3"
                                                    @if($information->kategori_rujukan
                                                =="Level 3" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Level 3</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Pendamping Selama
                                        Rujuk</label>
                                    <div class="col-md-8 p-0">
                                        <div class="form-check" style="justify-content: left;">
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="pendamping_rujukan"
                                                    name="pendamping_rujukan" value="Dokter"
                                                    @if($information->pendamping_rujukan
                                                =="Dokter" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Dokter</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="pendamping_rujukan"
                                                    name="pendamping_rujukan" value="Perawat"
                                                    @if($information->pendamping_rujukan
                                                =="Perawat" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Perawat</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio" id="pendamping_rujukan"
                                                    name="pendamping_rujukan" value="Lainnya"
                                                    @if($information->pendamping_rujukan
                                                =="Lainnya" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;Lainnya</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Kompetensi
                                        Pendamping</label>
                                    <div class="col-md-8 p-0">
                                        <div class="form-check" style="justify-content: left;">
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio"
                                                    id="kompetensi_pendamping_rujukan"
                                                    name="kompetensi_pendamping_rujukan" value="ATLS"
                                                    @if($information->kompetensi_pendamping_rujukan
                                                =="ATLS" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;ATLS</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio"
                                                    id="kompetensi_pendamping_rujukan"
                                                    name="kompetensi_pendamping_rujukan" value="ACLS"
                                                    @if($information->kompetensi_pendamping_rujukan
                                                =="ACLS" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;ACLS</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio"
                                                    id="kompetensi_pendamping_rujukan"
                                                    name="kompetensi_pendamping_rujukan" value="ATCN"
                                                    @if($information->kompetensi_pendamping_rujukan
                                                =="ATCN" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;ATCN</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio"
                                                    id="kompetensi_pendamping_rujukan"
                                                    name="kompetensi_pendamping_rujukan" value="BT&CLS"
                                                    @if($information->kompetensi_pendamping_rujukan
                                                =="BT&CLS" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;BT&CLS</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio"
                                                    id="kompetensi_pendamping_rujukan"
                                                    name="kompetensi_pendamping_rujukan" value="BLS"
                                                    @if($information->kompetensi_pendamping_rujukan
                                                =="BLS" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;BLS</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio"
                                                    id="kompetensi_pendamping_rujukan"
                                                    name="kompetensi_pendamping_rujukan" value="APN"
                                                    @if($information->kompetensi_pendamping_rujukan
                                                =="APN" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;APN</span>
                                            </label>
                                            <label class="form-radio-label">
                                                <input class="form-radio-input" type="radio"
                                                    id="kompetensi_pendamping_rujukan"
                                                    name="kompetensi_pendamping_rujukan" value="EN"
                                                    @if($information->kompetensi_pendamping_rujukan
                                                =="EN" ) checked @endif>
                                                <span class="form-radio-sign"> &nbsp;&nbsp;EN</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Indikasi
                                        Medis</label>
                                    <div class="col-md-8 p-0">
                                        <textarea id="indikasi_medis" name="indikasi_medis" rows="3"
                                            class="form-control input-full"
                                            placeholder="Indikasi Medis">{{ $information->indikasi_medis }}</textarea>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Riwayat
                                        Penyakit</label>
                                    <div class="col-md-8 p-0">
                                        <textarea id="riwayat_penyakit" name="riwayat_penyakit" rows="3"
                                            class="form-control input-full" placeholder="Riwayat
                                            Pasien">{{ $information->riwayat_penyakit }}</textarea>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Riwayat
                                        Alergi</label>
                                    <div class="col-md-8 p-0">
                                        <textarea id="riwayat_alergi" name="riwayat_alergi" rows="3"
                                            class="form-control input-full" placeholder="Riwayat
                                            Alergi">{{ $information->riwayat_alergi }}</textarea>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Diagnosa</label>
                                    <div class="col-md-8 p-0">
                                        <textarea id="diagnosa" name="diagnosa" rows="3" class="form-control input-full"
                                            placeholder="Diagnosa">{{ $information->diagnosa }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Tindakan</label>
                                    <div class="col-md-8 p-0">
                                        <textarea id="tindakan" name="tindakan" rows="3" class="form-control input-full"
                                            placeholder="Tindakan">{{ $information->tindakan }}</textarea>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Obat</label>
                                    <div class="col-md-8 p-0">
                                        <textarea id="obat" name="obat" rows="3" class="form-control input-full"
                                            placeholder="Obat">{{ $information->obat }}</textarea>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Cairan</label>
                                    <div class="col-md-8 p-0">
                                        <textarea id="cairan" name="cairan" rows="3" class="form-control input-full"
                                            placeholder="Cairan">{{ $information->cairan }}</textarea>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Catatan
                                        Tambahan</label>
                                    <div class="col-md-8 p-0">
                                        <textarea id="catatan_tambahan" name="catatan_tambahan" rows="3"
                                            class="form-control input-full" placeholder="Catatan
                                            Tambahan">{{ $information->catatan_tambahan }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <center>
                            <h3 class="my-5">Monitoring Pasien <button type="button" id="btn-tambah"
                                    class="btn btn-default btn-sm">Tambah</button></h3>
                        </center>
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
                                    @foreach($monitoring as $monitor => $key)
                                    <tr>
                                        <td><input type="hidden" name="status_transfer[]"
                                                value="{{ $key->status_transfer }}">{{ $key->status_transfer }}</td>
                                        <td><input type="hidden" name="keadaan_umum[]"
                                                value="{{ $key->keadaan_umum }}">{{ $key->keadaan_umum }}</td>
                                        <td><input type="hidden" name="td[]" value="{{ $key->td }}">{{ $key->td }}</td>
                                        <td><input type="hidden" name="nadi[]" value="{{ $key->nadi }}">{{ $key->nadi }}
                                        </td>
                                        <td><input type="hidden" name="pernapasan[]"
                                                value="{{ $key->pernapasan }}">{{ $key->pernapasan }}</td>
                                        <td><input type="hidden" name="suhu[]" value="{{ $key->suhu }}">{{ $key->suhu }}
                                        </td>
                                        <td><input type="hidden" name="nyeri[]"
                                                value="{{ $key->nyeri }}">{{ $key->nyeri }}</td>
                                        <td><input type="hidden" name="spo2[]" value="{{ $key->spo2 }}">{{ $key->spo2 }}
                                        </td>
                                        <td><input type="hidden" name="keterangan[]"
                                                value="{{ $key->keterangan }} ">{{ $key->keterangan }}</td>
                                        <td><button class="btn btn-xs btn-danger"
                                                onClick="$(this).parents('tr').remove();"><i
                                                    class="icon-trash"></i></button></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group form-inline">
                                    <div class="btn-group" style="margin-top: 20px;">
                                        <button id="btn-batal" type="button"
                                            class="btn btn-lg btn-warning">Batal</button>
                                        <button id="btn-simpan" type="button"
                                            class="btn btn-lg btn-success">Simpan</button>
                                        <a id="btn-cetak"
                                            href="{{ url('rujukanEksternal/printPdf?id=' . $logRujukanEksternal->id) }}"
                                            class="btn btn-lg btn-primary"><i
                                                class="icon-printer"></i>&nbsp;&nbsp;Cetak</a>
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

<div class="modal" id="modal-detail">
    <div class="modal-dialog">
        <div class="modal-content">
            <div id="header-modal" class="modal-header">
                <h4 class="modal-title" id="modal-title">Monitoring Pasien</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-detail" data-parsley-validate method="POST" enctype="multipart/form-data"
                    action="{{ url('tambah_barang') }}">
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Status Transfer</label>
                                <div class="col-md-8 p-0">
                                    <select id="status_transfer" name="status_transfer" class="form-control input-full"
                                        style="width: 100%;">
                                        <option value="Sebelum Transfer" selected>Sebelum Transfer</option>
                                        <option value="Selama Transfer">Selama Transfer</option>
                                        <option value="Sampai RS Tujuan">Sampai RS Transfer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Keadaan Umum</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="keadaan_umum" class="form-control input-full"
                                        placeholder="Keadaan Umum">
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
                                    <input type="text" id="pernapasan" class="form-control input-full"
                                        placeholder="Pernapasan">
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
                                    <input type="text" id="keterangan" class="form-control input-full"
                                        placeholder="Keterangan">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Keluar</button>
                <button id="btn-tambah-list" type="button" class="btn btn-primary"
                    onclick="addListIntoTable();">Tambah</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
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

    // $('.select2').val(null).trigger('change');

    $(document).ready(function () {
        $('#select2-pasien_id-container').text("{{$dataPasien->nama}}");
    });

    $(document).ready(function () {
        $('#select2-dokter_id-container').text("{{$dataDokter->name}}");
    });

    $('#btn-tambah').on('click', function () {
        $('#modal-detail').modal('show');
    })

    $('#btn-simpan').on('click', function () {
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
                var dataForm = $("#form_pendaftaran").serialize();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ url('rujukanEksternal/update') }}",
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
                                    location.replace(
                                        '{{ url("rujukanEksternal") }}');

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
                                text: Object.values(jqXHR.responseJSON.errors)
                                    .map(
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
            if (Confirm) {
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
        $addItem = '<tr>' +
            '<td><input type="hidden" name="status_transfer[]" value="' + $('#status_transfer').val() + '">' +
            $(
                '#status_transfer').val() + '</td>' +
            '<td><input type="hidden" name="keadaan_umum[]" value="' + $('#keadaan_umum').val() + '">' + $(
                '#keadaan_umum').val() + '</td>' +
            '<td><input type="hidden" name="td[]" value="' + $('#td').val() + '">' + $('#td').val() + '</td>' +
            '<td><input type="hidden" name="nadi[]" value="' + $('#nadi').val() + '">' + $('#nadi').val() +
            '</td>' +
            '<td><input type="hidden" name="pernapasan[]" value="' + $('#pernapasan').val() + '">' + $(
                '#pernapasan')
            .val() + '</td>' +
            '<td><input type="hidden" name="suhu[]" value="' + $('#suhu').val() + '">' + $('#suhu').val() +
            '</td>' +
            '<td><input type="hidden" name="nyeri[]" value="' + $('#nyeri').val() + '">' + $('#nyeri').val() +
            '</td>' +
            '<td><input type="hidden" name="spo2[]" value="' + $('#spo2').val() + '">' + $('#spo2').val() +
            '</td>' +
            '<td><input type="hidden" name="keterangan[]" value="' + $('#keterangan').val() + '">' + $(
                '#keterangan')
            .val() + '</td>' +
            '<td><button class="btn btn-xs btn-danger" onClick="$(this).parents(\'tr\').remove();"><i class="icon-trash"></i></button></td>' +
            '</tr>';
        $('#tabel-data-detail').append($addItem);
    }

</script>
@endpush
