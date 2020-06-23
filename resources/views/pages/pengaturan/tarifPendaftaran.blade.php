@extends('layouts.master')

@section('css')
@endsection

@section('body')
<!-- code body here -->
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Pengaturan Tarif Pendaftaran</h2>
            </div>
            <div class="ml-md-auto py-2 py-md-0">
            </div>
        </div>
    </div>
</div>

<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <form action="" id="tarifPendaftaranForm">
                        {{ csrf_field() }}
                        @foreach($tarifPendaftaran as $tarifPendaftaranList)
                        <div class="form-group row mx-4">
                            <label for="pasienBaru" class="col-md-3 col-form-label" style="text-align: left;">Pasien Baru</label>
                            <div class="col-md-9">
                                <input type="hidden" name="id[]" value="{{ $tarifPendaftaranList->id }}">
                                <input type="text" class="form-control input-full rupiah" name="tarifPasien[]" id="pasienBaru" value="{{ $tarifPendaftaranList->harga }}">
                            </div>
                        </div>
                        @endforeach                                
                        <!-- <div class="form-group row">
                            <label for="pasienLama" class="col-md-4 col-form-label" style="text-align: left;">Pasien Lama</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control input-full rupiah" name="pasienLama" id="pasienLama" value="{{ number_format(10000) }}">
                            </div>
                        </div>                                 -->
                    </form>
                    <div class="form-group pull-right mx-5">
                        <button class="btn btn-warning">Batal</button>
                        <button class="btn btn-success" id="btn-simpan">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('javascript')
<script class="text/javascript">
    $(document).ready(function () {

        $('#btn-simpan').click(function () {
            swal({
                title: "Apakah Anda yakin akan mengubah Tarif Pendaftaran?",
                text: "Perubahan tarif akan diberlakukan hari ini",
                icon: "warning", 
                type: "warning", 
                showCancelButton: true, 
                showLoaderOnConfirm: true, 
                buttons: {
                cancel: {
                    visible: true,
                    text: 'Batal',
                    className: 'btn btn-warning'
                },
                confirm: {
                    text: 'Simpan',
                    className: 'btn btn-success'
                }
            }
            }).then((Confirm)=>{
                if (Confirm) {
                    $('#overlay').show();
                    var form_data = $('#tarifPendaftaranForm').serialize();
                    $.ajax({
                        url: "{{ action('PendaftaranController@tarifPendaftaranUpdate') }}",
                        method: "POST",
                        data: form_data,
                        success: function (response) {
                            if (response.status) {
                                $('#overlay').hide();
                                swal({
                                    title: response.message,
                                    type: 'success',
                                    icon: 'success'
                                });
                            }
                        }
                    });

                }
            })
        });

    });

</script>
@endpush