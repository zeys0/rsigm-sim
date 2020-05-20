@extends('layouts.apps_pendaftaran')

@section('css')
	<!-- code css here -->
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Pendaftaran Online</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <form id="form-pendaftaran-online" data-parsley-validate method="POST" action="{{ url('/pendaftaranOnline/create') }}">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label pl-0" style="text-align: left;">KTP / SIM / PASSPORT</label>
                                    <div class="col-md-8 p-0">
                                        <div class="input-group">
                                            <input type="text" id="nik_pasien" name="nik_pasien" class="form-control" placeholder="KTP / SIM / PASSPORT" aria-label="" aria-describedby="basic-addon1">
                                            <div class="input-group-prepend">
                                                <button id="btn-cari" class="btn btn-success btn-border" type="button">Cari Data</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <div id="informasi_pasien" style="font-size: 16px; width: 100%;">
                                    </div>
                                </div>
                                <div class="form-group form-inline" id="master_unit" style="display: none;">
                                    <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Poli / Unit</label>
                                    <div class="col-md-8 p-0">
                                        <select id="unit_id" name="unit_id" class="form-control select2" style="width: 100%;">
                                            @foreach($unit as $unitList)
                                                <option value="{{ $unitList->id }}">{{ $unitList->unit }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <button type="button" id="btn-daftar-lama" class="btn btn-success" style="width: 100%; display: none;">Mendaftar</button>
                                </div>
                                <div class="form-group form-inline">
                                    <button type="button" id="btn-daftar-baru" class="btn btn-success" style="width: 100%; display: none;">Pendaftaran Pasien Baru</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('javascript')
<script type="text/javascript">
    $(document).ready(function () {
        $('#btn-cari').on('click', function() {
            $.ajax({
                type:   'ajax',
                method: 'get',
                url:    '{{ url("/pendaftaranOnline/cari") }}',
                data:   {
                    "id": $('#nik_pasien').val()
                },
                async: true,
                dataType: 'json',
                success: function (response) {
                    $('#overlay').hide();
                    if (response.status==true) {
                        var informasi       = '<input type="hidden" id="pasien_id" name="pasien_id" value="' + response.data.id + '"/>' + 
                                            '<b>' + response.data.nama + '</b><br>' +
                                            'Jenis Kelamin : ' + response.data.kelamin + '<br>' +
                                            'Tanggal Lahir : ' + create_tanggal_indo(response.data.tanggal_lahir) + '<br>' +
                                            'Alamat : ' + response.data.alamat + '<br>';
                        var log_daftar      = '';
                        for (let i = 0; i < response.data.log_pendaftaran_today.length; i++) {
                            var log_daftar  = log_daftar + 
                                            '<div style="border: solid 1px #7d7777; text-align: center; padding: 5px; margin: 5px 0px;">' +
                                                'Nomor Pendaftaran<br>' +
                                                '<b>' + response.data.log_pendaftaran_today[i].nomor_pendaftaran + '</b>' +
                                                '<a href="#" class="btn btn-primary mb-2" style="width: 100%;">Cetak</a>' +
                                            '</div>';
                        }
                        $('#informasi_pasien').html(informasi + log_daftar);

                        if (response.data.log_pendaftaran_today.length==0) {
                            $('#btn-daftar-lama').show();
                            $('#btn-daftar-baru').hide();
                            $('#master_unit').show();
                        } else {
                            $('#btn-daftar-lama').hide();
                            $('#btn-daftar-baru').hide();
                            $('#master_unit').hide();
                        }
                    } else {
                        var informasi   = '<b>Belum pernah terdaftar.</b>';
                        $('#informasi_pasien').html(informasi);
                        $('#btn-daftar-baru').show();
                        $('#btn-daftar-lama').hide();
                        $('#master_unit').hide();
                    }
                },
                error: function () {
                    $('#overlay').hide();
                    swal({
                        title: response.message,
                        type: 'error',
                        icon: 'error'
                    });
                }
            });
        });

        $('#btn-daftar-lama').on('click', function(){
                swal({
                    title: "Simpan data pendaftaran?",
                    type: "info",
                    icon: "info",
                    showCancelButton: true,
                    showLoaderOnConfirm: true,
                    buttons: {
                        cancel: {
                            visible: true,
                            text: 'Tidak',
                            className: 'btn btn-warning'
                        },
                        confirm: {
                            text: 'Simpan',
                            className: 'btn btn-success'
                        }
                    }
                }).then((Confirm) => {
                    if (Confirm) {
                        $('#overlay').show();
                        var dataForm = $("#form-pendaftaran-online").serialize();
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url: "{{ url('/pendaftaranOnline/create') }}",
                            type: "post",
                            data: dataForm,
                            success: function (response) {
                                if (response.status == true) {
                                    $('#overlay').hide();

                                } else {
                                    $('#overlay').hide();
                                    swal({
                                        title: response.message,
                                        text: response.note,
                                        type: 'error',
                                        icon: 'error',
                                    });
                                }
                            },
                            error: function (jqXHR, textStatus, errorThrown) {
                                if (jqXHR.status == 422) {
                                    $('#overlay').hide();
                                    swal({
                                        title: jqXHR.responseJSON.message,
                                        text: Object.values(jqXHR.responseJSON.errors).map(
                                            error => error[0]).join('\n'),
                                        type: 'error',
                                        icon: 'error'
                                    });
                                }
                            }
                        });
                    } else {
                        $('#overlay').hide();
                        swal.close();
                    }
                });
        });
    });
</script>    
@endpush
