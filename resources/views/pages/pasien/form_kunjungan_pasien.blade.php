@extends('layouts.master')

@section('css')
<!-- code css here -->
<style>
    .card-header-custom {
        width: calc(100% - 30px);
        margin-top: -25px;
        margin-left: 15px !important;
        padding: 10px 10px 10px 10px;
        border-radius: 5px;
        font-size: 20px;
        font-weight: bold;
        background: linear-gradient(-45deg, #57ca71, #28a745) !important;
        color: white;
        vertical-align: middle;
    }

    .btn-border.btn-white {
        color: #fff !important;
        border: 2px solid #fff !important;
        font-size: 12px;
    }

    .select2-container--default .select2-selection--single {
        background-color: #fff;
        border: 1px solid #aaa;
        border-radius: 0px;
    }

    .select2-container .select2-selection--single {
        box-sizing: border-box;
        cursor: pointer;
        display: block;
        height: 44px;
        user-select: none;
        -webkit-user-select: none;
    }

</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Form Kunjungan Pasien</h2>
                <h5 class="text-white op-7 mb-3">RSIGM Sultan Agung</h5>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height mb-5">
                <div class="card-body">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-12">
                                <h4><strong>Data Pasien</strong> ( Nomor Pendaftaran : {{ $logPendaftaran->id }},
                                    Tanggal Pendaftaran : {{ date('Y-m-d', strtotime($logPendaftaran->datetime)) }} )
                                </h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 col-12">
                                <span><strong><i class="icon-notebook"></i>&nbsp;&nbsp;Nomor RM:
                                        {{$logPendaftaran->pasien->nomor_rm}}</strong></span><br>
                                <span><i class="icon-user"></i>&nbsp;&nbsp;{{$logPendaftaran->pasien->nama}}</span><br>
                                <span><i
                                        class="icon-present"></i>&nbsp;&nbsp;{{ Carbon\Carbon::create(date('Y-m-d', strtotime($logPendaftaran->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }}
                                    (
                                    {{ Carbon\Carbon::parse(date('Y-m-d', strtotime($logPendaftaran->pasien->tanggal_lahir)))->age }}
                                    Tahun )</span><br>
                                @if($logPendaftaran->pasien->kelamin=='Laki-laki')
                                <span><i class="icon-symbol-male"></i>&nbsp;&nbsp;Laki-laki</span>
                                @else
                                <span><i class="icon-symbol-female"></i>&nbsp;&nbsp;Perempuan</span>
                                @endif<br>
                                @if($logPendaftaran->pasien->status_pernikahan=='Belum Menikah')
                                <span><i class="flaticon-like-1"></i>&nbsp;&nbsp;Belum Menikah</span>
                                @else
                                <span><i class="fas fa-heart" style="color: red;"></i>&nbsp;&nbsp;Menikah</span>
                                @endif<br>
                            </div>
                            <div class="col-md-4 col-12">
                                <span><i class="icon-phone"></i>&nbsp;&nbsp;{{$logPendaftaran->pasien->telp}}</span><br>
                                <span><i class="icon-map"></i>&nbsp;&nbsp;
                                    {{$logPendaftaran->pasien->alamat}},&nbsp;
                                    {{$logPendaftaran->pasien->wilayah_kelurahan->nama}},&nbsp;
                                    {{$logPendaftaran->pasien->wilayah_kelurahan->wilayah_kecamatan->nama}},&nbsp;
                                    {{$logPendaftaran->pasien->wilayah_kelurahan->wilayah_kecamatan->wilayah_kota->nama}},&nbsp;
                                    {{$logPendaftaran->pasien->wilayah_kelurahan->wilayah_kecamatan->wilayah_kota->wilayah_provinsi->nama}}
                                </span><br>
                            </div>
                            <div class="col-md-4 col-12" style="display: none;">
                                <table style="width: 100%; font-weight: bold;">
                                    <tr>
                                        <td>Biaya Layanan</td>
                                        <td>:</td>
                                        <td style="text-align: right;">0</td>
                                    </tr>
                                    <tr>
                                        <td>Biaya Farmasi</td>
                                        <td>:</td>
                                        <td style="text-align: right;">0</td>
                                    </tr>
                                    <tr>
                                        <td style="border-top: solid 1px #575962; font-size: 20px;">Total Biaya</td>
                                        <td style="border-top: solid 1px #575962; font-size: 20px;">:</td>
                                        <td style="border-top: solid 1px #575962; font-size: 20px; text-align: right;">
                                            100,000,000</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="modal" id="modal-rujukan">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header card-success">
                                    <div class="modal-title" style="font-size: 20px;">
                                        Rujukan Internal
                                    </div>
                                </div>
                                <div id="modal-body" class="modal-body">
                                    <form id="form-rujukan" method="POST" action="{{ url('rujukan/create') }}"
                                        data-parsley-validate>
                                        {{ csrf_field() }} {{ method_field('POST') }}
                                        <input type="hidden" id="rujukan_log_pendaftaran_id" name="log_pendaftaran_id"
                                            value="{{ $logPendaftaran->id }}">
                                        <input type="hidden" id="rujukan_riwayat_pasien_asal_id"
                                            name="riwayat_pasien_asal_id" value="{{ $logPendaftaran->id }}">
                                        <input type="hidden" id="rujukan_pasien_id" name="pasien_id"
                                            value="{{ $logPendaftaran->pasien->id }}">
                                        <div class="form-group form-inline" style="display: none;">
                                            <label class="col-md-5 col-12 col-form-label p-0"
                                                style="text-align: left;">Dokter yang Merujuk</label>
                                            <div class="col-md-7 col-12 p-0">
                                                <select id="dokter_asal_id" name="dokter_asal_id"
                                                    class="form-group input-full select2" style="width: 100%;">
                                                    @foreach($dokterList as $dokter)
                                                    <option value="{{$dokter->id}}">{{$dokter->nama}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-5 col-12 col-form-label p-0"
                                                style="text-align: left;">Rujukan Ke</label>
                                            <div class="col-md-7 col-12 p-0">
                                                <select id="unit_id" name="unit_id"
                                                    class="form-group input-full required select2" style="width: 100%;"
                                                    required data-parsley-errors-messages-disabled>
                                                    @foreach($unitList as $unit)
                                                    @if(in_array($unit['id'],
                                                    $dataRujukan)) @continue @else
                                                    <option value="{{$unit->id}}">{{$unit->unit}}</option>
                                                    @endif
                                                    @endforeach
                                                    <!-- Tempatnya di sini -->
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline" id="option_teknik_radiologi"
                                            style="display: none;">
                                            <label for="agama" class="col-md-5 col-12 col-form-label p-0"
                                                style="text-align: left;">Jenis Pemeriksaan Radiologi</label>
                                            <div class="col-md-7 col-12 p-0">
                                                <select id="teknik_radiologi_id" name="teknik_radiologi_id"
                                                    class="form-control-sm select2" style="width: 100%">
                                                    @foreach ($teknikRadiologiList as $teknikRadiologi)
                                                    <option value="{{ $teknikRadiologi->id }}">
                                                        {{ $teknikRadiologi->nama }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline" style="display: none;">
                                            <label class="col-md-5 col-12 col-form-label p-0"
                                                style="text-align: left;">Dokter yang Dirujuk</label>
                                            <div class="col-md-7 col-12 p-0">
                                                <select id="dokter_id" name="dokter_id"
                                                    class="form-group input-full select2" style="width: 100%;">
                                                    @foreach($dokterList as $dokter)
                                                    <option value="{{$dokter->id}}">{{$dokter->nama}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline">
                                            <label class="col-md-5 col-12 col-form-label p-0"
                                                style="text-align: left;">Keterangan</label>
                                            <div class="col-md-7 col-12 p-0">
                                                <textarea id="description" name="description"
                                                    class="form-control input-full" placeholder="Keterangan" rows="3"
                                                    required data-parsley-errors-messages-disabled></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group form-inline float-right">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-warning"
                                                    data-dismiss="modal">Batal</button>
                                                <button id="btn-tambah-kunjungan" type="button" class="btn btn-success"
                                                    onclick="simpan_rujukan();">Simpan</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-warning my-3" role="alert">
                        <div class="row">
                            <div class="col-auto mr-auto">
                                @if($logPendaftaran->pasien->alergi=='-')
                                <span><strong><i class="fas fa-exclamation-triangle"
                                            style="color:#ebb134"></i>&nbsp;&nbsp;Pasien Tidak Memiliki
                                        Alergi</strong></span>
                                @else
                                <span><strong><i class="fas fa-exclamation-triangle"
                                            style="color:#ebb134"></i>&nbsp;&nbsp;Alergi :
                                    </strong>{{$logPendaftaran->pasien->alergi}}</span>
                                @endif
                            </div>
                            <div class="col-auto ml-auto">
                                <button type="button" class="btn btn-xs btn-warning" onclick="open_alergi_modal()"><i
                                        class="icon-note"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="dropdown-divider"></div>

                    <ul class="nav nav-pills nav-secondary nav-pills-no-bd mb-1" id="pills-tab" role="tablist">
                        @foreach($riwayatPasienList as $riwayatPasien)
                        <li class="nav-item">
                            <a class="nav-link {{ $loop->iteration == 1 ? 'active' : '' }}"
                                id="pills-tab-kunjungan-{{ $riwayatPasien->id }}" data-toggle="pill"
                                href="#pills-kunjungan-{{ $riwayatPasien->id }}" role="tab"
                                aria-controls="pills-home-nobd" aria-selected="true" onclick="setFormActive(this);">
                                {{ $loop->iteration }}. {{ $riwayatPasien->master_unit->unit }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                    <div class="tab-content mb-3" id="pills-tabContent">
                        @for ($i = 0; $i < count($form); $i++) <div
                            class="tab-pane fade {{ $i == 0 ? 'show active' : '' }}"
                            id="pills-kunjungan-{{ $riwayatPasienList[$i]->id }}" role="tabpanel"
                            aria-labelledby="pills-tab-kunjungan-{{ $riwayatPasienList[$i]->id }}">
                            {!! $form[$i] !!}
                    </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Kunjungan Reset Modal -->
<div class="modal fade" id="kunjungan-reset-modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header card-success text-center" style="font-size: 20px;">
                <div class="modal-title" style="font-size: 20px;">
                    Reset Data
                </div>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <div>Seluruh data yang belum disimpan akan terhapus. Apakah anda yakin untuk mereset data?</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning" onclick="window.location.reload()">Reset</button>
            </div>
        </div>
    </div>
</div>
<!-- Kunjungan Reset Modal -->

<!-- Edit Alergi Modal -->
<div class="modal fade" id="edit-alergi-modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header card-success text-center" style="font-size: 20px;">
                <div class="modal-title" style="font-size: 20px;">
                    Edit Data Alergi
                </div>
            </div>
            <div class="modal-body">
                <form id="form-alergi" method="POST" action="{{ url('admin/pasien/updateAlergi')}}"
                    data-parsley-validate>
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <div class="form-group form-inline">
                        <label class="col-md-5 col-12 col-form-label p-0" style="text-align: left;">Alergi
                            Pasien</label>
                        <div class="col-md-7 col-12 p-0">
                            <textarea id="alergi" name="alergi" rows="2" class="form-control input-full"
                                placeholder="Masukkan alergi pasien">{{$logPendaftaran->pasien->alergi}}</textarea>
                            <input type="text" id="id" name="id" class="form-control input-full" placeholder="Alergi"
                                value="{{$logPendaftaran->pasien->id}}" hidden>
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                <button id="btn-simpan" type="button" class="btn btn-success">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Edit Alergi Modal -->
@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
    var xxx = 0;

    function setFormAndButtonActive() {
        $('#' + window.localStorage.getItem('FormActive')).click();
        $('#' + window.localStorage.getItem('ButtonActive')).click();
    }

    $('.select2').select2({
        placeholder: {
            text: 'Select an option',
            allowClear: true
        }
    });

    $('#unit_id').on('change', function () {
        if ($('#unit_id').val() === '1') {
            $('#option_teknik_radiologi').show();
            $('#teknik_radiologi_id').attr('required');
        } else {
            $('#option_teknik_radiologi').hide();
            $('#teknik_radiologi_id').removeAttr('required');
        }
    });

    $('.select2').val(null).trigger('change');

    function open_modal(a) {
        $('#form-rujukan')[0].reset();
        $('#dokter_asal_id').val(null).trigger('change');
        $('#unit_id').val(null).trigger('change');
        $('#teknik_radiologi_id').val(null).trigger('change');
        $('#dokter_id').val(null).trigger('change');
        $('.modal-title').html('Rujukan Dari : ' + $(a).data('log_type'));
        $('#rujukan_riwayat_pasien_asal_id').val($(a).data('riwayat_pasien_id'));
        $('#modal-rujukan').modal('show');
    };

    function simpan_rujukan() {
        $('#overlay').show();
        $('#form-rujukan').ajaxForm({
            success: function (response) {
                if (response.status == true) {
                    location.reload();
                }
            },
            error: function () {
                swal({
                    title: 'Transaksi Error',
                    type: 'error',
                    icon: 'error'
                });
            }
        }).submit();
    };

    function submit_form(formNameId, data) {
        $('#overlay').show();
        $('#' + formNameId).ajaxForm({
            data: data,
            success: function (response) {
                if (response.status === true) {
                    $('#overlay').hide();
                    swal({
                        title: response.message,
                        type: 'success',
                        icon: 'success'
                    });
                    location.reload();
                } else {
                    $('#overlay').hide();
                    swal({
                        title: response.message,
                        type: 'warning',
                        icon: 'warning'
                    });
                }
            },
            error: function () {
                $('#overlay').hide();
                swal({
                    title: 'Transaksi Error',
                    type: 'error',
                    icon: 'error'
                });
            }
        }).submit();
    }

    function hapus_row_oral_screening(r, tableNameId) {
        var i = r.parentNode.parentNode.rowIndex;
        document.getElementById(tableNameId).deleteRow(i);
    };

    function open_reset_modal() {
        $('#kunjungan-reset-modal').modal('show');
    };

    function open_alergi_modal() {
        $('#edit-alergi-modal').modal('show');
    };

    function open_finalize_modal(riwayatId) {
        $('#kunjungan-finalize-modal-' + riwayatId).modal('show');
    };

    function finalize(formNameId) {
        submit_form(formNameId, {
            finalize: 1
        });
    }

    function getFormFocus(targetForm) {
        document.getElementById(targetForm).scrollIntoView();
    }

    $('#btn-simpan').on('click', function () {
        if ($('#form-alergi').parsley().validate() == true) {
            $('#overlay').show();
            $('#form-alergi').ajaxForm({
                success: function (response) {
                    if (response.status == true) {
                        location.reload();
                        swal({
                            title: response.message,
                            type: 'success',
                            icon: 'success'
                        });
                        $('#form-alergi')[0].reset();
                        $('#edit-alergi-modal').modal('hide');
                    } else {
                        location.reload();
                        swal({
                            title: response.message,
                            type: 'error',
                            icon: 'error'
                        });
                    }
                    $('#overlay').hide();
                },
                error: function () {
                    swal({
                        title: "Data Gagal Disimpan",
                        type: 'error',
                        icon: 'error'
                    });
                    $('#overlay').hide();
                }
            }).submit();
        }
    });

    function setFormActive(a) {
        window.localStorage.setItem('FormActive', $(a).attr('id'));
    };

    function setButtonActive(a) {
        window.localStorage.setItem('ButtonActive', $(a).attr('id'));
    };

    $(document).ready(function () {
        setFormAndButtonActive();
    });

    $('#billingDiskon').on('keyup', function () {
        var billingGrandTotal = $('#billingGrandTotalAsli').val();
        var billingDiskon = $('#billingDiskon').val();
        var hasilDiskon = billingGrandTotal - numeral(billingDiskon).value();
        $('#billingDiskon').val(numeral(billingDiskon).format('0,0'));
        $('#billingSetelahDiskon').val(numeral(hasilDiskon).format('0,0'));
        $('#billingSetelahDiskonAsli').val(hasilDiskon);

        var hargaSetelahDiskon = $('#billingSetelahDiskonAsli').val();
        var hargaTotal = $('#billingSetelahDiskonAsli').val();
        var bayar = $('#billingBayar').val();
        $('#billingBayar').val(numeral(bayar).format('0,0'));
        var kembalian = numeral(bayar).value() - (hasilDiskon);
        if (kembalian <= 0) {
            $('#billingKembalian').val(kembalian);
        } else {
            $('#billingKembalian').val(numeral(kembalian).format('0,0'));
        }
    });

    $('#billingBayar').on('keyup', function () {
        var billingGrandTotal = $('#billingGrandTotalAsli').val();
        var billingDiskon = $('#billingDiskon').val();
        var hasilDiskon = billingGrandTotal - numeral(billingDiskon).value();
        $('#billingDiskon').val(numeral(billingDiskon).format('0,0'));
        $('#billingSetelahDiskon').val(numeral(hasilDiskon).format('0,0'));
        $('#billingSetelahDiskonAsli').val(hasilDiskon);
        var hargaSetelahDiskon = $('#billingSetelahDiskonAsli').val();

        var hargaTotal = $('#billingSetelahDiskonAsli').val();
        var bayar = $('#billingBayar').val();
        $('#billingBayar').val(numeral(bayar).format('0,0'));
        var kembalian = numeral(bayar).value() - (hasilDiskon);
        if (kembalian <= 0) {
            $('#billingKembalian').val(kembalian);
        } else {
            $('#billingKembalian').val(numeral(kembalian).format('0,0'));
        }
    });

    $('#billingGrandtotalAsli').on('change', function () {
        var billingGrandTotal = $('#billingGrandTotalAsli').val();
        var billingDiskon = $('#billingDiskon').val();
        var hasilDiskon = billingGrandTotal - numeral(billingDiskon).value();
        $('#billingDiskon').val(numeral(billingDiskon).format('0,0'));
        $('#billingSetelahDiskon').val(numeral(hasilDiskon).format('0,0'));
        $('#billingSetelahDiskonAsli').val(hasilDiskon);
        var hargaSetelahDiskon = $('#billingSetelahDiskonAsli').val();

        var hargaTotal = $('#billingSetelahDiskonAsli').val();
        var bayar = $('#billingBayar').val();
        $('#billingBayar').val(numeral(bayar).format('0,0'));
        var kembalian = numeral(bayar).value() - (hasilDiskon);
        if (kembalian <= 0) {
            $('#billingKembalian').val(kembalian);
        } else {
            $('#billingKembalian').val(numeral(kembalian).format('0,0'));
        }
    });

    $(document).ready(function () {
        // numeral.locale('id');
        var grandTotal = $('#billingGrandTotalAsli').val();
        var hargaSetelahDiskonAsli = $('#billingSetelahDiskonAsli').val();
        var bayar = numeral($('#billingBayar').val()).value();
        if (hargaSetelahDiskonAsli == 0) {
            var diskon = 0;
            var hargaSetelahDiskon = grandTotal - diskon;
        } else {
            var diskon = grandTotal - hargaSetelahDiskonAsli;
            var hargaSetelahDiskon = $('#billingSetelahDiskonAsli').val();
        }
        $('#billingBayar').val(numeral(bayar).format('0,0'));
        $('#billingGrandTotal').val(numeral(grandTotal).format('0,0'));
        $('#billingSetelahDiskon').val(numeral(hargaSetelahDiskon).format('0,0'));
        $('#billingDiskon').val(numeral(diskon).format('0,0'));
        var kembalian = numeral(bayar).value() - (grandTotal - diskon);
        if (kembalian <= 0) {
            $('#billingKembalian').val(kembalian);
        } else {
            $('#billingKembalian').val(numeral(kembalian).format('0,0'));
        }
    });

    $('#btn-simpan-billing').on('click', function () {

        swal({
            title: "Apakah Anda yakin menyimpan data?",
            text: "Data yang sudah tersimpan sudah tidak bisa diedit lagi",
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
        }).then((Confirm) => {
            if (Confirm) {
                $('#overlay').show();
                var form_data = $('#logTindakanForm').serialize();
                $.ajax({
                    url: "{{ url('pendaftaran/billing/update') }}",
                    type: "POST",
                    data: form_data,
                    success: function (response) {
                        if (response.status) {
                            $('#overlay').hide();
                            swal({
                                title: response.message,
                                type: 'success',
                                icon: 'success'
                            });
                            location.reload();
                        } else {
                            $('#overlay').hide();
                            swal({
                                title: response.message,
                                type: 'error',
                                icon: 'error'
                            });
                            location.reload();
                        }
                    }
                })
            }
        });
    });

</script>
@endpush
