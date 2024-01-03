@extends('layouts.master')

@section('css')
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
      align-items: flex-start;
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

  pre {
      background-color: #f4f4f4;
      padding: 10px;
      border: 1px solid #ddd;
      white-space: pre-wrap; /* Preserve line breaks */
  }

</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
  <div class="page-inner py-5">
      <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
          <div>
              <h2 class="text-white pb-2 fw-bold">Log Satu Sehat</h2>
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
                <div class="row d-flex align-items-end">
                  <div class="col-md-3">
                      <div class="form-group">
                          <label for="tanggal_awal">Tanggal Awal</label>
                          <input type="text" class="form-control tanggal" name="tanggal_awal" id="tanggal_awal" value="{{ date('d-m-Y') }}">
                      </div>
                  </div>
                  <div class="col-md-3">
                      <div class="form-group">
                          <label for="tanggal_akhir">Tanggal Akhir</label>
                          <input type="text" class="form-control tanggal" name="tanggal_akhir" id="tanggal_akhir" value="{{ date('d-m-Y') }}">
                      </div>
                  </div>
                  <div class="col-md-3">
                      <div class="form-group">
                          <label for="log_status">Status</label>
                          <select name="log_status" id="log_status" class="custom-select">
                              <option value="">Semua</option>
                              <option value="Sukses">Sukses</option>
                              <option value="Gagal">Gagal</option>
                          </select>
                      </div>
                  </div>
                  <div class="col-md-3">
                      <div class="form-group">
                          <button type="button" id="filter_button" class="btn btn-success" onclick="refreshDatatables();">Filter</button>
                      </div>
                  </div>
                </div>
                <hr>
                  <div class="table-responsive">
                      <table id="tabel-data" class="display table table-striped" width="100%">
                          <thead>
                              <tr>
                                  <th style="text-align: center; vertical-align: middle;">No</th>
                                  <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                                  <th style="text-align: center; vertical-align: middle;">No.RM</th>
                                  <th style="text-align: center; vertical-align: middle;">No.Pendaftaran</th>
                                  <th style="text-align: center; vertical-align: middle;">Status</th>
                                  <th style="text-align: center; vertical-align: middle;">Response</th>
                                  @if(@isset($columns))
                                  @foreach($columns as $column)
                                  <th style="text-align: center; vertical-align: middle;">{{ $column }}</th>
                                  @endforeach
                                  @endif
                                  <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i>
                                  </th>
                              </tr>
                          </thead>
                      </table>
                  </div>
              </div>
          </div>
      </div>
  </div>
</div>

