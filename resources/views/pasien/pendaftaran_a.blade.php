@extends('layouts.master_a')

@section('css')
<!-- code css here -->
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
          <a href="#" class="btn btn-white btn-border btn-round mr-2" style="border: 2px solid white !important;">
            <i class="la flaticon-add-user"></i> Pendaftaran
          </a>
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
                    <th style="text-align: center; vertical-align: middle;">Instalasi</th>
                    <th style="text-align: center; vertical-align: middle;">Nomor RM</th>
                    <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                    <th style="text-align: center; vertical-align: middle;">Alamat Lengkap</th>
                    <th style="text-align: center; vertical-align: middle;">Tgl. Lahir</th>
                    <th style="text-align: center; vertical-align: middle;">Kelamin</th>
                    <th style="text-align: center; vertical-align: middle;">Tgl. Daftar</th>
                    <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i></th>
                  </tr>
                </thead>
                <!-- <tfoot>
                  <tr>
                    <th colspan="6" style="text-align: center; vertical-align: middle;">GrandTotal</th>
                    <th style="text-align: center; vertical-align: middle;">0</th>
                    <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i></th>
                  </tr>
                </tfoot> -->
              </table>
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
        columns: [
          { data: 'DT_RowIndex', class: 'text-center', width: '30px', orderable: false, searchable: false },
          { data: 'nomor_pendaftaran', class: 'text-center' },
          { data: 'master_instalasi.nama', },
          { data: 'pasien.nomor_rm', class: 'text-center' },
          { data: 'pasien.nama', },
          { data: 'pasien.alamat' },
          {
            data: 'pasien.tanggal_lahir', class: 'text-center', render: function (data, type, row) {
              return create_tanggal_indo(data);
            }
          },
          { data: 'pasien.kelamin' },
          {
            data: 'created_at', class: 'text-center', render: function (data, type, row) {
              return create_tanggal_indo(data);
            }
          },
          { data: 'action', class: 'text-center', width: '40px', orderable: false, searchable: false }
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