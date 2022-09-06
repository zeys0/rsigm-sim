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
@endsection @section('body')
<div class="panel-header bg-primary-gradient">
  <div class="page-inner py-5">
    <div
      class="d-flex align-items-left align-items-md-center flex-column flex-md-row"
    >
      <div>
        <h2 class="text-white pb-2 fw-bold">Data Referensi Kamar</h2>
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
            <table
              id="tabel-data"
              class="display table table-striped"
              width="100%"
            >
              <thead>
                <tr>
                  <th style="text-align: center; vertical-align: middle">No</th>
                  <th style="text-align: center; vertical-align: middle">
                    Kode kelas
                  </th>
                  <th style="text-align: center; vertical-align: middle">
                    Nama Kelas
                  </th>                 
                  <th style="text-align: center; vertical-align: middle">
                    <!-- <i class="icon-grid"></i> -->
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

<div
  class="flashdata-success"
  data-flashdata="{{Session::get('success')}}"
></div>
<div class="flashdata-failed" data-flashdata="{{Session::get('failed')}}"></div>
@endsection @push('javascript')
<script type="text/javascript">
  $(document).ready(function () {
    var tabel = $("#tabel-data").DataTable({
      destroy: true,
      paginate: true,
      info: true,
      sort: true,
      processing: true,
      serverSide: true,
      searchDelay: 300,
      order: [],
      ajax: {
     
        url: "{{ url('/aplicares/dataRefAplicares') }}",
        method: "get",
      },
      columns: [
        {
          data: "DT_RowIndex",
          class: "text-center",
          width: "20px",
          orderable: false,
          searchable: false,
        },

        { data: "namakelas", name: "namakelas" },
        { data: "kodekelas", name: "kodekelas" },

        // {
        //   data: "action",
        //   class: "text-center",
        //   width: "20px",
        //   orderable: false,
        //   searchable: false,
        // },
      ],
    });
  });
</script>

<script>
  const flashDataSuccess = $(".flashdata-success").data("flashdata");
  const flashDataFailed = $(".flashdata-failed").data("flashdata");
  if (flashDataSuccess) {
    swal({
      title: flashDataSuccess,
      type: "success",
      icon: "success",
    });
  }
  if (flashDataFailed) {
    swal({
      title: flashDataFailed,
      type: "error",
      icon: "error",
    });
  }
</script>
@endpush
