@extends('layouts.master')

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
        <div class="col-md-12 col-12">
            <div class="card card-with-nav">
                <div class="card-header">
                    <div class="row row-nav-line">
                        <ul class="nav nav-tabs nav-line nav-color-secondary w-100 pl-3" role="tablist">
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#profile" role="tab"
                                    aria-selected="false">Profile</a> </li>
                        </ul>
                    </div>
                </div>
                <form method="POST" id="form-profile" accept-charset="UTF-8"
                    class="form-horizontal form-bordered" enctype="multipart/form-data">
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
                                    <select name="role" id="role" class="form-control" hidden
                                        value="{{ $user->role['name'] }}">
                                        <option value="">Pilih Role</option>
                                        @foreach ($roles as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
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
                            <button class="btn btn-success" id="button-simpan">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>        
        </div>
    </div>
</div>     

@endsection

@section('css')
<!-- iCheck -->
<link rel="stylesheet" href="{{ asset('atlantis/js/plugin/iCheck/square/blue.css') }}">

@endsection
@push('javascript')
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

        $('#button-simpan').click(function () {
                $('#form-profile').ajaxForm({
                    url:'/user/' + {{ $user->id }} + '/profil',
                    success: function (response) {
                        if (response.status == true) {
                            swal({
                                title: response.message,
                                type: 'success',
                                icon: 'success'
                            });
                        } else {
                            swal({
                                title: response.message,
                                type: 'error',
                                icon: 'error'
                            });
                        }
                    },
                    error: function () {
                        swal({
                            title: $('.modal-title').html(),
                            type: 'error',
                            icon: 'error'
                        });
                    }
                }).submit();
        });

    });

    // $('#button-simpan').click(function(){
    //         e.preventDefault();
    //         console.log("hhhhhhhhh");
    //         var name = $("input[name=name]").val();
    //         var email = $("input[name=email]").val();
    //         var password = $("input[name=password_confirm]").val();
    //         $.ajax({

    //             type:'POST',
    //             url:"{{ url('/user/' . $user->id . '/profil') }}",
    //             data:{name:name, password:password, email:email},
    //             async: true,
    //             dataType: 'json',
    //             success: function (response) {
    //                 tabel.ajax.reload();
    //                 swal({
    //                     title: response.message,
    //                     type: 'success',
    //                     icon: 'success'
    //                 });
    //             },
    //             error: function (response) {
    //                 tabel.ajax.reload();
    //                 swal({
    //                     title: response.message,
    //                     type: 'error',
    //                     icon: 'error'
    //                 });
    //             }
            
    //     });
    
</script>

@endpush
