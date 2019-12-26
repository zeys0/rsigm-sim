@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Tindakan Umum</h2>
                <h5 class="text-white op-7 mb-3">Menambahkan tindakan umum</h5>
            </div>
            <div class="ml-md-auto py-2 py-md-0">
                <a href="{{route('tindakan.index')}}" class="btn btn-white btn-border btn-round mr-2">Kembali
                </a>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <form action="{{route('tindakan.update', $tindakan->id)}}" method="post">
                        @csrf
                        @method('put')
                        <input type="text" name="type" id="type" value="IGD" hidden>
                        <div class="form-group row align-items-center">
                            <div class="col-md-1">
                                <label for="tindakan">Tindakan</label>
                            </div>
                            <div class="col-md-10">
                                <textarea type="text" name="tindakan" id="tindakan" class="form-control"
                                    placeholder="Tindakan">{{$tindakan->tindakan}}</textarea>
                            </div>
                        </div>
                        <div class="form-group row align-items-center">
                            <div class="col-md-1">
                                <label for="harga">Harga</label>
                            </div>
                            <div class="col-md-10">
                                <input type="number" name="harga" id="harga" class="form-control" placeholder="Rp"
                                    value="{{$tindakan->harga}}">
                            </div>
                        </div>
                        <div class="form-group mt-1">
                            <button type="submit" name="btn-submit" class="btn btn-success">Sunting</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
