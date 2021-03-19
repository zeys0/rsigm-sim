@extends('layouts.master') @section('css')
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
        align-items: left;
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
@endsection @section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Detail Pasien Luar</h2>
                <h5 class="text-white op-7 mb-3">
                    Penambahan data pasien luar hanya bisa melalui menu pendaftaran pasien luar
                </h5>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <h2>
                        <b>{{ $data->nama }} </b>
                    </h2>
                    <div class="row">
                        <div class="col-md-4 col-12">
                            <span><i class="icon-user"></i>&nbsp;&nbsp;KTP :
                                <b>{{ $data->ktp}}</b></span><br />
                            <span><i class="icon-present"></i>&nbsp;&nbsp;{{ \Carbon\Carbon::parse($data->tanggal_lahir)->format('d-m-Y') }} ({{\Carbon\Carbon::parse($data->tanggal_lahir)->age}}) Tahun</span><br />
                            @if($data->kelamin == 'Laki-laki')
                            <span><i class="icon-symbol-male"></i>&nbsp;&nbsp;{{ $data->kelamin}}</span><br />
                            @elseif($data->kelamin == 'Perempuan')
                            <span><i class="icon-symbol-female"></i>&nbsp;&nbsp;{{ $data->kelamin}}</span><br />
                            @endif
                        </div>
                        <div class="col-md-4 col-12">
                            <span><i class="icon-phone"></i>&nbsp;&nbsp;{{ $data->telepon }}</span><br />
                            <span><i class="icon-map"></i>&nbsp;&nbsp;{{ $data->alamat }}<br />
                                <span id="alamat"></span></span>
                        </div>
                    </div>
                    <div class="row mt-5">
                        <div class="col-md-12">
                            <div class="btn-group">
                                <a href="{{ url('admin/pasienLuar') }}" class="btn btn-warning">Kembali</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="flashdata-success" data-flashdata="{{Session::get('success')}}"></div>
<div class="flashdata-failed" data-flashdata="{{Session::get('failed')}}"></div>
@endsection