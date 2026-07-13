@extends('layouts.master')

@section('css')
<style>
    /* Toggle Switch Custom */
    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 52px;
        height: 26px;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #dc3545;
        transition: .3s;
        border-radius: 26px;
    }

    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .3s;
        border-radius: 50%;
    }

    .toggle-switch input:checked+.toggle-slider {
        background-color: #31CE36;
    }

    .toggle-switch input:checked+.toggle-slider:before {
        transform: translateX(26px);
    }

    .label-status {
        margin-left: 10px;
        font-weight: 600;
        font-size: 14px;
        vertical-align: middle;
    }

    .label-status.aktif {
        color: #31CE36;
    }

    .label-status.nonaktif {
        color: #dc3545;
    }

    /* Badge tabel */
    .badge-status {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        color: white;
        display: inline-block;
    }

    .badge-aktif {
        background-color: #31CE36;
    }

    .badge-nonaktif {
        background-color: #dc3545;
    }
</style>
@endsection

@section('body')
<!-- code body here -->
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Data Sediaan</h2>
                <h5 class="text-white op-7 mb-3"></h5>
            </div>
            <div class="ml-md-auto py-2 py-md-0">
                <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2"
                    style="border: 2px solid white !important; margin-bottom: 10px;">
                    Tambah Data
                </button>
            </div>
        </div>
    </div>
</div>

<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tabel-data" class="display table table-striped" width="100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Sediaan</th>
                                    <th>Nama Sediaan</th>
                                    <th>Deskripsi</th>
                                    <th>Status</th>
                                    <th><i class="icon-grid"></i></th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal" id="modal-detail">
    <div class="modal-dialog">
        <div class="modal-content">
            <div id="header-modal" class="modal-header">
                <h4 class="modal-title" id="modal-title">Data Detail</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-detail" data-parsley-validate method="POST" action="">
                    {{ csrf_field() }}
                    <input type="hidden" name="_method" value="POST" id="ajax-method">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Kode Sediaan</label>
                                <div class="col-md-8 p-0">
                                    <input id="id" name="id" type="hidden">
                                    <input type="text" id="kode_sediaan" name="kode_sediaan"
                                        class="form-control input-full required" placeholder="SEDI001" required
                                        data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Nama Sediaan</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="nama_sediaan" name="nama_sediaan"
                                        class="form-control input-full required" placeholder="Nama Sediaan" required
                                        data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Deskripsi</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="deskripsi" name="deskripsi" class="form-control input-full"
                                        placeholder="Deskripsi">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Status</label>
                                <div class="col-md-8 p-0 d-flex align-items-center">
                                    <label class="toggle-switch mb-0">
                                        <input type="checkbox" id="status_toggle" name="status">
                                        <span class="toggle-slider"></span>
                                    </label>

                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Kembali</button>
                <button id="btn-simpan" type="button" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection('body')

@push('javascript')
<!-- javascript body here -->
<script>
    $(document).ready(function () {
        var tabel = $('#tabel-data').DataTable({
            paginate: true,
            info: true,
            sort: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: "{{ url('admin/sediaan/data') }}",
                method: 'POST',
                error: function(xhr, status, error) {
                    console.error('DataTables error:', error);
                    console.error('Response:', xhr.responseText);
                }
            },
            columns: [
                { data: 'DT_RowIndex', width: '40px', class: 'text-center', orderable: false, searchable: false },
                { data: 'kode_sediaan', },
                { data: 'nama_sediaan', },
                { data: 'deskripsi', },
                { data: 'status_text', },
                { data: 'action', width: '50px', class: 'text-center', name: 'action', orderable: false, searchable: false }
            ]
        });

        $('#btn-tambah').click(function () {
            $('#header-modal').css('background-color', '#31CE36');
            $('#header-modal').css('color', '#fff');
            $('#modal-title').html('Tambah Data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-success');
            $('#form-detail').attr('action', "{{ url('admin/sediaan/store') }}")
            $('#form-detail')[0].reset();
            $('#form-detail').parsley().validate();
            $('#ajax-method').val('POST');
            $('#btn-simpan').attr('disabled', 'disabled');
            $('#status_toggle').prop('checked', false);
            $('#modal-detail').modal('show');
            $('#kode_sediaan').select();
            $('#kode_sediaan').focus();
        });

        $('#tabel-data').on('click', '#btn-ubah', function () {
            $('#header-modal').css('background-color', '#FFAD46');
            $('#header-modal').css('color', '#fff');
            $('#modal-title').html('Edit Data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-warning');
            $('#form-detail').attr('action', '{{ url("admin/sediaan/update") }}');
            $('#form-detail').parsley().validate();
            $('#ajax-method').val('PUT');
            $('#id').val($(this).data('id'));
            $('#kode_sediaan').val($(this).data('kode'));
            $('#nama_sediaan').val($(this).data('nama'));
            $('#deskripsi').val($(this).data('deskripsi'));

            // Set status toggle
            var status = $(this).data('status');
            if (status === 'aktif') {
                $('#status_toggle').prop('checked', true);
            } else {
                $('#status_toggle').prop('checked', false);
            }

            $('#btn-simpan').removeAttr('disabled');
            $('#modal-detail').modal('show');
            $('#kode_sediaan').select();
            $('#kode_sediaan').focus();
        });

        $('#tabel-data').on('click', '#btn-hapus', function () {
            swal({
                title: 'Konfirmasi Hapus Data',
                text: "Apakah anda yakin akan menghapus data ini ?",
                type: 'warning',
                icon: "warning",
                showLoaderOnConfirm: true,
                buttons: {
                    cancel: {
                        visible: true,
                        text: 'Kembali',
                        className: 'btn btn-warning'
                    },
                    confirm: {
                        text: 'Lanjutkan',
                        className: 'btn btn-danger'
                    }
                }
            }).then((Delete) => {
                if (Delete) {
                    $('#overlay').show();
                    $.ajax({
                        type: 'ajax',
                        method: 'DELETE',
                        url: '{{ url("admin/sediaan/delete") }}',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": $(this).data('id')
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
                                title: 'Error',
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
        });

        $('#btn-simpan').on('click', function () {
            if ($('#form-detail').parsley().validate() == true) {
                $('#overlay').show();

                // Set status value based on toggle
                var statusValue = $('#status_toggle').is(':checked') ? 'aktif' : 'nonaktif';

                var formData = $('#form-detail').serializeArray();
                formData.push({ name: 'status', value: statusValue });

                $.ajax({
                    url: $('#form-detail').attr('action'),
                    type: 'POST',
                    data: $.param(formData),
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.status == true) {
                            tabel.ajax.reload();
                            swal({
                                title: response.message,
                                type: 'success',
                                icon: 'success'
                            });
                            $('#form-detail')[0].reset();
                            $('#modal-detail').modal('hide');
                        } else {
                            swal({
                                title: response.message,
                                type: 'error',
                                icon: 'error'
                            });
                        }
                        $('#overlay').hide();
                    },
                    error: function () {
                        swal({
                            title: 'Error',
                            type: 'error',
                            icon: 'error'
                        });
                        $('#overlay').hide();
                    }
                });
            }
        });

        $('#form-detail').on('keyup', function () {
            var kosong = 0;
            $('.required').each(function (i, obj) {
                if ($(this).val() == '') {
                    kosong = kosong + 1;
                }
            });
            if (kosong > 0) {
                $('#btn-simpan').attr('disabled', 'disabled');
            } else {
                $('#btn-simpan').removeAttr('disabled');
            }
        })
    });

</script>

@endpush
