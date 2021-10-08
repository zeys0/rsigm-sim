@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Profil</h2>
                <h5 class="text-white op-7 mb-3">Dokter Gigi Muda (DGM)</h5>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-6">
            <div class="card full-height">
                <div class="card-body">
                    <form action="" method="post" id="profilForm">
                        @csrf
                        <input type="hidden" name="id_mhs" id="id_mhs" value="{{ $data->id }}">
                        <div class="form-group row d-flex align-items-center">
                            <label class="col-4" for="no_mhs">No. Mahasiswa</label>
                            <input type="text" name="no_mhs" id="no_mhs" class="form-control col-8" required placeholder="No. Mahasiswa" value="{{ $data->username }}">
                        </div>
                        <div class="form-group row d-flex align-items-center">
                            <label class="col-4" for="nama_mhs">Nama Mahasiswa</label>
                            <input type="text" name="nama_mhs" id="nama_mhs" class="form-control col-8" required placeholder="Nama Mahasiswa" value="{{ $data->name }}">
                        </div>
                        <div class="form-group row d-flex align-items-center">
                            <label class="col-4" for="alamat_mhs">Alamat</label>
                            <textarea name="alamat_mhs" id="alamat_mhs" class="form-control col-8" required placeholder="Alamat Mahasiswa"></textarea>
                        </div>
                        <div class="form-group row d-flex align-items-center">
                            <label class="col-4" for="telepon_mhs">Telepon</label>
                            <input type="text" name="telepon_mhs" id="telepon_mhs" class="form-control col-8" required placeholder="Telepon">
                        </div>
                        <div class="form-group row d-flex align-items-center">
                            <label class="col-4" for="email_mhs">Email</label>
                            <input type="text" name="email_mhs" id="email_mhs" class="form-control col-8" required placeholder="Email" value="{{ $data->email }}">
                        </div>
                    </form>
                    <div class="form-group row mt-2">
                        <div class="col-12">
                            <button class="btn btn-md btn-success ml-1 float-right" id="btn-simpan">Simpan</button>
                            <button class="btn btn-md btn-danger mr-1 float-right" id="btn-batal"  onclick="window.history.back(); return false;">Batal</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('javascript')
<script>
    $('#btn-simpan').on('click', function() {
        var data = $('#profilForm').serialize();
        $.ajax({
            url: "{{ url('dgm/profil/update') }}",
            data: data,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if(response.status) {
                    swal({
                        title: response.message,
                        icon: 'success',
                        type: 'success'
                    }).then((Confirm) => {
                        window.location.reload();
                    });
                } else {
                    swal({
                        title: response.message,
                        icon: 'error',
                        type: 'error'
                    }).then((Confirm) => {
                        window.location.reload();
                    });
                }
            }
        });
    });
</script>

@endpush
