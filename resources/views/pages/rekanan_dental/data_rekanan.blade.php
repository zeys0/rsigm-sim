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
                <h2 class="text-white pb-2 fw-bold">Data Rekanan</h2>
            </div>
            <div class="ml-md-auto py-2 py-md-0">
                <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2" style="border: 2px solid white !important; margin-bottom: 10px;">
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
                                    <th>Nama Rekanan</th>
                                    <th>Alamat</th> 
                                    <th>Email</th>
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
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group form-inline">
                                <label class="col-md-5 col-form-label" style="text-align: left;">Nama Rekanan</label>
                                <div class="col-md-7 p-0">
                                    <input type="hidden" name="_method" value="POST" id="ajax-method">
                                    <input id="id" name="id" type="hidden">
                                    <input type="text" id="nama" name="nama" class="form-control input-full required" placeholder="Masukkan Nama" data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-5 col-form-label" style="text-align: left;">Alamat</label>
                                <div class="col-md-7 p-0">
                                    <textarea id="alamat" name="alamat" class="form-control input-full required" placeholder="Masukkan Alamat" data-parsley-errors-messages-disabled></textarea>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-5 col-form-label" style="text-align: left;">Telepon</label>
                                <div class="col-md-7 p-0">
                                    <input type="text" id="telepon" name="telepon" class="form-control input-full required" placeholder="Masukkan Nomor Telepon" data-parsley-errors-messages-disabled>
                                 </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-5 col-form-label" style="text-align: left;">Email</label>
                                <div class="col-md-7 p-0">
                                    <input type="text" id="email" name="email" class="form-control input-full required" placeholder="Masukkan Email" data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Batal</button>
                <button id="btn-simpan" type="button" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('javascript')
<script type="text/javascript">
    $(document).ready(function () {
        $('#btn-tambah').click(function () {
            $('#header-modal').css('background-color', '#31CE36');
            $('#header-modal').css('color', '#fff');
            $('#modal-title').html('Tambah Data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-success');
            $('#form-detail').attr('action', '{{ url("rekanan/store") }}')
            $('#form-detail')[0].reset();
            $('#ajax-method').val('POST')
            $('#form-detail').parsley().validate();
            $('#modal-detail').modal('show');
        });
    
        var tabel = $('#tabel-data').DataTable({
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
            url: "{{ url('rekanan/data') }}",
            method: 'POST',
            },
            columns: [  
            { data: 'DT_RowIndex',      width: '40px',  class: 'text-center', },
            { data: 'nama' },
            { data: 'alamat'},
            { data: 'email'},
            { data: 'telepon'},
            { data: 'action',           width: '50px',  class: 'text-center', }
            ]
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

        $('#tabel-data').on('click', '#btn-hapus', function () {
            swal({
            title: "Hapus data",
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
                $.ajax({
                type: 'ajax',
                method: 'post',
                url: '{{ url("rekanan/delete") }}',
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
                },
                error: function (response) {
                    tabel.ajax.reload();
                    swal({
                    title: response.message,
                    type: 'error',
                    icon: 'error'
                    });
                }
                });
            } else {
                swal.close();
            }
            });
        });

        $('#tabel-data').on('click', '#btn-ubah', function () {
            $('#header-modal').css('background-color', '#FFAD46');
            $('#header-modal').css('color', '#fff');
            $('#modal-title').html('Edit Data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-warning');
            $('#form-detail').attr('action', '{{ url("rekanan/update") }}');
            $('#id').val($(this).data('id'));
            $('#nama').val($(this).data('nama'));
            $('#alamat').val($(this).data('alamat'));
            $('#telepon').val($(this).data('telepon'));
            $('#email').val($(this).data('email'));
            $('#form-detail').parsley().validate();
            $('#modal-detail').modal('show');
        });
    });
</script>
@endpush