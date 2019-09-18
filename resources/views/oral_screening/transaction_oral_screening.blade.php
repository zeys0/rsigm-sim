@extends('layouts.master_a')

@section('css')
<!-- code css here -->
<style>
  .nav-pills.nav-secondary .nav-link.active {
    background: #28a745;
    border: 1px solid #28a745;
  }

  .form-check,
  .form-group {
    padding: 5px;
  }

  .form-inline label {
    display: -ms-flexbox;
    display: flex;
    -ms-flex-align: center;
    align-items: left;
    -ms-flex-pack: center;
    justify-content: left;
    margin-bottom: 0;
    vertical-align: top;
  }

  @media (min-width: 992px) {
    .modal-lg {
      width: 950px !important;
      max-width: 950px !important;
    }
  }

  @media (min-width: 1200px) {
    .modal-lg {
      width: 1100px !important;
      max-width: 1100px !important;
    }
  }
</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
  <div class="page-inner py-5">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
      <div>
        <h2 class="text-white pb-2 fw-bold">Pendaftaran Pasien</h2>
        <h5 class="text-white op-7 mb-3">Transaksi Pencatatan Pendaftaran Seluruh Pasien RSIGM Sultan Agung</h5>
      </div>
      <div class="ml-md-auto py-2 py-md-0">
        <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2"
          style="border: 2px solid white !important;">
          <i class="la flaticon-add-user"></i> Pendaftaran
        </button>
      </div>
    </div>
  </div>
