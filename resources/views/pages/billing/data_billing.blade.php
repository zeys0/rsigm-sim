@extends('layouts.master')

@section('css')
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
        align-items: flex-start;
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
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Billing</h2>
            </div>
            <div class="ml-md-auto py-2 py-md-0">
                <button type="button" id="btn-topup" class="btn btn-white btn-border btn-round mr-2" style="border: 2px solid white !important; margin-bottom: 10px; font-weight: bold;">
                    Top-Up Deposit DGM
                </button>
                <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2" style="border: 2px solid white !important; margin-bottom: 10px; font-weight: bold;">
                    Import data dari Klinik Integrasi
                </button>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    @if(session('info'))
    <div class="alert alert-info" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                aria-hidden="true">&times;</span></button>
        {{ session('info') }}
    </div>
    @endif
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tabel-data" class="display table table-striped" width="100%">
                            <thead>
                                <tr>
                                    <th style="text-align: center; vertical-align: middle;">No</th>
                                    <th style="text-align: center; vertical-align: middle;">No Pendaftaran</th>
                                    <th style="text-align: center; vertical-align: middle;">Tgl. Daftar</th>
                                    <th style="text-align: center; vertical-align: middle;">Nomor RM</th>
                                    <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                                    <th style="text-align: center; vertical-align: middle;">Kelamin</th>
                                    <th style="text-align: center; vertical-align: middle;">Total</th>
                                    <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i>
                                    </th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal" id="modal-detail">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div id="header-modal" class="modal-header bg-success">
                <h4 class="modal-title" id="modal-title"><b>Import Data dari Klinik Integrasi</b></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-detail" data-parsley-validate method="POST" action="">
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <div class="row" style="border-bottom: 1px solid #e9ecef; padding-bottom: 5px; margin-bottom: 5px;">
                        <div class="col-md-6 col-sm-6 col-12">
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label p-0" style="text-align: left;">Nomor RM/Nama Pasien</label>
                                <div class="col-md-8 p-0">
                                    <select id="nomor_pendaftaran" name="nomor_pendaftaran" class="form-group input-full required select2" style="width: 100%;">
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="display: none;">
                        <div class="col-md-6 col-sm-6 col-12">
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Nomor RM</label>
                                <div class="col-md-8 p-0">
                                    <input type="hidden" id="id_pasien" class="form-control input-full" placeholder="ID Pasien" />
                                    <input type="text" id="nomor_rm" class="form-control input-full" placeholder="Nomor RM" />
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Nama Pasien</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="nama_pasien" class="form-control input-full" placeholder="Nama Pasien" />
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">KTP</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="ktp" name="ktp" class="form-control input-full" placeholder="KTP" />
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Kelamin</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="jenis_kelamin" name="jenis_kelamin" class="form-control input-full" placeholder="Jenis Kelamin" />
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Status Pernikahan</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="status_pernikahan" name="status_pernikahan" class="form-control input-full" placeholder="Status Pernikahan" />
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Lahir</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="tanggal_lahir" name="tanggal_lahir" class="form-control input-full" placeholder="Tanggal Lahir" />
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Golongan Darah</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="golongan_darah" name="golongan_darah" class="form-control input-full" placeholder="Golongan Darah" />
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Agama</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="agama" name="agama" class="form-control input-full" placeholder="Agama" />
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Provinsi</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="provinsi" name="provinsi" class="form-control input-full" placeholder="Provinsi" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6 col-12">
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Kota</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="kota" name="kota" class="form-control input-full" placeholder="Kota" />
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Kecamatan</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="kecamatan" name="kecamatan" class="form-control input-full" placeholder="Kecamatan" />
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Kelurahan</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="kelurahan" name="kelurahan" class="form-control input-full" placeholder="Kelurahan" />
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Alamat</label>
                                <div class="col-md-8 p-0">
                                    <textarea type="text" id="alamat" name="alamat" class="form-control input-full" placeholder="Alamat" style="height: 94px !important;"></textarea>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="telepon" name="telepon" class="form-control input-full" placeholder="Telepon" />
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Pendidikan Terakhir</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="pendidikan_terakhir" name="pendidikan_terakhir" class="form-control input-full" placeholder="Pendidikan Terakhir" />
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Pekerjaan</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="pekerjaan" name="pekerjaan" class="form-control input-full" placeholder="Pekerjaan" />
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Alergi</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="alergi" name="alergi" class="form-control input-full" placeholder="Alergi" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <!-- <div class="col-md-4 col-sm-6 col-12">
                            <span style="width: 100%; font-weight: bold; font-size: 18px;">Informasi Mahasiswa</span>
                            <div id="data_mahasiswa"></div>
                        </div> -->
                        <div class="col-md-8 col-sm-6 col-12">
                            <span style="width: 100%; font-weight: bold; font-size: 18px;">Informasi Pasien</span>
                            <div class="row">
                                <div class="col-md-6 col-12">
                                    <div id="data_pasien1"></div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div id="data_pasien2"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="table-responsive">
                                <table id="tabel-odontogram" class="table" style="margin-top: 15px;">
                                    <thead>
                                        <th style="border-top: 2px solid #dee2e6;">No</th>
                                        <th style="border-top: 2px solid #dee2e6;">Tanggal</th>
                                        <th style="border-top: 2px solid #dee2e6;">ID Odontogram</th>
                                        <th class="text-center" style="border-top: 2px solid #dee2e6;">Diagnosa</th>
                                        <th class="text-center" style="border-top: 2px solid #dee2e6;">Terapi</th>
                                        <th style="border-top: 2px solid #dee2e6;">Keterangan</th>
                                        <th class="text-center" style="border-top: 2px solid #dee2e6;">Action</th>
                                    </thead>
                                    <tbody>
                                        
                                    </tbody>
                                </table>
                                
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-warning pull-left" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
    $(document).ready(function () {
        $('#overlayTable').hide();
        refresh_data();

        $('#btn-tambah').on('click', function(){
            $('#modal-detail').modal('show');
        });

        $('#btn-topup').on('click', function(){
            location.replace('{{ url("/billing/top-up") }}');
        });

        $('#nomor_pendaftaran').on('change', function(){
            $('#overlay').show();
            $('#overlayTable').show();
            $.ajax({
                type: 'ajax',
                method: 'get',
                url: '{{ url("/billing/importFormKlinikIntegrasi") }}',
                data: {
                    'no_pasien' : $('#nomor_pendaftaran').val()
                },
                async: true,
                dataType: 'json',
                success: function (response) {
                    $('#overlayTable').show();
                    if (response.api_result.error==false) {
                        let status_nikah = 'Belum Menikah';
                        if (response.api_result.data.status_pernikahan==2) {
                            status_nikah = 'Sudah Menikah';
                        }
                        let info_pasien1 =  '<table>' +
                                                '<tr>' +
                                                    '<td>Nomor RM</td>' +
                                                    '<td>:</td>' +
                                                    '<td>' + response.api_result.data.no_pasien + '</td>' +
                                                '</tr>' + 
                                                '<tr>' +
                                                    '<td>Nama Pasien</td>' +
                                                    '<td>:</td>' +
                                                    '<td>' + response.api_result.data.nama + '</td>' +
                                                '</tr>' + 
                                                '<tr>' +
                                                    '<td>Identitas</td>' +
                                                    '<td>:</td>' +
                                                    '<td>' + response.api_result.data.identitas_nomor + ' (' + response.api_result.data.identitas + ')</td>' +
                                                '</tr>' + 
                                                '<tr>' +
                                                    '<td>Jenis Kelamin</td>' +
                                                    '<td>:</td>' +
                                                    '<td>' + response.api_result.data.jenis_kelamin + '</td>' +
                                                '</tr>' + 
                                                '<tr>' +
                                                    '<td>Golongan Darah</td>' +
                                                    '<td>:</td>' +
                                                    '<td>' + response.api_result.data.goldarah + '</td>' +
                                                '</tr>' + 
                                                '<tr>' +
                                                    '<td>Tempat Lahir</td>' +
                                                    '<td>:</td>' +
                                                    '<td>' + response.api_result.data.tempat_lahir + '</td>' +
                                                '</tr>' + 
                                                '<tr>' +
                                                    '<td>Tanggal Lahir</td>' +
                                                    '<td>:</td>' +
                                                    '<td>' + getTanggalCovert(response.api_result.data.tanggal_lahir) + '</td>' +
                                                '</tr>' + 
                                                '<tr>' +
                                                    '<td>Agama</td>' +
                                                    '<td>:</td>' +
                                                    '<td>' + response.api_result.data.agama + '</td>' +
                                                '</tr>' + 
                                            '</table>';
                        let info_pasien2 =  '<table>' +
                                                '<tr>' +
                                                    '<td>Status Pernikahan</td>' +
                                                    '<td>:</td>' +
                                                    '<td>' + status_nikah + '</td>' +
                                                '</tr>' + 
                                                '<tr>' +
                                                    '<td>Provinsi</td>' +
                                                    '<td>:</td>' +
                                                    '<td>' + response.api_result.data.provinsi + '</td>' +
                                                '</tr>' + 
                                                '<tr>' +
                                                    '<td>Kota</td>' +
                                                    '<td>:</td>' +
                                                    '<td>' + response.api_result.data.kota + '</td>' +
                                                '</tr>' + 
                                                '<tr>' +
                                                    '<td>Alamat</td>' +
                                                    '<td>:</td>' +
                                                    '<td>' + response.api_result.data.alamat + '</td>' +
                                                '</tr>' + 
                                                '<tr>' +
                                                    '<td>Telepon</td>' +
                                                    '<td>:</td>' +
                                                    '<td>' + response.api_result.data.telp + '</td>' +
                                                '</tr>' + 
                                                '<tr>' +
                                                    '<td>Pendidikan</td>' +
                                                    '<td>:</td>' +
                                                    '<td>' + response.api_result.data.pendidikan + '</td>' +
                                                '</tr>' + 
                                                '<tr>' +
                                                    '<td>Pekerjaan</td>' +
                                                    '<td>:</td>' +
                                                    '<td>' + response.api_result.data.pekerjaan + '</td>' +
                                                '</tr>' + 
                                            '</table>';
                        $('#data_pasien1').html(info_pasien1);
                        $('#data_pasien2').html(info_pasien2);
                        tabel_kosong();
                        let totalData = 0;

                        for (let countOdontogram = 0; countOdontogram < response.api_result.data.rekam_medis.length; countOdontogram++) {
                            let keterangan  = '';
                            let total_biaya = 0;
                            let status_bayar= '';
                            let idpetugas = response.api_result.data.rekam_medis[countOdontogram].idpetugas;
                            let petugasid = response.api_result.data.rekam_medis[countOdontogram].petugas.id;
                            

                            for (let countBiaya = 0; countBiaya < response.api_result.data.rekam_medis[countOdontogram].biaya.length; countBiaya++) {
                                keterangan  = keterangan + 
                                                '<div style="display: flex;">' + 
                                                    '<span style="width: 70%;">' + 
                                                        response.api_result.data.rekam_medis[countOdontogram].biaya[countBiaya].nama_biaya + 
                                                    '</span>' + 
                                                    '<span style="text-align: right; width: 30%;">' + 
                                                        numeral(response.api_result.data.rekam_medis[countOdontogram].biaya[countBiaya].harga_akhir).format() + 
                                                    '</span>' + 
                                                '</div>';
                                total_biaya = total_biaya + parseFloat(response.api_result.data.rekam_medis[countOdontogram].biaya[countBiaya].harga_akhir);
                                status_bayar= response.api_result.data.rekam_medis[countOdontogram].biaya[countBiaya].status;
                            }

                            // Footer Biaya Detail
                            keterangan  = keterangan + 
                                                '<div style="display: flex; border-top: solid 1px #c5c2c2;">' + 
                                                    '<span style="width: 70%; font-weight: bold;">GrandTotal</span>' + 
                                                    '<span style="text-align: right; width: 30%; font-weight: bold;">' + 
                                                        numeral(total_biaya).format() + 
                                                    '</span>' + 
                                                '</div>';

                            let ok1     = '~';
                            if (response.api_result.data.rekam_medis[countOdontogram].approval_diagnosis!="0") {
                                ok1     = '<span class="fas fa-check-square" style="color: green;"> OK1<span>';
                            }

                            let ok2     = '~';
                            if (response.api_result.data.rekam_medis[countOdontogram].approval_terapi!="0") {
                                ok2     = '<span class="fas fa-check-square" style="color: green;"> OK2<span>';
                            }
                            let url_target  = "{{url('/billing/createBilling')}}";
                            
                            let button;

                            var idodontogram = response.api_result.data.rekam_medis[countOdontogram].idodontogram;
                            
                            // Jika status LUNAS jangan tampilkan dan total_biaya lebih dari 0
                            if ( status_bayar != 'LUNAS' && total_biaya > 0 ) {
                                if ( idpetugas == petugasid ) {
                                    totalData++;
                                    // validasi bottom ok1 dan ok2
                                    $.ajax({
                                        type: 'ajax',
                                        method: 'post',
                                        url: '{{ url("billing/validation") }}',
                                        data: {
                                            "idodontogram": idodontogram,
                                            _token : $('meta[name="csrf-token"]').attr('content')
                                        },
                                        success: function (validasi) {
                                            if(validasi.status){
                                                if (response.api_result.data.rekam_medis[countOdontogram].approval_terapi!="0" && response.api_result.data.rekam_medis[countOdontogram].approval_diagnosis!="0"){
                                                    button      = '<form method="POST" action="' + url_target + '">{{ csrf_field() }} {{ method_field("POST") }}' +
                                                                    '<input type="hidden" name="no_pasien" value="' + response.api_result.data.no_pasien + '"/>' +
                                                                    '<textarea type="hidden" name="data" style="display: none;">' + JSON.stringify(response.api_result.data.rekam_medis[countOdontogram].biaya) + '</textarea>' +
                                                                    '<button type="submit" class="btn btn-info btn-sm">Bayar</button>'
                                                                '</form>';
                                                }else{
                                                    button      = '<form method="POST" action="' + url_target + '">{{ csrf_field() }} {{ method_field("POST") }}' +
                                                                    '<input type="hidden" name="no_pasien" value="' + response.api_result.data.no_pasien + '"/>' +
                                                                    '<textarea type="hidden" name="data" style="display: none;">' + JSON.stringify(response.api_result.data.rekam_medis[countOdontogram].biaya) + '</textarea>' +
                                                                    '<button type="submit" class="btn btn-info btn-sm" disabled>Bayar</button>'
                                                                '</form>';
                                                }
                                            }else{
                                                button      = '<form method="POST" action="' + url_target + '">{{ csrf_field() }} {{ method_field("POST") }}' +
                                                                    '<input type="hidden" name="no_pasien" value="' + response.api_result.data.no_pasien + '"/>' +
                                                                    '<textarea type="hidden" name="data" style="display: none;">' + JSON.stringify(response.api_result.data.rekam_medis[countOdontogram].biaya) + '</textarea>' +
                                                                    '<button type="submit" class="btn btn-info btn-sm" disabled>Bayar</button>'
                                                                '</form>';
                                            } 

                                            let addTableRow     =   '<tr>' +
                                                                        '<td>' + (countOdontogram + 1) + '</td>' + 
                                                                        '<td>' + create_tanggal_indo(response.api_result.data.rekam_medis[countOdontogram].created) + '</td>' + 
                                                                        '<td>' + response.api_result.data.rekam_medis[countOdontogram].idodontogram + '</td>' + 
                                                                        '<td class="text-center">' + ok1 + '</td>' + 
                                                                        '<td class="text-center">' + ok2 + '</td>' + 
                                                                        '<td>' + keterangan + '</td>' + 
                                                                        '<td class="text-center" style="width: 110px; vertical-align: middle !important;">' + button + '</td>' + 
                                                                    '</tr>';
                                            $('#tabel-odontogram').append(addTableRow);
                                            
                                        }
                                    });
                                }
                            } 

                            let info_mahasiswa = '<table>' +
                                                    '<tr>' +
                                                        '<td>Nomor</td>' +
                                                        '<td>:</td>' +
                                                        '<td>' + response.api_result.data.rekam_medis[countOdontogram].petugas.username  + '</td>' +
                                                    '</tr>' + 
                                                    '<tr>' +
                                                        '<td>Nama</td>' +
                                                        '<td>:</td>' +
                                                        '<td>' + response.api_result.data.rekam_medis[countOdontogram].petugas.display_name  + '</td>' +
                                                    '</tr>' + 
                                                    '<tr>' +
                                                        '<td>Email</td>' +
                                                        '<td>:</td>' +
                                                        '<td>' + response.api_result.data.rekam_medis[countOdontogram].petugas.email  + '</td>' +
                                                    '</tr>' + 
                                                '</table>';
                            $('#data_mahasiswa').html(info_mahasiswa);
                            
                        }
                        $('#overlayTable').hide();

                        if ( totalData == 0 ) {
                            var notFound = "<tr class='text-center'>" +
                                            '<td colspan="7">Belum ada data</td>'
                                        '</tr>';
                            $('#tabel-odontogram').append(notFound);
                        }

                    } else {
                        $('#data_mahasiswa').html(info_mahasiswa);
                        $('#data_pasien').html(info_mahasiswa);
                        tabel_kosong();
                        $('#overlay').hide();
                        swal({
                            title: response.api_result.message,
                            type: 'error',
                            icon: 'error'
                        });
                    }
                    $('#overlay').hide();
                },
                error: function () {
                    $('#overlay').hide();
                }
            });
        });
    });

    function refresh_data() {
        tabel = $('#tabel-data').DataTable({
            destroy: true,
            paginate: true,
            info: true,
            sort: true,
            processing: true,
            serverSide: true,
            order: [ [1, 'desc'] ],
            ajax: {
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: "{{ url('billing/listdata') }}",
                method: 'GET',
                data: {}
            },
            columns: [
                { data: 'DT_RowIndex', class: 'text-center',  width: '20px', orderable: false, searchable: false },
                { data: 'log_pendaftaran.nomor_pendaftaran', class: 'text-center',  width: '130px' },
                { data: 'datetime', class: 'text-center',  width: '100px'},
                { data: 'pasien.nomor_rm', class: 'text-center',  width: '100px' },
                { data: 'pasien.nama' },
                { data: 'pasien.kelamin'},
                { data: 'grand_total', class: 'text-right'},
                { data: 'action', class: 'text-center',  width: '20px', orderable: false, searchable: false }
            ]
        });
    }

    function tabel_kosong(){
        let tabel   = document.getElementById("tabel-odontogram");
        let rows    = tabel.rows.length;
        if (rows>1){
            for (i = 1; i <= rows-1; i++) {
                tabel.deleteRow(1);
            }
        }
    }

    function pushBilling(a) {
        swal({
            title: 'Hapus data',
            text: "Apakah anda yakin akan menghapus data ini ?",
            type: 'warning',
            icon: "warning",
            showLoaderOnConfirm: true,
            buttons: {
                cancel: {
                    visible: true,
                    text: 'Batal',
                    className: 'btn btn-warning'
                },
                confirm: {
                    text: 'Hapus',
                    className: 'btn btn-danger'
                }
            }
        }).then((Delete) => {
            if (Delete) {
                $('#overlay').show();
                $.ajax({
                    type: 'ajax',
                    method: 'post',
                    url: '{{ url("/billing/createBilling") }}',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "data": $(a).data('key')
                    },
                    async: true,
                    dataType: 'json',
                    success: function (response) {
                        tabel.ajax.reload();
                        $('#overlay').hide();
                        swal({
                            title: response.message,
                            type: 'success',
                            icon: 'success'
                        });
                    },
                    error: function () {
                        tabel.ajax.reload();
                        $('#overlay').hide();
                        swal({
                            title: response.message,
                            type: 'error',
                            icon: 'error'
                        });
                    }
                });
            } else {
                swal.close();
            }
        });
    }

    $('#nomor_pendaftaran').select2({
        ajax: {
            url: '{{ url("/billing/getDataPasien") }}',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                return {
                    q       : params.term, // search term
                    page    : 20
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
        placeholder: '-- Nomor RM / Nama Pasien --',
        minimumInputLength: 0,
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

        $container.find(".select2-result-repository__title").text(repo.text);
        $container.find(".select2-result-repository__address").append(repo.alamat);
        $container.find(".select2-result-repository__birthday").append(create_tanggal_indo(repo.tanggal_lahir));
        $container.find(".select2-result-repository__phone").append(repo.id);

        return $container;
    }

    function formatRepoSelection(repo) {
        return repo.text || repo.text;
    }

    function getTanggalCovert(date) {
        var month = new Array();
            month[0] = "Jan";
            month[1] = "Febr";
            month[2] = "Mar";
            month[3] = "Apr";
            month[4] = "Mei";
            month[5] = "Jun";
            month[6] = "Jul";
            month[7] = "Aug";
            month[8] = "Sep";
            month[9] = "Okt";
            month[10] = "Nov";
            month[11] = "Des";

        var d = new Date(date),
            month = month[d.getMonth()],
            day = d.getDate(),
            year = d.getFullYear();

        if (month.length < 2) month = '0' + month;
        if (day.length < 2) day = '0' + day;

        return [day, month, year ].join(' ');   
    }


    $(document).ready(function() {
        @if(session('error'))
        swal({
            title: "{{ session('error') }}",
            icon: 'error',
            type: 'error',
        });
        @endif
    })
</script>
@endpush
