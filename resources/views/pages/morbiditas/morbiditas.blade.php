@extends('layouts.master')

@section('css')
<!-- code css here -->
<style>
    #header-modal {
        background-color: #31CE36;
        color: #fff;
    }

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
        <h2 class="text-white pb-2 fw-bold">Laporan Morbiditas Pasien Rawat Jalan</h2>
      </div>
    </div>
  </div>
</div>
<div class="page-inner mt--5">
  <div class="row mt--2">
    <div class="col-md-12">
      <div class="card full-height">
        <div class="card-body">
          <div class="row d-flex align-items-end">
            <div style="width: 140px; margin: 0px 10px;">
              <div class="form-group">
                <label for="tanggal_awal">Tanggal Awal</label>
                <input type="text" class="form-control tanggal" name="tanggal_awal" id="tanggal_awal" value="{{ date('d-m-Y') }}">
              </div>
            </div>
            <div style="width: 140px; margin: 0px 10px;">
              <div class="form-group">
                <label for="tanggal_akhir">Tanggal Akhir</label>
                <input type="text" class="form-control tanggal" name="tanggal_akhir" id="tanggal_akhir" value="{{ date('d-m-Y') }}">
              </div>
            </div>
            <div>
              <div class="form-group">
                <button type="button" id="filter_button" class="btn btn-success" onclick="refresh_data();">Filter</button>
                <button type="button" id="export_button" class="btn btn-success" onclick="exportExcel();">Export Excel</button>
              </div>
            </div>
          </div>
          <hr>
          <div class="table-responsive">
            <table id="tabel-data" class="display table table-striped" width="100%">
              <thead>
                <tr>
                  <th rowspan="2" style="text-align: center; vertical-align: middle !important;">No</th>
                  <th rowspan="2" style="text-align: center; vertical-align: middle !important;">Kode ICD 10</th>
                  <th rowspan="2" style="text-align: center; vertical-align: middle !important;">Nama Penyakit/IDC 10</th>
                  <th colspan="2" style="text-align: center; vertical-align: middle !important;">Umur<br>0-6 Hari</th>
                  <th colspan="2" style="text-align: center; vertical-align: middle !important;">Umur<br>7-28 Hari</th>
                  <th colspan="2" style="text-align: center; vertical-align: middle !important;">Umur<br>29 Hari - 1 Tahun</th>
                  <th colspan="2" style="text-align: center; vertical-align: middle !important;">Umur<br>1-4 Tahun</th>
                  <th colspan="2" style="text-align: center; vertical-align: middle !important;">Umur<br>5-14 Tahun</th>
                  <th colspan="2" style="text-align: center; vertical-align: middle !important;">Umur<br>15-24 Tahun</th>
                  <th colspan="2" style="text-align: center; vertical-align: middle !important;">Umur<br>25-44 Tahun</th>
                  <th colspan="2" style="text-align: center; vertical-align: middle !important;">Umur<br>45-64 Tahun</th>
                  <th colspan="2" style="text-align: center; vertical-align: middle !important;">Umur<br>>=65 Tahun</th>
                  <th rowspan="2" style="text-align: center; vertical-align: middle !important;">Jumlah</th>
                </tr>
                <tr>
                  <th style="text-align: center; vertical-align: middle !important;">L</th>
                  <th style="text-align: center; vertical-align: middle !important;">P</th>
                  <th style="text-align: center; vertical-align: middle !important;">L</th>
                  <th style="text-align: center; vertical-align: middle !important;">P</th>
                  <th style="text-align: center; vertical-align: middle !important;">L</th>
                  <th style="text-align: center; vertical-align: middle !important;">P</th>
                  <th style="text-align: center; vertical-align: middle !important;">L</th>
                  <th style="text-align: center; vertical-align: middle !important;">P</th>
                  <th style="text-align: center; vertical-align: middle !important;">L</th>
                  <th style="text-align: center; vertical-align: middle !important;">P</th>
                  <th style="text-align: center; vertical-align: middle !important;">L</th>
                  <th style="text-align: center; vertical-align: middle !important;">P</th>
                  <th style="text-align: center; vertical-align: middle !important;">L</th>
                  <th style="text-align: center; vertical-align: middle !important;">P</th>
                  <th style="text-align: center; vertical-align: middle !important;">L</th>
                  <th style="text-align: center; vertical-align: middle !important;">P</th>
                  <th style="text-align: center; vertical-align: middle !important;">L</th>
                  <th style="text-align: center; vertical-align: middle !important;">P</th>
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
        [1, 'asc']
      ],
      ajax: {
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: "{{ action('MorbiditasController@datatable') }}",
        method: 'POST',
        data : {
          tanggal_awal: $('#tanggal_awal').val(),
          tanggal_akhir: $('#tanggal_akhir').val()
        }
      },
      columns: [
        { data: 'DT_RowIndex', class: 'text-center', width: '20px', orderable: false, searchable: false },
        { data: 'kode_icd10' },
        { data: 'nama_icd10' },
        { data: 'sum_l_0_6_hari', class: 'text-right' },
        { data: 'sum_p_0_6_hari', class: 'text-right' },
        { data: 'sum_l_7_28_hari', class: 'text-right' },
        { data: 'sum_p_7_28_hari', class: 'text-right' },
        { data: 'sum_l_29_365_hari', class: 'text-right' },
        { data: 'sum_p_29_365_hari', class: 'text-right' },
        { data: 'sum_l_1_4_tahun', class: 'text-right' },
        { data: 'sum_p_1_4_tahun', class: 'text-right' },
        { data: 'sum_l_5_14_tahun', class: 'text-right' },
        { data: 'sum_p_5_14_tahun', class: 'text-right' },
        { data: 'sum_l_15_24_tahun', class: 'text-right' },
        { data: 'sum_p_15_24_tahun', class: 'text-right' },
        { data: 'sum_l_25_44_tahun', class: 'text-right' },
        { data: 'sum_p_25_44_tahun', class: 'text-right' },
        { data: 'sum_l_45_64_tahun', class: 'text-right' },
        { data: 'sum_p_45_64_tahun', class: 'text-right' },
        { data: 'sum_l_65_tahun', class: 'text-right' },
        { data: 'sum_p_65_tahun', class: 'text-right' },
        { data: 'total', class: 'text-right' }
      ]
    });
  };

  function exportExcel() {
    let url = '{{ url("morbiditas/exportExcel") }}' + '?tanggal_awal=' + $('#tanggal_awal').val() + '&tanggal_akhir=' + $('#tanggal_akhir').val();
    window.open(url, '_blank');
  };
</script>
@endpush
