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

  /* Layout utama: sidebar filter kiri + tabel kanan */
  .antrian-layout {
    display: flex;
    gap: 0;
    align-items: flex-start;
  }

  /* Sidebar filter */
  .filter-sidebar {
    width: 160px;
    min-width: 160px;
    flex-shrink: 0;
    border-right: 1px solid #e5e9f2;
    padding-right: 16px;
    margin-right: 16px;
  }

  .filter-sidebar h6 {
    font-size: 13px;
    font-weight: 700;
    color: #3b3f5c;
    margin-bottom: 12px;
  }

  .filter-sidebar .form-group {
    padding: 0;
    margin-bottom: 10px;
  }

  .filter-sidebar label {
    font-size: 11px;
    font-weight: 600;
    color: #666;
    margin-bottom: 3px;
    display: block;
  }

  .filter-sidebar .form-control {
    font-size: 12px;
    height: 32px;
    padding: 4px 8px;
  }

  .filter-sidebar .btn {
    font-size: 12px;
    height: 32px;
    padding: 0 12px;
    width: 100%;
    margin-top: 4px;
  }

  /* Area tabel */
  .table-area {
    flex: 1;
    min-width: 0;
  }
</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
  <div class="page-inner py-5">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
      <div>
        <h2 class="text-white pb-2 fw-bold">Antrian Resep</h2>
      </div>
    </div>
  </div>
</div>

<div class="page-inner mt--5">
  @if(session('info'))
  <div class="alert alert-info" role="alert">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
    {{ session('info') }}
  </div>
  @endif

  <div class="row mt--2">
    <div class="col-md-12">
      <div class="card full-height">
        <div class="card-body">

          <div class="antrian-layout">

            {{-- SIDEBAR FILTER KIRI --}}
            <div class="filter-sidebar">
              <h6>Filter Antrian Resep</h6>

              <div class="form-group">
                <label for="tanggal_awal">Tanggal Awal</label>
                <input type="text" class="form-control tanggal" name="tanggal_awal" id="tanggal_awal"
                  value="{{ date('d-m-Y') }}" />
              </div>

              <div class="form-group">
                <label for="tanggal_akhir">Tanggal Akhir</label>
                <input type="text" class="form-control tanggal" name="tanggal_akhir" id="tanggal_akhir"
                  value="{{ date('d-m-Y') }}" />
              </div>


              <div class="form-group">
                <button type="button" id="filter_button" class="btn btn-success" onclick="refresh_data()">
                  Filter
                </button>
              </div>
            </div>

            {{-- AREA TABEL KANAN --}}
            <div class="table-area">
              <div class="table-responsive">
                <table id="tabel-data" class="display table table-striped" width="100%">
                  <thead>
                    <tr>
                      <th style="text-align: center; vertical-align: middle;">No</th>
                      <th style="text-align: center; vertical-align: middle;">No Pendaftaran</th>
                      <th style="text-align: center; vertical-align: middle;">Tgl. Resep</th>
                      <th style="text-align: center; vertical-align: middle;">No. Resep</th>
                      <th style="text-align: center; vertical-align: middle;">Nomor RM</th>
                      <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                      <th style="text-align: center; vertical-align: middle;">Tgl. Lahir</th>
                      <th style="text-align: center; vertical-align: middle;">Kelamin</th>
                      <th style="text-align: center; vertical-align: middle;">Dokter</th>
                      <th style="text-align: center; vertical-align: middle;">Poli</th>
                      <th style="text-align: center; vertical-align: middle;">Tipe Pasien</th>
                      @if(@isset($columns))
                      @foreach($columns as $column)
                      <th style="text-align: center; vertical-align: middle;">{{ $column }}</th>
                      @endforeach
                      @endif
                      <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i></th>
                    </tr>
                  </thead>
                </table>
              </div>
            </div>

          </div>{{-- end .antrian-layout --}}

        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('javascript')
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
      order: [[1, 'desc']],
      ajax: {
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        url: "{{ url('farmasi/list-antrian') }}",
        method: 'POST',
        data: {
          'status_finalisasi': 'Ready',
          'tanggal_awal': $('#tanggal_awal').val(),
          'tanggal_akhir': $('#tanggal_akhir').val()
        }
      },
      columns: [
        { data: 'DT_RowIndex', class: 'text-center', width: '20px', orderable: false, searchable: false },
        { data: 'pendaftaran.nomor_pendaftaran', class: 'text-center', width: '130px' },
        { data: 'created_at', class: 'text-center', width: '100px' },
        { data: 'no_resep', class: 'text-center' },
        { data: 'pendaftaran.pasien.nomor_rm', class: 'text-center', width: '100px' },
        { data: 'pendaftaran.pasien.nama' },
        { data: 'pendaftaran.pasien.tanggal_lahir', class: 'text-center' },
        { data: 'pendaftaran.pasien.kelamin' },
        { data: 'log_resep.dokter.name', searchable: false },
        { data: 'pendaftaran.master_unit.unit', searchable: false },
        { data: 'pendaftaran.tipe', searchable: false },
        { data: 'action', class: 'text-center', width: '20px', orderable: false, searchable: false }
      ]
    });
  }
</script>
@endpush
