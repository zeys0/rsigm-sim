@extends('layouts.master') @section('css')
<!-- code css here -->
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
</style>
@endsection @section('body')
<div class="panel-header bg-primary-gradient">
  <div class="page-inner py-5">
    <div
      class="d-flex align-items-left align-items-md-center flex-column flex-md-row"
    >
      <div>
        <h2 class="text-white pb-2 fw-bold">Billing</h2>
      </div>
      <div class="ml-md-auto py-2 py-md-0">
        <button
          type="button"
          id="btn-topup"
          class="btn btn-white btn-border btn-round mr-2"
          style="
            border: 2px solid white !important;
            margin-bottom: 10px;
            font-weight: bold;
          "
        >
          Top-Up Deposit DGM
        </button>
        <button
          type="button"
          id="btn-tagihan"
          class="btn btn-white btn-border btn-round mr-2"
          style="
            border: 2px solid white !important;
            margin-bottom: 10px;
            font-weight: bold;
          "
        >
          Check Tagihan DGM
        </button>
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
    {{ session("info") }}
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
                <input
                  type="text"
                  class="form-control tanggal"
                  name="tanggal_awal"
                  id="tanggal_awal"
                  value="{{ date('d-m-Y') }}"
                />
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label for="tanggal_akhir">Tanggal Akhir</label>
                <input
                  type="text"
                  class="form-control tanggal"
                  name="tanggal_akhir"
                  id="tanggal_akhir"
                  value="{{ date('d-m-Y') }}"
                />
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <button
                  type="button"
                  id="filter_button"
                  class="btn btn-success"
                >
                  Filter
                </button>
              </div>
            </div>
          </div>
          <hr />
          <div class="table-responsive">
            <table
              id="tabel-data"
              class="display table table-striped"
              width="100%"
            >
              <thead>
                <tr>
                  <th style="text-align: center; vertical-align: middle">No</th>
                  <th style="text-align: center; vertical-align: middle">
                    No Pendaftaran
                  </th>
                  <th style="text-align: center; vertical-align: middle">
                    Tgl. Daftar
                  </th>
                  <th style="text-align: center; vertical-align: middle">
                    Nomor RM
                  </th>
                  <th style="text-align: center; vertical-align: middle">
                    Nama Pasien
                  </th>
                  <th style="text-align: center; vertical-align: middle">
                    Kelamin
                  </th>
                  <th style="text-align: center; vertical-align: middle">
                    Unit Asal
                  </th>
                  <th style="text-align: center; vertical-align: middle">
                    Total
                  </th>
                  <th style="text-align: center; vertical-align: middle">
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
@endsection @push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
  $(document).ready(function () {
    $("#overlayTable").hide();
    refresh_data();

    $("#btn-topup").on("click", function () {
      location.replace('{{ url("/billing/top-up") }}');
    });

    $("#btn-tagihan").on("click", function () {
      window.open('{{ action("BillingController@checkTagihan") }}', "_blank");
    });

    $("#filter_button").on("click", () => {
      refresh_data();
    });
  });

  function refresh_data() {
    tabel = $("#tabel-data").DataTable({
      destroy: true,
      paginate: true,
      info: true,
      sort: true,
      processing: true,
      serverSide: true,
      order: [[1, "desc"]],
      ajax: {
        headers: {
          "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        url: "{{ url('billing/listdata') }}",
        method: "GET",
        data: {
          tanggal_awal: $("#tanggal_awal").val(),
          tanggal_akhir: $("#tanggal_akhir").val(),
        },
      },
      columns: [
        {
          data: "DT_RowIndex",
          class: "text-center",
          width: "20px",
          orderable: false,
          searchable: false,
        },
        { data: "nomor_pendaftaran", class: "text-center", width: "130px" },
        { data: "datetime", class: "text-center", width: "100px" },
        { data: "no_rm", class: "text-center", width: "100px" },
        { data: "nama" },
        { data: "kelamin" },
        { data: "unit" },
        { data: "grand_total", class: "text-right" },
        {
          data: "action",
          class: "text-center",
          width: "20px",
          orderable: false,
          searchable: false,
        },
      ],
    });
  }
</script>
@endpush
