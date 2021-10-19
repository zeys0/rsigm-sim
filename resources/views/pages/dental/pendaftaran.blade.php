@extends('layouts.master')

@section('css')
<!-- code css here -->
<style>
  #header-modal {
    background-color: #31CE36;
    color: #fff;
  }

  @media (min-width: 992px) {
    .modal-lg {
      width: 600px !important;
      max-width: 600px !important;
    }
  }

  @media (min-width: 1200px) {
    .modal-lg {
      width: 600px !important;
      max-width: 600px !important;
    }
  }
</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Form Pendaftaran Pasien Dental Eksternal</h2>
                <h5 class="text-white op-7 mb-3">Transaksi Pencatatan Pendaftaran Seluruh Pasien RSIGM Sultan Agung</h5>
            </div>
        </div>
    </div>
</div>

<div class="page-inner mt--5">
    <div class="row mt--2">
      <div class="col-md-12">
        <div class="card full-height">
          <div class="card-body">
            <form class="m-form m-form--label-align-left- m-form--state-" id="form_pendaftaran" method="POST" action="{{ url('pendaftaran/create') }}">
              {{ csrf_field() }} {{ method_field('POST') }}
              <div class="tab-content mt-2 mb-3" id="pills-tabContent" style="border: 1px solid #ebedf2; margin-top: 10px !important; padding-top: 20px !important; padding-bottom: 10px !important; padding-left: 0px !important; padding-right: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Order</label>
                        <div class="col-md-8 p-0">
                          <input type="text" id="tanggal_order" name="tanggal_order" class="form-control input-full tanggal" placeholder="Tanggal Order" value="{{ date('d-m-Y') }}" onchange="getUmur(this);">
                        </div>
                      </div>
                    <div class="form-group form-inline" id="option_faskes_perujuk">
                        <label for="faskes_perujuk" class="col-md-4 col-form-label" style="text-align: left;">Faskes Perujuk</label>
                        <div class="col-md-6 p-0">
                            <select id="faskes_perujuk" name="faskes_perujuk" class="form-control-sm select2" style="width: 100%">
                            </select>
                        </div>
                        <button id="btn-tambah-faskes-perujuk" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px;"><i class="fas fa-plus"></i></button>
                    </div>
                      <div class="form-group form-inline" id="option_dokter_perujuk">
                        <label for="dokter_perujuk" class="col-md-4 col-form-label" style="text-align: left;">Dokter Perujuk</label>
                        <div class="col-md-6 p-0">
                          <select id="dokter_perujuk" name="dokter_perujuk" class="form-control-sm select2" style="width: 100%">
                          </select>
                        </div>
                        <button id="btn-tambah-dokter-perujuk" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px;"><i class="fas fa-plus"></i></button>
                      </div>
                    <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Nama Pasien</label>
                        <div class="col-md-8 p-0">
                          <input type="text" id="nama" name="nama" class="form-control input-full" value="" placeholder="Nama Pasien">
                        </div>
                      </div>
                  </div>
                  <div class="col-md-6">
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
                        <div class="col-md-8 p-0">
                          <input type="text" id="telp" name="telp" class="form-control input-full" placeholder="081234******" value="" required>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Handphone</label>
                        <div class="col-md-8 p-0">
                          <input type="text" id="handphone" name="handphone" class="form-control input-full" placeholder="081234******" value="" required>
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Estimasi</label>
                        <div class="col-md-3 p-0">
                            <input type="text" id="estimasi" name="estimasi" class="form-control input-full rupiah" value="0" placeholder="Estimasi Jumlah Hari">
                        </div>
                        <div class="col-md-1 p-0">
                          &nbsp; Hari
                        </div>
                      </div>
                      <div class="form-group form-inline">
                        <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Selesai</label>
                        <div class="col-md-8 p-0">
                          <input type="text" id="tanggal_selesi" name="tanggal_selesai" class="form-control input-full tanggal" placeholder="Tanggal Selesai" value="{{ date('d-m-Y') }}" onchange="getUmur(this);">
                        </div>
                      </div>
                    </div>
                </div>
              </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group form-inline">
                            <label class="col-md-4 col-form-label" style="text-align: left;">Form Order</label>
                            <div class="col-md-8 p-0">
                              <div class="form-check" style="justify-content: left;">
                                <label class="form-radio-label">
                                  <input class="form-radio-input" type="radio" id="kelamin" name="kelamin" value="Laki-laki">
                                  <span class="form-radio-sign"> &nbsp;&nbsp;Gigi Tiruan Sebagian Lepasan</span>
                                </label>
                                <label class="form-radio-label">
                                  <input class="form-radio-input" type="radio" id="kelamin" name="kelamin" value="Perempuan">
                                  <span class="form-radio-sign"> &nbsp;&nbsp;Orthodontik Lepasan</span>
                                </label>
                                <label class="form-radio-label">
                                  <input class="form-radio-input" type="radio" id="kelamin" name="kelamin" value="Perempuan">
                                  <span class="form-radio-sign"> &nbsp;&nbsp;Gigi Tiruan Cekat</span>
                                </label>
                              </div>
                            </div>
                          </div>
                    </div>
                </div>
                <div class="row" id="button-action">
                    <div class="col-md-6">
                        <div class="form-group form-inline">
                            <div class="btn-group" style="margin-top: 20px;">
                                <button id="btn-batal" type="button" class="btn btn-lg btn-warning">Batal</button>
                                <button id="btn-simpan" type="button" class="btn btn-lg btn-success btn-info-klinik-integrasi">Simpan</button>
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