</div>
<div class="page-inner mt--5">
    @if(session('info'))
    <div class="alert alert-info" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                aria-hidden="true">&times;</span></button>
        {{ session('info') }}
    </div>
    @endif
  <div class="row mt--2">
    <div class="col-md-12">
      <div class="card full-height">
        <div class="card-body">
          <div class="table-responsive">
            <table id="tabel-data" class="display table table-striped" width="100%">
              <thead>
                <tr>
                  <th style="text-align: center; vertical-align: middle;">No</th>
                  <th style="text-align: center; vertical-align: middle;">No Pendaftaran</th>
                  <th style="text-align: center; vertical-align: middle;">Tgl. Daftar</th>
                  <th style="text-align: center; vertical-align: middle;">Instalasi</th>
                  <th style="text-align: center; vertical-align: middle;">Nomor RM</th>
                  <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                  <th style="text-align: center; vertical-align: middle;">Alamat Lengkap</th>
                  <th style="text-align: center; vertical-align: middle;">Kelamin</th>
                  <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i></th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal" id="modal-pendaftaran">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-body">
        <form id="form-detail" data-parsley-validate method="POST" enctype="multipart/form-data"
          action="{{ url('tambah_barang') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <div class="row">
            <div class="card" style="width: 100%; margin-bottom: 0px;">
              <div class="card-header">
                <h4 class="card-title">REGISTRASI</h4>
              </div>
              <div class="card-body">
                <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab"
                      aria-controls="pills-home" aria-selected="true">
                      <i class="icon-user-follow"> Pasien Baru</i>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab"
                      aria-controls="pills-profile" aria-selected="false">
                      <i class="icon-user">Pasien Lama</i>
                    </a>
                  </li>
                </ul>
                <div class="tab-content mt-2 mb-3" id="pills-tabContent">
                  <!-- tab pasien baru -->
                  <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                    aria-labelledby="pills-home-tab">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group form-inline">
                          <label class="col-md-4 col-form-label" style="text-align: left;">Nomor RM</label>
                          <div class="col-md-8 p-0">
                            <input type="text" id="nomor_rm" name="nomor_rm" class="form-control input-full"
                              value="-- Auto --" disabled="disabled" placeholder="Nomor RM">
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label class="col-md-4 col-form-label" style="text-align: left;">Nama Pasien</label>
                          <div class="col-md-8 p-0">
                            <input type="text" id="nama" name="nama" class="form-control input-full" value=""
                              placeholder="Nama Pasien">
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="alamat" class="col-md-4 col-form-label" style="text-align: left;">Alamat
                            Lengkap</label>
                          <div class="col-md-8 p-0">
                            <textarea id="alamat" name="alamat" rows="4" class="form-control input-full required"
                              placeholder="Alamat Lengkap" required data-parsley-errors-messages-disabled
                              style="height: 140px !important;"></textarea>
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="agama" class="col-md-4 col-form-label" style="text-align: left;">Agama</label>
                          <div class="col-md-8 p-0">
                            <select id="agama" name="agama" class="form-group input-full required select2"
                              style="width: 100%;">
                              <option value="Islam" selected>Islam</option>
                              <option value="Kristen">Kristen</option>
                              <option value="Khatolik">Khatolik</option>
                              <option value="Hindu">Hindu</option>
                              <option value="Budha">Budha</option>
                            </select>
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="beli" class="col-md-4 col-form-label" style="text-align: left;">Golongan
                            Darah</label>
                          <div class="col-md-8 p-0">
                            <input type="text" id="beli" class="form-control input-full required"
                              placeholder="Harga Beli" value="">
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="pokok" class="col-md-4 col-form-label" style="text-align: left;">Tanggal
                            Lahir</label>
                          <div class="col-md-8 p-0">
                            <input type="pokok" id="pokok" class="form-control input-full required"
                              placeholder="Harga Pokok" value="0">
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group form-inline">
                          <label for="jual" class="col-md-4 col-form-label" style="text-align: left;">Jenis
                            Kelamin</label>
                          <div class="col-md-8 p-0">
                            <input type="text" id="jual" class="form-control input-full required"
                              placeholder="Harga Jual" value="">
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label class="col-md-4 col-form-label" style="text-align: left;">Status Pernikahan</label>
                          <div class="col-md-8 p-0">
                            <input type="text" id="nama" name="nama" class="form-control input-full" value=""
                              placeholder="Nama Pasien">
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="agama" class="col-md-4 col-form-label" style="text-align: left;">Pekerjaan</label>
                          <div class="col-md-8 p-0">
                            <select id="agama" name="agama" class="form-group input-full required select2"
                              style="width: 100%;">
                              <option value="Islam" selected>Islam</option>
                              <option value="Kristen">Kristen</option>
                              <option value="Khatolik">Khatolik</option>
                              <option value="Hindu">Hindu</option>
                              <option value="Budha">Budha</option>
                            </select>
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="beli" class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
                          <div class="col-md-8 p-0">
                            <input type="text" id="beli" class="form-control input-full required" placeholder="Telepon"
                              value="">
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="pokok" class="col-md-4 col-form-label" style="text-align: left;">KTP</label>
                          <div class="col-md-8 p-0">
                            <input type="pokok" id="pokok" class="form-control input-full required" placeholder="KTP"
                              value="">
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="jual" class="col-md-4 col-form-label" style="text-align: left;">SIM</label>
                          <div class="col-md-8 p-0">
                            <input type="text" id="jual" class="form-control input-full required" placeholder="SIM"
                              value="">
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="alamat" class="col-md-4 col-form-label" style="text-align: left;">Alergi</label>
                          <div class="col-md-8 p-0">
                            <textarea id="alamat" name="alamat" rows="3" class="form-control input-full"
                              placeholder="Alergi" style="height: 88px !important;"></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- tab pasien lama -->
                  <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group form-inline">
                          <label class="col-md-4 col-form-label" style="text-align: left;">Nomor RM</label>
                          <div class="col-md-8 p-0">
                            <select id="agama" name="agama" class="form-group input-full required select2"
                              style="width: 100%;">
                              <option value="Islam" selected>Islam</option>
                              <option value="Kristen">Kristen</option>
                              <option value="Khatolik">Khatolik</option>
                              <option value="Hindu">Hindu</option>
                              <option value="Budha">Budha</option>
                            </select>
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label class="col-md-4 col-form-label" style="text-align: left;">Nama Pasien</label>
                          <div class="col-md-8 p-0">
                            <input type="text" id="nama" name="nama" class="form-control input-full" value=""
                              placeholder="Nama Pasien">
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="alamat" class="col-md-4 col-form-label" style="text-align: left;">Alamat
                            Lengkap</label>
                          <div class="col-md-8 p-0">
                            <textarea id="alamat" name="alamat" rows="4" class="form-control input-full required"
                              placeholder="Alamat Lengkap" required data-parsley-errors-messages-disabled
                              style="height: 140px !important;"></textarea>
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="agama" class="col-md-4 col-form-label" style="text-align: left;">Agama</label>
                          <div class="col-md-8 p-0">
                            <select id="agama" name="agama" class="form-group input-full required select2"
                              style="width: 100%;">
                              <option value="Islam" selected>Islam</option>
                              <option value="Kristen">Kristen</option>
                              <option value="Khatolik">Khatolik</option>
                              <option value="Hindu">Hindu</option>
                              <option value="Budha">Budha</option>
                            </select>
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="beli" class="col-md-4 col-form-label" style="text-align: left;">Golongan
                            Darah</label>
                          <div class="col-md-8 p-0">
                            <input type="text" id="beli" class="form-control input-full required"
                              placeholder="Harga Beli" value="">
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="pokok" class="col-md-4 col-form-label" style="text-align: left;">Tanggal
                            Lahir</label>
                          <div class="col-md-8 p-0">
                            <input type="pokok" id="pokok" class="form-control input-full required"
                              placeholder="Harga Pokok" value="0">
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group form-inline">
                          <label for="jual" class="col-md-4 col-form-label" style="text-align: left;">Jenis
                            Kelamin</label>
                          <div class="col-md-8 p-0">
                            <input type="text" id="jual" class="form-control input-full required"
                              placeholder="Harga Jual" value="">
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label class="col-md-4 col-form-label" style="text-align: left;">Status Pernikahan</label>
                          <div class="col-md-8 p-0">
                            <input type="text" id="nama" name="nama" class="form-control input-full" value=""
                              placeholder="Nama Pasien">
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="agama" class="col-md-4 col-form-label" style="text-align: left;">Pekerjaan</label>
                          <div class="col-md-8 p-0">
                            <select id="agama" name="agama" class="form-group input-full required select2"
                              style="width: 100%;">
                              <option value="Islam" selected>Islam</option>
                              <option value="Kristen">Kristen</option>
                              <option value="Khatolik">Khatolik</option>
                              <option value="Hindu">Hindu</option>
                              <option value="Budha">Budha</option>
                            </select>
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="beli" class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
                          <div class="col-md-8 p-0">
                            <input type="text" id="beli" class="form-control input-full required" placeholder="Telepon"
                              value="">
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="pokok" class="col-md-4 col-form-label" style="text-align: left;">KTP</label>
                          <div class="col-md-8 p-0">
                            <input type="pokok" id="pokok" class="form-control input-full required" placeholder="KTP"
                              value="">
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="jual" class="col-md-4 col-form-label" style="text-align: left;">SIM</label>
                          <div class="col-md-8 p-0">
                            <input type="text" id="jual" class="form-control input-full required" placeholder="SIM"
                              value="">
                          </div>
                        </div>
                        <div class="form-group form-inline">
                          <label for="alamat" class="col-md-4 col-form-label" style="text-align: left;">Alergi</label>
                          <div class="col-md-8 p-0">
                            <textarea id="alamat" name="alamat" rows="3" class="form-control input-full"
                              placeholder="Alergi" style="height: 88px !important;"></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <hr>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button id="btn-batal" type="button" class="btn btn-warning pull-left" data-dismiss="modal">Batal</button>
        <button id="btn-simpan" type="button" class="btn btn-success">Simpan</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('javascript')
