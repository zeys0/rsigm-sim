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
                <h2 class="text-white pb-2 fw-bold">Data Users</h2>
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
                                    <!-- <th style="text-align: center; vertical-align: middle;">ID Anggota</th> -->
                                    <th style="text-align: center; vertical-align: middle;">Nama</th>
                                    <th style="text-align: center; vertical-align: middle;">Email</th>
                                    <th style="text-align: center; vertical-align: middle;">Role</th>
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

<!-- Tambah user modal -->

<div class="modal fade" id="modalAddUser" tabindex="-1" role="dialog" aria-labelledby="modalAddUserLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" id="header-modal">
                <h5 class="modal-title" id="modalAddUserLabel">Add User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" id="formAddUser">
                    {{ csrf_field() }}
                    <input type="text" name="id" id="id" value="" hidden>
                    <input type="text" name="_method" id="method" value="" hidden>
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" name="name" id="name" class="form-control" value="" placeholder="Nama"
                            required>
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" class="form-control" value=""
                            placeholder="Username" required>
                        <small id="username_error" class="text-danger text-muted mt-2"></small>
                    </div>
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select name="role" id="role" class="custom-select">
                            @foreach($rolesid as $role)
                            <option value="{{ $role->id }}">{{ $role->groups_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="Email" value=""
                            required>
                        <small id="email_error" class="text-danger text-muted mt-2"></small>
                    </div>
                    <div class="form-group" id="formPassword">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" class="form-control" value=""
                            placeholder="Password">
                        <small id="password_error" class="text-danger text-muted mt-2"></small>
                    </div>
                    <div class="form-group" id="formPasswordConfirm">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="form-control" value="" placeholder="Konfirmasi Password">
                        <small id="password_confirm_error" class="text-danger text-muted mt-2"></small>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Kembali</button>
                <button type="button" id="btn-submit" class="btn btn-success">Tambah data</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div data-notification="{{ Session::get('success') }}" id="notification"></div>

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
    $(document).ready(function () {
        var tabel = $('#tabel-data').DataTable({
            paginate: true,
            info: true,
            sort: true,
            processing: true,
            serverSide: true,
            order: [2, 'ASC'],
            ajax: {
                url: "{{url('admin/users')}}",
                type: 'get',
            },
            columns: [{
                    data: 'DT_RowIndex',
                    class: 'text-center',
                    width: '20px',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                },
                {
                    data: 'email'
                },
                {
                    data: 'users_groups.groups_name'
                },
                {
                    data: 'action',
                    class: 'text-center',
                    width: '20px',
                    orderable: false,
                    searchable: false
                },
            ]
        });

        $('#btn-tambah').on('click', function () {
            $('#header-modal').css('background-color', '#31CE36');
            $('#header-modal').css('color', '#fff');
            $('#btn-simpan').attr('class', 'btn btn-success');
            $('#btn-simpan').html('Simpan');
            $('.modal-title').text('Tambah data');
            $('#formAddUser').attr('action', '{{ url("admin/users/store") }}');
            $('#formAddUser')[0].reset();
            $('#email_error').html('');
            $('#username_error').html('');
            $('#method').val('POST');
            $('#formPassword').show();
            $('#formPasswordConfirm').show();
            $('#modalAddUser').modal('show');
        });

        $(document).on('click', '.btn-edit', function () {
            $('#formAddUser')[0].reset();
            $('#formAddUser').attr('action', '{{ url("admin/users/update") }}');
            $('#header-modal').css('background-color', '#FFAD46');
            $('#header-modal').css('color', '#fff');
            $('.modal-title').html('Edit data');
            $('#btn-submit').html('Simpan');
            $('#btn-submit').attr('class', 'btn btn-warning');
            $('#id').val($(this).data('id'));
            $('#name').val($(this).data('name'));
            $('#username').val($(this).data('username'));
            $('#email').val($(this).data('email'));
            $('#username_error').html('');
            $('#email_error').html('');
            $('#method').val('PUT');
            $('#formPassword').hide();
            $('#formPasswordConfirm').hide();
            $('#modalAddUser').modal('show');
        });

        $(document).on('click', '.btn-hapus', function () {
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
                    $.ajax({
                        type: 'ajax',
                        method: 'delete',
                        url: '{{ url("admin/users/delete") }}' + '/' + $(this)
                            .data(
                                'id'),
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

        $('#btn-submit').on('click', function () {
            $('#overlay').show();
            $('#formAddUser').ajaxForm({
                success: function (response) {
                    if (response.status == true) {
                        tabel.ajax.reload();
                        $('#overlay').hide();
                        swal({
                            title: response.message,
                            type: 'success',
                            icon: 'success'
                        });
                        $('#modalAddUser').modal('hide');
                        $('#formAddUser')[0].reset();
                    } else {
                        tabel.ajax.reload();
                        $('#overlay').hide();
                        swal({
                            title: response.message,
                            type: 'error',
                            icon: 'error'
                        });
                        $('#modalAddUser').modal('hide');
                        $('#formAddUser')[0].reset();
                    }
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
            $('#overlay').hide();
        });

        // Form script

        $('#password_confirmation').keyup(function () {
            if ($('#password_confirmation').val() != $('#password').val()) {
                $('#password_confirm_error').html('Password tidak sesuai');

            } else {
                $('#password_confirm_error').html('');
            }
        })

        $('#username').on('change', function () {
            if ($(this).val() == null || $(this).val() == '') {
                $('#username_error').html('');
            } else {
                $.ajax({
                    url: "{{ url('user/checkUser') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        type: 'username',
                        value: $(this).val(),
                        id: $('#id').val(),
                    },
                    success: function (response) {
                        if (response.status) {
                            $('#username_error').html(response.message);
                            $('#username_error').removeClass('text-danger');
                            $('#username_error').addClass('text-success');
                        } else {
                            $('#username_error').html(response.message);
                            $('#username_error').removeClass('text-success');
                            $('#username_error').addClass('text-danger');
                        }
                    }
                })
            }
        });

        $('#email').on('change', function () {
            var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;

            if ($(this).val() == null || $(this).val() == '') {
                $('#email_error').html('');
            } else {
                if (!emailReg.test($('#email').val())) {
                    $('#email_error').html('Gunakan email yang valid');
                    $('#email_error').removeClass('text-success');
                    $('#email_error').addClass('text-danger');
                } else {
                    $.ajax({
                        url: "{{ url('user/checkUser') }}",
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            type: 'email',
                            value: $(this).val()
                        },
                        success: function (response) {
                            if (response.status) {
                                $('#email_error').html(response.message);
                                $('#email_error').removeClass('text-danger');
                                $('#email_error').addClass('text-success');
                            } else {
                                $('#email_error').html(response.message);
                                $('#email_error').removeClass('text-success');
                                $('#email_error').addClass('text-danger');
                            }
                        }
                    })
                }
            }
        });

        $('#btn-submit2').on('click', function (e) {
            e.preventDefault();
            swal({
                title: 'Apakah Anda yakin?',
                type: 'info',
                showCancelButton: true,
                showLoaderOnConfirm: true,
                buttons: {
                    cancel: {
                        text: 'Batal',
                        visible: true,
                        className: 'btn btn-danger'
                    },
                    confirm: {
                        text: 'Simpan',
                        className: 'btn btn-success'
                    },
                }
            }).then((Confirm) => {
                if (Confirm) {
                    $('#overlay').show();
                    $('#formAddUser').ajaxForm({
                        success: function (response) {
                            if (response.status == true) {
                                tabel.ajax.reload();
                                swal({
                                    title: response.message,
                                    type: 'success'
                                })
                            } else {
                                tabel.ajax.reload();
                                swal({
                                    title: response.message,
                                    type: 'failed'
                                })
                            }
                            $('#overlay').hide();
                        },
                        error: function () {
                            swal({
                                    title: 'Gagal menyimpan data',
                                    type: 'failed'
                                }),
                                $('#overlay').show();
                        }
                    })
                }
            });
        });
    });

</script>
@endpush
