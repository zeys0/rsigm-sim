@extends('layouts.master')

@section('css')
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
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 mb-5 fw-bold">Data Karyawan</h2>
            </div>
            <div class="ml-md-auto py-md-0">
                <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2"
                    style="border: 2px solid white !important;">
                    <i class="la flaticon-add-user"></i> Tambah Karyawan
                </button>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    @if(session('info'))
    <div class="alert alert-info" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close" onclick="open_modal(this);"><span
                aria-hidden="true">&times;</span></button>
        {{ session('info') }}
    </div>
    @endif
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tabel-data" class="display table table-striped" width="100%">
                            <thead>
                                <tr>
                                    <th style="text-align: center; vertical-align: middle;">No</th>
                                    <th style="text-align: center; vertical-align: middle;">No. Induk</th>
                                    <th style="text-align: center; vertical-align: middle;">Nama</th>
                                    <th style="text-align: center; vertical-align: middle;">Tipe</th>
                                    <th style="text-align: center; vertical-align: middle;">Action</th>
                                    <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i>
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

        $('#btn-tambah').on('click', function () {
            location.replace('{{ route("karyawan.create") }}');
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
            order: [[1, 'ASC']],
            ajax: {
                url: "{{route('karyawan.index')}}",
                type: 'get',
            },
            columns:
                [
                    { data: 'DT_RowIndex', class: 'text-center', width: '20px', orderable: false, searchable: false },
                    { data: 'nomor_induk', class: 'text-center', width: '100px' },
                    { data: 'nama', },
                    { data: 'tipe', class: 'text-center', width: '80px' },
                    {
                        data: null, class: 'text-center', width: '150px',
                        render: function (data) {
                            var button = '<form action="' + data.delete_url + '" method="POST"><a href="' + data.edit_url + '" class="btn btn-sm btn-primary mr-1" role="button" aria-pressed="true">Edit</a><input type="hidden" name="_method" value="delete">{{csrf_field()}}<button type="submit" class="btn btn-sm btn-danger">Delete</button>';
                            return button;
                        }
                    },
                ]
        });
    }
</script>
@endpush
