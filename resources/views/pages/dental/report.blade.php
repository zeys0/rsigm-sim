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
                <h2 class="text-white pb-2 fw-bold">Laporan Lab Dental</h2>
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
                              <label for="indikator_mutu" class="form-label" style="text-align: left;">Indikator Mutu</label>
                              <select name="indikator_mutu_filter" id="indikator_mutu_filter" class="form-control">
                                <option value="all">Semua</option>
                                <option value="checked">Ter-checklist</option>
                                <option value="unchecked">Tidak Ter-checklist</option>
                              </select>
                            </div>
                            <!-- <div class="form-group">
                                <label for="filter" class="form-label" style="text-align: left;">Filter Pasien</label>
                                <select id="filter_pasien" name="filter_pasien"
                                    class="form-control select2">
                                </select>
                            </div> -->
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
                                <table id="tabel-data" class="display table table-striped">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center; vertical-align: middle; white-space: nowrap;">No</th>
                                            <th style="text-align: center; vertical-align: middle;">Dokter Gigi</th>
                                            <th style="text-align: center; vertical-align: middle;">Pasien</th>
                                            <th style="text-align: center; vertical-align: middle;">Prosesing</th>
                                            <th style="text-align: center; vertical-align: middle;">Keterangan</th>
                                            <th style="text-align: center; vertical-align: middle;">Warna</th>
                                            <th style="text-align: center; vertical-align: middle;">Elemen Gigi</th>
                                            <th style="text-align: center; vertical-align: middle;">RM</th>
                                            <th style="text-align: center; vertical-align: middle; white-space: nowrap;">Masuk</th>
                                            <th style="text-align: center; vertical-align: middle; white-space: nowrap;">Jadi</th>
                                            <th style="text-align: center; vertical-align: middle;">Indikator Mutu</th>
                                            <!-- <th style="text-align: center; vertical-align: middle;">Lab Rekanan</th> -->
                                            <th style="text-align: center; vertical-align: middle;">Harga</th>
                                            <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i></th>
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
                $('#filter_pasien').select2({
                    minimalInputLength: 3,
                    ajax: {
                        url: '{{ url("rawatInap/pasien") }}',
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
                    minimumInputLength: 0,
                    placeholder: "Pilih Semua",
                    allowClear: true

                });

                $('#filter_dokter').select2({
                    ajax: {
                        url: '{{ url("rawatInap/dokter") }}',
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
                  order: [ [1, 'desc'] ],
                  ajax: {
                      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                      url: "{{ action('LogRekamMedisController@kunjunganDataPerUnit') }}",
                      method: 'POST',
                      data: {
                          'unit_id': 6,
                          'tanggal_awal': $('#tanggal_awal').val(),
                          'tanggal_akhir': $('#tanggal_akhir').val(),
                          'status_finalisasi': 'Done',
                          'indikator_mutu_filter': $('#indikator_mutu_filter').val()
                      },
                  },
                  columns: [
                      { data: 'DT_RowIndex', class: 'text-center nowrap', width: '20px', orderable: false, searchable: false },
                      { data: 'dokter_perujuk', class: 'nowrap' },
                      { data: 'nama_pasien', class: 'nowrap' },
                      { data: 'prosesing', class: 'text-center', width: '110px' },
                      { data: 'keterangan', class: 'text-center nowrap', width: '110px' },
                      { data: 'vita', class: 'text-center nowrap', width: '110px' },
                      { data: 'elemen_gigi', class: 'text-center nowrap', width: '110px' },
                      { data: 'no_rm', class: 'text-center nowrap', width: '100px' },
                      { data: 'masuk', class: 'text-center nowrap', width: '150px' },
                      { data: 'jadi', class: 'text-center nowrap', width: 'max-content' },
                      { data: 'indikator_mutu_checklist', class: 'text-center' },
                      { data: 'harga', class: 'text-center nowrap', width: '100px' },
                      { data: 'action', class: 'text-center'}

                  ],
                  "drawCallback": function (settings) {
                    // Here the response
                    var response = settings.json;
                    $('.nowrap').css('white-space', 'nowrap')
                },
              });


            }

            function exportExcel() {
                var tanggal_awal  = $('#tanggal_awal').val();
                var tanggal_akhir = $('#tanggal_akhir').val();
                var status_finalisasi = 'All';
                var nama_laporan = 'oralScreening';

                window.location = '{{ url("logRekamMedis/unit/6/report/toExcel?") }}' +
                'tanggal_awal=' + tanggal_awal + '&tanggal_akhir=' + tanggal_akhir + '&status_finalisasi='
                + status_finalisasi + '&nama_laporan=' + nama_laporan;
            }

            function exportPdf() {
                var tanggal_awal  = $('#tanggal_awal').val();
                var tanggal_akhir = $('#tanggal_akhir').val();

                var status_finalisasi = 'All';
                var nama_laporan = 'labDental';

                window.open ('{{ url("logRekamMedis/print/pdf/logrekamMedis?") }}' +
                'tanggal_awal=' + tanggal_awal + '&tanggal_akhir=' + tanggal_akhir + '&nama_laporan=' + nama_laporan, '_blank');
            }

            function updateIndikatorMutuChecklist(id) {
              const condition = $('#indikator_mutu_check_' + id).is(':checked') ? "on" : "off";
              $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: "{{ action('LogRekamMedisController@updateCheckIndikatorMutu') }}",
                method: 'POST',
                data: {
                  'id': id,
                  'condition': condition
                },
                success: function (data) {
                  swal({
                    title: data.message,
                    type: data.status ? "success" : "error",
                    icon: data.status ? "success" : "error",
                  }).then((Confirm) => {
                    window.location.reload();
                  })
                },
                error: function ($data) {
                  swal({
                    title: "Gagal merubah data indikator mutu",
                    type: "error",
                    icon: "error",
                  })
                }
              })
            }

        </script>
        @endpush
