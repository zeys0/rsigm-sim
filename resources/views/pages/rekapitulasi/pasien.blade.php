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
                <h2 class="text-white pb-2 fw-bold">Rekapitulasi Pasien</h2>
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
                            <div style="display: flex; align-items: center;">
                              <div>
                                <div class="form-group">
                                  <span style="font-size: 10px; font-weight: 600;">Minimal Umur</span>
                                  <input id="minimal_umur" type="number" class="form-control">
                                </div>
                              </div>
                              <div>
                                <div class="form-group">
                                  <span style="font-size: 10px; font-weight: 600;">Maksimal Umur</span>
                                  <input id="maksimal_umur" type="number" class="form-control">
                                </div>
                              </div>
                            </div>
                            <div class="form-group">
                              <label for="gender">Gender</label>
                              <select class="form-control" name="gender" id="gender">
                                <option value="">-</option>
                                <option value="Laki-laki">Laki-Laki</option>
                                <option value="Perempuan">Perempuan</option>
                              </select>
                            </div>
                            <div class="form-group">
                              <label for="diagnosa">Diagnosa</label>
                              <select class="form-control" name="diagnosa" id="diagnosa">
                                <option value="">-</option>
                                @foreach ($diagnosa as $d)
                                 <option value="{{ $d->id }}">{{ $d->diagnosa }}</option>
                                @endforeach
                              </select>
                            </div>
                            <div class="form-group">
                              <label for="terapi">Terapi</label>
                              <select class="form-control" name="terapi" id="terapi">
                                <option value="">-</option>
                                @foreach ($terapi as $t)
                                 <option value="{{ $t->id }}">{{ $t->tindakan }}</option>
                                @endforeach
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
                        </div>
                        <div class="col-md-9 col-12">
                            <div class="text-right">

                            </div>
                            <div class="table-responsive">
                                <table id="tabel-data" class="display table table-striped" style="width: 100%">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center; vertical-align: middle; white-space: nowrap;">No</th>
                                            <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                                            <th style="text-align: center; vertical-align: middle;">Umur</th>
                                            <th style="text-align: center; vertical-align: middle;">Gender</th>
                                            <th style="text-align: center; vertical-align: middle;">Diagnosa</th>
                                            <th style="text-align: center; vertical-align: middle;">Terapi</th>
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
            });

            function refresh_data() {
              tabel = $('#tabel-data').DataTable({
                  destroy: true,
                  paginate: true,
                  info: true,
                  sort: true,
                  processing: true,
                  serverSide: true,
                  order: [ [1, 'asc'] ],
                  ajax: {
                      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                      url: "{{ action('RekapitulasiController@dataRekapPasien') }}",
                      method: 'POST',
                      data: {
                          'tanggal_awal': $('#tanggal_awal').val(),
                          'tanggal_akhir': $('#tanggal_akhir').val(),
                          'minimal_umur': $('#minimal_umur').val(),
                          'maksimal_umur': $('#maksimal_umur').val(),
                          'gender': $('#gender').val(),
                          'diagnosa': $('#diagnosa').val(),
                          'terapi': $('#terapi').val(),
                      },
                  },
                  columns: [
                      { data: 'DT_RowIndex', class: 'text-center nowrap', width: '20px', orderable: false, searchable: false },
                      { data: 'nama', class: 'nowrap' },
                      { data: 'umur', class: 'text-center nowrap' },
                      { data: 'kelamin', class: 'text-center nowrap', width: '160px' },
                      { data: 'diagnosa', class: 'text-center nowrap', width: '110px' },
                      { data: 'tindakan', class: 'text-center nowrap', width: '110px' }

                  ],
                  "drawCallback": function (settings) {
                    $('.nowrap').css('white-space', 'nowrap')
                },
              });
            }

            function exportExcel() {
                var tanggal_awal  = $('#tanggal_awal').val();
                var tanggal_akhir = $('#tanggal_akhir').val();
                var minimal_umur = $('#minimal_umur').val();
                var maksimal_umur = $('#maksimal_umur').val();
                var gender = $('#gender').val();
                var diagnosa = $('#diagnosa').val();
                var terapi = $('#terapi').val();


                window.location = '{{ url("rekapitulasi/pasien/to-excel?") }}' +
                'tanggal_awal=' + tanggal_awal + '&tanggal_akhir=' + tanggal_akhir + '&minimal_umur='
                + minimal_umur + '&maksimal_umur=' + maksimal_umur + '&gender=' + gender + '&diagnosa=' + diagnosa + '&terapi=' + terapi;
            }

        </script>
        @endpush
