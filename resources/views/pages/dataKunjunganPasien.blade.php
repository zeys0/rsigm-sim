@extends('layouts.master')

@section('css')
<!-- code css here -->
<style>
    #header-modal {
        background-color: #31CE36;
        color: #fff;
    }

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
                <h2 class="text-white pb-2 fw-bold">Data Kunjungan Pasien</h2>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <div class="row d-flex align-items-end">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tanggal_awal">Tanggal Awal</label>
                                <input type="text" class="form-control tanggal" name="tanggal_awal" id="tanggal_awal" value="{{ date('d-m-Y') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tanggal_akhir">Tanggal Akhir</label>
                                <input type="text" class="form-control tanggal" name="tanggal_akhir" id="tanggal_akhir" value="{{ date('d-m-Y') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="pasien_type">Tipe Pasien</label>
                                <select name="pasien_type" id="pasien_type" class="custom-select">
                                    <option value="all">Semua Pasien</option>
                                    <option value="pasien">Pasien</option>
                                    <option value="pasien_luar">Pasien Luar</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <button type="button" id="filter_button" class="btn btn-success">Filter</button>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="table-responsive">
                        <table id="tabel-data" class="display table table-striped" width="100%">
                            <thead>
                                <tr>
                                    <th style="text-align: center; vertical-align: middle;">No</th>
                                    <th style="text-align: center; vertical-align: middle;">No Pendaftaran</th>
                                    <th style="text-align: center; vertical-align: middle;">Tanggal</th>
                                    <th style="text-align: center; vertical-align: middle;">Tipe</th>
                                    <th style="text-align: center; vertical-align: middle;">Nomor RM</th>
                                    <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                                    <th style="text-align: center; vertical-align: middle;">Instalasi</th>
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

<!-- Modal Detail Pasien -->
<div class="modal" id="modal-detail">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div id="header-modal" class="modal-header">
                <h4 class="modal-title" id="modal-title">Data Pasien Detail</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body" id="modal-body">
                <div class="row mb-5">
                    <div class="col-md-6 col-12">
                        <span class="no-rm"></span><br>
                        <span class="tanggal-pendaftaran"></span><br>
                        <span class="nomor-pendaftaran"></span><br>
                        <span class="nama-pasien"></span><br>
                    </div>
                    <div class="col-md-6 col-12">
                        <span class="umur"></span><br>
                        <span class="kelamin"></span><br>
                        <span class="status-nikah"></span>
                        <br>
                        <span class="telp"></span><br>
                        <span class="alamat"> </span><br>
                    </div>
                </div>

            </div>
            <div class="modal-footer justify-content-between">
            </div>
        </div>
    </div>
</div>

<div class="modal" id="modal-data-pendaftaran">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div id="header-modal" class="modal-header">
                <h4 class="modal-title" id="modal-title">Pendaftaran Online</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body" id="modal-body">
                <div class="row mb-3 ml-2 d-flex align-items-end">
                    <div class="form-group col-2">
                        <label for="tanggal_awal_online">Tanggal awal</label>
                        <input type="text" name="tanggal_awal_online" id="tanggal_awal_online" class="form-control tanggal" autocomplete="off" value="{{ date('d-m-Y') }}">
                    </div>
                    <div class="form-group col-2">
                        <label for="tanggal_akhir_online">Tanggal akhir</label>
                        <input type="text" name="tanggal_akhir_online" id="tanggal_akhir_online" class="form-control input-full tanggal" autocomplete="off" value="{{ date('d-m-Y') }}">
                    </div>
                    <div class="form-group col-2">
                        <button id="btn-filter-online" class="btn btn-success">Filter</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table display table-striped" id="data-pendaftaran-online" width="100%">
                        <thead>
                            <tr>
                                <th style="text-align: center; vertical-align: middle;">No</th>
                                <th style="text-align: center; vertical-align: middle;">No. Pendaftaran</th>
                                <th style="text-align: center; vertical-align: middle;">NIK</th>
                                <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                                <th style="text-align: center; vertical-align: middle;">Unit</th>
                                <th style="text-align: center; vertical-align: middle;">Tanggal Kunjungan</th>
                                <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <div class='btn-group'>
                    <a id="cetakLabelonline" class='btn btn-info' target='_blank'>
                        <i class='icon-printer'> </i>&nbsp;&nbsp;Cetak label
                    </a>
                    <a id="cetakkartuonline" class='btn btn-success' target='_blank'>
                        <i class='icon-printer'> </i>&nbsp;&nbsp;Cetak kartu
                    </a>
                    <a id="cetakformulironline" class='btn btn-warning' target='_blank'>
                        <i class='icon-printer'> </i>&nbsp;&nbsp;Cetak Formulir
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
    var informasiPasien1;
    var informasiPasien2;

    $('.select2').select2();

    $(document).ready(function () {
        refresh_data();
        $('#btn-tambah').on('click', function () {
            location.replace('{{ url("pendaftaran/form") }}');
        });

        $('#tabel-data').on('click', '#btn-edit', function () {
            view_pasien_detail($(this).data('kode'));
        });

        $('#btn-filter-online').on('click', function() {
            data_pendaftaran_online();
        });


        $('#data-pendaftaran-online tbody').on('click', 'tr', function() {
            if($(this).hasClass('bg-info')) {
                $(this).removeClass('bg-info');
            } else {
                var nomorpendaftaran = $(this).find('td:nth-child(2)').html();
                var nik = $(this).find('td:nth-child(3)').html();
                var idpendaftarantemp = $(this).find('button').data('id');
                var idpasientemp = $(this).find('button').data('pasienid');
                $('tr.bg-info').removeClass('bg-info');
                $(this).addClass('bg-info');
                if (idpendaftarantemp && idpasientemp) {
                    $('#cetakLabelonline').show();
                    $('#cetakkartuonline').show();
                    $('#cetakformulironline').show();
                }
                $('#cetakLabelonline').attr('href', '/pendaftaran/cetaklabel/' + idpasientemp + '/temp');
                $('#cetakkartuonline').attr('href', '/pendaftaran/cetakkartu/' + idpasientemp + '/temp');
                $('#cetakformulironline').attr('href', '/pendaftaran/cetakformulir/' + idpendaftarantemp + '/temp');
            }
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
                url: "{{ action('LogRekamMedisController@kunjunganData') }}",
                method: 'POST',
                data: {
                  tanggal_awal: $('#tanggal_awal').val(),
                  tanggal_akhir: $('#tanggal_akhir').val(),
                  pasien_type: $('#pasien_type').val(),
                }
            },
            columns: [
                { data: 'DT_RowIndex',        class: 'text-center', width: '20px', orderable: false, searchable: false },
                { data: 'nomor_pendaftaran',  class: 'text-center', width: '120px' },
                { data: 'tanggal_masuk',      class: 'text-center', width: '140px' },
                { data: 'pasien.nomor_rm',    class: 'text-center', width: '110px' },
                { data: 'pasien.nama'         },
                { data: 'instalasi',          width: '200px',       orderable: false, searchable: false },
                { data: 'action',             class: 'text-center', width: '75px', orderable: false, searchable: false }
            ]
        });
    }

    $('#filter_button').on('click', function() {
        refresh_data();
    })
</script>
@endpush
