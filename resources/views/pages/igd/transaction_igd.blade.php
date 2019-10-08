@extends('layouts.master_a')

@section('css')
<link href="https://unpkg.com/bootstrap-datepicker@1.9.0/dist/css/bootstrap-datepicker3.min.css" rel="stylesheet">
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
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Poli IGD</h2>
                <h5 class="text-white op-7 mb-3">Transaksi Poli IGD</h5>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    @if(session('info'))
    <div class="alert alert-success" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                aria-hidden="true">&times;</span></button>
        {{ session('info') }}
    </div>
    @endif
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <div class="form-group col-md-2 float-left">
                        <label for="nama" class="form-label" style="text-align: left;">Tanggal Awal</label>
                        <div class="input-icon">
                            <input id="tanggal_awal" name="tanggal_awal" type="text" class="form-control tanggal"
                                autocomplete="off" value="{{ date('d-m-Y') }}">
                            <span class="input-icon-addon">
                                <i class="icon-calendar"></i>
                            </span>
                        </div>
                    </div>
                    <div class="form-group col-md-2 float-left">
                        <label for="nama" class="form-label" style="text-align: left;">Tanggal Akhir</label>
                        <div class="input-icon">
                            <input id="tanggal_akhir" name="tanggal_akhir" type="text" class="form-control tanggal"
                                autocomplete="off" value="{{ date('d-m-Y') }}">
                            <span class="input-icon-addon">
                                <i class="icon-calendar"></i>
                            </span>
                        </div>
                    </div>
                    <div class="form-group col-md-2 float-left">
                        <button type="button" id="btn-refresh" class="btn btn-default btn-border btn-round"
                            style="margin-top: 29px; height: 42px !important;" onclick="refresh_data();">
                            <i class="icon-refresh"></i> Filter
                        </button>
                    </div>
                    <div class="table-responsive" style="padding-top: 10px;">
                        <table id="tabel-data" class="display table table-striped" width="100%">
                            <thead>
                                <tr>
                                    <th style="text-align: center; vertical-align: middle;">No</th>
                                    <th style="text-align: center; vertical-align: middle;">No. RM</th>
                                    <th style="text-align: center; vertical-align: middle;">Pasien</th>
                                    <th style="text-align: center; vertical-align: middle;">Tgl. Kunjungan</th>
                                    <th style="text-align: center; vertical-align: middle;">Tipe</th>
                                    <th style="text-align: center; vertical-align: middle;">Keluhan Utama</th>
                                    <th style="text-align: center; vertical-align: middle;">Dokter</th>
                                    <th style="text-align: center; vertical-align: middle;">Status</th>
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

        $('#tanggal_awal').datepicker({
            format: "dd-mm-yyyy",
            autoclose: true,
            orientation: "bottom"
        });
        $('#tanggal_akhir').datepicker({
            format: "dd-mm-yyyy",
            autoclose: true,
            orientation: "bottom"
        });

        $('#tabel-data').on('click', '#btn-edit', function () {
            var url = '{{ url("igd/dataDetailIgd?id=") }}' + $(this).data('kode');
            window.location.href = url;
        });

        // $('#tabel-data').on('click', '#btn-edit', function () {
        //     var url = '{{ url("pendaftaran/pendaftaranDetailPasien?id=") }}' + $(this).data('kode');
        //     window.location.href = url;
        // });
    });

    function refresh_data() {
        tabel = $('#tabel-data').DataTable({
            destroy: true,
            paginate: true,
            info: true,
            sort: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: "igd/store",
                method: 'POST',
                data: {
                    'tanggal_awal': $('#tanggal_awal').val(),
                    'tanggal_akhir': $('#tanggal_akhir').val(),
                    'igd_type': ''
                }
            },
            columns: [
                { data: 'DT_RowIndex', class: 'text-center', width: '30px', orderable: false, searchable: false },
                { data: 'pasien.nomor_rm', class: 'text-center' },
                { data: 'pasien.nama', },
                {
                    data: 'datetime', class: 'text-center', render: function (data) {
                        return create_tanggal_indo(data);
                    }
                },
                { data: 'igd_type', class: 'text-center' },
                { data: 'keluhan_utama' },
                { data: 'nama_dokter' },
                { data: 'status_igd', class: 'text-center' },
                { data: 'action', class: 'text-center', width: '30px', orderable: false, searchable: false }
            ]
        });
    };
</script>
@endpush
