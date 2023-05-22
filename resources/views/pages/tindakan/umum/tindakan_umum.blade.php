@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
  <div class="page-inner py-5">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
      <div>
        <h2 class="text-white pb-2 fw-bold">{{ $title }}</h2>
        <h5 class="text-white op-7 mb-3">{{ $subtitle }}</h5>
      </div>
      <div class="ml-md-auto py-2 py-md-0">
        <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2" style="border: 2px solid white !important; margin-bottom: 10px;">
          Tambah Data
        </button>
      </div>
    </div>
  </div>
</div>
<div class="page-inner mt--5">
  <div class="row mt--2">
    <div class="col-md-12">
      <div class="card full-height">
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped" id="tabel-data">
              <thead>
                <th>No</th>
                <th style="text-align: center !important;">Kode</th>
                <th style="text-align: center !important;">Tindakan</th>
                <th style="text-align: center !important;">Anastesi</th>
                <th style="text-align: center !important;">Tarif</th>
                <th style="text-align: center !important;"><i class="icon-grid"></i></th>
              </thead>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal" id="modal-detail" tabindex="-1" role="dialog" aria-labelledby="modal-detailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" id="header-modal">
        <h5 class="modal-title" id="modal-detailLabel">Tambah Tindakan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="form-data" action="" method="post" data-parsley-validate>
          <div class="col-12 row">
            <div class="col-md-8 col-12">
              <input name="_token" value="{{ csrf_token() }}" type="hidden"/>
              <input type="hidden" id="id" name="id"/>
              <div class="form-group row">
                <label class="col-md-2">Kode</label>
                <div class="col-md-10">
                  <input type="text" name="kode_tindakan" id="kode_tindakan" class="form-control required" placeholder="Kode" />
                </div>
              </div>
              <div class="form-group row">
                <label class="col-md-2" for="tindakan">Tindakan</label>
                <div class="col-md-10">
                  <input type="text" name="tindakan" id="tindakan" class="form-control required" placeholder="Tindakan" />
                </div>
              </div>
              <div class="form-group row">
                <label class="col-md-2" style="text-align: left;">Tindakan Lab</label>
                <div class="col-md-10">
                  <div class="form-check" style="justify-content: left;">
                    <label class="form-radio-label">
                      <input class="form-radio-input" type="radio" name="tindakan_lab" value="1" required data-parsley-errors-messages-disabled onchange="isTindakanLab(this)">
                      <span class="form-radio-sign"> &nbsp;&nbsp;Ya</span>
                    </label>
                    <label class="form-radio-label">
                      <input class="form-radio-input" type="radio" name="tindakan_lab" value="0" required data-parsley-errors-messages-disabled checked onchange="isTindakanLab(this)">
                      <span class="form-radio-sign"> &nbsp;&nbsp;Tidak</span>
                    </label>
                  </div>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-md-2" style="text-align: left;">Anastesi</label>
                <div class="col-md-10">
                  <div class="form-check" style="justify-content: left;">
                    <label class="form-radio-label">
                      <input class="form-radio-input" type="radio" name="anastesi" value="1" required data-parsley-errors-messages-disabled onchange="isAnastesi(this)">
                      <span class="form-radio-sign"> &nbsp;&nbsp;Ya</span>
                    </label>
                    <label class="form-radio-label">
                      <input class="form-radio-input" type="radio" name="anastesi" value="0" required data-parsley-errors-messages-disabled checked onchange="isAnastesi(this)">
                      <span class="form-radio-sign"> &nbsp;&nbsp;Tidak</span>
                    </label>
                  </div>
                </div>
              </div>
              <div class="table-responsive">
                <table class="table table-striped table-bordered" id="tabel-tarif" style="width: 100%;">
                  <thead style="border-top: solid 1px #e5e5e5; border-bottom: solid 1px #e5e5e5;">
                    <th style="text-align: center !important;">Jenis Tarif</th>
                    <th style="text-align: center !important;">Harga Jual</th>
                    <th style="text-align: center !important;">Lab Cost</th>
                    <th style="text-align: center !important;">Jasa Medis</th>
                    <th style="text-align: center !important;">Tarif</th>
                    <th style="text-align: center !important;">Pembulatan</th>
                    <th style="text-align: center !important; width: 50px;"><i class="icon-grid"></i></th>
                  </thead>
                </table>
              </div>
            </div>
            <div class="col-4">
              <div class="form-group row">
                <label class="col-md-4" for="jenis_tarif">Jenis Tarif</label>
                <div class="col-md-8">
                  <input type="hidden" id="tarif_id" name="tarif_id"/>
                  <select name="jenis_tarif" id="jenis_tarif" class="form-control required">
                    <option value="" disabled selected>Pilih Jenis Tarif</option>
                    @foreach($jenisTarifList as $jenisTarif)
                      <option value="{{ $jenisTarif->id }}">{{ $jenisTarif->nama_tarif_jenis }}</option>';
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <div class="col-md-4">
                  <label for="fixed">Fixed Cost</label>
                </div>
                <div class="col-md-8">
                  <input type="number" name="fixed" id="fixed_asli" class="form-control required" placeholder="Rp"
                    value="0" hidden>
                  <input type="text" id="fixed" class="form-control rupiah required" placeholder="Rp" value="0"
                    onkeyup="number_format();">
                </div>
              </div>
              <div class="form-group row align-items-center" id="variable_cost_element">
                <div class="col-md-4">
                  <label for="variable">DSC Cost</label>
                </div>
                <div class="col-md-8">
                  <input type="number" name="variable" id="variable_asli" class="form-control required"
                    placeholder="Rp" value="0" hidden>
                  <input type="text" id="variable" class="form-control rupiah required" placeholder="Rp" value="0"
                    onkeyup="number_format();">
                </div>
              </div>
              <div class="form-group row align-items-center" id="variable_cost_element">
                <div class="col-md-4">
                  <label for="variable">Total Cost</label>
                </div>
                <div class="col-md-8">
                  <input type="number" name="variable" id="variable_asli" class="form-control required"
                    placeholder="Rp" value="0" hidden>
                  <input type="text" id="variable" class="form-control rupiah required" placeholder="Rp" value="0" disabled/>
                </div>
              </div>
              <div class="form-group row align-items-center" id="variable_cost_element">
                <div class="col-md-4">
                  <label for="variable">Laba</label>
                </div>
                <div class="col-md-8">
                  <input type="number" name="variable" id="variable_asli" class="form-control required" placeholder="Rp" value="0" hidden>
                  <input type="text" id="variable" class="form-control rupiah required" placeholder="Rp" value="0" onkeyup="number_format();"/>
                </div>
              </div>
              <div class="form-group row align-items-center" id="variable_cost_element">
                <div class="col-md-4">
                  <label for="variable">Harga Jual</label>
                </div>
                <div class="col-md-8">
                  <input type="text" id="variable" class="form-control rupiah required" placeholder="Rp" value="0" disabled/>
                </div>
              </div>
              <div class="form-group row align-items-center" id="variable_cost_element">
                <div class="col-md-4">
                  <label for="variable">Lab Cost</label>
                </div>
                <div class="col-md-8">
                  <input type="number" name="variable" id="variable_asli" class="form-control required"
                    placeholder="Rp" value="0" hidden>
                  <input type="text" id="variable" class="form-control rupiah required" placeholder="Rp" value="0"
                    onkeyup="number_format();">
                </div>
              </div>
              <div class="form-group row align-items-center" id="variable_cost_element">
                <div class="col-md-4">
                  <label for="variable">Jasa Medis</label>
                </div>
                <div class="col-md-8">
                  <input type="number" name="variable" id="variable_asli" class="form-control required"
                    placeholder="Rp" value="0" hidden>
                  <input type="text" id="variable" class="form-control rupiah required" placeholder="Rp" value="0"
                    onkeyup="number_format();">
                </div>
              </div>
              <div class="form-group row align-items-center" id="variable_cost_element">
                <div class="col-md-4">
                  <label for="variable">Tarif</label>
                </div>
                <div class="col-md-8">
                  <input type="text" id="variable" class="form-control rupiah required" placeholder="Rp" value="0" disabled />
                </div>
              </div>
              <div class="form-group row align-items-center" id="variable_cost_element">
                <div class="col-md-4">
                  <label for="variable">Pembulatan</label>
                </div>
                <div class="col-md-8">
                  <input type="text" id="variable" class="form-control rupiah required" placeholder="Rp" value="0" disabled />
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Kembali</button>
        <button type="button" class="btn btn-success" id="btn-simpan">Simpan</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal" id="modal-tarif" tabindex="-1" role="dialog" aria-labelledby="modal-detailLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tarif Tindakan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="form-data-tarif" action="" method="post" data-parsley-validate>
          <div class="col-12">
            <div class="form-group row">
              <label class="col-md-4" for="jenis_tarif">Jenis Tarif</label>
              <div class="col-md-8">
                <input type="hidden" id="tarif_id" name="tarif_id"/>
                <select name="jenis_tarif" id="jenis_tarif" class="form-control required">
                  <option value="" disabled selected>Pilih Jenis Tarif</option>
                  @foreach($jenisTarifList as $jenisTarif)
                    <option value="{{ $jenisTarif->id }}">{{ $jenisTarif->nama_tarif_jenis }}</option>';
                  @endforeach
                </select>
              </div>
            </div>
            <div class="form-group row">
              <div class="col-md-4">
                <label for="fixed">Fixed Cost</label>
              </div>
              <div class="col-md-8">
                <input type="number" name="fixed" id="fixed_asli" class="form-control required" placeholder="Rp"
                  value="0" hidden>
                <input type="text" id="fixed" class="form-control rupiah required" placeholder="Rp" value="0"
                  onkeyup="number_format();">
              </div>
            </div>
            <div class="form-group row align-items-center" id="variable_cost_element">
              <div class="col-md-4">
                <label for="variable">DSC Cost</label>
              </div>
              <div class="col-md-8">
                <input type="number" name="variable" id="variable_asli" class="form-control required"
                  placeholder="Rp" value="0" hidden>
                <input type="text" id="variable" class="form-control rupiah required" placeholder="Rp" value="0"
                  onkeyup="number_format();">
              </div>
            </div>
            <div class="form-group row align-items-center" id="variable_cost_element">
              <div class="col-md-4">
                <label for="variable">Total Cost</label>
              </div>
              <div class="col-md-8">
                <input type="number" name="variable" id="variable_asli" class="form-control required"
                  placeholder="Rp" value="0" hidden>
                <input type="text" id="variable" class="form-control rupiah required" placeholder="Rp" value="0" disabled/>
              </div>
            </div>
            <div class="form-group row align-items-center" id="variable_cost_element">
              <div class="col-md-4">
                <label for="variable">Laba</label>
              </div>
              <div class="col-md-8">
                <input type="number" name="variable" id="variable_asli" class="form-control required" placeholder="Rp" value="0" hidden>
                <input type="text" id="variable" class="form-control rupiah required" placeholder="Rp" value="0" onkeyup="number_format();"/>
              </div>
            </div>
            <div class="form-group row align-items-center" id="variable_cost_element">
              <div class="col-md-4">
                <label for="variable">Harga Jual</label>
              </div>
              <div class="col-md-8">
                <input type="text" id="variable" class="form-control rupiah required" placeholder="Rp" value="0" disabled/>
              </div>
            </div>
            <div class="form-group row align-items-center" id="variable_cost_element">
              <div class="col-md-4">
                <label for="variable">Lab Cost</label>
              </div>
              <div class="col-md-8">
                <input type="number" name="variable" id="variable_asli" class="form-control required"
                  placeholder="Rp" value="0" hidden>
                <input type="text" id="variable" class="form-control rupiah required" placeholder="Rp" value="0"
                  onkeyup="number_format();">
              </div>
            </div>
            <div class="form-group row align-items-center" id="variable_cost_element">
              <div class="col-md-4">
                <label for="variable">Jasa Medis</label>
              </div>
              <div class="col-md-8">
                <input type="number" name="variable" id="variable_asli" class="form-control required"
                  placeholder="Rp" value="0" hidden>
                <input type="text" id="variable" class="form-control rupiah required" placeholder="Rp" value="0"
                  onkeyup="number_format();">
              </div>
            </div>
            <div class="form-group row align-items-center" id="variable_cost_element">
              <div class="col-md-4">
                <label for="variable">Tarif</label>
              </div>
              <div class="col-md-8">
                <input type="text" id="variable" class="form-control rupiah required" placeholder="Rp" value="0" disabled />
              </div>
            </div>
            <div class="form-group row align-items-center" id="variable_cost_element">
              <div class="col-md-4">
                <label for="variable">Pembulatan</label>
              </div>
              <div class="col-md-8">
                <input type="text" id="variable" class="form-control rupiah required" placeholder="Rp" value="0" disabled />
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Kembali</button>
        <button type="button" class="btn btn-success" id="btn-simpan">Simpan</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('javascript')
