@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Karyawan</h2>
                <h5 class="text-white op-7 mb-3">Edit Data Karyawan - RSIGM Sultan Agung</h5>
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

                    @if (session()->has('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="row">
                        <div class="col-md-12">
                            <a role="button" href="{{ route('karyawan.index') }}"
                                class="btn btn-primary pull-left">Kembali</a>
                        </div>
                    </div>

                    <hr class="mt-md mb-md">

                    <form method="POST" action="{{ route('karyawan.update', $karyawan->id) }}" accept-charset="UTF-8"
                        class="form-horizontal form-bordered" enctype="multipart/form-data">
                        @method('put')
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="nomor_induk" class="control-label"><strong>Nomor
                                                Induk</strong></label>
                                        <input id="nomor_induk" name="nomor_induk"
                                            class="form-control form-control-sm m-input" type="text"
                                            placeholder="Nomor Induk" value="{{ $karyawan->nomor_induk }}">
                                        <span class="help-block text-danger">{{ $errors->first('nomor_induk') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="nama" class="control-label"><strong>Nama</strong></label>
                                        <input id="nama" name="nama" class="form-control form-control-sm m-input"
                                            type="text" placeholder="Nama" value="{{ $karyawan->nama }}">
                                        <span class="help-block text-danger">{{ $errors->first('nama') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="tipe" class="control-label"><strong>Tipe Karyawan</strong></label>
                                        <select name="tipe" id="tipe" class="form-control">
                                            @foreach ($tipe_karyawan as $tipe)
                                            @if ($tipe == $karyawan->tipe)
                                            <option value="{{ $tipe }}" selected>{{ $tipe }}</option>
                                            @else ()
                                            <option value="{{ $tipe }}">{{ $tipe }}</option>
                                            @endif
                                            @endforeach
                                        </select>
                                        <span class="help-block text-danger">{{ $errors->first('tipe') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="mt-md mb-md">
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary btn-block">Simpan</button>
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
