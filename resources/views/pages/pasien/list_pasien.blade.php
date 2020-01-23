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
                <h2 class="text-white pb-2 fw-bold">Data Pasien</h2>
                <h5 class="text-white op-7 mb-3">
                    Penambahan data pasien hanya bisa melalui menu pendaftaran
                </h5>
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
                                    <th
                                        style="text-align: center; vertical-align: middle;"
                                    >
                                        No
                                    </th>
                                    <th
                                        style="text-align: center; vertical-align: middle;"
                                    >
                                        No RM
                                    </th>
                                    <th
                                        style="text-align: center; vertical-align: middle;"
                                    >
                                        Nama Pasien
                                    </th>
                                    <th
                                        style="text-align: center; vertical-align: middle;"
                                    >
                                        Alamat Lengkap
                                    </th>
                                    <th
                                        style="text-align: center; vertical-align: middle;"
                                    >
                                        Kelamin
                                    </th>
                                    <th
                                        style="text-align: center; vertical-align: middle;"
                                    >
                                        Usia
                                    </th>
                                    <th
                                        style="text-align: center; vertical-align: middle;"
                                    >
                                        Alergi
                                    </th>
                                    <th
                                        style="text-align: center; vertical-align: middle;"
                                    >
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

<div
    class="flashdata-success"
    data-flashdata="{{Session::get('success')}}"
></div>
<div class="flashdata-failed" data-flashdata="{{Session::get('failed')}}"></div>
@endsection @push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
    $(".select2").select2();

    $(document).ready(function() {
        refresh_data();
    });

    function refresh_data() {
        var tabel = $("#tabel-data").DataTable({
            destroy: true,
            paginate: true,
            info: true,
            sort: true,
            processing: true,
            serverSide: true,
            order: [[1, "desc"]],
            ajax: {
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                },
                url: "{{ route('pasien.dataPasien') }}",
                method: "POST"
            },
            columns: [
                {
                    data: "DT_RowIndex",
                    class: "text-center",
                    width: "20px",
                    orderable: false,
                    searchable: false
                },
                {
                    data: "nomor_rm",
                    class: "text-center",
                    width: "110px"
                },
                {
                    data: "nama"
                },
                {
                    data: "alamat"
                },
                {
                    data: "kelamin"
                },
                {
                    data: null,
                    class: "text-center",
                    render: function(data, type, row) {
                        var today = new Date();
                        tglLahir = new Date(row.tanggal_lahir);
                        var age = Math.floor(
                            (today - tglLahir) / (365.25 * 24 * 60 * 60 * 1000)
                        );
                        return age;
                    }
                },
                {
                    data: "alergi"
                },
                {
                    data: "action",
                    class: "text-center",
                    width: "20px",
                    orderable: false,
                    searchable: false
                }
            ]
        });
    }
</script>

<script>
    const flashDataSuccess = $(".flashdata-success").data("flashdata");
    const flashDataFailed = $(".flashdata-failed").data("flashdata");
    if (flashDataSuccess) {
        swal({
            title: flashDataSuccess,
            type: "success",
            icon: "success"
        });
    }
    if (flashDataFailed) {
        swal({
            title: flashDataFailed,
            type: "error",
            icon: "error"
        });
    }
</script>
@endpush
