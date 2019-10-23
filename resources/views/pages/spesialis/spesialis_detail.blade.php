
@extends('layouts.master_a')

@section('css')
    <!-- code css here -->
    <link href="https://unpkg.com/bootstrap-datepicker@1.9.0/dist/css/bootstrap-datepicker3.min.css" rel="stylesheet">
    <style>
        .input-group-text {
            min-width: 80px;
            text-align: center;
        }

        .card-header-custom {
            width: calc(100% - 30px);
            margin-top: -25px;
            margin-left: 15px !important;
            padding: 10px 10px 10px 10px;
            border-radius: 5px;
            font-size: 20px;
            font-weight: bold;
            background: linear-gradient(-45deg,#57ca71,#28a745)!important;
            color: white;
            vertical-align: middle;
        }

        .btn-border.btn-white {
            color: #fff!important;
            border: 2px solid #fff!important;
            font-size: 12px;
        }
    </style>
@endsection

@section('body')
    <div class="panel-header bg-primary-gradient">
        <div class="page-inner py-5">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                <div>
                    <h2 class="text-white pb-2 fw-bold">Form Spesialis</h2>
                    <h5 class="text-white op-7 mb-3">Transaksi Pencatatan Spesialis - RSIGM Sultan Agung</h5>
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
    </div>
    @include('pages.spesialis.form_spesialis', ['form' => $form, 'data' => $data])
@endsection
