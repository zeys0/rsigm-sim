@extends('layouts.master')

@section('css')
<!-- code css here -->
@endsection

@section('body')
<!-- code body here -->
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Data Satuan Obat</h2>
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
                                    <th>Kode Satuan</th>
                                    <th>Satuan</th>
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
                                <label class="col-md-4 col-form-label" style="text-align: left;">Kode Satuan</label>
                                <div class="col-md-8 p-0">
                                    <input id="id" name="id" type="hidden">
                                    <input type="text" id="kode_satuan" name="kode_satuan"
                                        class="form-control input-full required" placeholder="Kode Satuan" required
                                        data-parsley-errors-messages-disabled maxlength="50">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Satuan Obat</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="nama_satuan" name="nama_satuan"
                                        class="form-control input-full required" placeholder="Satuan Obat" required
                                        data-parsley-errors-messages-disabled>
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
                url: "{{ url('admin/obat-satuan/data') }}",
                method: 'POST',
            },
            columns: [
                { data: 'DT_RowIndex', width: '40px', class: 'text-center', orderable: false, searchable: false },
                { data: 'kode_satuan', },
                { data: 'nama_satuan', },
                { data: 'action', width: '50px', class: 'text-center', name: 'action', orderable: false, searchable: false }
            ]
        });

        $('#btn-tambah').click(function () {
            $('#header-modal').css('background-color', '#31CE36');
            $('#header-modal').css('color', '#fff');
            $('#modal-title').html('Tambah Data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-success');
            $('#form-detail').attr('action', "{{ url('admin/obat-satuan/store') }}")
            $('#form-detail')[0].reset();
            $('#form-detail').parsley().validate();
            $('#ajax-method').val('POST');
            $('#btn-simpan').attr('disabled', 'disabled');
            $('#modal-detail').modal('show');
            $('#kode_satuan').focus();
        });

        $('#tabel-data').on('click', '#btn-ubah', function () {
            $('#header-modal').css('background-color', '#FFAD46');
            $('#header-modal').css('color', '#fff');
            $('#modal-title').html('Edit Data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-warning');
            $('#form-detail').attr('action', '{{ url("admin/obat-satuan/update") }}' + '/' + $(this).data('id'));
            $('#form-detail').parsley().validate();
            $('#ajax-method').val('PUT');
            $('#id').val($(this).data('id'));
            $('#kode_satuan').val($(this).data('kode'));
            $('#nama_satuan').val($(this).data('nama'));
            $('#btn-simpan').removeAttr('disabled');
            $('#modal-detail').modal('show');
            $('#kode_satuan').select();
            $('#kode_satuan').focus();
        });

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

        $('#tabel-data').on('click', '#btn-hapus', function () {
            swal({
                title: 'Hapus data',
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
                        method: 'DELETE',
                        url: '{{ url("admin/obat-satuan/delete") }}' + '/' + $(this).data('id'),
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
        });

        $('#btn-simpan').on('click', function () {
            if ($('#form-detail').parsley().validate() == true) {
                $('#overlay').show();
                $('#form-detail').ajaxForm({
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
                            title: $('.modal-title').html(),
                            type: 'error',
                            icon: 'error'
                        });
                        $('#overlay').hide();
                    }
                }).submit();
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
