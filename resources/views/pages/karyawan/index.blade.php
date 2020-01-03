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

<div class="modal fade" id="modal-karyawan" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="tambahTaskLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Karyawan Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <span id="form-hasil"></span>
                <form method="post" id="form-karyawan" class="form-horizontal">
                    @csrf
                    <div class="form-group">
                        <label for="nomor_induk" class="control-label"><strong>Nomor
                                Induk</strong></label>
                        <input id="nomor_induk" name="nomor_induk" class="form-control form-control-sm m-input"
                            type="text" placeholder="Nomor Induk" required>
                        <span class="help-block text-danger">{{ $errors->first('nomor_induk') }}</span>
                    </div>
                    <div class="form-group">
                        <label for="nama"><b>Karyawan</b></label>
                        <input type="text" class="form-control" id="nama" name="nama"
                            placeholder="Masukan Nama Karyawan" required>
                    </div>
                    <div class="form-group">
                        <label for="tipe" class="control-label"><strong>Karyawan</strong></label>
                        <select name="tipe" id="tipe" class="form-control" required>
                            <option value="">Pilih Tipe</option>
                            <option id="opsi-karyawan" value="Karyawan">Karyawan</option>
                            <option id="opsi-dokter" value="Dokter">Dokter</option>
                        </select>
                        <span class="help-block text-danger">{{ $errors->first('tipe') }}</span>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="action" id="action" value="Add" />
                        <input type="hidden" name="hidden_id" id="hidden_id" />
                        <input type="submit" class="btn btn-danger btn-md" data-dismiss="modal" value="Batal">
                        <button type="submit" name="action_button btn-md" id="action_button" class="btn btn-primary"
                            value="Tambah">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="confirmModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Konfirmasi</h2>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <h5>Apakah yakin ingin menghapus data?</h5>
            </div>
            <div class="modal-footer">
                <button type="button" name="ok_button" id="ok_button" class="btn btn-danger">Hapus</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
    $(document).ready(function () {

        $('#tabel-data').DataTable({
            processing: true,
            serverSide: true,
            pagination: true,
            destroy: true,
            ajax: {
                url: "{{ route('karyawan.index') }}",
            },
            columns: [
                { data: 'DT_RowIndex', class: 'text-center', width: '20px', orderable: false, searchable: false },
                { data: 'nomor_induk', class: 'text-center', width: '100px' },
                { data: 'nama', },
                { data: 'tipe', class: 'text-center', width: '80px' },
                {
                    data: 'action',
                    class: 'text-center',
                    name: 'action',
                    width: '100px',
                    orderable: false,
                    searchable: false
                }
            ]
        });

        $('#btn-tambah').click(function () {
            $('.modal-title').text('Menambah Karyawan Baru');
            $('#action_button').text('Tambah').removeClass('is-loading');
            $('#action').val('Add');
            $('#form-hasil').html('');
            $('#modal-karyawan').modal('show');
        });

        $('#form-karyawan').on('submit', function (event) {
            event.preventDefault();
            var action_url = '';

            if ($('#action').val() == 'Add') {
                $('#action_button').addClass('is-loading');
                action_url = "{{ route('karyawan.store') }}";
            }

            if ($('#action').val() == 'Edit') {
                $('#action_button').addClass('is-loading');
                action_url = "{{ route('karyawan.update') }}";
            }

            $.ajax({
                url: action_url,
                method: "POST",
                data: $(this).serialize(),
                dataType: "json",
                success: function (response) {
                    var html = '';
                    if (response.errors) {
                        html = '<div class="alert alert-danger">';
                        for (var count = 0; count < response.errors.length; count++) {
                            html += '<p>' + response.errors[count] + '</p>';
                        }
                        html += '</div>';
                    }
                    if (response.success) {
                        $('#modal-karyawan').modal('hide');
                        swal(response.success, {
                            icon: "success",
                            buttons: {
                                confirm: {
                                    className: 'btn btn-success'
                                }
                            },
                        });
                        $('#form-karyawan')[0].reset();
                        $('#tabel-data').DataTable().ajax.reload();
                    }
                }
            });
        });

        $(document).on('click', '.edit', function () {
            var id = $(this).attr('id');
            $('#form-hasil').html('');
            $.ajax({
                url: "/admin/karyawan/" + id + "/edit",
                dataType: "json",
                success: function (data) {
                    $('#nomor_induk').val(data.result.nomor_induk);
                    $('#nama').val(data.result.nama);
                    if (data.result.tipe === 'Karyawan') {
                        $('#opsi-karyawan').prop('selected', true);
                    } else {
                        $('#opsi-dokter').prop('selected', true);
                    }
                    $('#hidden_id').val(id);
                    $('.modal-title').text('Sunting karyawan');
                    $('#action_button').text('Simpan').removeClass('is-loading');
                    $('#action').val('Edit');
                    $('#modal-karyawan').modal('show');
                }
            })
        });

        var karyawan_id;

        $(document).on('click', '.delete', function () {
            karyawan_id = $(this).attr('id');
            swal({
                title: 'Apakah kamu Yakin?',
                text: "Anda akan menghapus karyawan!",
                type: 'warning',
                buttons: {
                    cancel: {
                        visible: true,
                        text: 'Batal',
                        className: 'btn btn-danger'
                    },
                    confirm: {
                        text: 'Hapus',
                        className: 'btn btn-success'
                    }
                }
            }).then((willDelete) => {
                if (willDelete) {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        type: "DELETE",
                        url: "{{ route('karyawan.index') }}" + "/" + karyawan_id,
                        dataType: "JSON",
                        success: function (response) {
                            setTimeout(function () {
                                swal(response.success, "klik tombol ok!", {
                                    icon: "success",
                                    buttons: {
                                        confirm: {
                                            className: 'btn btn-success'
                                        }
                                    },
                                });
                                $('#tabel-data').DataTable().ajax.reload();
                            }, 2000);
                        }
                    });
                } else {
                    swal("Karyawan batal dihapus!", {
                        buttons: {
                            confirm: {
                                className: 'btn btn-success'
                            }
                        }
                    });
                }
            });
        });
    });
</script>
@endpush
