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
                <h2 class="text-white pb-2 fw-bold">Data Kunjungan Pasien BPJS</h2>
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
                        <div class="col-md-3" style="display: none;">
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
                                    <th style="text-align: center; vertical-align: middle;">No. Pendaftaran</th>
                                    <th style="text-align: center; vertical-align: middle;">No. RM</th>
                                    <th style="text-align: center; vertical-align: middle;">Tanggal</th>
                                    <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                                    <th style="text-align: center; vertical-align: middle;">No. Rujukan</th>
                                    <th style="text-align: center; vertical-align: middle;">No. SEP</th>
                                    <th style="text-align: center; vertical-align: middle;">Poli Rujukan</th>
                                    <th style="text-align: center; vertical-align: middle;">Diagnosa</th>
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

        $('#filter_button').on('click', function() {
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
            order: [
                [1, 'desc']
            ],
            ajax: {
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ action('BpjsVclaimController@kunjungan') }}",
                method: 'POST',
                data: {
                    tanggal_awal: $('#tanggal_awal').val(),
                    tanggal_akhir: $('#tanggal_akhir').val()
                }
            },
            columns: [
                { data: 'DT_RowIndex', class: 'text-center', width: '20px', orderable: false, searchable: false },
                { data: 'pendaftaran.nomor_pendaftaran', class: 'text-center', width: '120px', orderable: false, searchable: false },
                { data: 'pendaftaran.pasien.nomor_rm', class: 'text-center', width: '110px' },
                { data: 'pendaftaran.tanggal', class: 'text-center', width: '140px' },
                { data: 'pendaftaran.pasien.nama' },
                { data: 'noRujukan' },
                { data: 'noSep' },
                { data: 'poli' },
                { data: 'diagnosa' },
                { data: 'action', class: 'text-center', width: '20px', orderable: false, searchable: false }
            ]
        });
    };

    function hapus_data(idPendaftaran) {
        swal({
            title: 'Hapus Data Kunjungan',
            text: "Apakah anda yakin akan menghapus data ini ?",
            type: 'warning',
            icon: "warning",
            showLoaderOnConfirm: true,
            buttons: {
                cancel: {
                    visible: true,
                    text: 'Batal',
                    className: 'btn btn-warning'
                },
                confirm: {
                    text: 'Hapus',
                    className: 'btn btn-danger'
                }
            }
        }).then((Delete) => {
            if (Delete) {
                $('#overlay').show();
                $.ajax({
                    type: 'ajax',
                    method: 'post',
                    url: '{{ action("KunjunganController@delete") }}',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "id": idPendaftaran
                    },
                    async: true,
                    dataType: 'json',
                    success: function (response) {
                        tabel.ajax.reload();
                        swal({
                            title: response.message,
                            type: 'success',
                            icon: 'success'
                        });
                        $('#overlay').hide();
                    },
                    error: function () {
                        tabel.ajax.reload();
                        swal({
                            title: response.message,
                            type: 'error',
                            icon: 'error'
                        });
                        $('#overlay').hide();
                    }
                });
            } else {
                swal.close();
            }
        });
    }
</script>
@endpush
