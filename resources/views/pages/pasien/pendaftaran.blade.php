@extends('layouts.master')

@section('css')
<!-- code css here -->
  <style>

    .nav-pills.nav-secondary .nav-link.active {
      background: #28a745;
      border: 1px solid #28a745;
    }

    .form-check, .form-group {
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
          <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2" style="border: 2px solid white !important;">
            <i class="la flaticon-add-user"></i> Pendaftaran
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
              <table id="tabel-data" class="display table table-striped" width="100%">
                <thead>
                  <tr>
                    <th style="text-align: center; vertical-align: middle;">No</th>
                    <th style="text-align: center; vertical-align: middle;">No Pendaftaran</th>
                    <th style="text-align: center; vertical-align: middle;">Tgl. Daftar</th>
                    <th style="text-align: center; vertical-align: middle;">Instalasi</th>
                    <th style="text-align: center; vertical-align: middle;">Nomor RM</th>
                    <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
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

  <!-- Modal Detail Pasien -->
  <div class="modal" id="modal-detail">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div id="header-modal" class="modal-header">
          <h4 class="modal-title" id="modal-title">Data Pasien Detail</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body" id="modal-body">
    
        </div>
        <div class="modal-footer">
          <div class="btn-group">
            <a href="" class="btn btn-info" target="_blank"><i
                    class="icon-printer"></i>&nbsp;&nbsp;Cetak label</a>
            <a href="" class="btn btn-success" target="_blank"><i
                    class="icon-printer"></i>&nbsp;&nbsp;Cetak kartu</a>
        </div>
        </div> 
      </div>
    </div>
  </div>
@endsection

@push('javascript')
  <!-- javascript body here -->

  <script type="text/javascript">
    var informasiPasien1;
    var informasiPasien2;

    $('.select2').select2();

    $(document).ready(function () {
      refresh_data();

      $('#btn-tambah').on('click', function () {
        location.replace('{{ url("pendaftaran/form") }}');
      });

      $('#tabel-data').on('click', '#btn-edit', function () {
        view_pasien_detail($(this).data('kode'));
      });
    });

    function refresh_data() {
      tabel = $('#tabel-data').DataTable({
        destroy:    true,
        paginate:   true,
        info:       true,
        sort:       true,
        processing: true,
        serverSide: true,
        order:      [[1, 'desc']],
        ajax: {
          headers:    { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
          url:        "pendaftaran/store",
          method:     'POST',
        },
        columns: 
          [
            { data: 'DT_RowIndex',            class: 'text-center',   width: '20px',  orderable: false, searchable: false },
            { data: 'nomor_pendaftaran',      class: 'text-center',   width: '110px'  },
            { data: 'created_at',             class: 'text-center',   width: '100px', render: function (data, type, row) {
                return create_tanggal_indo(data);
              }
            },
            { data: 'instalasi',  width: '100px'},
            { data: 'pasien.nomor_rm',        class: 'text-center',   width: '120px' },
            { data: 'pasien.nama'             },
            { data: 'pasien.kelamin'          }, 
            { data: 'action_modal',                 class: 'text-center', width: '20px', orderable: false, searchable: false }
          ]
      });

      $('#tabel-data').on ('click', '#btn-trig', function(){
        $('#header-modal').css('background-color', '#31CE36');
        $('#header-modal').css('color', '#fff');
        $('#modal-detail').modal('show');
        var element = $("#btn-trig").data();
        var detail = ""
        console.log(element.nama);
        console.log(element.norm);


      });


    }
  </script>
@endpush