@extends('layouts.master_a')

@section('title')
Data User
@endsection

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
                            <a href="{{ url('admin/datausers/create') }}" class="btn btn-success btn-sm"
                                title="Tambah Data Karyawan">
                                <i class="fa fa-plus" aria-hidden="true"></i> Tambah User
                            </a>
                        </div>
                        <div class="col-md-4 col-md-offset-4">
                            <form method="GET" action="{{ url('/user') }}" accept-charset="UTF-8" role="search">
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
                        <div class="col-md-4 col-lg-3">
                            <section class="panel">
                                <div class="panel-body">
                                    <div class="thumb-info mb-md">
                                        <img src="@if(is_null($item->image)){{ asset('images/!logged-user.jpg') }}@else{{ asset('images/imageuser/'. $item->image) }}@endif"
                                            class="rounded img-responsive" alt="{{ $item->nama }}">
                                        <div class="thumb-info-title">
                                            <span class="thumb-info-inner">{{ $item->nama }}</span>

                                        </div>
                                    </div>
                                    <hr class="dotted short">
                                    <a href="{{ url('admin/datausers/' . $item->id . '/profil') }}"><button
                                            type="button" class="mb-xs mt-xs mr-xs btn btn-sm"><i
                                                class="fa fa-cloud"></i>Profil</button></a>
                                    <a href="{{ url('admin/datausers/' . $item->id . '/edit') }}"
                                        title="Edit User"><button class="btn btn-primary btn-sm"><i
                                                class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                            Edit</button></a>
                                    <form method="POST" action="{{ url('/user' . '/' . $item->id) }}"
                                        accept-charset="UTF-8" style="display:inline">
                                        {{ method_field('DELETE') }}
                                        {{ csrf_field() }}
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete User"
                                            onclick="return confirm(&quot;Yakin Akan dihapus?&quot;)"><i
                                                class="fa fa-trash-o" aria-hidden="true"></i> Delete</button>
                                    </form>

                                    <hr class="dotted short">
                                    <ul class="simple-user-list">
                                        <li>
                                            <span class="title">Alamat Email :</span>
                                            <span class="message truncate">{{ $item->email }}</span>
                                            <span class="title">Username :</span>
                                            <span class="message truncate">{{ $item->username }}</span>
                                        </li>
                                    </ul>

                                </div>
                            </section>

                        </div>
                        @endforeach

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
