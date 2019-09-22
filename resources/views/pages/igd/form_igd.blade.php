@extends('layouts.master_a')

@section('css')
<!-- code css here -->
<link href="https://unpkg.com/bootstrap-datepicker@1.9.0/dist/css/bootstrap-datepicker3.min.css" rel="stylesheet">
<style>
    .input-group-text {
        min-width: 80px;
        text-align: center;
    }
</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Form IGD Dental</h2>
                <h5 class="text-white op-7 mb-3">Transaksi Pencatatan IGD Dental - RSIGM Sultan Agung</h5>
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
                    <form id="form_pendaftaran" method="POST" action="{{ url('igd/update') }}">
                        {{ csrf_field() }} {{ method_field('POST') }}
                        <input type="hidden" id="igd_id" name="igd_id" value="{{ $dataIgd->id }}">
                        
                        @include('components.forms.sections.section_header', ['form' => $form])
                        @include('components.forms.sections.section_content', ['form' => $form])

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group form-inline">
                                    <div class="btn-group" style="margin-top: 20px;">
                                        <button id="btn-batal" type="button"
                                            class="btn btn-lg btn-warning">Batal</button>
                                        <button id="btn-simpan" type="submit"
                                            class="btn btn-lg btn-success">Simpan</button>
                                    </div>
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
<!-- javascript body here -->

