@extends('layouts.master')

@section('css')
<style>

</style>
@endsection

@section('body')
@php
  use Carbon\Carbon;
@endphp
<div class="panel-header bg-primary-gradient">
  <div class="page-inner py-5">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
      <div>
        <h2 class="text-white pb-2 fw-bold">Data Detail Kunjungan Pasien BPJS</h2>
        <h5 class="text-white op-7 mb-3">RSIGM Sultan Agung Semarang</h5>
      </div>
    </div>
  </div>
</div>
<div class="page-inner mt--5">
  <div class="row mt--2">
    <div class="col-md-12">
      <div class="card full-height mb-5">
        <div class="card-body">
          <div class="col-12 row">
            <div class="col-md-6">
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">No. Pendaftaran</label>
                <div class="col-md-8 p-0">
                  <input type="hidden" id="log_pendaftaran_id" name="log_pendaftaran_id" value="{{ $sep->log_pendaftaran_id }}">
                  <input type="text" id="nomor_pendaftaran" name="nomor_pendaftaran" class="form-control input-full readonly" placeholder="No. Pendaftaran" value="{{ $sep->pendaftaran->nomor_pendaftaran }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Tgl. Pendaftaran</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="tanggal_pendaftaran" name="tanggal_pendaftaran" class="form-control input-full readonly" placeholder="Tgl. Pendaftaran" value="{{ Carbon::parse($sep->pendaftaran->datetime)->locale('id')->isoFormat('Do MMMM YYYY') }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Nama Pasien</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="nama_pasien" name="nama_pasien" class="form-control input-full readonly" placeholder="Nama Pasien" value="{{ $sep->nama }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Nomor RM</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="nomor_rm" name="nomor_rm" class="form-control input-full readonly" placeholder="Nomor RM" value="{{ $sep->pendaftaran->pasien->nomor_rm }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">NIK</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="nik_pasien" name="nik_pasien" class="form-control input-full readonly" placeholder="NIK" value="{{ $sep->pendaftaran->pasien->ktp }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">No. BPJS</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="nomor_bpjs" name="nomor_bpjs" class="form-control input-full readonly" placeholder="No. BPJS" value="{{ $sep->noKartu }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Peserta</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="jenis_peserta" name="jenis_peserta" class="form-control input-full readonly" placeholder="Jenis Peserta" value="{{ $sep->jnsPeserta }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Hak Kelas</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="hak_kelas" name="hak_kelas" class="form-control input-full readonly" placeholder="Hak Kelas" value="{{ $sep->hakKelas }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Tgl. Lahir</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="tanggal_lahir" name="tanggal_lahir" class="form-control input-full readonly" placeholder="Tgl. Lahir" value="{{ Carbon::parse($sep->tglLahir)->locale('id')->isoFormat('Do MMMM YYYY') }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Kelamin</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="jenis_kelamin" name="jenis_kelamin" class="form-control input-full readonly" placeholder="Jenis Kelamin" value="{{ $sep->kelamin }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Alamat Lengkap</label>
                <div class="col-md-8 p-0">
                  <textarea id="alamat_lengkap" name="alamat_lengkap" class="form-control input-full readonly" placeholder="Alamat Lengkap" style="height: 96px !important;">{{ $sep->pendaftaran->pasien->alamat }}</textarea>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">No. SEP</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="no_sep" name="no_sep" class="form-control input-full readonly" placeholder="No. SEP" value="{{ $sep->noSep }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Tgl. SEP</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="tanggal_pendaftaran" name="tanggal_pendaftaran" class="form-control input-full readonly" placeholder="Tgl. SEP" value="{{ Carbon::parse($sep->tglSep)->locale('id')->isoFormat('Do MMMM YYYY') }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">SEP Rujukan</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="sep_rujukan" name="sep_rujukan" class="form-control input-full readonly" placeholder="SEP Rujukan" value="{{ $sep->noRujukan }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Asuransi</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="asuransi" name="asuransi" class="form-control input-full readonly" placeholder="Asuransi" value="{{ $sep->asuransi }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Instalasi</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="instalasi" name="instalasi" class="form-control input-full readonly" placeholder="Instalasi" value="{{ $sep->pendaftaran->master_instalasi->nama }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Unit</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="unit" name="unit" class="form-control input-full readonly" placeholder="Unit" value="{{ $sep->pendaftaran->masterUnit->unit }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Layanan</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="layanan" name="layanan" class="form-control input-full readonly" placeholder="Layanan" value="{{ $sep->jnsPelayanan }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Poli Rujukan</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="poli" name="poli" class="form-control input-full readonly" placeholder="Poli Rujukan" value="{{ $sep->poli }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Diagnosa</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="diagnosa" name="diagnosa" class="form-control input-full readonly" placeholder="Diagnosa" value="{{ $sep->diagnosa }}">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">DPJP</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="nik_pasien" name="nik_pasien" class="form-control input-full readonly" placeholder="NIK" value="~">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Catatan</label>
                <div class="col-md-8 p-0">
                  <textarea id="catatan" name="catatan" class="form-control input-full readonly" placeholder="Catatan" style="height: 96px !important;">{{ $sep->catatan }}</textarea>
                </div>
              </div>
            </div>
          </div>
          <hr>
          <div class="col-12">
            <div class="table-responsive px-4">
              <h3>Data Surat Kontrol</h3>
              @if($sep->bpjsRencanaKontrol)
                <table id="tabel-kontrol" class="table table-striped table-bordered">
                  <thead>
                    <th style="background-color: #c9c9c9;">No. Surat Kontrol</th>
                    <th style="background-color: #c9c9c9;">Tanggal Kontrol</th>
                    <th style="background-color: #c9c9c9;">Nama Dokter</th>
                    <th style="text-align: center; vertical-align: middle; background-color: #c9c9c9; width: 50px;">
                      <i class="icon-grid"></i>
                    </th>
                  </thead>
                  <tbody>
                  @foreach($sep->bpjsRencanaKontrol as $dataKontrol)
                    <tr>
                      <td>{{ $dataKontrol->noSuratKontrol }}</td>
                      <td>{{ $dataKontrol->tglRencanaKontrol }}</td>
                      <td>{{ $dataKontrol->namaDokter }}</td>
                      <td style="width: 50px; text-align: center;">
                        <div class="btn-group">
                          <button class="btn btn-xs btn-warning" id="btn-ubah-suratKontrol" data-nosuratkontrol="{{ $dataKontrol->noSuratKontrol }}"
                            data-no_sep="{{ $dataKontrol->noSep }}"
                            data-tglrencanakontrol="{{ $dataKontrol->tglRencanaKontrol }}">
                            <i class="icon-note"></i>
                          </button>
                          <button class="btn btn-xs btn-dark" id="btn-print" onclick="cetakRencanaKontrol(this);" data-id="{{ $dataKontrol->noSuratKontrol }}" data-nokartu="{{ $dataKontrol->noKartu }}">
                            <i class="icon-printer"></i>
                          </button>
                          <button class="btn btn-xs btn-danger" id="btn-delete" data-id="{{ $dataKontrol->noSuratKontrol }}">
                            <i class="icon-trash"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                  @endforeach
                  </tbody>
                </table>
              @endif
            </div>

            <div class="table-responsive px-4">
              <h3>Data Rujukan Keluar</h3>
              @if($sep->bpjsRujukan)
                <table id="tabel-rujukan" class="table table-striped table-bordered">
                  <thead>
                    <th style="background-color: #c9c9c9;">No. Rujukan</th>
                    <th style="background-color: #c9c9c9;">Tanggal Kunjungan</th>
                    <th style="background-color: #c9c9c9;">Fakses Tujuan</th>
                    <th style="background-color: #c9c9c9;">Poli Tujuan</th>
                    <th style="text-align: center; vertical-align: middle; background-color: #c9c9c9; width: 50px;">
                      <i class="icon-grid"></i>
                    </th>
                  </thead>
                  <tbody>
                  @foreach($sep->bpjsRujukan as $dataRujukan)
                    <tr>
                      <td>{{ $dataRujukan->noRujukan }}</td>
                      <td>{{ $dataRujukan->tglRencanaKunjungan }}</td>
                      <td>{{ $dataRujukan->namaTujuanRujukan }}</td>
                      <td>{{ $dataRujukan->namaPoliTujuan }}</td>
                      <td style="width: 50px; text-align: center;">
                        <div class="btn-group">
                          <button class="btn btn-xs btn-warning" id="btn-ubah-rujukan" data-id="{{ $dataRujukan->noRujukan }}">
                            <i class="icon-note"></i>
                          </button>
                          <button class="btn btn-xs btn-dark" id="btn-print" onclick="cetakRujukan(this);" data-id="{{ $dataRujukan->noRujukan }}">
                            <i class="icon-printer"></i>
                          </button>
                          <button class="btn btn-xs btn-danger" id="btn-delete" data-id="{{ $dataRujukan->noRujukan }}">
                            <i class="icon-trash"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                  @endforeach
                  </tbody>
                </table>
              @endif
            </div>
          </div>
          <hr>
          <div class="col-12 row">
            <div class="col-12">
              <button type="button" class="btn btn-default" onclick="history.back();">Kembali</button>
              <button type="button" class="btn btn-danger" onclick="hapusSep();">Hapus SEP</button>
              <button type="button" class="btn btn-warning" onclick="checkSep();">Edit SEP</button>
              <button type="button" class="btn btn-primary" onclick="cetakSep();">Cetak SEP</button>
              <button type="button" id="btn-rencana-kontrol" class="btn btn-success float-right">Buat Rencana Kontrol</button>
              <button type="button" id="btn-rujukan" class="btn btn-primary float-right" data-sep="{{ $sep->noSep }}" data-pendaftaran="{{ $sep->log_pendaftaran_id }}">Buat Rujukan</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Rencana Kontrol -->
<div class="modal" id="modal-rencana-kontrol" >
  <div class="modal-dialog" >
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h5 class="modal-title" id="modal-title">Buat Rencana Kontrol</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
      </div>
      <div class="modal-body">
        <form id="form-rencana-kontrol" data-parsley-validate method="POST" action="{{ action('BpjsVclaimRencanaKontrolController@create') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <input id="id" name="id" type="hidden">
          <div id="add-no-surat"></div>
            <div class="form-group form-inline">
              <label class="col-md-4">No. SEP</label>
              <input type="hidden" id="no_sep" name="no_sep" value="{{ $sep->noSep }}">
              <input type="hidden" id="no_kartu" name="no_kartu" value="{{ $sep->noKartu }}">
              <input type="hidden" name="log_pendaftaran_id" value="{{ $sep->log_pendaftaran_id }}">
              <input type="text" class="col-md-8 form-control input-full readonly" value="{{ $sep->noSep }}" readonly>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Kontrol</label>
              <div class="col-md-8 p-0">
                <select id="jenis_kontrol" name="jenis_kontrol" class="form-control" style="width: 100%;">
                  <option value="2" selected>Rencana Kontrol</option>
                  <option value="1">SPRI</option>
                </select>
              </div>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4" for="provinsi">Tanggal Kontrol</label>
                <input type="text" id="tanggal_kontrol" name="tanggal_kontrol" class="col-md-8 form-control input-full tanggal required" value="{{ date('d-m-Y') }}" data-parsley-errors-messages-disabled>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4 col-form-label" style="text-align: left;">Poli</label>
              <div class="col-md-8 p-0">
                <select id="poli_bpjs" name="poli_bpjs" class="form-control" style="width: 100%;">
                </select>
              </div>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4 col-form-label" style="text-align: left;"></label>
                <button class="btn btn-default btn-border col-md-8" type="button" onclick="cariDpjp();">Cari Data DPJP</button>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4 col-form-label" style="text-align: left;">DPJP</label>
              <div class="col-md-8 p-0">
                <select id="dpjp_bpjs" name="dpjp_bpjs" class="form-control select2" style="width: 100%;">
                </select>
              </div>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
        <button id="btn-simpan" type="button" class="btn btn-success">Simpan</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit SEP -->
<div class="modal" id="modal-edit-sep">
  <div class="modal-dialog">
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h5 class="modal-title" id="modal-title">Edit SEP</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="form-edit-sep" data-parsley-validate method="POST"
          action="{{ action('BpjsVclaimController@updateSep') }}">
          {{ csrf_field() }} {{ method_field('PUT') }}
          <input id="id" name="id" type="hidden">
          <div class="form-group form-inline">
            <label class="col-md-4">No. SEP</label>
            <input type="hidden" id="noSep" name="noSep" value="{{ $sep->noSep }}">
            <input type="text" class="col-md-8 form-control input-full readonly" value="{{ $sep->noSep }}" readonly>
          </div>
          <div class="form-group form-inline">
            <label class="col-md-4">Tgl. SEP</label>
            <input type="hidden" id="tglSep" name="tglSep" value="{{ $sep->tglSep }}">
            <input type="text" class="col-md-8 form-control input-full readonly" value="{{ $sep->tglSep }}" readonly>
          </div>
          <div class="form-group form-inline">
            <label class="col-md-4">No. RM</label>
            <input type="hidden" id="noRM" name="noRM" value="{{ $sep->pendaftaran->pasien->nomor_rm }}">
            <input type="text" class="col-md-8 form-control input-full readonly" value="{{ $sep->pendaftaran->pasien->nomor_rm }}" readonly>
          </div>
          <div class="form-group form-inline">
            <label class="col-md-4 col-form-label" style="text-align: left;">Diagnosa</label>
            <div class="col-md-8 p-0">
              <select id="diagnosa_bpjs" name="diagnosa_bpjs" class="form-control" style="width: 100%;">
              </select>
            </div>
          </div>
          <div class="form-group form-inline">
            <label class="col-md-4 col-form-label" style="text-align: left;">Poli</label>
            <div class="col-md-8 p-0">
              <select id="poli_sep" name="poli_sep" class="form-control" style="width: 100%;">
              </select>
            </div>
          </div>
          <div class="form-group form-inline">
            <label class="col-md-4 col-form-label" style="text-align: left;">DPJP</label>
            <div class="col-md-8 p-0">
              <select id="dpjpLayan" name="dpjpLayan" class="form-control select2" style="width: 100%;">
              </select>
            </div>
          </div>
          <div class="form-group form-inline">
            <label class="col-md-4 col-form-label" style="text-align: left;">Catatan</label>
            <div class="col-md-8 p-0">
              <textarea id="catatan" name="catatan" class="form-control input-full" placeholder="Catatan" rows="3"
                required data-parsley-errors-messages-disabled></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
        <button id="btn-simpan-sep" type="button" class="btn btn-success">Simpan</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Rujukan 2.0 -->
<div class="modal" id="modal-rujukan" >
  <div class="modal-dialog" >
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h5 class="modal-title" id="modal-title">Buat Rujukan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
      </div>
      <div class="modal-body">
        <form id="form-rujukan" data-parsley-validate method="POST" action="{{ action('BpjsRujukanController@create') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <input id="id" name="id" type="hidden">
            <div class="form-group form-inline rujukan">
              <label class="col-md-4"> No. Rujukan</label>
              <input type="hidden" id="noRujukan" name="noRujukan">
              <input type="text" class="col-md-8 form-control input-full readonly" readonly>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4">No. SEP</label>
              <input type="hidden" id="sep_rujukan" name="sep_rujukan" value="{{ $sep->noSep }}">
              <input type="hidden" name="log_pendaftaran_id" value="{{ $sep->log_pendaftaran_id }}">
              <input type="text" class="col-md-8 form-control input-full readonly" value="{{ $sep->noSep }}" readonly>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Layanan</label>
              <div class="col-md-8 p-0">
                <select id="pelayanan_rujukan" name="pelayanan_rujukan" class="form-control" style="width: 100%;">
                  <option value="2" selected>Rawat Jalan</option>
                  <option value="1">Rawat Inap</option>
                </select>
              </div>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Rujukan</label>
              <div class="col-md-8 p-0">
                <select id="tipe_rujukan" name="tipe_rujukan" class="form-control" style="width: 100%;">
                  <option value="0" selected>Penuh</option>
                  <option value="1">Partial</option>
                  <option value="2">Balik PRB</option>
                </select>
              </div>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4" for="provinsi">Tanggal Kunjungan</label>
              <input type="hidden" id="tanggal_rujukan" name="tanggal_rujukan" class="col-md-8 form-control input-full tanggal required" value="{{ date('d-m-Y', strtotime($sep->tglSep)) }}" data-parsley-errors-messages-disabled>
              <input type="text" id="tanggal_kunjungan_rujukan" name="tanggal_kunjungan_rujukan" class="col-md-8 form-control input-full tanggal required" value="{{ date('d-m-Y') }}" data-parsley-errors-messages-disabled>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4 col-form-label" style="text-align: left;">RS Rujukan</label>
              <div class="col-md-8 p-0">
                <select id="faskes_rujukan" name="faskes_rujukan" class="form-control" style="width: 100%;">
                </select>
              </div>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4 col-form-label" style="text-align: left;">Poli Rujukan</label>
              <div class="col-md-8 p-0">
                <select id="poli_rujukan" name="poli_rujukan" class="form-control" style="width: 100%;">
                </select>
              </div>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4 col-form-label" style="text-align: left;">Diagnosa</label>
              <div class="col-md-8 p-0">
                <select id="diagnosa_rujukan" name="diagnosa_rujukan" class="form-control" style="width: 100%;">
                </select>
              </div>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4 col-form-label" style="text-align: left;">Catatan</label>
              <div class="col-md-8 p-0">
                <textarea id="catatan_rujukan" name="catatan_rujukan" class="form-control input-full" rows="2" placeholder="Catatan"></textarea>
              </div>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
        <button id="btn-simpan-rujukan" type="button" class="btn btn-success">Simpan</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('javascript')
<script type="text/javascript">
  $(document).ready(function () {
    $("#modal-rencana-kontrol").on("hidden.bs.modal", function () {
      $("#add-no-surat").html("");
    });
  });

  $('.readonly').attr('disabled', 'disabled');

  $('#btn-rencana-kontrol').on('click', function() {
    $('#modal-rencana-kontrol').modal('show');
  });

  $('#btn-rujukan').on('click', function() {
    $('.rujukan').hide();
    $('#modal-rujukan').modal('show');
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

  $('#btn-simpan').on('click', function () {
    // if ($('#form-rencana-kontrol').parsley().validate() == true) {
      $('#overlay').show();
      $('#form-rencana-kontrol').ajaxForm({
        success: function (response) {
          if (response.status == true) {
            swal({
              title: response.message,
              type: 'success',
              icon: 'success'
            });
            // $('#modal-detail').modal('hide');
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
            title: 'Buat Rencana Kontrol',
            type: 'error',
            icon: 'error'
          });
          $('#overlay').hide();
        }
      }).submit();
    // }
  });

  $('#btn-simpan-sep').on('click', function () {
    $('#overlay').show();
    $('#form-edit-sep').ajaxForm({
      success: function (response) {
        if (response.status == true) {
          swal({
            title: response.message,
            icon: 'success',
            text: response.note
          }).then((Confirm) => {
            window.location.reload();
          });
        } else {
          swal({
            title: response.message,
            icon: 'error',
            text: response.note
          });
        }
        $('#overlay').hide();
      },
      error: function () {
        swal({
          title: 'Edit Gagal',
          type: 'error',
          icon: 'error'
        });
        $('#overlay').hide();
      }
    }).submit();
  });

  $('#btn-simpan-rujukan').on('click', function () {
    $('#overlay').show();
    $('#form-rujukan').ajaxForm({
      success: function (response) {
        if (response.status == true) {
          swal({
            title: response.message,
            icon: 'success',
            text: response.note
          }).then((Confirm) => {
            window.location.reload();
          });
        } else {
          swal({
            title: response.message,
            icon: 'error',
            text: response.note
          });
        }
        $('#overlay').hide();
      },
      error: function () {
        swal({
          title: 'Edit Gagal',
          type: 'error',
          icon: 'error'
        });
        $('#overlay').hide();
      }
    }).submit();
  });

  function createRencanaKontrol() {
    $.ajax({
        type: 'ajax',
        method: 'get',
        url: '{{ action("BpjsVclaimRencanaKontrolController@create") }}',
        data: {
            "_token": "{{ csrf_token() }}"
        },
        async: true,
        dataType: 'json',
        success: function (response) {
            tabel.ajax.reload();
            swal({
                title: response.message,
                type: 'success',
                icon: 'success'
            });
            $('#overlay').hide();
        },
        error: function () {
            tabel.ajax.reload();
            swal({
                title: response.message,
                type: 'error',
                icon: 'error'
            });
            $('#overlay').hide();
        }
    });
  }

  function cariDpjp() {
    $.ajax({
      type: 'ajax',
      method: 'GET',
      url: '{{ url("/kunjunganBpjs/rencanaKontrol/cariDpjp") }}',
      data: {
        'tanggal_kontrol' : $('#tanggal_kontrol').val(),
        'poli_bpjs'       : $('#poli_bpjs').val(),
        'jenis_kontrol'   : $('#jenis_kontrol').val()
      },
      async: true,
      success: function (response) {
        if (response.code==200) {
          var addOption;
          for (let index = 0; index < response.data.list.length; index++) {
            addOption = addOption + '<option value="' + response.data.list[index].kodeDokter + '">' + response.data.list[index].namaDokter + '</option>';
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
  }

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

  $('#faskes_rujukan').select2({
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
    placeholder: '-- Pilih RS Rujukan --',
    minimumInputLength: 3
  });

  $('#diagnosa_rujukan').select2({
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

  $('#poli_rujukan').select2({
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
    placeholder: '-- Pilih Poli Rujukan --',
    minimumInputLength: 3
  });

  $('#poli_sep').select2({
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

  $('#poli_sep').on('change', function () {
      $.ajax({
        type: 'ajax',
        method: 'GET',
        url: '{{ url("/bpjsService/cariDpjp") }}',
        data: {
          'tglSep': $('#tglSep').val(),
          'poli_bpjs': $('#poli_sep').val()
        },
        async: true,
        success: function (response) {
          var addOption;
          if (response.code == 200) {
            for (let index = 0; index < response.data.list.length; index++) {
              addOption = addOption + '<option value="' + response.data.list[index].kode + '">' + response.data.list[index].nama + '</option>';
            }
          } else {
            addOption = '';
            swal({
              title: "DPJP tidak ditemukan.",
              type: 'error',
              icon: 'error',
            });
            console.log("DPJP tidak ditemukan.");
          }
          $('#dpjpLayan').html(addOption);
        },
        error: function () {
          console.log("Error get DPJP");
        }
      });
    });

  function hapusSep() {
    $('#overlay').show();
    $.ajax({
      url: "{{ url('/bpjsService/deleteSepPeserta') }}",
      data: {
        'log_pendaftaran_id' : $('#log_pendaftaran_id').val(),
        'no_sep' : $('#no_sep').val()
      },
      type: "get",
      success: function (response) {
        if (response.status == true) {
          swal({
            title: response.message,
            text: response.note,
            type: 'success',
            icon: 'success',
          }).then((Confirm) => {
            window.location.href = "{{ url('/kunjunganBpjs') }}";
          });
        } else {
          swal({
            title: response.message,
            text: response.note,
            type: 'error',
            icon: 'error',
          });
        }
        $('#overlay').hide();
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log(textStatus, errorThrown);
        $('#overlay').hide();
      }
    });
  };

  function checkSep() {
    $('#overlay').show();
    $.ajax({
      type: "ajax",
      method: 'GET',
      url: "{{ url('/bpjsService/checkSep') }}/" + $('#no_sep').val(),
      success: function (response) {
        if (response.status == false) {
          $('#overlay').hide();
          swal({
            title: response.message,
            text: response.note,
            type: 'error',
            icon: 'error',
          });
        } else {
          $('#overlay').hide();
          $('#modal-edit-sep').modal('show');
        }
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log(textStatus, errorThrown);
        $('#overlay').hide();
      }
    });
  }

  function cetakSep() {
    let url = "{{ url('/bpjsService/printSep/') }}/" + $('#no_sep').val();
    window.open(url, '_blank');
  }

  function cetakRujukan(a) {
    let url = "{{ url('/bpjsService/rujukan/print') }}/" + $(a).data('id');
    window.open(url, '_blank');
  }

  function cetakRencanaKontrol(a) {
    let url = "{{ url('/kunjunganBpjs/rencanaKontrol/print') }}?noSuratKontrol=" + $(a).data('id') + "&nokartu=" + $(a).data('nokartu');
    window.open(url, '_blank');
  }

  $('#tabel-kontrol').on('click', '#btn-delete', function () {
    swal({
      title: 'Hapus data',
      text: "Apakah anda yakin akan menghapus data ini ?",
      type: 'warning',
      icon: "warning",
      showLoaderOnConfirm: true,
      buttons: {
        cancel: {
          visible: true,
          text: 'Batal',
          className: 'btn btn-warning'
        },
        confirm: {
          text: 'Hapus',
          className: 'btn btn-danger'
        }
      }
    }).then((Delete) => {
      if (Delete) {
        $('#overlay').show();
        $.ajax({
          type: 'ajax',
          method: 'post',
          url: '{{ action("BpjsVclaimRencanaKontrolController@delete") }}',
          data: {
            "_token": "{{ csrf_token() }}",
            "id": $(this).data('id')
          },
          async: true,
          dataType: 'json',
          success: function (response) {
            swal({
              title: response.message,
              type: 'success',
              icon: 'success'
            });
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
      } else {
        swal.close();
      }
    });
  });

  $('#tabel-kontrol').on('click', '#btn-ubah-suratKontrol', function () {
    console.log($(this).data('nosuratkontrol'));
    var fieldSurat = '<div class="form-group form-inline">' +
                    '<label class="col-md-4"> No.Surat Kontrol</label>' +
                    '<input type="hidden" id="noSuratKontrol" name="no_surat_kontrol" value="'+ $(this).data('nosuratkontrol') +'">' +
                    '<input type="text" class="col-md-8 form-control input-full readonly" value="' + $(this).data('nosuratkontrol') + '" readonly>' +
                  '</div>';
    $('#modal-title').html('Ubah Rencana Kontrol');
    $('#form-rencana-kontrol').attr('action', '{{ action("BpjsVclaimRencanaKontrolController@update") }}');
    $('#tanggal_kontrol').val($(this).data('tglrencanakontrol'));
    $('#add-no-surat').append(fieldSurat);
    $("input[name='_method']").val("PUT");
    $('#form-rencana-kontrol').parsley().validate();
    $('#modal-rencana-kontrol').modal('show');
  });

  $('#tabel-rujukan').on('click', '#btn-ubah-rujukan', function () {
    console.log($(this).data('id'));

    $('#overlay').show();
    $.ajax({
      type: "ajax",
      method: 'GET',
      url: "{{ action('BpjsRujukanController@getDetail') }}",
      data: {
        "noRujukan": $(this).data('id')
      },
      success: function (response) {
        if (response.status == false) {
          $('#overlay').hide();
          swal({
            title: response.message,
            text: response.note,
            type: 'error',
            icon: 'error',
          });
        } else {
          $('#overlay').hide();
          $('#modal-title').html('Ubah Rujukan');
          $('#form-rujukan').attr('action', '{{ action("BpjsRujukanController@update") }}');
          $('.rujukan').show();
          $('#noRujukan').val(response.data.noRujukan);
          $('.rujukan>input:text').val(response.data.noRujukan);
          $('#pelayanan_rujukan').val(response.data.jnsPelayanan);
          $('#tipe_rujukan').val(response.data.tipeRujukan);
          $('#tanggal_kunjungan_rujukan').val(response.data.tglRencanaKunjungan);
          $('#faskes_rujukan').append(
            '<option value="' + response.data.ppkDirujuk + '" selected="selected">' + response.data.namaPpkDirujuk + '</option>'
          );
          $('#poli_rujukan').append(
            '<option value="' + response.data.poliRujukan + '" selected="selected">' + response.data.namaPoliRujukan + '</option>'
          );
          $('#diagnosa_rujukan').append(
            '<option value="' + response.data.diagRujukan + '" selected="selected">' + response.data.namaDiagRujukan + '</option>'
          );
          $('#catatan_rujukan').val(response.data.catatan);
          $("input[name='_method']").val("PUT");
          $('#form-rujukan').parsley().validate();
          $('#modal-rujukan').modal('show');
        }
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log(textStatus, errorThrown);
        $('#overlay').hide();
      }
    });
  });

  $('#tabel-rujukan').on('click', '#btn-delete', function () {
    swal({
      title: 'Hapus data',
      text: "Apakah anda yakin akan menghapus data ini ?",
      type: 'warning',
      icon: "warning",
      showLoaderOnConfirm: true,
      buttons: {
        cancel: {
          visible: true,
          text: 'Batal',
          className: 'btn btn-warning'
        },
        confirm: {
          text: 'Hapus',
          className: 'btn btn-danger'
        }
      }
    }).then((Delete) => {
      if (Delete) {
        $('#overlay').show();
        $.ajax({
          type: 'ajax',
          method: 'post',
          url: '{{ action("BpjsRujukanController@delete") }}',
          data: {
            "_token": "{{ csrf_token() }}",
            "id": $(this).data('id')
          },
          async: true,
          dataType: 'json',
          success: function (response) {
            if (response.status == true) {
              swal({
                title: response.message,
                text: response.note,
                type: 'success',
                icon: 'success',
              }).then((Confirm) => {
                window.location.reload();
              });
              $('#overlay').hide();
            } else {
              swal({
                title: response.message,
                text: response.note,
                type: 'error',
                icon: 'error',
              }).then((Confirm) => {
                window.location.reload();
              });
              $('#overlay').hide();
            }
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
      } else {
        swal.close();
      }
    });
  });
</script>
@endpush