<!-- Modal faskes perujuk -->
<div class="modal" id="modal-faskes-perujuk">
    <div class="modal-dialog">
        <div class="modal-content">
            <div id="header-modal" class="modal-header">
                <h4 class="modal-title" id="modal-title">Tambah Faskes Perujuk</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-detail-faskes-perujuk" data-parsley-validate method="POST" action="{{ url('faskesEksternal/store') }}">
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <div class="row">
                      <div class="col-md-12">
                          <input id="id" name="id" type="hidden">

                          <div class="form-group form-inline">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Nama</label>
                              <div class="col-md-8 p-0">
                                  <input type="text" id="nama" name="nama" class="form-control input-full required"
                                      placeholder="Nama" required data-parsley-errors-messages-disabled>
                              </div>
                          </div>
                          <div class="form-group form-inline">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Alamat</label>
                              <div class="col-md-8 p-0">
                                  <textarea rows="3" id="alamat" name="alamat"
                                      class="form-control input-full required" placeholder="Alamat" required
                                      data-parsley-errors-messages-disabled></textarea>
                              </div>
                          </div>
                          <div class="form-group form-inline">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
                              <div class="col-md-8 p-0">
                                  <input type="text" id="telepon" name="telepon"
                                      class="form-control input-full required" placeholder="Telepon" required
                                      data-parsley-errors-messages-disabled>
                              </div>
                          </div>
                      </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Kembali</button>
                <button id="btn-simpan-faskes-perujuk" type="button" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>
  </div>

<!-- Modal dokter perujuk -->
  <div class="modal" id="modal-dokter-perujuk">
    <div class="modal-dialog">
        <div class="modal-content">
            <div id="header-modal" class="modal-header">
                <h4 class="modal-title" id="modal-title">Tambah Dokter Perujuk</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-detail-dokter-perujuk" data-parsley-validate method="POST" action="{{ url('dokterEksternal/store') }}">
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <div class="row">
                      <div class="col-md-12">
                          <input id="id" name="id" type="hidden">

                          <div class="form-group form-inline">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Nama</label>
                              <div class="col-md-8 p-0">
                                  <input type="text" id="nama" name="nama"
                                      class="form-control input-full required" placeholder="Nama" required
                                      data-parsley-errors-messages-disabled>
                              </div>
                          </div>
                          <div class="form-group form-inline">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Alamat</label>
                              <div class="col-md-8 p-0">
                                  <textarea row="2" id="alamat" name="alamat" class="form-control input-full required" placeholder="Alamat" required
                                      data-parsley-errors-messages-disabled></textarea>
                              </div>
                          </div>
                          <div class="form-group form-inline">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
                              <div class="col-md-8 p-0">
                                  <input type="text" id="telepon" name="telepon"
                                      class="form-control input-full required" placeholder="Telepon" required data-parsley-errors-messages-disabled>
                              </div>
                          </div>
                      </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Kembali</button>
                <button id="btn-simpan-dokter-perujuk" type="button" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>
  </div>
@endsection
@push('javascript')
<script type="text/javascript">
    // select2 faskes perujuk dan dokter perujuk
    $('#faskes_perujuk').select2({
      ajax: {
          url: "{{ url('faskesEksternal/get_list') }}",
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
          cache: false
      },
      placeholder: '-- Pilih Faskes Perujuk --',
      minimumInputLength: 0,
    })

    $('#dokter_perujuk').select2({
      ajax: {
          url: "{{ url('dokterEksternal/get_list') }}",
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
          cache: false
      },
      placeholder: '-- Pilih Dokter Perujuk --',
      minimumInputLength: 0,
    })

    //button tambah faskes dan dokter perujuk, menampilkan modal
    $('#btn-tambah-faskes-perujuk').on('click', function () {
        $('#header-modal').css('background-color', '#31CE36');
        $('#header-modal').css('color', '#fff');
        $('#modal-title').html('Tambah Faskes Perujuk');
        $('#btn-simpan').html('Simpan');
        $('#btn-simpan').attr('class', 'btn btn-success');
        $('#form-detail-faskes-perujuk')[0].reset();
        $('#form-detail-faskes-perujuk').parsley().validate();
        $('#modal-faskes-perujuk').modal('show');
    });

    $('#btn-tambah-dokter-perujuk').on('click', function () {
        $('#header-modal').css('background-color', '#31CE36');
        $('#header-modal').css('color', '#fff');
        $('#modal-title').html('Tambah Dokter Perujuk');
        $('#btn-simpan').html('Simpan');
        $('#btn-simpan').attr('class', 'btn btn-success');
        $('#form-detail-dokter-perujuk')[0].reset();
        $('#form-detail-dokter-perujuk').parsley().validate();
        $('#modal-dokter-perujuk').modal('show');
    });

</script>
@endpush
