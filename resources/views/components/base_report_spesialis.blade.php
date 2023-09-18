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
                    <div class="row">
                        <div class="col-md-3 col-12">
                            <div class="form-group">
                                <label for="nama" class="form-label" style="text-align: left;">Tanggal Awal</label>
                                <div class="input-icon">
                                    <input id="tanggal_awal" name="tanggal_awal" type="text"
                                        class="form-control tanggal" autocomplete="off" value="01{{ date('-m-Y') }}">
                                    <span class="input-icon-addon">
                                        <i class="icon-calendar"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="nama" class="form-label" style="text-align: left;">Tanggal Akhir</label>
                                <div class="input-icon">
                                    <input id="tanggal_akhir" name="tanggal_akhir" type="text"
                                        class="form-control tanggal" autocomplete="off" value="{{ date('d-m-Y') }}">
                                    <span class="input-icon-addon">
                                        <i class="icon-calendar"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="filter" class="form-label" style="text-align: left;">Filter Pasien</label>
                                <select id="filter_pasien" name="filter_pasien" class="form-control select2">
                                </select>
                            </div>
                            <div class="form-group">
                                <button type="button" id="btn-refresh"
                                    class="btn form-control btn-default btn-border btn-round" onclick="refresh_data();">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                            </div>
                            <div class="form-group">
                                <button type="button" id="btn-refresh"
                                    class="btn form-control btn-success btn-border btn-round" onclick="exportExcel();">
                                    <i class="fas fa-file-excel"></i> Export to Excel
                                </button>
                            </div>
                            <div class="form-group">
                                <button type="button" id="btn-refresh"
                                    class="btn form-control btn-danger btn-border btn-round" onclick="exportPdf();">
                                    <i class="fas fa-file-pdf"></i> Export to Pdf
                                </button>
                            </div>
                        </div>
                        <div class="col-md-9 col-12">
                            <div class="table-responsive">
                                <table id="tabel-data" class="display table table-striped" width="100%">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center; vertical-align: middle;">No</th>
                                            <th style="text-align: center; vertical-align: middle;">Tgl. Pendaftaran</th>
                                            <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                                            <th style="text-align: center; vertical-align: middle;">Nomor RM</th>
                                            <th style="text-align: center; vertical-align: middle;">Umur</th>
                                            <th style="text-align: center; vertical-align: middle;">Jenis Kelamin</th>
                                            <th style="text-align: center; vertical-align: middle;">Cara Pembayaran</th>
                                            <th style="text-align: center; vertical-align: middle;">Kunjungan</th>
                                            <th style="text-align: center; vertical-align: middle;">Diagnosa ICD10</th>
                                            <th style="text-align: center; vertical-align: middle;">Tindakan ICD9</th>
                                            <th style="text-align: center; vertical-align: middle;">Nama Dokter</th>
                                            <th style="text-align: center; vertical-align: middle;"><i
                                                    class="icon-grid"></i></th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>>
@endsection

@push('javascript')
<!-- javascript body here -->
<script type="text/javascript">
    $(document).ready(function () {
        refresh_data();
        $('#filter_pasien').select2({
            minimalInputLength: 3,
            ajax: {
                url: '{{ url("pasien/getPasien") }}',
                dataType: 'json',
                type: 'GET',
                delay: 500,
                data: function (params) {
                    return {
                        q: params.term, // search term
                        page: params.page || 1
                    };
                },
                processResults: function (data, params) {
                    return {
                        results: data
                    }
                },
                cache: true
            },
            placeholder: "Pilih Semua",
            minimumInputLength: 0,
            allowClear: true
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
            order: [
                [1, 'desc']
            ],
            ajax: {
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ $url }}",
                method: 'POST',
                data: {
                    'tanggal_awal': $('#tanggal_awal').val(),
                    'tanggal_akhir': $('#tanggal_akhir').val(),
                    'filter_pasien': $('#filter_pasien').val(),
                    'status_finalisasi': 'All',
                    'unit_id': "{{ $unit_id }}"
                }
            },
            columns: [
                { data: 'DT_RowIndex',                   class: 'text-center', width: '20px', orderable: false, searchable: false },
                { data: 'created_at',                    class: 'text-center', width: '100px' },
                { data: 'pasien.nama' },
                { data: 'pasien.nomor_rm',               class: 'text-center', width: '100px' },
                { data: 'pasien.tanggal_lahir',
                  render: function(data, type, row) {
                      const tgl_lahir = moment(data);
                      const now = new Date(row.pendaftaran.datetime);
                      const umur = now - tgl_lahir;
                      const ageInYears = Math.floor(umur / (365.25 * 24 * 60 * 60 * 1000));
                      return ageInYears + ' Tahun';
                  }
                },
                { data: 'pasien.kelamin' },
                {
                  data: 'billing.pembayaran_jenis',
                  defaultContent: '',
                  class: 'text-center', width: '100px',
                },
                { data: 'pendaftaran.status_pasien' },
                {
                  data: 'get_icd10', render: function(data){
                    return data.map(icd10 => icd10.nama_icd10);
                  },
                  searchable: false
                },
                {
                  data: 'get_icd9', render: function(data){
                    return data.map(icd9 => icd9.nama_icd9);
                  },
                  searchable: false
                },
                { data: 'dokter' },
                { data: 'action',                        class: 'text-center', width: '20px', orderable: false, searchable: false }
            ]
        });
    }

    function exportExcel() {
        var tanggal_awal = $('#tanggal_awal').val();
        var tanggal_akhir = $('#tanggal_akhir').val();
        var filter_pasien = $('#filter_pasien').val();
        if (filter_pasien == null) {
            filter_pasien = '';
        }
        var unit_id = "{{ $unit_id }}";
        var status_finalisasi = 'All';

        window.location = '{{ url("spesialis/excel?") }}' +
            'tanggal_awal=' + tanggal_awal + '&tanggal_akhir=' + tanggal_akhir +
            '&status_finalisasi=' + status_finalisasi + '&filter_pasien=' + filter_pasien + '&unit_id=' +
            unit_id;
    }

    function exportPdf() {
        var tanggal_awal = $('#tanggal_awal').val();
        var tanggal_akhir = $('#tanggal_akhir').val();
        var filter_pasien = $('#filter_pasien').val();
        if (filter_pasien == null) {
            filter_pasien = '';
        }
        var unit_id = "{{ $unit_id }}";
        var status_finalisasi = 'All';

        window.open('{{ url("spesialis/pdf?") }}' +
            'tanggal_awal=' + tanggal_awal + '&tanggal_akhir=' + tanggal_akhir +
            '&status_finalisasi=' + status_finalisasi + '&filter_pasien=' + filter_pasien +
            '&unit_id=' + unit_id + '&_blank');
    }

</script>
@endpush
