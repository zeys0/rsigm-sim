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
                <h3 class="m-portlet__head-text card-title">Poli UGD
                  <small>Transaksi poli spesialist</small>
                </h3>
              </div>
            </div>
            <div class="m-portlet__head-tools">
              <ul class="m-portlet__nav">
                <li class="m-portlet__nav-item">
                  <a href="javascript:refresh_data();" class="m-portlet__nav-link btn btn-sm btn-secondary m-btn m-btn--pill btn-sm btn-refersh">
                    <i class="flaticon-refresh"></i> Refresh
                  </a>
                </li>
              </ul>
            </div>
          </div>
            <div class="m-portlet__body">
              <div class="row">
                <div class="col-lg-4  float-left">
                  <div class="form-group row">
                    <label class="col-sm-12 col-form-label">Tanggal Pendaftaran</label>
                    <div class="col-sm-12">
                      <div class="input-group input-group-sm">
                        <input id="tanggal_awal" name="tanggal_awal" type="text" name="tgl_trn_awal" value="{{ date('d-m-Y') }}" placeholder="Periode Awal" id="tgl_trn_awal" class="form-control form-control-sm tanggal" autocomplete="off">
                        <div class="input-group-append">
                          <span class="input-group-text" id="basic-addon2">S/D</span>
                        </div>
                        <input id="tanggal_akhir" name="tanggal_akhir" type="text" name="tgl_trn_akhir" value="{{ date('d-m-Y') }}" placeholder="Periode Akhir" id="tgl_trn_akhir" class="form-control form-control-sm tanggal" autocomplete="off">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!--begin: Datatable -->
              <div class="table-responsive">
                <table id="table-data" class="table table-sm table-striped- table-bordered table-hover table-checkable dataTable">
                  <thead>
                    <tr>
                      <th style="text-align: right  !important;">No.</th>
                      <th style="text-align: center !important;">No. RM</th>
                      <th style="text-align: center !important;">Nama Pasien</th>
                      <th style="text-align: center !important;">Tanggal kunjungan</th>
                      <th style="text-align: center !important;">Tipe</th>
                      <th style="text-align: center !important;">Keluhan Utama</th>
                      <th style="text-align: center !important;">Dokter</th>
                      <th style="text-align: center !important;">Status</th>
                      <th style="text-align: right !important;">
                        <i class="fa fa-th-large"></i>
                      </th>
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
            <h5 class="modal-title" id="exampleModalLabel">Assesment UGD Gawat Gigi dan Mulut</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body" id="content-form">
            
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" id="btn-simpan" class="btn btn-success">Simpan</button>
          </div>
        </div>
    </div>
  </div>
@endsection

@section('javascript')
  <!-- javascript body here -->
  <script type="text/javascript">
    $('.tanggal').datepicker({
      format : "dd-mm-yyyy",
      autoclose : true
    });

    $('.pukul').timepicker({
      format : 'HH:mm',
      defaultTime: 'value',
      use24hours: true
    });

    $(document).ready(function () {
      refresh_data();

      $('#table-data').on('click', '#btn-edit', function(){
        $.ajax({
          headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
          url: "igd/dataDetailIgd?id=" + $(this).data('kode'),
          type: "get",
          success: function (response) {
              $('#content-form').html(response);
              $('#modal-transaction').modal('show');
          },
          error: function(jqXHR, textStatus, errorThrown) {
            console.log(textStatus, errorThrown);
          }
        });
      });

      $('#btn-simpan').on('click',  function () {
        var dataForm = $("#form_igd").serialize();
        $.ajax({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: "igd/update",
        type: "post",
        data: dataForm ,
        success: function (response) {
            if(response.status==true){
            swal({
                title: response.message,
                type: 'success'
            });
            refresh_data();
            $('#modal-transaction').modal('hide');
            }else{
            swal({
                title:    response.message,
                type:     'error'
            });
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.log(textStatus, errorThrown);
        }
        });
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
        order:          [],
        ajax:           {
                          headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                          url: "igd/store",
                          method: 'POST',
                          data: {
                            'tanggal_awal'  : $('#tanggal_awal').val(),
                            'tanggal_akhir' : $('#tanggal_akhir').val(),
                            'igd_type'      : ''
                          }
                        },
        columns:        [
                          { data: 'DT_RowIndex',            class: 'text-center',   width: '30px',  orderable: false,  searchable: false },
                          { data: 'pasien.nomor_rm',        class: 'text-center'    },
                          { data: 'pasien.nama',            },
                          { data: 'datetime',               class: 'text-center',   render: function(data)
                            {
                              return create_tanggal_indo(data);
                            }
                          },
                          { data: 'igd_type',               class: 'text-center'    },
                          { data: 'keluhan_utama'           },
                          { data: 'nama_dokter'             },
                          { data: 'status_igd',             class: 'text-center'    },
                          { data: 'action',                 class: 'text-center',   width: '30px',  orderable: false,  searchable: false }
                        ]
      });
    }
  </script>
@endsection