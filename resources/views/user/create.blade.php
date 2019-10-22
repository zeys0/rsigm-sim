@extends('layouts.master_a')

@section('title')
Register User
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">User</h2>
                <h5 class="text-white op-7 mb-3">Tambah Data User - RSIGM Sultan Agung</h5>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    @if (session('info'))
    <div class="alert alert-success alert-dismissible" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="padding-right:30px;"><span
                aria-hidden="true">&times;</span></button>
        {!! session('info') !!}
    </div>
    @endif
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">

                    <form method="POST" action="{{ url('admin/datausers') }}" accept-charset="UTF-8"
                        class="form-horizontal form-bordered" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="name" class="control-label"><strong>Nama</strong></label>
                                        <input id="name" name="name" class="form-control form-control-sm m-input"
                                            type="text" placeholder="Nama">
                                    </div>
                                </div>
                                <div class="col-md-2"></div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="username" class="control-label"><strong>Username</strong></label>
                                        <input id="username" name="username"
                                            class="form-control form-control-sm m-input" type="text"
                                            placeholder="Username">
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="role" class="control-label"><strong>Role</strong></label>
                                        <select name="role" id="role" class="form-control">
                                            <option value="">Pilih Role</option>
                                            @foreach ($roles as $key => $value)
                                            <option value="{{ $key }}">{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2"></div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="email" class="control-label"><strong>E-Mail</strong></label>
                                        <input id="email" name="email" class="form-control form-control-sm m-input"
                                            type="email" placeholder="E-Mail">
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="password" class="control-label"><strong>Password</strong></label>
                                        <input id="password" name="password"
                                            class="form-control form-control-sm m-input" type="password"
                                            placeholder="Password">
                                    </div>
                                </div>
                                <div class="col-md-2"></div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="password_confirm" class="control-label"><strong>Konfirmasi
                                                Password</strong></label>
                                        <input id="password_confirm" name="password_confirm"
                                            class="form-control form-control-sm m-input" type="password"
                                            placeholder="Konfirmasi Password">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="mt-md mb-md">
                        <div class="row">
                            <div class="col-md-3">
                                <h4>Permission User</h4>
                            </div>
                        </div>
                        <hr class="mt-md mb-md">
                        <div class="row check_group">
                            <div class="col-md-2">
                                <h5>Menu Sistem Admin</h5>
                            </div>
                            <div class="col-md-2">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" class="check_all input-icheck"> Pilih semua
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="col-md-12">
                                    <div class="checkbox">
                                        <label>
                                            <input class="input-icheck" name="permissions[]" type="checkbox"
                                                value="user.list">
                                            Lihat List Data User
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkbox">
                                        <label>
                                            <input class="input-icheck" name="permissions[]" type="checkbox"
                                                value="user.create"> Tambah Data User
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkbox">
                                        <label>
                                            <input class="input-icheck" name="permissions[]" type="checkbox"
                                                value="user.edit">
                                            Edit Data User
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkbox">
                                        <label>
                                            <input class="input-icheck" name="permissions[]" type="checkbox"
                                                value="user.delete"> Delete Data User
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12"></div><br>
                            <div class="col-md-2">
                                <h5>Menu Pendaftaran</h5>
                            </div>
                            <div class="col-md-2">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" class="check_all input-icheck"> Pilih semua
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="col-md-12">
                                    <div class="checkbox">
                                        <label>
                                            <input class="input-icheck" name="permissions[]" type="checkbox"
                                                value="pendaftaran.list">
                                            Lihat List Data Pendaftaran
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkbox">
                                        <label>
                                            <input class="input-icheck" name="permissions[]" type="checkbox"
                                                value="pendaftaran.create"> Tambah Data Pendaftaran
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkbox">
                                        <label>
                                            <input class="input-icheck" name="permissions[]" type="checkbox"
                                                value="pendaftaran.edit">
                                            Edit Data Pendaftaran
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkbox">
                                        <label>
                                            <input class="input-icheck" name="permissions[]" type="checkbox"
                                                value="pendaftaran.delete"> Delete Data Pendaftaran
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12"></div><br>
                            <div class="col-md-2">
                                <h5>Menu IGD</h5>
                            </div>
                            <div class="col-md-2">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" class="check_all input-icheck"> Pilih semua
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="col-md-12">
                                    <div class="checkbox">
                                        <label>
                                            <input class="input-icheck" name="permissions[]" type="checkbox"
                                                value="igd.list">
                                            Lihat List Data IGD
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkbox">
                                        <label>
                                            <input class="input-icheck" name="permissions[]" type="checkbox"
                                                value="igd.create"> Tambah Data IGD
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkbox">
                                        <label>
                                            <input class="input-icheck" name="permissions[]" type="checkbox"
                                                value="igd.edit">
                                            Edit Data IGD
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkbox">
                                        <label>
                                            <input class="input-icheck" name="permissions[]" type="checkbox"
                                                value="igd.delete"> Delete Data IGD
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12"></div><br>
                            <div class="col-md-2">
                                <h5>Menu Oral Screening</h5>
                            </div>
                            <div class="col-md-2">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" class="check_all input-icheck"> Pilih semua
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="col-md-12">
                                    <div class="checkbox">
                                        <label>
                                            <input class="input-icheck" name="permissions[]" type="checkbox"
                                                value="oral.list">
                                            Lihat List Data Oral Screening
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkbox">
                                        <label>
                                            <input class="input-icheck" name="permissions[]" type="checkbox"
                                                value="oral.create"> Tambah Data Oral Screening
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkbox">
                                        <label>
                                            <input class="input-icheck" name="permissions[]" type="checkbox"
                                                value="oral.edit">
                                            Edit Data Oral Screening
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="checkbox">
                                        <label>
                                            <input class="input-icheck" name="permissions[]" type="checkbox"
                                                value="oral.delete"> Delete Data Oral Screening
                                        </label>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <hr class="mt-md mb-md">
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary pull-right">Simpan</button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('css')
<!-- iCheck -->
<link rel="stylesheet" href="{{ asset('atlantis/js/plugin/iCheck/square/blue.css') }}">

@endsection
@section('javascript')
<!-- iCheck -->
<script src="{{ asset('atlantis/js/plugin/iCheck/icheck.min.js') }}"></script>

<script class="text/javascript">
    $(document).ready(function () {
        //initialize iCheck
        $('input[type="checkbox"].input-icheck, input[type="radio"].input-icheck').iCheck({
            checkboxClass: 'icheckbox_square-blue',
            radioClass: 'iradio_square-blue'
        });
        $(document).on('ifChecked', '.check_all', function () {
            $(this).closest('.check_group').find('.input-icheck').each(function () {
                $(this).iCheck('check');
            });
        });
        $(document).on('ifUnchecked', '.check_all', function () {
            $(this).closest('.check_group').find('.input-icheck').each(function () {
                $(this).iCheck('uncheck');
            });
        });
        $('.check_all').each(function () {
            var length = 0;
            var checked_length = 0;
            $(this).closest('.check_group').find('.input-icheck').each(function () {
                length += 1;
                if ($(this).iCheck('update')[0].checked) {
                    checked_length += 1;
                }
            });
            length = length - 1;
            if (checked_length != 0 && length == checked_length) {
                $(this).iCheck('check');
            }
        });
    });

</script>

@endsection
