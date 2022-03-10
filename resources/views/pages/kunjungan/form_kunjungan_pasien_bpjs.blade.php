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
          <div class="col-12 row">
            <div class="col-12">
                <button type="button" class="btn btn-default" onclick="history.back();">Kembali</button>
                <button type="button" class="btn btn-primary" onclick="editSep();">Edit SEP</button>
                <button type="button" class="btn btn-danger" onclick="hapusSep();">Hapus SEP</button>
                <button type="button" class="btn btn-success float-right" onclick="createRencanaKontrol();">Buat Rencana Kontrol</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('javascript')
<script type="text/javascript">
  $('.readonly').attr('disabled', 'disabled');

  function createRencanaKontrol() {
    $.ajax({
        type: 'ajax',
        method: 'get',
        url: '{{ action("BpjsVclaimController@postRencanaControl") }}',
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

  function editSep() {

  }

  function hapusSep() {
    $('#overlay').show();
    $.ajax({
      url: "{{ url('/bpjsService/deleteSepPeserta') }}/" + $('#no_sep').val(),
      type: "get",
      success: function (response) {
        $('#overlay').hide();
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log(textStatus, errorThrown);
        $('#overlay').hide();
      }
    });
  };
</script>
@endpush