<!-- javascript body here -->

<script type="text/javascript">
  var informasiPasien1;
  var informasiPasien2;

  $('.select2').select2();

  $(document).ready(function () {
    refresh_data();

    $('#btn-tambah').on('click', function () {
      // refresh_form();
      // $('#modal-pendaftaran').modal('show');
      location.replace('{{ url("pendaftaran/form") }}');
    });

    $('#tabel-data').on('click', '#btn-edit', function () {
      view_pasien_detail($(this).data('kode'));
    });
  });

  function refresh_data() {
    tabel = $('#tabel-data').DataTable({
      destroy: true,
      paginate: true,
      info: true,
      sort: true,
      processing: true,
      serverSide: true,
      order: [[1, 'desc']],
      ajax: {
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: "pendaftaran/store",
        method: 'POST',
      },
      columns:
        [
          { data: 'DT_RowIndex', class: 'text-center', width: '20px', orderable: false, searchable: false },
          { data: 'nomor_pendaftaran', class: 'text-center', width: '110px' },
          {
            data: 'created_at', class: 'text-center', width: '100px', render: function (data, type, row) {
              return create_tanggal_indo(data);
            }
          },
          { data: 'master_instalasi.nama', width: '100px' },
          { data: 'pasien.nomor_rm', class: 'text-center', width: '100px' },
          { data: 'pasien.nama' },
          { data: 'pasien.alamat' },
          { data: 'pasien.kelamin' },
          { data: 'action', class: 'text-center', width: '20px', orderable: false, searchable: false }
        ]
    });
  }

  function refresh_form() {
    $.ajax({
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      url: "pendaftaran/getForm",
      type: "get",
      success: function (response) {
        $('#content-form').html(response);
        $.getScript("{{asset('assets/metronic/demo/default/custom/crud/wizard/wizard.js')}}");
        $('#modal-transaction').modal('show');
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log(textStatus, errorThrown);
      }
    });
  }

  function view_pasien_detail(kode) {
    $.ajax({
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      url: "master/showFormPasienDetail?id=" + kode,
      type: "get",
      success: function (response) {
        $('#content-form').html(response);
        $('#modal-transaction').modal('show');
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log(textStatus, errorThrown);
      }
    });
  }
</script>
@endsection