@extends('layouts.master')

@section('css')
@endsection

@section('body')
<!-- code body here -->
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Pengaturan Nama Direktur</h2>
            </div>
            <div class="ml-md-auto py-2 py-md-0">
            </div>
        </div>
    </div>
</div>

<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-6 col-12">
            <div class="card full-height">
                <div class="card-body">
                    <form action="" id="namaDirekturForm">
                        {{ csrf_field() }}
                        <div class="form-group row ">
                                <label class="col-md-3 col-form-label" style="text-align: left;">Nama Direktur</label>
                            <div class="col-md-9">
                                <input type="hidden" id="idDirektur" name="id" value="{{ $direktur->id }}">
                                <input type="text" id='nama' class="form-control input-full" name="nama" value="{{ $direktur->nama }}">
                            </div>
                        </div>
                    </form>
                    <div class="form-group pull-right ">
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
                title: "Apakah Anda yakin akan mengubah nama Direktur?",
                text: "Perubahan Direktur berarti mengubah tertanda laporan",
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
                    var form_data = $('#namaDirekturForm').serialize();
                    $.ajax({
                        url: "{{ action('MasterDirekturController@create') }}",
                        method: "POST",
                        data: form_data,
                        success: function (response) {
                            if (response.status) {
                              $('#idDirektur').val(response.id);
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
