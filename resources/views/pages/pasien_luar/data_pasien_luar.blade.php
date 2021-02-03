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
                <h2 class="text-white pb-2 fw-bold">Data Pasien Luar</h2>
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
                                    <th>Nama</th>
                                    <th>Kelamin</th>
                                    <th>Tanggal Lahir</th>
                                    <th>Alamat</th>
                                    <th>Telepon</th>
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
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <div class="row">
                        <div class="col-md-12">
                            <input id="id" name="id" type="hidden">

                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Nama</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="nama" name="nama"
                                        class="form-control input-full required" placeholder="Nama" required
                                        data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Kelamin</label>
                                <div class="col-md-8 p-0">
                                    <div class="form-check" style="justify-content: left;">
                                        <label class="form-radio-label">
                                            <input class="form-radio-input" type="radio" id="kelamin" name="kelamin" value="Laki-laki">
                                            <span class="form-radio-sign"> &nbsp;&nbsp;Laki-laki</span>
                                        </label>
                                        <label class="form-radio-label">
                                            <input class="form-radio-input" type="radio" id="kelamin" name="kelamin" value="Perempuan">
                                            <span class="form-radio-sign"> &nbsp;&nbsp;Perempuan</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Lahir</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="tanggal_lahir" name="tanggal_lahir"
                                        class="form-control input-full selector required" placeholder="Tanggal Lahir" required
                                        data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Alamat</label>
                                <div class="col-md-8 p-0">
                                    <textarea rows="3" id="alamat" name="alamat"
                                        class="form-control input-full required" placeholder="Alamat" required
                                        data-parsley-errors-messages-disabled></textarea>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="telepon" name="telepon"
                                        class="form-control input-full required" placeholder="Telepon" required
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
@endsection

@push('javascript')
<!-- javascript body here -->
<script type="text/javascript">
    $('.selector').datepicker({
        format: "yyyy-mm-dd",
        autoclose: true
    });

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
                url: "{{ action('PasienLuarController@data') }}",
                method: 'POST',
            },
            columns: [
                { data: 'DT_RowIndex', width: '40px', class: 'text-center', orderable: false, searchable: false },
                { data: 'nama' },
                { data: 'kelamin' },
                { data: 'tanggal_lahir', class: 'text-right' },
                { data: 'alamat', class: 'text-right' },
                { data: 'telepon', class: 'text-right' },
                { data: 'action', width: '50px', class: 'text-center', orderable: false, searchable: false }
            ]
        });

        $('#btn-tambah').click(function () {
            $('#header-modal').css('background-color', '#31CE36');
            $('#header-modal').css('color', '#fff');
            $('#modal-title').html('Tambah Data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-success');
            $('#form-detail').attr('action', '{{url("admin/pasienLuar/store")}}')
            $('#form-detail')[0].reset();
            $('#form-detail').parsley().validate();
            $('#btn-simpan').attr('disabled', 'disabled');
            $('#modal-detail').modal('show');
            $('#nama').select();
            $('#nama').focus();
        });

        $('#tabel-data').on('click', '#btn-ubah', function () {
            $('#header-modal').css('background-color', '#FFAD46');
            $('#header-modal').css('color', '#fff');
            $('#modal-title').html('Edit Data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-warning');
            $('#form-detail').attr('action', '{{ url("admin/pasienLuar/update") }}/' + $(this).data('id'));

            $('#id').val($(this).data('id'));
            $('#nama').val($(this).data('nama'));
            $('input[name="kelamin"][value=' + $(this).data('kelamin') + ']').attr('checked', 'checked');

            $('#tanggal_lahir').val($(this).data('tanggal_lahir'));
            $('#alamat').val($(this).data('alamat'));
            $('#telepon').val($(this).data('telepon'));

            $('#btn-simpan').removeAttr('disabled');
            $('#form-detail').parsley().validate();
            $('#modal-detail').modal('show');
            $('#kelamin').select();
            $('#nama').focus();
        });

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
                        method: 'delete',
                        url: '{{ url("admin/pasienLuar/delete") }}/' + $(this).data('id'),
                        data: {
                            "_token": "{{ csrf_token() }}"
                        },
                        async: true,
                        dataType: 'json',
                        success: function (response) {
                            console.log(response);
                            tabel.ajax.reload();
                            swal({
                                title: response.message,
                                type: 'success',
                                icon: 'success'
                            });
                            $('#overlay').hide();
                        },
                        error: function () {
                            console.log('ok');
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
                    error: function (jqXHR, textStatus, errorThrown) {
                        if (jqXHR.status == 422) {
                            swal({
                                title: jqXHR.responseJSON.message,
                                text: Object.values(jqXHR.responseJSON.errors).map(
                                    error => error[0]).join('\n'),
                                type: 'error',
                                icon: 'error'
                            });
                            $('#overlay').hide();
                        }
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