<div class="modal" id="modal-detail">
  <div class="modal-dialog">
      <div class="modal-content">
          <div id="header-modal" class="modal-header">
              <h4 class="modal-title" id="modal-title">Data Detail Satu Sehat</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span>
              </button>
          </div>
          <div class="modal-body">
              <form id="form-detail" data-parsley-validate method="POST" action="">
                  {{ csrf_field() }} {{ method_field('POST') }}
                  <div class="row">
                      <div class="col-md-12">
                          <input id="id" name="id" type="hidden">
                          <div class="form-group form-inline">
                              <label class="col-md-5 col-form-label" style="text-align: left;">Nama Pasien</label>
                              <div class="col-md-7 p-0">
                                  <input type="text" id="kode_bahan" name="kode_bahan" class="form-control input-full required" placeholder="Nama Pasien" required data-parsley-errors-messages-disabled>
                              </div>
                          </div>
                          <div class="form-group form-inline">
                              <label class="col-md-5 col-form-label" style="text-align: left;">NIK Pasien</label>
                              <div class="col-md-7 p-0">
                                  <input type="text" id="nama_bahan" name="nama_bahan" class="form-control input-full required" placeholder="NIK Pasien" required data-parsley-errors-messages-disabled>
                              </div>
                          </div>
                          <div class="form-group form-inline">
                              <label class="col-md-5 col-form-label" style="text-align: left;">Nama Nakes</label>
                              <div class="col-md-7 p-0">
                                  <input type="number" id="harga_beli" name="harga_beli" class="form-control input-full required" placeholder="Nama Nakes" required data-parsley-errors-messages-disabled>
                              </div>
                          </div>
                          <div class="form-group form-inline">
                              <label class="col-md-5 col-form-label" style="text-align: left;">NIK Nakes</label>
                              <div class="col-md-7 p-0">
                                  <input type="number" id="harga_pokok" name="harga_pokok" class="form-control input-full required" placeholder="NIK Nakes" required data-parsley-errors-messages-disabled>
                              </div>
                          </div>
                          <div class="form-group form-inline">
                              <label class="col-md-5 col-form-label" style="text-align: left;">Nama Lokasi</label>
                              <div class="col-md-7 p-0">
                                  <input type="number" id="harga_jual" name="harga_jual" class="form-control input-full required" placeholder="Nama Lokasi" required data-parsley-errors-messages-disabled>
                              </div>
                          </div>
                          <div class="form-group form-inline">
                            <label class="col-md-5 col-form-label" style="text-align: left;">Tanggal Kunjungan</label>
                            <div class="col-md-7 p-0">
                                <input type="number" id="harga_jual" name="harga_jual" class="form-control input-full required" placeholder="Tanggal Kunjungan" required data-parsley-errors-messages-disabled>
                            </div>
                          </div>
                          <div class="form-group form-inline">
                            <div class="col-md-12 p-0">
                              <pre>
                                <code id="code_here">
                                </code>
                              </pre>
                            </div>
                          </div>
                      </div>
                  </div>
              </form>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Kembali</button>
              <button id="btn-simpan" type="button" class="btn btn-primary">Update dan Proses Ulang</button>
          </div>
      </div>
  </div>
</div>
@endsection

@push('javascript')
<script>
  refreshDatatables();

  function refreshDatatables() {
    $('#tabel-data').DataTable({
      destroy: true,
      paginate: true,
      info: true,
      sort: true,
      processing: true,
      serverSide: true,
      order: [
          [1, 'desc']
      ],
      ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{ $url }}",
            method: 'POST',
            data: {
              "tanggal_awal" : $('#tanggal_awal').val(),
              "tanggal_akhir" : $('#tanggal_akhir').val(),
              "status" : $('#log_status').val()
            }
        },
        columns: [
        { data: 'DT_RowIndex', class: 'text-center', width: '40px', orderable: false, searchable: false},
        { data: 'pasien.nama', width: '240px'},
        { data: 'pasien.nomor_rm', defaultContent: '', class: 'text-center', width: '130px'},
        { data: 'pendaftaran.nomor_pendaftaran', class: 'text-center', width: '140px'},
        { data: 'status_post', class: 'text-center', width: '80px'},
        { data: 'response_bundle' },
        { data: 'action', class: 'text-center', width: '50px', orderable: false, searchable: false }
        ]
    });
  };

  $('#tabel-data').on('click', '#btn-edit', function(){
      $('#overlay').show();
      // $.ajax({
      //   type:     'ajax',
      //   method:   'get',
      //   async:    true,
      //   dataType: 'json',
      //   success:  function(response){
      //     $('#id_bahan').val(response.id_bahan);
      //     $('#kode_bahan').val(response.kode_bahan);
      //     $('#nama_bahan').val(response.nama_bahan);
      //     $('#id_unit').val(response.id_unit).trigger('change');
      //     $('.modal-title').html('Edit Data');
      //     $('#form-data').parsley().validate();
      //     $('#btn-save').attr('style', 'background-color: #ffc107; border-color: #ffc107;');
          $('#modal-detail').modal('show');
          $('#code_here').html('test;')
          $('#overlay').hide();
    //     },
    //     error: function(){
    //       swal("Error", "", "error");
    //       $('#overlay').hide();
    //     }
    //   });
    });
</script>
@endpush