<script type="text/javascript">
    instalasi_option();

    $('#tanggal_lahir').datepicker({
        format: "dd-mm-yyyy",
        autoclose: true,
        orientation: "bottom"
    });

    $('.select2').select2({
        placeholder: {
            text: 'Select an option',
            allowClear: true
        }
    });

    $('.select2').val(null).trigger('change');
    $('#agama').val('{{ $dataIgd->pasien->agama }}').trigger('change');

    $('#ktp').on('change', function () {
        if ($(this).val() != '') {
            $.ajax({
                url: "{{ url('pendaftaran/checkKtp?id=') }}" + $(this).val(),
                type: "get",
                success: function (response) {
                    if (response.status == true) {
                        $('#ktp_icon').html(response.note);
                    } else {
                        $('#ktp_icon').html(response.note);
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                }
            });
        } else {
            $('#ktp_icon').html('');
        }
    });

    $('#sim').on('change', function () {
        if ($(this).val() != '') {
            $.ajax({
                url: "{{ url('pendaftaran/checkSim?id=') }}'" + $(this).val(),
                type: "get",
                success: function (response) {
                    if (response.status == true) {
                        $('#sim_icon').html(response.note);
                    } else {
                        $('#sim_icon').html(response.note);
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                }
            });
        } else {
            $('#sim_icon').html('');
        }
    });

    $('#passport').on('change', function () {
        if ($(this).val() != '') {
            $.ajax({
                url: "{{ url('pendaftaran/checkPassport?id=') }}" + $(this).val(),
                type: "get",
                success: function (response) {
                    if (response.status == true) {
                        $('#passport_icon').html(response.note);
                    } else {
                        $('#passport_icon').html(response.note);
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                }
            });
        } else {
            $('#passport_icon').html('');
        }
    });

    // $('#btn-simpan').on('click', function () {
    //     swal({
    //         title: "Simpan data pendaftaran?",
    //         // text: "Simpan data pendaftaran?",
    //         type: "info",
    //         icon: "info",
    //         showCancelButton: true,
    //         showLoaderOnConfirm: true,
    //         buttons: {
    //             cancel: {
    //                 visible: true,
    //                 text: 'Tidak',
    //                 className: 'btn btn-warning'
    //             },
    //             confirm: {
    //                 text: 'Simpan',
    //                 className: 'btn btn-success'
    //             }
    //         }
    //     }).then((Confirm) => {
    //         if (Confirm) {
    //             var dataForm = $("#form_pendaftaran").serialize();
    //             $.ajax({
    //                 headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
    //                 url: "{{ url('pendaftaran/create') }}",
    //                 type: "post",
    //                 data: dataForm,
    //                 success: function (response) {
    //                     if (response.status == true) {
    //                         swal({
    //                             title: response.message,
    //                             type: "success",
    //                             icon: "success",
    //                             showCancelButton: false,
    //                             showLoaderOnConfirm: true,
    //                             buttons: {
    //                                 confirm: {
    //                                     text: 'Ok',
    //                                     className: 'btn btn-info'
    //                                 }
    //                             }
    //                         }).then((Confirm) => {
    //                             if (Confirm) {
    //                                 location.replace('{{ url("pendaftaran") }}');
    //                             }
    //                         });
    //                     } else {
    //                         swal({
    //                             title: response.message,
    //                             type: 'error',
    //                             icon: 'error'
    //                         });
    //                     }
    //                 },
    //                 error: function (jqXHR, textStatus, errorThrown) {
    //                     console.log(textStatus, errorThrown);
    //                 }
    //             });
    //         } else {
    //             swal.close();
    //         }
    //     });
    // });

    $('#instalasi_id').on('change', function () {
        // Search riwayat pasien Oral Screening
        var alertMessage = '';
        if ($('#instalasi_id').val() != 1 && $('#instalasi_id').val() != null) {
            if ($('#pasien_id').val() != null) {
                $.ajax({
                    url: "{{ url('pendaftaran/getLastRiwayatPasien?id=') }}" + $('#pasien_id').val(),
                    type: "get",
                    success: function (response) {
                        if (response.status == false) {
                            if (response.data == null) {
                                alertMessage = '<div class="alert alert-warning" role="alert" style="width: 100%;"> ' +
                                    '<span data-notify="icon" class="fa fa-bell"></span>' +
                                    '<strong style="padding-left: 40px;">Pasien belum pernah melakukan Oral Screening.</strong>' +
                                    '</div>';
                            } else {
                                alertMessage = '<div class="alert alert-warning" role="alert" style="width: 100%;"> ' +
                                    '<span data-notify="icon" class="fa fa-bell"></span>' +
                                    '<strong style="padding-left: 40px;">Pasien terakhir melakukan Oral Screening pada tanggal : ' + create_tanggal_indo(response.data['datetime']) + '</strong>' +
                                    '</div>';
                            }

                            $('#alert_oral_screening').html(alertMessage);
                            $('#oral_secreening').attr('checked', 'checked');
                        } else {
                            alertMessage = '<div class="alert alert-success" role="alert" style="width: 100%;"> ' +
                                '<span data-notify="icon" class="fas fa-check"></span>' +
                                '<strong style="padding-left: 40px;">Pasien terakhir melakukan Oral Screening pada tanggal : ' + create_tanggal_indo(response.data['datetime']) + '</strong>' +
                                '</div>';
                            $('#alert_oral_screening').html(alertMessage);
                            $('#oral_secreening').removeAttr('checked');
                        }
                    }
                });
            } else {
                alertMessage = '<div class="m-alert m-alert--icon alert alert-warning" role="alert" style="width: 100%;"> ' +
                    '<div class="m-alert__icon">' +
                    '<i class="la la-warning"></i>' +
                    '</div>' +
                    '<div class="m-alert__text">' +
                    '<strong>Pasien Baru harus melakukan Oral Screening !</strong>' +
                    '</div>' +
                    '</div>';
                $('#alert_oral_screening').html(alertMessage);
                $('#oral_secreening').attr('checked', 'checked');
            }
        } else {
            alertMessage = '';
            $('#alert_oral_screening').html(alertMessage);
            $('#oral_secreening').removeAttr('checked');
        }

        instalasi_option();
    });

    $('#btn-batal').on('click', function () {
        location.reload();
    });

    function writeInformationPasien() {
        if ($('#pasien_id').val() != null) {
            $.ajax({
                url: "{{ url('master/getDetailPasien?id=') }}" + $('#pasien_id').val(),
                type: "get",
                success: function (response) {
                    var informasi1 = '<b>' + response.nama + '</b><br>' +
                        response.alamat + '<br>' +
                        response.agama + '<br>' +
                        'Gol. Darah : ' + response.golongan_darah + '<br>';
                    var informasi2 = create_tanggal_indo(response.tanggal_lahir) + '<br>' +
                        response.kelamin + '<br>' +
                        response.status_pernikahan + '<br>' +
                        response.telp + '<br>' +
                        'Alergi : ' + response.alergi;
                    $('#informasi1').html(informasi1);
                    $('#informasi2').html(informasi2);
                }
            });
        } else {
            var informasi1 = '<b>' + $('#nama').val() + '</b> (Pasien Baru)<br>' +
                $('#alamat').val() + '<br>' +
                $('#agama').val() + '<br>' +
                'Gol. Darah : ' + $('#golongan_darah').val() + '<br>';
            var informasi2 = $('#tanggal_lahir').val() + '<br>' +
                $('#kelamin').val() + '<br>' +
                $('#status_pernikahan').val() + '<br>' +
                $('#telp').val() + '<br>' +
                'Alergi : ' + $('#alergi').val();
            $('#informasi1').html(informasi1);
            $('#informasi2').html(informasi2);
        }
    }

    function instalasi_option() {
        switch ($('#instalasi_id').val()) {
            case '1':
                $('#option_igd').show();
                $('#option_unit').hide();
                break;
            case '2':
                $('#option_igd').hide();
                $('#option_unit').show();
                break;
            case '3':
                $('#option_igd').hide();
                $('#option_unit').show();
                break;
            case '':
                $('#option_igd').hide();
                $('#option_unit').hide();
                break;
            default:
                $('#option_igd').hide();
                $('#option_unit').hide();
        }
    }

    $('#pasien_id').on('change', function () {
        writeInformationPasien();
        $('#instalasi_id').trigger('change');
    });

    $('#pasien_id').select2({
        ajax: {
            url: '{{ url("master/optionPasien") }}',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                return {
                    q: params.term, // search term
                    page: 30
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;

                return {
                    results: data.items,
                    pagination: {
                        more: (params.page * 30) < data.total_count
                    }
                };
            },
            cache: true
        },
        placeholder: '-- Pilih Nama Pasien --',
        minimumInputLength: 3,
        templateResult: formatRepo,
        templateSelection: formatRepoSelection
    });

    function formatRepo(repo) {
        if (repo.loading) {
            return repo.text;
        }

        var $container = $(
            "<div class='select2-result-repository clearfix'>" +
            "<div class='select2-result-repository__meta'>" +
            "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
            "<div class='select2-result-repository__statistics'>" +
            "<div class='select2-result-repository__address'><i class='icon-map'></i> </div>" +
            "<div class='select2-result-repository__birthday'><i class='icon-present'></i> </div>" +
            "<div class='select2-result-repository__phone'><i class='icon-note'></i> </div>" +
            "</div>" +
            "</div>" +
            "</div>"
        );

        $container.find(".select2-result-repository__title").text(repo.nama);
        $container.find(".select2-result-repository__address").append(repo.alamat);
        $container.find(".select2-result-repository__birthday").append(create_tanggal_indo(repo.tanggal_lahir));
        $container.find(".select2-result-repository__phone").append(repo.nomor_rm);

        return $container;
    }

    function formatRepoSelection(repo) {
        return repo.nama || repo.nama;
    }
</script>
@endpush