<script>
  $(document).ready(function () {
    var tabel = $('#tabel-data').DataTable({
      processing: true,
      serverSide: true,
      order: [[1, 'asc']],
      ajax: {
        url: "{{ url('admin/tindakan/data') }}",
        data: {
          type: "{{ $type }}"
        },
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        method: 'POST'
      },
      columns: [{
        data: 'DT_RowIndex',
        searchable: false,
        orderable: false,
        width: '40px',
        class: 'text-center',

      },
      {
        data: 'kode_tindakan',
        name: 'kode_tindakan',
        width: '120px'
      },
      {
        data: 'tindakan',
        name: 'tindakan',
      },
      {
        data: 'anastesi',
        name: 'anastesi',
      },
      {
        data: 'list_harga',
        name: 'list_harga',
        class: 'text-right',
        width: '300px',
      },
      {
        data: 'action',
        name: 'action',
        orderable: false,
        searchable: false,
        width: '50px',
        class: 'text-center',
      },
      ]
    });

    $('#tabel-data').on('click', '#btn-edit', function(){
      $('#overlay').show();
      $.ajax({
        type:     'ajax',
        method:   'get',
        url:      '{{ url("/getTindakanDetail") }}/' + $(this).data('id'),
        async:    true,
        dataType: 'json',
        success:  function(response){
          $('#id').val(response.id);
          $('#kode_tindakan').val(response.kode_tindakan);
          $('#tindakan').val(response.tindakan);
          $('#form-data').attr('action', '{{ url("admin/tindakan/update") }}');
          // $('.modal-title').html('Edit Data');
          for (let index = 0; index < response.master_tarif.length; index++) {
            var addTable =  '<tr>' +
                              '<td>' + response.master_tarif[index].tarif_jenis_id + '</td>' +
                              '<td class="text-right">' + numeral(response.master_tarif[index].harga_jual).format() + '</td>' +
                              '<td class="text-right">' + numeral(response.master_tarif[index].lab_cost).format() + '</td>' +
                              '<td class="text-right">' + numeral(response.master_tarif[index].jasa_medis).format() + '</td>' +
                              '<td class="text-right">' + numeral(response.master_tarif[index].tarif).format() + '</td>' +
                              '<td class="text-right">' + numeral(response.master_tarif[index].tarif_pembulatan).format() + '</td>' +
                              '<td class="text-right">' +
                                '<div class="btn-group">' +
                                  '<button type="button" class="btn btn-warning btn-xs" id="btn-edit-tarif" data-id="' + response.master_tarif[index].harga_jual + '" onclick="openModal();">' +
                                    '<i class="icon-note"></i>' +
                                  '</button>' +
                                  '<button type="button" class="btn btn-xs btn-danger" id="btn-delete-tarif" data-id="' + response.master_tarif[index].harga_jual + '" onclick="openModal();">' +
                                    '<i class="icon-trash"></i>' +
                                  '</button>' +
                                '</div>' +
                              '</td>' +
                            '</tr>';
            $('#tabel-tarif').append(addTable);
          }
          $('#btn-save').attr('style', 'background-color: #ffc107; border-color: #ffc107;');
          $('#modal-detail').modal('show');
          $('#overlay').hide();
        },
        error: function(){
          swal("Error", "", "error");
          $('#overlay').hide();
        }
      });
    });

    $('#btn-tambah').on('click', function () {
      $('#form-data')[0].reset();
      $('#header-modal').css('background-color', '#31CE36');
      $('#header-modal').css('color', '#fff');
      $('#btn-simpan').attr('class', 'btn btn-success float-right');
      $('#btn-simpan').html('Simpan');
      $('.modal-title').text('Tambah data');
      $('#form-data').attr('action', '{{ url("admin/tindakan/create") }}');
      $('#form-data')[0].reset();
      $("#tabel-tarif").find("tr:gt(0)").remove();
      $('#form-data').parsley().validate();
      $('#modal-detail').modal('show');
      $('#kode').focus();
    });

    // $(document).on('click', '.btn-edit', function () {

    //   let id = $(this).data('id');
    //   let tindakan = $(this).data('tindakan');
    //   let kode = $(this).data('kode');
    //   let harga = $(this).data('harga');
    //   let anastesi = $(this).data('anastesi');
    //   <!-- Jika tindakan yang akan diubah adalah tindakan lab -->
    //   let tindakanLab = $(this).data('tindakan_lab');
    //   if (tindakanLab === 1) {
    //     $('#variable').prop('disabled', true)
    //     $('#dsc_cost').prop('disabled', false)
    //     $('#lab_cost').prop('disabled', false)
    //   } else if (tindakanLab === 0) {
    //     $('#dsc_cost').prop('disabled', true)
    //     $('#lab_cost').prop('disabled', true)
    //     $('#variable').prop('disabled', false)
    //   }

    //   $('#header-modal').css('background-color', '#FFAD46');
    //   $('#header-modal').css('color', '#fff');
    //   $('.modal-title').text('Edit data');
    //   $('#btn-simpan').html('Simpan');
    //   $('#btn-simpan').attr('class', 'btn btn-warning float-right');
    //   $('#form-data').attr('action', '{{ url("admin/tindakan/update") }}');
    //   $('#form-data').parsley().validate();
    //   $('#type-submit').val('edit');
    //   $('#tindakan').val(tindakan);
    //   $('#kode').val(kode);
    //   $('#id').val(id);
    //   $('input:radio[name=anastesi][value=' + anastesi + ']').prop('checked', true).trigger('change');
    //   $('input:radio[name=tindakan_lab][value=' + tindakanLab + ']').prop('checked', true).trigger('change');
    //   emptyInput();
    //   $('#modal-detail').modal('show');
    //   $('#kode').focus();

    //   // tabelTarif.ajax.data('"tindakan_id":' id).load()
    //   tabelTarif.on('preXhr.dt', function (e, settings, data) {
    //     data.tindakan_id = id;
    //   });
    //   // tabelTarif.draw();
    //   tabelTarif.ajax.reload();

    // });

    $('#btn-simpan').on('click', function () {
      if ($('#form-data').parsley().validate() == true) {
        $('#overlay').show();
        $('#form-data').ajaxForm({
          data: {
            type: "{{ $type }}",
          },
          success: function (response) {
            if (response.status == true) {
              tabel.ajax.reload();
              tabelTarif.ajax.reload();
              $('#tarif_id').val('');
              emptyInput();
              swal({
                title: response.message,
                type: 'success',
                icon: 'success'
              });
              if (response.data) {
                $('#modal-detail').modal('hide');
              }
              // $('#form-data')[0].reset();
            } else {
              tabel.ajax.reload();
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
              icon: 'error'
            });
            $('#overlay').hide();
          }
        }).submit();
      }
    });

    $(document).on('click', '.btn-delete', function () {
      var id = $(this).data("id");
      var token = $(this).data("token");
      swal({
        title: 'Hapus data',
        text: "Apakah anda yakin akan menghapus data ini ?",
        icon: 'warning',
        type: 'warning',
        showCancelButton: true,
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
      }).then((Confirm) => {
        $('#overlay').show();
        if (Confirm) {
          $.ajax({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{ url('admin/tindakan/delete') }}",
            type: "ajax",
            method: "post",
            dataType: "JSON",
            data: {
              "id": id,
              "_token": token,
            },
            success: function (response) {
              tabel.ajax.reload();
              swal({
                title: response.message,
                type: "success",
                icon: "success",
              });
              $('#overlay').hide();

            },
            fail: function (response) {
              tabel.ajax.reload();
              swal({
                title: response.message,
                type: "error",
                icon: "error",
              });
              $('#overlay').hide();

            },

          });
        } else {
          $('#overlay').hide();
        }
      });
    });

    $(document).on('click', '.btn-hapus', function () {
      var id = $(this).data("id");
      var token = $(this).data("token");
      swal({
        title: 'Hapus data',
        text: "Apakah anda yakin akan menghapus data ini ?",
        icon: 'warning',
        type: 'warning',
        showCancelButton: true,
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
      }).then((Confirm) => {
        $('#overlay').show();
        if (Confirm) {
          $.ajax({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{ url('admin/tindakan/hapus') }}",
            type: "ajax",
            method: "post",
            dataType: "JSON",
            data: {
              "id": id,
              "_token": token,
            },
            success: function (response) {
              tabelTarif.ajax.reload();
              swal({
                title: response.message,
                type: "success",
                icon: "success",
              });
              $('#overlay').hide();

            },
            fail: function (response) {
              tabelTarif.ajax.reload();
              swal({
                title: response.message,
                type: "error",
                icon: "error",
              });
              $('#overlay').hide();
            },
          });
        } else {
          $('#overlay').hide();
        }
      });
    });

    $(document).on('click', '.btn-ubah', function () {
      let tarifId = $(this).data('id');
      let fixed = $(this).data('fixed');
      let variable = $(this).data('variable');
      let dscCost = $(this).data('dsc-cost');
      let labCost = $(this).data('lab-cost');
      let total = $(this).data('total');
      let laba = $(this).data('laba');
      let hargaJual = $(this).data('harga');
      let jasaMedis = $(this).data('medis');
      let jasmedDokterBedah = $(this).data('jasmed-dokter-bedah');
      let jasmedDokterAnastesi = $(this).data('jasmed-dokter-anastesi');
      let jasmedPerawatAnastesi = $(this).data('jasmed-perawat-anastesi');
      let tarif = $(this).data('tarif');
      let tarifPembulatan = $(this).data('tarif-pembulatan');

      $('#form-data').parsley().validate();
      $('#tarif_id').val(tarifId);
      $('#fixed').val(numeral($(this).data('fixed')).format('0,0'));
      $('#fixed_asli').val(fixed);
      $('#variable').val(numeral($(this).data('variable')).format('0,0'));
      $('#variable_asli').val(variable);
      $('#dsc_cost').val(numeral($(this).data('dsc-cost')).format('0,0'));
      $('#dsc_cost_asli').val(dscCost);
      $('#lab_cost').val(numeral($(this).data('lab-cost')).format('0,0'));
      $('#lab_cost_asli').val(labCost);
      $('#total').val(numeral($(this).data('total')).format('0,0'));
      $('#total_asli').val(total);
      $('#laba').val(numeral($(this).data('laba')).format('0,0'));
      $('#laba_asli').val(laba);
      $('#harga').val(numeral($(this).data('harga')).format('0,0'));
      $('#harga_asli').val(hargaJual);
      $('#medis').val(numeral($(this).data('medis')).format('0,0'));
      $('#medis_asli').val(jasaMedis);
      $('#jasmed_dokter_bedah').val(numeral(jasmedDokterBedah).format('0,0'));
      $('#jasmed_dokter_bedah_asli').val(jasmedDokterBedah);
      $('#jasmed_dokter_anastesi').val(numeral(jasmedDokterAnastesi).format('0,0'));
      $('#jasmed_dokter_anastesi_asli').val(jasmedDokterAnastesi);
      $('#jasmed_perawat_anastesi').val(numeral(jasmedPerawatAnastesi).format('0,0'));
      $('#jasmed_perawat_anastesi_asli').val(jasmedPerawatAnastesi);
      $('#tarif').val(numeral($(this).data('tarif')).format('0,0'));
      $('#tarif_asli').val(tarif);
      $('#pembulatan').val(numeral($(this).data('tarif-pembulatan')).format('0,0'));
      $('#pembulatan_asli').val(tarifPembulatan);
      setSelectedIndex($('#jenis_tarif'), $(this).data('tarif-id'));
      $('#modal-detail').modal('show');
      $('#fixed').focus();
    });

    $('#form-data').on('keyup', function () {
      var kosong = 0;
      $('.required').each(function (i, obj) {
        if ($(this).val() == '') {
          kosong = kosong + 1;
        }
      });
      if (kosong > 0) {
        $('#btn-simpan').attr('disabled', 'disabled');
      } else {
        $('#btn-simpan').removeAttr('disabled');
      }
    })
  });

  function openModal() {
    $('#modal-tarif').modal('show');
  };

  function isAnastesi(a) {
    if ($(a).val() == '1') {
      $('#medis').attr('disabled', 'disabled');
      $('#jasmed_dokter_bedah').removeAttr('disabled');
      $('#jasmed_dokter_anastesi').removeAttr('disabled');
      $('#jasmed_perawat_anastesi').removeAttr('disabled');
    } else {
      $('#medis').removeAttr('disabled');
      $('#jasmed_dokter_bedah').val(0);
      $('#jasmed_dokter_anastesi').val(0);
      $('#jasmed_perawat_anastesi').val(0);
      $('#jasmed_dokter_bedah_asli').val(0);
      $('#jasmed_dokter_anastesi_asli').val(0);
      $('#jasmed_perawat_anastesi_asli').val(0);
      $('#jasmed_dokter_bedah').attr('disabled', 'disabled');
      $('#jasmed_dokter_anastesi').attr('disabled', 'disabled');
      $('#jasmed_perawat_anastesi').attr('disabled', 'disabled');
    }
  }

  function isTindakanLab(t) {
    if ($(t).val() == '1') {
      $('#variable').prop('disabled', true)
      $('#dsc_cost').prop('disabled', false)
      $('#lab_cost').prop('disabled', false)
    } else {
      $('#dsc_cost').prop('disabled', true)
      $('#lab_cost').prop('disabled', true)
      $('#variable').prop('disabled', false)
    }
  }

  function number_format() {
    // $('#harga_asli').val(numeral($('#harga').val()).value());
    $('#fixed_asli').val(numeral($('#fixed').val()).value());
    $('#variable_asli').val(numeral($('#variable').val()).value());
    $('#dsc_cost_asli').val(numeral($('#dsc_cost').val()).value());
    $('#lab_cost_asli').val(numeral($('#lab_cost').val()).value());
    // $('#total_asli').val(numeral($('#total').val()).value());
    $('#laba_asli').val(numeral($('#laba').val()).value());
    $('#medis_asli').val(numeral($('#medis').val()).value());
    $('#jasmed_dokter_bedah_asli').val(numeral($('#jasmed_dokter_bedah').val()).value());
    $('#jasmed_dokter_anastesi_asli').val(numeral($('#jasmed_dokter_anastesi').val()).value());
    $('#jasmed_perawat_anastesi_asli').val(numeral($('#jasmed_perawat_anastesi').val()).value());
    // $('#tarif_asli').val(numeral($('#tarif').val()).value());
    // $('#pembulatan_asli').val(numeral($('#pembulatan').val()).value());
    jasaMedis();
    totalCost();
    hargaAsli();
    tarifAsli();
    tarifPembulatan();
  };

  function jasaMedis() {
    if ($('#medis').is('[disabled=disabled]')) {
      var jasmedDokterBedah = parseInt($('#jasmed_dokter_bedah_asli').val());
      var jasmedDokterAnastesi = parseInt($('#jasmed_dokter_anastesi_asli').val());
      var jasmedPerawatAnastesi = parseInt($('#jasmed_perawat_anastesi_asli').val());
      var medisAsli = (jasmedDokterBedah + jasmedDokterAnastesi + jasmedPerawatAnastesi);
      $('#medis_asli').val(medisAsli);
      $('#medis').val(numeral(medisAsli).format('0,0'));
    }
  }

  function totalCost() {
    var fixedAsli = parseInt($('#fixed_asli').val());
    var tindakanLab = parseInt($('#tindakan-lab').val())
    tindakanLab = parseInt($('input:radio[name=tindakan_lab]').val())

    if (tindakanLab === 1) {
      var dscCostAsli = parseInt($('#dsc_cost_asli').val());
      var labCostAsli = parseInt($('#lab_cost_asli').val());

      var totalAsli = (fixedAsli + dscCostAsli + labCostAsli);
      $('#total_asli').val(totalAsli);
      $('#total').val(numeral(totalAsli).format('0,0'));
    } else {
      var variableAsli = parseInt($('#variable_asli').val());
      var totalAsli = (fixedAsli + variableAsli);

      $('#total_asli').val(totalAsli);
      $('#total').val(numeral(totalAsli).format('0,0'));
    }

  }

  function hargaAsli() {
    var totalAsli = parseInt($('#total_asli').val());
    var labaAsli = parseInt($('#laba_asli').val());
    var hargaTotal = totalAsli + labaAsli;
    $('#harga_asli').val(hargaTotal);
    $('#harga').val(numeral(hargaTotal).format('0,0'));
  }

  function tarifAsli() {
    var hargaAsli = parseInt($('#harga_asli').val());
    var medisAsli = parseInt($('#medis_asli').val());
    var tarifTotal = hargaAsli + medisAsli;
    $('#tarif_asli').val(tarifTotal);
    $('#tarif').val(numeral(tarifTotal).format('0,0'));
  }

  function tarifPembulatan() {
    var tarifTotal = parseInt($('#tarif_asli').val());
    var pembulatan = parseInt(Math.ceil(tarifTotal / 1000) * 1000);
    $('#pembulatan_asli').val(pembulatan);
    $('#pembulatan').val(numeral(pembulatan).format('0,0'));
  }

  function setSelectedIndex(s, v) {
    s.find('option').each(function (index, element) {
      if (element.value == v) {
        element.selected = true;
      }
    });
    return;
  }

  function emptyInput() {
    $("form#form-data :input:not('')").each(function () {
      var input = $(this);
      input.val(0);
    });
    $('#jenis_tarif').val('pilih');
  }

</script>
@endpush
