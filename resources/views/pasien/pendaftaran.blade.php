@extends('layouts.master')

@section('css')
  <!-- code css here -->
  <style type="text/css">
    div.dataTables_wrapper div.dataTables_filter input {
      height: 18px !important;
    }

    .modal .modal-content .modal-body {
      padding: 15px;
    }

    .form-group {
      margin-bottom: 0.5rem;
    }

    .col-form-label {
     padding-top:     5px; 
     padding-bottom:  5px; 
    }

    .m-tabs-line .m-tabs__item {
      margin-right: 15px;
      margin-bottom: -1px;
    }

    .input-group-text {
      padding: .5rem 1rem;
    }

    .m-section {
     margin: 0px; 
    }

    .m-radio, .m-checkbox {
      margin-bottom: 5px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
      top: 15px;
      right: 0px;
    }

    .m-wizard.m-wizard--2 .m-wizard__head {
      position: relative;
      margin: 2rem 0 2rem 0;
      padding: 0 5rem;
    }

    .m-form .m-form__actions {
      padding: 20px 20px;
    }

    .m-form .form-control-label.col-form-label, .m-form label.col-form-label {
      padding-top: 0.5rem;
    }

    @media (min-width: 992px) {
      .modal-lg {
        max-width: 1100px;
      }
    }
  </style>
@endsection

@section('body')
  <!-- code body here -->
  <div class="animated fadeIn">
    <div class="row">
      <div class="col-md-12">
        <div class="m-portlet m-portlet--mobile">
          <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
              <div class="m-portlet__head-title">
                <h3 class="m-portlet__head-text card-title">Pendaftaran Pasien
                  <small>Transaksi Pendaftaran Pasien</small>
                </h3>
              </div>
            </div>
            <div class="m-portlet__head-tools">
              <ul class="m-portlet__nav">
                <li class="m-portlet__nav-item">
                  <button type="button" id="btn-add" class="btn m-btn--pill btn-success m-btn--wide btn-sm float-right" style="min-width: 50px;"> 
                    <i class="fa fa-plus-circle"> Tambah Data</i>
                  </button>
                </li>
              </ul>
            </div>
          </div>
            <div class="m-portlet__body">
              <!--begin: Datatable -->
              <div class="table-responsive">
                <table id="table-data" class="table table-sm table-striped- table-bordered table-hover table-checkable dataTable">
                  <thead>
                    <tr>
                      <th style="text-align: right !important;">No.</th>
                      <th style="text-align: center !important;">No. Pendaftaran</th>
                      <th style="text-align: center !important;">Instalasi</th>
                      <th style="text-align: center !important;">No. RM</th>
                      <th style="text-align: center !important;">Nama Pasien</th>
                      <th style="text-align: center !important;">Alamat Lengkap</th>
                      <th style="text-align: center !important;">Tgl. Lahir</th>
                      <th style="text-align: center !important;">JK</th>
                      <th style="text-align: center !important;">Tgl. Daftar</th>
                      <th style="text-align: center !important;">Action</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table> 
              </div>
              <!--end: Datatable -->
            </div>
        </div>
      </div>
      <!--/.col-->
    </div>
  </div>

  <div class="modal" id="modal-transaction">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">REGISTRASI</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12 col-12" id="content-form">
              </div>
            </div>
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

    $(document).ready(function () {
      refresh_data();

      $('#btn-add').on('click', function () {
        refresh_form();
      });

      $('#table-data').on('click', '#btn-edit', function(){
        view_pasien_detail($(this).data('kode'));
      });
    });

    function refresh_data(){
      tabel = $('#table-data').DataTable({
        destroy:        true,
        paginate:       true,
        info:           true,
        sort:           true,
        processing:     true,
        serverSide:     true,
        order:          [[1, 'desc']],
        ajax:           {
                          headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                          url: "pendaftaran/store",
                          method: 'POST',
                        },
        columns:        [
                          { data: 'DT_RowIndex',            class: 'text-center',   width: '30px',  orderable: false,  searchable: false },
                          { data: 'nomor_pendaftaran',      class: 'text-center'    },
                          { data: 'master_instalasi.nama',  },
                          { data: 'pasien.nomor_rm',        class: 'text-center'    },
                          { data: 'pasien.nama',            },
                          { data: 'pasien.alamat'           },
                          { data: 'pasien.tanggal_lahir',   class: 'text-center',   render: function (data, type, row) 
                            {
                              return create_tanggal_indo(data);
                            }
                          },
                          { data: 'pasien.kelamin'          },
                          { data: 'created_at',             class: 'text-center',   render: function (data, type, row) 
                            {
                              return create_tanggal_indo(data);
                            }
                          },
                          { data: 'action',                 class: 'text-center',   width: '40px',  orderable: false,  searchable: false }
                        ]
      });
    }

    function refresh_form(){
      $.ajax({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: "pendaftaran/getForm",
        type: "get",
        success: function (response) {
            $('#content-form').html(response);
            $.getScript("{{asset('assets/metronic/demo/default/custom/crud/wizard/wizard.js')}}");
            $('#modal-transaction').modal('show');
        },
        error: function(jqXHR, textStatus, errorThrown) {
          console.log(textStatus, errorThrown);
        }
      });
    }

    function view_pasien_detail(kode){
      $.ajax({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: "master/showFormPasienDetail?id=" + kode,
        type: "get",
        success: function (response) {
            $('#content-form').html(response);
            $('#modal-transaction').modal('show');
        },
        error: function(jqXHR, textStatus, errorThrown) {
          console.log(textStatus, errorThrown);
        }
      });
    }
  </script>
@endsection