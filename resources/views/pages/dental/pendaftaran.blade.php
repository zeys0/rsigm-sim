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
            <form class="m-form m-form--label-align-left- m-form--state-" id="form_pendaftaran" method="POST" action="{{ action('LogRekamMedisController@store') }}" data-parsley-validate>
              {{ csrf_field() }} {{ method_field('POST') }}
              <div class="row">
                <input type="hidden" id="instalasi_id" name="instalasi_id" value="6"><br>
                <input type="hidden" id="departemen_id" name="departemen_id" value="8"><br>
                <input type="hidden" id="unit_id" name="unit_id" value="6"><br>
                <input type="hidden" id="pasien_type" name="pasien_type" value="pasien_luar"><br>
                <input type="hidden" id="pasien_id" name="pasien_id" value="0"><br>
                <input type="hidden" id="nomor_rm" name="nomor_rm" value="-"><br>
                <div class="col-md-6">
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Order</label>
                    <div class="col-md-8 p-0">
                      <input type="text" id="tanggal_order" name="tanggal_order" class="form-control input-full tanggal" placeholder="Tanggal Order" value="{{ date('d-m-Y') }}" required data-parsley-errors-messages-disabled>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Faskes Perujuk</label>
                    <div class="col-md-8 form-inline p-0">
                      <div style="width: calc(100% - 50px) !important;">
                        <select id="faskes_eksternal_id" name="faskes_eksternal_id" class="form-group input-full required" style="width: 100%;">
                        </select>
                      </div>
                      <button id="btn-tambah-faskes-perujuk" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px; width: 42px;"><i class="fas fa-plus"></i></button>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Dokter Perujuk</label>
                    <div class="col-md-8 form-inline p-0">
                      <div style="width: calc(100% - 50px) !important;">
                        <select id="dokter_eksternal_id" name="dokter_eksternal_id" class="form-group input-full required" style="width: 100%;">
                        </select>
                      </div>
                      <button id="btn-tambah-dokter-perujuk" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px; width: 42px;"><i class="fas fa-plus"></i></button>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Nama Pasien</label>
                    <div class="col-md-8 p-0">
                      <input type="text" id="nama" name="nama" class="form-control input-full" value="" placeholder="Nama Pasien" required data-parsley-errors-messages-disabled>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
                    <div class="col-md-8 p-0">
                      <input type="text" id="telp" name="telp" class="form-control input-full" placeholder="081234******" value="" required data-parsley-errors-messages-disabled>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Handphone</label>
                    <div class="col-md-8 p-0">
                      <input type="text" id="handphone" name="handphone" class="form-control input-full" placeholder="081234******" value="" required data-parsley-errors-messages-disabled>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Estimasi</label>
                    <div class="col-md-3 p-0">
                        <input type="text" id="estimasi" name="estimasi" class="form-control input-full rupiah readonly" value="0" placeholder="Estimasi Jumlah Hari" onkeyup ="getEstimatedDate(this);" disabled>
                    </div>
                    <div class="col-md-3">
                      Hari
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;"></label>
                    <div class="col-md-8 p-0">
                      <div id="informasi_umur" style="color: green;"><span class="fa fa-info-circle"></span> Estimasi tidak termasuk hari Sabtu dan Minggu</div>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Selesai</label>
                    <div class="col-md-8 p-0">
                      <input type="text" id="tanggal_selesai" name="tanggal_selesai" class="form-control input-full" placeholder="Tanggal Selesai" value="{{ date('d-m-Y') }}" required readonly data-parsley-errors-messages-disabled>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-12">
                  <div class="form-check form-inline">
                    <label class="col-2">Form Order</label>
                    <div class="col-10 form-inline pl-0">
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="pilih_form_master" name="pilih_form_master" style="margin-right: 10px;" value="lab-dental-gigi-tiruan-sebagian-lepasan" onclick="openForm(this, 7);" required data-parsley-errors-messages-disabled>
                        <span class="form-radio-sign" style="text-align: center;"> Gigi Tiruan Lepasan<br><div style="color: green;">( 7 Hari Kerja )</div></span>
                      </label>
                      <label class="form-radio-label ml-3">
                        <input class="form-radio-input" type="radio" id="pilih_form_master" name="pilih_form_master" style="margin-right: 10px;" value="lab-dental-orthodontik-lepasan" onclick="openForm(this, 7);" required data-parsley-errors-messages-disabled>
                        <span class="form-radio-sign" style="text-align: center;"> Orthodontik Lepasan<br><div style="color: green;">( 7 Hari Kerja )</div></span>
                      </label>
                      <label class="form-radio-label ml-3">
                        <input class="form-radio-input" type="radio" id="pilih_form_master" name="pilih_form_master" style="margin-right: 10px;" value="lab-dental-gigi-tiruan-cekat" onclick="openForm(this, 5);" required data-parsley-errors-messages-disabled>
                        <span class="form-radio-sign" style="text-align: center;"> Gigi Tiruan Cekat<br><div style="color: green;">( 5 Hari Kerja )</div></span>
                      </label>
                    </div>
                  </div>
                </div>
              </div>
              <hr>
              <div class="row">
                <div class="col-12" id="formOrder">

                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="btn-group" style="margin-top: 20px; padding-left: 20px;">
                    <button id="btn-batal" type="button" class="btn btn-lg btn-warning">Batal</button>
                    <button id="btn-simpan" type="button" class="btn btn-lg btn-success btn-info-klinik-integrasi">Simpan</button>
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
  $( document ).ready(function() {
    $('#faskes_eksternal_id').select2({
      ajax: {
        url: "{{ url('faskesEksternal/get_list') }}",
        dataType: 'json',
        delay: 500,
        data: function (params) {
          return {
            q: params.term,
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
    });

    $('#dokter_eksternal_id').select2({
      ajax: {
        url: "{{ url('dokterEksternal/get_list') }}",
        dataType: 'json',
        delay: 500,
        data: function (params) {
          return {
            q: params.term,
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
    });

    $('#btn-simpan').on('click', function () {
      if ($('#form_pendaftaran').parsley().validate() == true) {
        swal({
          title: 'Simpan Pendaftaran',
          type: 'info',
          icon: "info",
          showLoaderOnConfirm: true,
          buttons: {
            cancel: {
              visible: true,
              text: 'Batal',
              className: 'btn btn-warning'
            },
            confirm: {
              text: 'Simpan',
              className: 'btn btn-success'
            }
          }
        }).then((Simpan) => {
          if (Simpan) {
            $('#overlay').show();
            $('.readonly').removeAttr('disabled');
            $('#form_pendaftaran').ajaxForm({
              success: function (response) {
                if (response.status == true) {
                  swal({
                    title: response.message,
                    type: 'success',
                    icon: 'success'
                  }).then(function () {
                    location.reload();
                  });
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
                  title: response.message,
                  type: 'error',
                  icon: 'error'
                });
                $('#overlay').hide();
              }
            }).submit();
          } else {
            swal.close();
          }
        });
      }
    });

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

    $('#btn-simpan-faskes-perujuk').on('click', function () {
      if ($('#form-detail-faskes-perujuk').parsley().validate() == true) {
        $('#overlay').show();
        $('#form-detail-faskes-perujuk').ajaxForm({
          success: function (response) {
            if (response.status == true) {
              swal({
                title: response.message,
                type: 'success',
                icon: 'success'
              });
              $('#form-detail-faskes-perujuk')[0].reset();
              $('#modal-faskes-perujuk').modal('hide');
            } else {
              swal({
                title: response.message,
                type: 'error',
                icon: 'error'
              });
            }
            $('#overlay').hide();
          },
          error: function (jqXHR, textStatus, errorThrown) {
            if (jqXHR.status == 422) {
              swal({
                title: jqXHR.responseJSON.message,
                text: Object.values(jqXHR.responseJSON.errors).map(
                  error => error[0]).join('\n'),
                type: 'error',
                icon: 'error'
              });
            }
            $('#overlay').hide();
          }
        }).submit();
      }
    });

    $('#btn-simpan-dokter-perujuk').on('click', function () {
      if ($('#form-detail-dokter-perujuk').parsley().validate() == true) {
        $('#overlay').show();
        $('#form-detail-dokter-perujuk').ajaxForm({
          success: function (response) {
            if (response.status == true) {
              swal({
                title: response.message,
                type: 'success',
                icon: 'success'
              });
              $('#form-detail-dokter-perujuk')[0].reset();
              $('#modal-dokter-perujuk').modal('hide');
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
              title: $('.modal-title').html(),
              type: 'error',
              icon: 'error',
              text: 'Harap isi nomor telepon dengan angka.'
            });
            $('#overlay').hide();
          }
        }).submit();
      }
    });
  });

  function getEstimatedDate(estimasi) {
    var endDate = new Date();
    var estimasi = parseInt($(estimasi).val());
    while (estimasi > 0) {
      if (endDate.getDay() + estimasi > 5) {
        const usedRangeDay = 5 - endDate.getDay();
        endDate.setDate(endDate.getDate() + usedRangeDay + 2);
        estimasi = estimasi - usedRangeDay;
      } else {
        endDate.setDate(endDate.getDate() + estimasi);
        estimasi -= estimasi;
      }
    }
    $('#tanggal_selesai').val(create_tanggal_indo(endDate.toISOString()));
  }

  function openForm(a, estimasi) {
    $('#overlay').show();
    $.ajax({
      url: "{{ action('LogRekamMedisController@getFormOrder') }}",
      data: {
        'master_form' : $(a).val()
      },
      type: "get",
      success: function (response) {
        $('#overlay').hide();
        $('#formOrder').html(response);
        $('#master_form').val($(a).val());
        $('#estimasi').val(estimasi).trigger('keyup');
        $('.readonly').attr('disabled', 'disabled');
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log(textStatus, errorThrown);
        $('#overlay').hide();
      }
    });
  }
</script>
@endpush
