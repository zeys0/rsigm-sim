@extends('layouts.master')

@section('body')

<div class="panel-header bg-primary-gradient">
  <div class="page-inner py-5">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
      <div>
        <h2 class="text-white pb-2 fw-bold">Detail Mahasiswa</h2>
      </div>
    </div>
  </div>
</div>
<div class="page-inner mt--5">
  <div class="row mt--2">
    <div class="col-md-12">
      <div class="card full-height mb-5">
        <div class="card-body">
          <div class="col-12">
            <div class="row">
              <div class="col-12">
                <h4>
                  <strong>Data Mahasiswa</strong>
                </h4>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4 col-12">
                <span>
                  <i class="icon-user"></i>&nbsp;&nbsp;{{$mahasiswa->name}}
                </span>
                <br>
                <span>
                  <i class="icon-envelope"></i>&nbsp;&nbsp;{{$mahasiswa->email}}
                </span>
                <br>
                <span>
                  <i class="fas fa-money-bill"></i>&nbsp;&nbsp;{{$mahasiswa->deposit_format}}
                </span>
                <br>
              </div>
            </div>
          </div>

          <div class="dropdown-divider"></div>

          <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist" style="padding-left: 20px; justify-content: center;">
            <li class="nav-item" style="background-color: white;">
              <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab"
                aria-controls="pills-home" aria-selected="true">
                Data Pasien
              </a>
            </li>
            <li class="nav-item" style="background-color: white;">
              <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab"
                aria-controls="pills-profile" aria-selected="false">
                Log Billing
              </a>
            </li>
          </ul>
          <div class="tab-content mt-2 mb-3" id="pills-tabContent"
            style="border: 1px solid #ebedf2; margin-top: -24px !important; padding-top: 30px !important; padding-bottom: 10px !important;">
            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
              <!-- tab data pasien -->
              <div class="table-responsive mb-3">
                <table id="tabel-pasien" class="table table-striped table-bordered">
                  <thead>
                    <th style="width: 20px; text-align: center;">No</th>
                    <th style="width: 100px; text-align: center;">No. Pendaftaran</th>
                    <th style="width: 150px; text-align: center;">Tanggal</th>
                    <th style="width: 150px; text-align: center;">No. RM</th>
                    <th style="width: 200px; text-align: center;">Nama Pasien</th>
                  </thead>
                </table>
              </div>
            </div>
            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
              <!-- tab transaksi billing -->
              <div class="table-responsive mb-3">
                <table id="tabel-billing" class="table table-striped table-bordered" style="width: 100%;">
                  <thead>
                    <th style="width: 20px; text-align: center;">No</th>
                    <th style="width: 100px; text-align: center;">Tanggal</th>
                    <th style="width: 100px; text-align: center;">ID Billing</th>
                    <th style="width: 100px; text-align: center;">Total Biaya</th>
                    <th style="width: 150px; text-align: center;">List Tindakan</th>
                    <th style="width: 100px; text-align: center;">Masuk</th>
                    <th style="width: 100px; text-align: center;">Keluar</th>
                    <th style="width: 100px; text-align: center;">Saldo</th>
                  </thead>
                </table>
              </div>
              <div>
                  <button onclick="printExcel({{ $mahasiswa->id }});" type="button" class="btn btn-lg btn-success"
                    >Cetak Excel</button>
              </div>
            </div>
          </div>

          <a href="{{ url('admin/mahasiswa') }}" type="button" class="btn btn-default" style="margin-left: 15px;">Kembali</a>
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
    $('#tabel-pasien').DataTable({
      paginate: true,
      info: true,
      sort: true,
      processing: true,
      serverSide: true,
      order: [],
      ajax: {
        url: "{{ url('admin/mahasiswa/dataPasien') }}/{{ $mahasiswa->id }}",
        method: 'GET',
      },
      columns: [
        { data: 'DT_RowIndex', width: '40px', class: 'text-center', },
        { data: 'pendaftaran.nomor_pendaftaran', class: 'text-center' },
        { data: 'tanggal', class: 'text-center' },
        { data: 'pasien.nomor_rm', class: 'text-center' },
        { data: 'pasien.nama' },
      ]
    });

    $('#tabel-billing').DataTable({
      paginate: true,
      info: true,
      sort: true,
      processing: true,
      serverSide: true,
      order: [],
      ajax: {
        url: "{{ url('admin/mahasiswa/dataBilling') }}/{{ $mahasiswa->id }}",
        method: 'GET',
      },
      columns: [
        { data: 'DT_RowIndex', width: '40px', class: 'text-center', },
        { data: 'tanggal', class: 'text-center' },
        { data: 'log_id', class: 'text-center', orderable: false, searchable: false },
        { data: 'total', class: 'text-right', orderable: false, searchable: false },
        { data: 'tindakan', orderable: false, searchable: false },
        { data: 'deposit_in', class: 'text-right', orderable: false, searchable: false },
        { data: 'deposit_out', class: 'text-right', orderable: false, searchable: false },
        { data: 'sisa_saldo', class: 'text-right', orderable: false, searchable: false }
      ]
    });
  });

  function printExcel(id) {
    window.open("{{ url('admin/mahasiswa/printTransaction') }}/" + id);
  }
</script>
@endpush
