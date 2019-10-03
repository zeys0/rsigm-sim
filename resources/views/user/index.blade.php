@extends('layouts.master_a')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">List User - RSIGM Sultan Agung</h2>
                <h5 class="text-white op-7 mb-3"></h5>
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
                    <div class="row">
                        <div class="col-md-4">
                            <a href="{{ url('admin/datausers/create') }}" class="btn btn-primary btn-sm"
                                title="Tambah Data Karyawan">
                                <i class="fa fa-plus" aria-hidden="true"></i> Tambah User
                            </a>
                        </div>
                        <div class="col-md-4 ml-auto">
                            <form method="GET" action="{{ url('admin/datausers') }}" accept-charset="UTF-8"
                                role="search">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="search" placeholder="Search..."
                                        value="{{ request('search') }}">
                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="submit"><i
                                                class="fa fa-search"></i></button>
                                    </span>
                                </div>
                            </form>
                        </div>
                    </div>
                    <hr class="mt-md mb-md">

                    <div class="row">
                        @foreach($user as $item)
                        <div class="col-md-4">
                            <div class="card card-post card-round">
                                <img class="card-img-top"
                                    src="@if(is_null($item->image)){{ asset('images/!logged-user.jpg') }}@else{{ asset('images/imageuser/'. $item->image) }}@endif"
                                    alt="Card image cap">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div class="avatar">
                                            <img src="@if(is_null($item->image)){{ asset('images/!logged-user.jpg') }}@else{{ asset('images/imageuser/'. $item->image) }}@endif"
                                                alt="" class="avatar-img rounded-circle">
                                        </div>
                                        <div class="info-post ml-2">
                                            <p class="username">{{ $item->name }}</p>
                                            <p class="date text-muted">{{ $item->email }}</p>
                                        </div>
                                    </div>
                                    <div class="separator-solid"></div>
                                    <p class="card-category text-info mb-1"><a href="#"></a></p>
                                    <h3 class="card-title">
                                        <a href="#"></a>
                                    </h3>
                                    <a href="{{ url('admin/datausers/' . $item->id . '/profil') }}"><button
                                            type="button" class="btn btn-primary btn-rounded btn btn-sm"><i
                                                class="fa fa-cloud"></i> Profil</button></a>
                                    <a href="{{ url('admin/datausers/' . $item->id . '/edit') }}"
                                        title="Edit User"><button class="btn btn-success btn-rounded btn-sm"><i
                                                class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                            Edit</button></a>
                                    <form method="POST" action="{{ url('/admin/datausers' . '/' . $item->id) }}"
                                        accept-charset="UTF-8" style="display:inline">
                                        {{ method_field('DELETE') }}
                                        {{ csrf_field() }}
                                        <button type="submit" class="btn btn-danger btn-rounded btn-sm"
                                            title="Delete User"
                                            onclick="return confirm(&quot;Yakin Akan dihapus?&quot;)"><i
                                                class="fa fa-trash-o" aria-hidden="true"></i> Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>
@endsection
