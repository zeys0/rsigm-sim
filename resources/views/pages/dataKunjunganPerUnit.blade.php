@extends('layouts.master')

@section('css')
<style>
  #header-modal {
    background-color: #31CE36;
    color: #fff;
  }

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
        <h2 class="text-white pb-2 fw-bold">Data Kunjungan Pasien {{ $unit->unit }}</h2>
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
                  <th class="hidden">ID</th>
                  <th style="text-align: center; vertical-align: middle;">No Pendaftaran</th>
                  <th style="text-align: center; vertical-align: middle;">Tanggal</th>
                  <th style="text-align: center; vertical-align: middle;">Nomor RM</th>
                  <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                  <th style="text-align: center; vertical-align: middle;">Poli Perujuk</th>
                  <th style="text-align: center; vertical-align: middle;">Dokter Perujuk</th>
                  <th style="text-align: center; vertical-align: middle;">Status</th>
                  <th style="text-align: center; vertical-align: middle;">
                    <i class="icon-grid"></i>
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
@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
    $(document).ready(function () {
      refresh_data();
    });

    function refresh_data() {
      tabel = $('#tabel-data').DataTable({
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
          url: "{{ action('LogRekamMedisController@kunjunganDataPerUnit') }}",
          method: 'POST',
          data: {
            tanggal_awal: $('#tanggal_awal').val(),
            tanggal_akhir: $('#tanggal_akhir').val(),
            pasien_type: $('#pasien_type').val(),
            unit_id: '{{ $unit->id }}'
          }
        },
        columns: [
          { data: 'DT_RowIndex', class: 'text-center', width: '20px', orderable: false, searchable: false },
          { data: 'id', class: 'hidden', width: '120px' },
          { data: 'nomor_pendaftaran', class: 'text-center', width: '120px' },
          { data: 'tanggal_masuk', class: 'text-center', width: '140px' },
          { data: 'no_rm', class: 'text-center', width: '110px' },
          { data: 'nama_pasien' },
          { data: 'poli_perujuk' },
          { data: 'dokter_perujuk' },
          { data: 'status', class: 'text-center',},
          { data: 'action', class: 'text-center', width: '40px', orderable: false, searchable: false }
        ]
      });
    };
</script>
@endpush
