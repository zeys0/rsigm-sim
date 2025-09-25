@extends('layouts.master')

@section('css')
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
  <div class="page-inner py-5">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
      <div>
        <h2 class="text-white pb-2 fw-bold">Ketersediaan Tempat Tidur</h2>
      </div>
      <div class="ml-md-auto py-2 py-md-0">
        <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2"
          style="border: 2px solid white !important; margin-bottom: 10px">
          Tambah Data
        </button>
      </div>
    </div>
  </div>
</div>

<div class="page-inner mt--5">
  <div class="row mt--2">
    <div class="col-md-12">
      <div class="card full-hight">
        <div class="card-body">
          <div class="table-responsive">
            <table id="tabel-data" class="display table table-striped" width="100%">
              <thead style="background-color: #c2c2c2;">
                <tr>
                  <th style="text-align: center; vertical-align: middle !important" rowspan="2">No</th>
                  <th style="text-align: center; vertical-align: middle !important" rowspan="2">
                    Nama Kelas
                  </th>
                  <th style="text-align: center; vertical-align: middle !important" rowspan="2">
                    Nama Ruang
                  </th>
                  <th style="text-align: center; vertical-align: middle !important" rowspan="2">
                    Kapasitas
                  </th>
                  <th style="text-align: center; vertical-align: middle !important" rowspan="2">
                    Tersedia
                  </th>
                  <th style="text-align: center; vertical-align: middle !important" colspan="3">
                    Tersedia
                  </th>
                  <th style="text-align: center; vertical-align: middle !important" rowspan="2">
                    Update
                  </th>
                  <th style="text-align: center; vertical-align: middle !important" rowspan="2">
                    <i class="icon-grid"></i>
                  </th>
                </tr>
                <tr>
                  <th class="text-center">L</th>
                  <th class="text-center">P</th>
                  <th class="text-center">L & P</th>
                </tr>
              </thead>
              <tbody>
                @for($i=0; $i < count($kamar); $i++)
                  <tr>
                    <td>{{ ($i + 1) }}</td>
                    <td>{{ $kamar[$i]['namakelas'] }}</td>
                    <td>{{ $kamar[$i]['namaruang'] }}</td>
                    <td class="text-center">{{ $kamar[$i]['kapasitas'] }}</td>
                    <td class="text-center">{{ $kamar[$i]['tersedia'] }}</td>
                    <td class="text-center">{{ $kamar[$i]['tersediapria'] }}</td>
                    <td class="text-center">{{ $kamar[$i]['tersediawanita'] }}</td>
                    <td class="text-center">{{ $kamar[$i]['tersediapriawanita'] }}</td>
                    <td class="text-center">
                      {{ \Carbon\Carbon::createFromTimestampMs($kamar[$i]['last_update'])
                        ->timezone('Asia/Jakarta')
                        ->translatedFormat('d M Y H:i') }}
                    </td>
                    <td class="text-center">
                      <div class="btn-group">
                        <button type="button" id="btn-edit" class="btn btn-warning btn-xs"
                          data-kodekelas="{{ $kamar[$i]['kodekelas'] }}" data-namakelas="{{ $kamar[$i]['namakelas'] }}"
                          data-koderuang="{{ $kamar[$i]['koderuang'] }}" data-namaruang="{{ $kamar[$i]['namaruang'] }}"
                          data-kapasitas="{{ $kamar[$i]['kapasitas'] }}" data-tersedia="{{ $kamar[$i]['tersedia'] }}"
                          data-tersedia_l="{{ $kamar[$i]['tersediapria'] }}" data-tersedia_p="{{ $kamar[$i]['tersediawanita'] }}"
                          data-tersedia_lp="{{ $kamar[$i]['tersediapriawanita'] }}">
                          <i class="icon-note"></i>
                        </button>
                        <button type="button" id="btn-delete" class="btn btn-danger btn-xs"
                          data-kodekelas="{{ $kamar[$i]['kodekelas'] }}" data-koderuang="{{ $kamar[$i]['koderuang'] }}">
                          <i class="icon-trash"></i>
                        </button>
                      </div>
                    </td>
                  </tr>

                @endfor
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="flashdata-success" data-flashdata="{{ Session::get('success') }}"></div>
<div class="flashdata-failed" data-flashdata="{{ Session::get('failed') }}"></div>

