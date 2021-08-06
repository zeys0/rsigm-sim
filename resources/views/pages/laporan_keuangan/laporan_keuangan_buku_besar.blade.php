@extends('layouts.master')

@section('css')
    <!-- code css here -->
    <style>
        .nav-pills.nav-secondary .nav-link.active {
            background: #28a745;
            border: 1px solid #28a745;
        }

        .form-check, .form-group {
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
                    <h2 class="text-white pb-2 fw-bold">Laporan Buku Besar</h2>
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
                        <div class="row">
                            <div class="col-2">
                                <div class="form-group">
                                    <label for="nama" class="form-label" style="text-align: left;">Tanggal Awal</label>
                                    <div class="input-icon">
                                        <input id="tanggal_awal" name="tanggal_awal" type="text" class="form-control tanggal" autocomplete="off" value="01{{ date('-m-Y') }}">
                                        <span class="input-icon-addon">
                                            <i class="icon-calendar"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="form-group">
                                    <label for="nama" class="form-label" style="text-align: left;">Tanggal Akhir</label>
                                    <div class="input-icon">
                                        <input id="tanggal_akhir" name="tanggal_akhir" type="text" class="form-control tanggal" autocomplete="off" value="{{ date('d-m-Y') }}">
                                        <span class="input-icon-addon">
                                            <i class="icon-calendar"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group">
                                    <label for="unit_id" class="form-label" style="text-align: left;">Poli/Unit</label>
                                    @include('components.forms.selects.unit', ['name' => 'unit_id', 'value' => ''])
                                </div>
                            </div>
                            <div class="col-5" style="padding-top: 30px;">
                                <button type="button" id="btn-refresh" class="btn btn-default btn-border btn-round" onclick="refresh_data();">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                                <button type="button" id="btn-refresh" class="btn btn-success btn-border btn-round" onclick="exportExcel();">
                                    <i class="fas fa-file-excel"></i> Excel
                                </button>
                                <button type="button" id="btn-refresh" class="btn btn-danger btn-border btn-round" onclick="exportPdf();">
                                    <i class="fas fa-file-pdf"></i> Pdf
                                </button>
                            </div>
                            <div class="col-12">
                                <hr>
                            </div>
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table id="tabel-data" class="display table table-striped" width="100%">
                                        <thead>
                                            <tr>
                                                <th style="text-align: center !important; vertical-align: middle !important;">No</th>
                                                <th style="text-align: center !important; vertical-align: middle !important;">Tanggal</th>
                                                <th style="text-align: center !important; vertical-align: middle !important;">Profit Center</th>
                                                <th style="text-align: center !important; vertical-align: middle !important;">No.RM</th>
                                                <th style="text-align: center !important; vertical-align: middle !important;">Pasien</th>
                                                <th style="text-align: center !important; vertical-align: middle !important;">Dokter</th>
                                                <th style="text-align: center !important; vertical-align: middle !important;">Kode</th>
                                                <th style="text-align: center !important; vertical-align: middle !important;">Tindakan</th>
                                                <th style="text-align: center !important; vertical-align: middle !important;">Harga Jual</th>
                                                <th style="text-align: center !important; vertical-align: middle !important;">Laba</th>
                                                <th style="text-align: center !important; vertical-align: middle !important;">Jasa Medis</th>
                                                <th style="text-align: center !important; vertical-align: middle !important;">Tarif</th>
                                                <th style="text-align: center !important; vertical-align: middle !important;">Pembulatan</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                        <tfoot>
                                            <th colspan="8" style="text-align: center; vertical-align: middle; background-color: #d6d6d6;">GrandTotal</th>
                                            <th style="text-align: right; vertical-align: middle; background-color: #d6d6d6;">0</th>
                                            <th style="text-align: right; vertical-align: middle; background-color: #d6d6d6;">0</th>
                                            <th style="text-align: right; vertical-align: middle; background-color: #d6d6d6;">0</th>
                                            <th style="text-align: right; vertical-align: middle; background-color: #d6d6d6;">0</th>
                                            <th style="text-align: right; vertical-align: middle; background-color: #d6d6d6;">0</th>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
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
            @if($tanggalAwal != null && $tanggalAkhir != null)
                $('#tanggal_awal').val("{{ $tanggalAwal }}");
                $('#tanggal_akhir').val("{{ $tanggalAkhir }}");
            @endif
            refresh_data();
            $('.select2').select2({
                placeholder: '-- Tampil semua --',
                minimumInputLength: 0,
                allowClear: true
            });
        });

        function refresh_data() {
            tabel = $('#tabel-data').DataTable({
                destroy:    true,
                paginate:   true,
                info:       true,
                sort:       true, 
                processing: true,
                serverSide: true,
                order:      [],
                ajax: {
                    headers:  {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url:      "{{ url('/laporanKeuangan/bukuBesar/data') }}",
                    method:   'POST', 
                    data:     {
                        'tanggal_awal' : $('#tanggal_awal').val(),
                        'tanggal_akhir': $('#tanggal_akhir').val(),
                        'unit_id'      : $('#unit_id').val()
                    }
                },
                columns: [
                    { data: 'DT_RowIndex',  class: 'text-center', width: '20px', orderable: false, searchable: false },
                    { data: 'tanggal',      class: 'text-center', width: '100px' },
                    { data: 'unit'          },
                    { data: 'nomor_rm',     class: 'text-center', width: '120px', render: function (data, type, row) {
                            if (typeof row.pasien_type !== 'undefined') {
                                if (row.pasien_type == 'pasien') {
                                    return row.nomor_rm;
                                } else {
                                    return "Pasien Luar";
                                }
                            } else {
                                return row.nomor_rm;
                            }
                        }
                    },
                    { data: 'nama_pasien', render: function (data, type, row) {
                            if (typeof row.pasien_type !== 'undefined') {
                                if (row.pasien_type == 'pasien') {
                                    return row.nama_pasien;
                                } else {
                                    return row.nama_pasien_luar;
                                }
                            } else {
                                return row.nama_pasien;
                            }
                        }
                    },
                    { data: 'dokter'        },
                    { data: 'kode_tindakan' },
                    { data: 'nama_tindakan' },
                    { data: 'total_cost',        class: 'text-right', render: $.fn.dataTable.render.number(",", ".", 0) },
                    { data: 'laba2',        class: 'text-right', render: $.fn.dataTable.render.number(",", ".", 0) },
                    { data: 'jasa_medis2',        class: 'text-right', render: $.fn.dataTable.render.number(",", ".", 0) },
                    { data: 'tarif',        class: 'text-right', render: $.fn.dataTable.render.number(",", ".", 0) },
                    { data: 'tarif_pembulatan',        class: 'text-right', render: $.fn.dataTable.render.number(",", ".", 0) }
                ],
                fnInitComplete: function(oSettings, json) {
                    var api = this.api();
                    $(api.column(8).footer()).html(numeral(json.total_sum.sum_total_cost).format());
                    $(api.column(9).footer()).html(numeral(json.total_sum.sum_laba2).format());
                    $(api.column(10).footer()).html(numeral(json.total_sum.sum_jasa_medis2).format());
                    $(api.column(11).footer()).html(numeral(json.total_sum.sum_tarif).format());
                    $(api.column(12).footer()).html(numeral(json.total_sum.sum_tarif_pembulatan).format());
                }
            });
        }

        function exportExcel() {
            var tanggal_awal  = $('#tanggal_awal').val(); 
            var tanggal_akhir = $('#tanggal_akhir').val();
            var unit_id = $('#unit_id').val();
            if (unit_id == null) {
                unit_id = '';
            }
            window.location = '{{ url("laporanKeuangan/bukuBesar/dataExcel?") }}' + 'tanggal_awal=' + tanggal_awal + '&tanggal_akhir=' + tanggal_akhir + '&unit_id=' + unit_id;
        }

        function exportPdf() {
            var tanggal_awal  = $('#tanggal_awal').val();
            var tanggal_akhir = $('#tanggal_akhir').val();
            
            var unit_id = $('#unit_id').val();
            if (unit_id == null) {
                unit_id = '';
            }
            
            var status_finalisasi = 'All';

            window.open ('{{ url("laporanKeuangan/bukuBesar/dataPdf?") }}' +  
            'tanggal_awal=' + tanggal_awal + '&tanggal_akhir=' + tanggal_akhir + '&status_finalisasi=' + status_finalisasi + '&unit_id=' + unit_id);
        }
    </script>
@endpush
