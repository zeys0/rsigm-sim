@extends('layouts.master_a')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Admin</h2>
                <h5 class="text-white op-7 mb-3">List User - RSIGM Sultan Agung</h5>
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
    <div class="row">
        <div class="col-md-8">
            <div class="card card-with-nav">
                <div class="card-header">
                    <div class="row row-nav-line">
                        <ul class="nav nav-tabs nav-line nav-color-secondary w-100 pl-3" role="tablist">
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#profile" role="tab"
                                    aria-selected="false">Profile</a> </li>
                        </ul>
                    </div>
                </div>
                <form method="POST" action="{{ url('/user/' . $user->id . '/profil') }}" accept-charset="UTF-8"
                    class="form-horizontal form-bordered" enctype="multipart/form-data">
                    {{ method_field('PATCH') }}
                    {{ csrf_field() }}

                    <div class="card-body">
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group form-group-default">
                                    <label>Name</label>
                                    <input type="text" class="form-control" name="name" placeholder="Name"
                                        value="{{ $user->name }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group form-group-default">
                                    <label>Email</label>
                                    <input type="email" class="form-control" name="email" placeholder="Name"
                                        value="{{ $user->email }}">
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-8">
                                <div class="form-group form-group-default">
                                    <label>Role</label>
                                    <select name="role" id="role" class="form-control"
                                        value="{{ $user->role['name'] }}">
                                        <option value="">Pilih Role</option>
                                        @foreach ($roles as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="password">Password</label>
                                <input id="password" name="password" class="form-control form-control-sm m-input"
                                    type="password" placeholder="Password">
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirm">Konfirmasi Password</strong></label>
                                <input id="password_confirm" name="password_confirm"
                                    class="form-control form-control-sm m-input" type="password"
                                    placeholder="Konfirmasi Password">
                            </div>
                        </div>
                        <div class="text-right mt-3 mb-3">
                            <button class="btn btn-success">Simpan</button>
                        </div>
                    </div>

            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-profile">
                <div class="card-header"
                    style="background-image: url('@if(is_null($user->image)){{ asset('images/!logged-user.jpg') }}@else{{ asset('images/imageuser/'. $user->image) }}@endif')">
                    <div class="profile-picture">
                        <div class="avatar avatar-xl">
                            <img src="@if(is_null($user->image)){{ asset('images/!logged-user.jpg') }}@else{{ asset('images/imageuser/'. $user->image) }}@endif"
                                class="avatar-img rounded-circle">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="user-profile text-center">
                        <div class="name">{{ $user->name}}</div>
                        <div class="job">{{ $user->email }}</div>
                        <div class="desc"></div>
                        <div class="view-profile">
                            <a href="#" class="btn btn-secondary btn-block">Upload Foto</a>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                </div>
            </div>
        </div>
    </div>

    @role('admin')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-with-nav">
                <div class="card-body">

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
    @endrole
</div>

@endsection

@section('css')
<!-- iCheck -->
<link rel="stylesheet" href="{{ asset('vendor/iCheck/square/blue.css') }}">

@endsection
@section('javascript')
<!-- iCheck -->
<script src="{{ asset('vendor/iCheck/icheck.min.js') }}"></script>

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