<div class="modal" id="modal-detail">
  <div class="modal-dialog">
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h4 class="modal-title" id="modal-title">Data Detail</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="form-detail" data-parsley-validate method="POST" action="">
          <input type="hidden" name="_method" value="POST" id="ajax-method" />
          <input type="hidden" id="id" name="id" />
          {{ csrf_field() }}
          <div class="row">
            <div class="col-md-12">
              <div class="form-group form-inline">
                <label class="col-md-5 col-form-label" style="text-align: left">Kelas</label>
                <div class="col-md-7 p-0">
                  <select name="kelas" id="kelas" class="form-control select2" style="width: 100%;" placeholder="Kelas" required data-parsley-errors-messages-disabled>
                    <option value="">-- Pilih Kelas --</option>
                    @for($i=0; $i < count($kelas); $i++)
                      <option value="{{ $kelas[$i]['kodekelas'] }} - {{ $kelas[$i]['namakelas'] }}">
                        {{ $kelas[$i]['kodekelas'] }} - {{ $kelas[$i]['namakelas'] }}
                      </option>
                    @endfor
                  </select>
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-5 col-form-label" style="text-align: left">Kode Ruang</label>
                <div class="col-md-7 p-0">
                  <input type="text" id="kode_ruang" name="kode_ruang" class="form-control input-full required"
                    placeholder="Kode Ruang" required data-parsley-errors-messages-disabled />
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-5 col-form-label" style="text-align: left">Nama Ruang</label>
                <div class="col-md-7 p-0">
                  <input type="text" id="nama_ruang" name="nama_ruang" class="form-control input-full required"
                    placeholder="Nama ruang" required data-parsley-errors-messages-disabled />
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-5 col-form-label" style="text-align: left">Kapasitas</label>
                <div class="col-md-7 p-0">
                  <input type="text" id="kapasitas" name="kapasitas" class="form-control input-full required"
                    placeholder="kapasitas" required data-parsley-errors-messages-disabled value="0"/>
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-5 col-form-label" style="text-align: left">Tersedia</label>
                <div class="col-md-7 p-0">
                  <input type="text" id="tersedia" name="tersedia" class="form-control input-full required"
                    placeholder="tersedia" required data-parsley-errors-messages-disabled value="0"/>
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-5 col-form-label" style="text-align: left">Tersedia L</label>
                <div class="col-md-7 p-0">
                  <input type="text" id="tersedia_l" name="tersedia_l" class="form-control input-full required"
                    placeholder="tersedia_l" required data-parsley-errors-messages-disabled value="0"/>
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-5 col-form-label" style="text-align: left">Tersedia P</label>
                <div class="col-md-7 p-0">
                  <input type="text" id="tersedia_p" name="tersedia_p" class="form-control input-full required"
                    placeholder="tersedia_p" required data-parsley-errors-messages-disabled value="0"/>
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-5 col-form-label" style="text-align: left">Tersedia L/P</label>
                <div class="col-md-7 p-0">
                  <input type="text" id="tersedia_lp" name="tersedia_lp" class="form-control input-full required"
                    placeholder="tersedia_lp" required data-parsley-errors-messages-disabled value="0"/>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default pull-left" data-dismiss="modal">
          Batal
        </button>
        <button id="btn-simpan" type="button" class="btn btn-primary">
          Simpan
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('javascript')
  <script>
    $(document).ready(function() {
      $('.select2').select2();

      $('#tabel-data').DataTable({
        "ordering": false
      });

      $("#btn-tambah").click(function() {
        $("#header-modal").css("background-color", "#31CE36");
        $("#header-modal").css("color", "#fff");
        $("#modal-title").html("Tambah Data");
        $("#btn-simpan").html("Simpan");
        $("#btn-simpan").attr("class", "btn btn-success");
        $("#form-detail").attr("action", '{{ url("aplicares/create") }}');
        $("#form-detail")[0].reset();
        $("#ajax-method").val("POST");
        $("#form-detail").parsley().validate();
        $("#btn-simpan").attr("disabled", "disabled");
        $("#modal-detail").modal("show");
        $("#nama").select();
        $("#nama").focus();
      });

      $("#tabel-data").on("click", "#btn-edit", function() {
        var id = $("#id").val();
        var data_id = $("#kode_kelas").val($(this).data("kode_kelas"));
        console.log(data_id);
        $("#header-modal").css("background-color", "#FFAD46");
        $("#header-modal").css("color", "#fff");
        $("#modal-title").html("Edit Data Kamar");
        $("#btn-simpan").html("Simpan");
        $("#btn-simpan").attr("class", "btn btn-warning");
        $("#form-detail").attr(
          "action",
          '{{ url("aplicares/update") }}'
        );
        $("#kelas").val($(this).data("kodekelas") + ' - ' + $(this).data("namakelas")).trigger('change');
        $("#kode_ruang").val($(this).data("koderuang"));
        $("#nama_ruang").val($(this).data("namaruang"));
        $("#kapasitas").val($(this).data("kapasitas"));
        $("#tersedia").val($(this).data("tersedia"));
        $("#tersedia_l").val($(this).data("tersedia_l"));
        $("#tersedia_p").val($(this).data("tersedia_p"));
        $("#tersedia_lp").val($(this).data("tersedia_lp"));
        $("#btn-simpan").removeAttr("disabled");
        $("#form-detail").parsley().validate();
        $("#modal-detail").modal("show");
      });

      $('#tabel-data').on('click', '#btn-delete', function() {
        swal({
          title: "Hapus data",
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
            $.ajax({
              type: 'ajax',
              method: 'post',
              url: '{{ url("aplicares/delete") }}',
              data: {
                "_token": "{{ csrf_token() }}",
                "koderuang": $(this).data('koderuang'),
                "kodekelas": $(this).data('kodekelas'),
              },
              async: true,
              dataType: 'json',
              success: function(response) {
                swal({
                  title: response.message,
                  type: 'success',
                  icon: 'success'
                });
              },
              error: function(response) {
                swal({
                  title: response.message,
                  type: 'error',
                  icon: 'error'
                });
              }
            });
          } else {
            swal.close();
          }
        });
      });

      $('#btn-simpan').on('click', function() {
        if ($('#form-detail').parsley().validate() == true) {
          $('#overlay').show();
          $('#form-detail').ajaxForm({
            success: function(response) {
              if (response.status == true) {
                // tabel.ajax.reload();
                swal({
                  title: response.message,
                  type: 'success',
                  icon: 'success'
                });
                $('#form-detail')[0].reset();
                $('#modal-detail').modal('hide');
              } else {
                swal({
                  title: response.message,
                  type: 'error',
                  icon: 'error'
                });
              }
              $('#overlay').hide();
            },
            error: function() {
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

      $('#form-detail').on('keyup', function() {
        var kosong = 0;
        $('.required').each(function(i, obj) {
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
  </script>
@endpush
