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
                <form method="POST" id="form-profile" accept-charset="UTF-8" data-parsley-validate
                    class="form-horizontal form-bordered">
                    {{ csrf_field() }}
                    <div class="card-body">
                        <div class="row mt-3">
                            <div class="col-md-6">
                                    <label>Nama</label>
                                    <input type="text" class="form-control" name="name" placeholder="Nama"
                                        value="{{ $user->name }}" required
                                        data-parsley-errors-messages-disabled>
                            </div>
                            <div class="col-md-6">
                                    <label>Email</label>
                                    <input type="email" class="form-control" name="email" placeholder="Email"
                                        value="{{ $user->email }}" required
                                        data-parsley-errors-messages-disabled>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label for="password">Password</label>
                                <input id="password" name="password" class="form-control form-control-sm m-input"
                                    type="password" placeholder="Password" required
                                    data-parsley-errors-messages-disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirm">Konfirmasi Password</strong></label>
                                <input id="password_confirm" name="password_confirm"
                                    class="form-control form-control-sm m-input" type="password"
                                    placeholder="Konfirmasi Password" required
                                    data-parsley-errors-messages-disabled>
                                <small id="password_confirm_error" class="text-danger text-muted mt-2"></small>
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

@push('javascript')
<script class="text/javascript">

    $(document).ready(function () {

        $('#form-profile').on('keyup', function () {
            var kosong = 0;
            $('.required').each(function (i, obj) {
                if ($(this).val() == '') {
                    kosong = kosong + 1;
                }
            });
            if (kosong > 0) {
                $('#btn-simpan').prop('disabled', true);
            } else {
                $('#password_confirm').on('keyup', function(){
                    if($('#password_confirm').val() != $('#password').val()) {
                        $('#password_confirm_error').html('Password tidak sesuai');
                        $('#button-simpan').prop('disabled', true);
                    }else {
                        $('#password_confirm_error').html('');
                        $('#button-simpan').prop('disabled', false);
                    }
                })
            }
        });
        $('#form-profile').parsley().validate();
        $('#button-simpan').click(function () {
            if ($('#form-profile').parsley().validate() == true) {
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
                    }
                }).submit();
            }
        });

    });

    
</script>

@endpush
