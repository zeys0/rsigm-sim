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
        display: flex;
        align-items: flex-start;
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
                <h2 class="text-white pb-2 fw-bold">{{ $title }}</h2>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    @if(session('info'))
    <div class="alert alert-info" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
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
                                <!-- Baris filter tanggal -->
                                <tr>
                                    @php
                                        // Hitung jumlah kolom tabel
                                        $totalKolom = 7 + (isset($columns) ? count($columns) : 0);
                                    @endphp
                                    <th colspan="{{ $totalKolom }}">
                                        <div class="d-flex justify-content-start align-items-start flex-wrap">
                                            <div style="width: 160px; margin: 0px 5px;">
                                                <div class="form-group mb-0">
                                                    <label for="tanggal_awal">Tanggal Awal</label>
                                                    <input type="text" class="form-control tanggal form-control-sm"
                                                        name="tanggal_awal" id="tanggal_awal"
                                                        value="{{ date('d-m-Y') }}">
                                                </div>
                                            </div>
                                            <div style="width: 160px; margin: 0px 5px;">
                                                <div class="form-group mb-0">
                                                    <label for="tanggal_akhir">Tanggal Akhir</label>
                                                    <input type="text" class="form-control tanggal form-control-sm"
                                                        name="tanggal_akhir" id="tanggal_akhir"
                                                        value="{{ date('d-m-Y') }}">
                                                </div>
                                            </div>
                                            <div class="form-group mb-0" style="margin-left: 5px; margin-top:22px;">
                                                <button type="button" id="filter_button"
                                                    class="btn btn-success btn-sm">Filter</button>
                                            </div>
                                            <div class="form-group mb-0" style="margin-left: 5px; margin-top:22px;">
                                                <button type="button" id="reset_button"
                                                    class="btn btn-secondary btn-sm">Reset</button>
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <!-- Baris header tabel -->
                                <tr>
                                    <th style="text-align: center; vertical-align: middle;">No</th>
                                    <th style="text-align: center; vertical-align: middle;">No Pendaftaran</th>
                                    <th style="text-align: center; vertical-align: middle;">Tgl. Daftar</th>
                                    <th style="text-align: center; vertical-align: middle;">Nomor RM</th>
                                    <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                                    <th style="text-align: center; vertical-align: middle;">Kelamin</th>
                                    @if(@isset($columns))
                                        @foreach($columns as $column)
                                            <th style="text-align: center; vertical-align: middle;">{{ $column }}</th>
                                        @endforeach
                                    @endif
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
<script type="text/javascript">
    $(document).ready(function () {
        refresh_data();

        // klik tombol filter
        $('#filter_button').on('click', function () {
            refresh_data();
        });

        // klik tombol reset
        $('#reset_button').on('click', function () {
            $('#tanggal_awal').val('');
            $('#tanggal_akhir').val('');
            refresh_data();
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
                url: "{{ $url }}",
                method: 'POST',
                data: {
                    'status_finalisasi': 'Ready',
                    @if(!empty($unit_id))
                        'unit_id': "{{$unit_id}}",
                    @endif
                    'tanggal_awal': $('#tanggal_awal').val(),
                    'tanggal_akhir': $('#tanggal_akhir').val()
                }
            },
            columns: [
                { data: 'DT_RowIndex', class: 'text-center', width: '20px', orderable: false, searchable: false },
                { data: 'pendaftaran.nomor_pendaftaran', class: 'text-center', width: '130px' },
                { data: 'created_at', class: 'text-center', width: '100px' },
                { data: 'pasien.nomor_rm', class: 'text-center', width: '100px' },
                { data: 'pasien.nama' },
                { data: 'pasien.kelamin' },
                @if(@isset($datas))
                  @foreach($datas as $data)
                    { data: '{{ $data }}' },
                  @endforeach
                @endif
                { data: 'action', class: 'text-center', width: '20px', orderable: false, searchable: false }
            ],
            columnDefs: [
                { targets: 5, visible: '{{ $title }}' != 'Antrian Klinik Integrasi' }
            ]
        });
    }
</script>
@endpush
www