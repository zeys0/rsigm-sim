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
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" id="header-modal">
                <h5 class="modal-title" id="modalAddUserLabel">Add User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <form action="" method="post" id="formAddUser">
                            {{ csrf_field() }}
                            <input type="text" name="id" id="id" value="" hidden>
                            <input type="text" name="_method" id="method" value="" hidden>
                            <div class="form-group">
                                <label for="nama">Nama</label>
                                <input type="text" name="name" id="name" class="form-control" value=""
                                    placeholder="Nama" required>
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
                                <input type="email" name="email" id="email" class="form-control" placeholder="Email"
                                    value="" required>
                                <small id="email_error" class="text-danger text-muted mt-2"></small>
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" name="Password" id="password" class="form-control" value=""
                                    placeholder="Password">
                                <small id="password_error" class="text-danger text-muted mt-2"></small>
                            </div>
                            <div class="form-group">
                                <label for="password_confirmation">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="form-control" value="" placeholder="Konfirmasi Password">
                                <small id="password_confirm_error" class="text-danger text-muted mt-2"></small>
                            </div>
                    </div>
                    <div class="col-md-6">
                        <h5><b>Permission user</b></h5>
                        <hr>
                        <h5><b>Menu Sistem Admin</b></h5>
                        <div class="row">
                            <div class="col-6">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" class="check_all input-icheck" id="menu_sistem_admin">
                                        Pilih semua
                                    </label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="checkbox">
                                    <label>
                                        <input class="input-icheck" name="permissions[]" type="checkbox"
                                            value="user.list" id="msa_1">
                                        Lihat List Data User
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input class="input-icheck" name="permissions[]" type="checkbox"
                                            value="user.create" id="msa_2"> Tambah Data User
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input class="input-icheck" name="permissions[]" type="checkbox"
                                            value="user.edit" id="msa_3">
                                        Edit Data User
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input class="input-icheck" name="permissions[]" type="checkbox"
                                            value="user.delete" id="msa_4"> Delete Data User
                                    </label>
                                </div>
                            </div>
                        </div>
                        <h5><b>Menu Pendaftaran</b></h5>
                        <div class="row">
                            <div class="col-6">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" class="check_all input-icheck" id="menu_pendaftaran">
                                        Pilih semua
                                    </label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="checkbox">
                                    <label>
                                        <input class="input-icheck" name="permissions[]" type="checkbox"
                                            value="pendaftaran.list" id="mp_1">
                                        Lihat List Data Pendaftaran
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input class="input-icheck" name="permissions[]" type="checkbox"
                                            value="pendaftaran.create" id="mp_2"> Tambah Data Pendaftaran
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input class="input-icheck" name="permissions[]" type="checkbox"
                                            value="pendaftaran.edit" id="mp_3">
                                        Edit Data Pendaftaran
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input class="input-icheck" name="permissions[]" type="checkbox"
                                            value="pendaftaran.delete" id="mp_4"> Delete Data Pendaftaran
                                    </label>
                                </div>
                            </div>
                        </div>
                        <h5><b>Menu IGD</b></h5>
                        <div class="row">
                            <div class="col-6">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" class="check_all input-icheck" id="menu_igd"> Pilih semua
                                    </label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="checkbox">
                                    <label>
                                        <input class="input-icheck" name="permissions[]" type="checkbox"
                                            value="igd.list" id="mi_1">
                                        Lihat List Data IGD
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input class="input-icheck" name="permissions[]" type="checkbox"
                                            value="igd.create" id="mi_2"> Tambah Data IGD
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input class="input-icheck" name="permissions[]" type="checkbox"
                                            value="igd.edit" id="mi_3">
                                        Edit Data IGD
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input class="input-icheck" name="permissions[]" type="checkbox"
                                            value="igd.delete" id="mi_4"> Delete Data IGD
                                    </label>
                                </div>
                            </div>
                        </div>
                        <h5><b>Menu Oral Screening</b></h5>
                        <div class="row">
                            <div class="col-6">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" class="check_all input-icheck" id="menu_oral_screening">
                                        Pilih semua
                                    </label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="checkbox">
                                    <label>
                                        <input class="input-icheck" name="permissions[]" type="checkbox"
                                            value="oral.list" id="mos_1">
                                        Lihat List Data Oral Screening
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input class="input-icheck" name="permissions[]" type="checkbox"
                                            value="oral.create" id="mos_2"> Tambah Data Oral Screening
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input class="input-icheck" name="permissions[]" type="checkbox"
                                            value="oral.edit" id="mos_3">
                                        Edit Data Oral Screening
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input class="input-icheck" name="permissions[]" type="checkbox"
                                            value="oral.delete" id="mos_4"> Delete Data Oral Screening
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" id="btn-submit" class="btn btn-success">Tambah data</button>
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
        refresh_data();
        if ($('#notification').data('notification') != null && $('#notification').data('notification') != '') {
            swal({
                title: $('#notification').data('notification'),
                type: 'success',
                icon: 'success'
            });
        }
    });

    function refresh_data() {
        var tabel = $('#tabel-data').DataTable({
            paginate: true,
            info: true,
            sort: true,
            processing: true,
            serverSide: true,
            order: [2, 'ASC'],
            ajax: {
                url: "{{route('users.index')}}",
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
    }

    $('#btn-tambah').on('click', function () {
        $('#header-modal').css('background-color', '#31CE36');
        $('#header-modal').css('color', '#fff');
        $('#btn-simpan').attr('class', 'btn btn-success');
        $('#btn-simpan').html('Simpan');
        $('.modal-title').text('Tambah data');
        $('#formAddUser').attr('action', '{{ url("admin/users") }}');
        $('#formAddUser')[0].reset();
        $('#email_error').html('');
        $('#username_error').html('');
        $('#method').val('POST');
        disabledAllCheckbox();
        $('#modalAddUser').modal('show');
    });

    $(document).on('click', '.btn-edit', function () {
        disabledAllCheckbox();
        $('#formAddUser')[0].reset();
        $('#formAddUser').attr('action', '{{ url("admin/users/update") }}');
        $('#header-modal').css('background-color', '#FFAD46');
        $('#header-modal').css('color', '#fff');
        $('#btn-submit').html('Simpan');
        $('#btn-submit').attr('class', 'btn btn-warning');
        $('#id').val($(this).data('id'));
        $('#name').val($(this).data('name'));
        $('#username').val($(this).data('username'));
        $('#email').val($(this).data('email'));
        $('#username_error').html('');
        $('#email_error').html('');
        $('#method').val('PUT');
        $('#modalAddUser').modal('show');
    })

    function disabledAllCheckbox() {
        $('#msa_1').prop('checked', false);
        $('#msa_2').prop('checked', false);
        $('#msa_3').prop('checked', false);
        $('#msa_4').prop('checked', false);
        $('#mp_1').prop('checked', false);
        $('#mp_2').prop('checked', false);
        $('#mp_3').prop('checked', false);
        $('#mp_4').prop('checked', false);
        $('#mi_1').prop('checked', false);
        $('#mi_2').prop('checked', false);
        $('#mi_3').prop('checked', false);
        $('#mi_4').prop('checked', false);
        $('#mos_1').prop('checked', false);
        $('#mos_2').prop('checked', false);
        $('#mos_3').prop('checked', false);
        $('#mos_4').prop('checked', false);
    }

    // Form script

    $('#password').keyup(function () {
        if ($('#password_confirmation').val() != $('#password').val()) {
            $('#password_error').html('Password tidak sesuai');
        } else {
            $('#password_error').html('');
            $('#password_confirm_error').html('');
        }
    })

    $('#password_confirmation').keyup(function () {
        if ($('#password_confirmation').val() != $('#password').val()) {
            $('#password_confirm_error').html('Password tidak sesuai');

        } else {
            $('#password_error').html('');
            $('#password_confirm_error').html('');
        }
    })

    $('#username').keyup(function () {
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
                    value: $(this).val()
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

    $('#email').keyup(function () {
        if ($(this).val() == null || $(this).val() == '') {
            $('#email_error').html('');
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
    });

    $('#menu_sistem_admin').click(function () {
        if ($(this).is(':checked')) {
            $('#msa_1').prop('checked', true);
            $('#msa_2').prop('checked', true);
            $('#msa_3').prop('checked', true);
            $('#msa_4').prop('checked', true);
        } else {
            $('#msa_1').prop('checked', false);
            $('#msa_2').prop('checked', false);
            $('#msa_3').prop('checked', false);
            $('#msa_4').prop('checked', false);
        }
    });

    $('#menu_pendaftaran').click(function () {
        if ($(this).is(':checked')) {
            $('#mp_1').prop('checked', true);
            $('#mp_2').prop('checked', true);
            $('#mp_3').prop('checked', true);
            $('#mp_4').prop('checked', true);
        } else {
            $('#mp_1').prop('checked', false);
            $('#mp_2').prop('checked', false);
            $('#mp_3').prop('checked', false);
            $('#mp_4').prop('checked', false);
        }
    });

    $('#menu_igd').click(function () {
        if ($(this).is(':checked')) {
            $('#mi_1').prop('checked', true);
            $('#mi_2').prop('checked', true);
            $('#mi_3').prop('checked', true);
            $('#mi_4').prop('checked', true);
        } else {
            $('#mi_1').prop('checked', false);
            $('#mi_2').prop('checked', false);
            $('#mi_3').prop('checked', false);
            $('#mi_4').prop('checked', false);
        }
    });

    $('#menu_oral_screening').click(function () {
        if ($(this).is(':checked')) {
            $('#mos_1').prop('checked', true);
            $('#mos_2').prop('checked', true);
            $('#mos_3').prop('checked', true);
            $('#mos_4').prop('checked', true);
        } else {
            $('#mos_1').prop('checked', false);
            $('#mos_2').prop('checked', false);
            $('#mos_3').prop('checked', false);
            $('#mos_4').prop('checked', false);
        }
    });

    $(document).on('click', function () {
        if ($('#msa_1').is(':checked') && $('#msa_2').is(':checked') && $('#msa_3').is(':checked') &&
            $('#msa_4').is(':checked')) {
            $('#menu_sistem_admin').prop('checked', true);
        } else {
            $('#menu_sistem_admin').prop('checked', false);
        }

        if ($('#mp_1').is(':checked') && $('#mp_2').is(':checked') && $('#mp_3').is(':checked') &&
            $('#mp_4').is(':checked')) {
            $('#menu_pendaftaran').prop('checked', true);
        } else {
            $('#menu_pendaftaran').prop('checked', false);
        }

        if ($('#mi_1').is(':checked') && $('#mi_2').is(':checked') && $('#mi_3').is(':checked') &&
            $('#mi_4').is(':checked')) {
            $('#menu_igd').prop('checked', true);
        } else {
            $('#menu_igd').prop('checked', false);
        }

        if ($('#mos_1').is(':checked') && $('#mos_2').is(':checked') && $('#mos_3').is(':checked') &&
            $('#mos_4').is(':checked')) {
            $('#menu_oral_screening').prop('checked', true);
        } else {
            $('#menu_oral_screening').prop('checked', false);
        }
    })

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

</script>
@endpush
