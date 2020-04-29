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
                                <label class="col-md-4 col-form-label" style="text-align: left;">Nomor Pendaftaran</label>
                                <div class="col-md-8 p-0">
                                    <div class="input-group">
                                        <input type="text" id="nomor_pendaftaran" class="form-control" placeholder="Nomor Pendaftaran" value="">
                                        <div class="input-group-prepend">
                                            <button type="button" id="btn-cari" class="btn btn-info" type="button" style="border-top-right-radius: 4px; border-bottom-right-radius: 4px;">Cari Data</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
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
                        <div class="col-12">
                            <div class="table-responsive">
                                <table id="tabel-odontogram" class="table">
                                    <thead>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>ID Odontogram</th>
                                        <th>Element</th>
                                        <th>Sisi</th>
                                        <th>Diagnosa</th>
                                        <th>Terapi</th>
                                        <th>Keterangan</th>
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
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Kembali</button>
                <button id="btn-simpan" type="button" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
    $(document).ready(function () {
        refresh_data();

        $('#btn-tambah').on('click', function(){
            $('#modal-detail').modal('show');
        });

        $('#btn-cari').on('click', function(){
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
                    if (response.api_result.error==false) {
                        $('#id_pasien').val(response.api_result.data.idpasien);
                        $('#nomor_rm').val(response.api_result.data.no_pasien);
                        $('#nama_pasien').val(response.api_result.data.nama);
                        $('#ktp').val(response.api_result.data.identitas_nomor);
                        $('#jenis_kelamin').val(response.api_result.data.jenis_kelamin);
                        $('#status_pernikahan').val('Belum Menikah');
                        if (response.api_result.data.status_pernikahan==1) {
                            $('#status_pernikahan').val('Sudah Menikah');
                        }
                        $('#tanggal_lahir').val(create_tanggal_indo(response.api_result.data.tanggal_lahir));
                        $('#golongan_darah').val(response.api_result.data.goldarah);
                        $('#agama').val(response.api_result.data.agama);
                        $('#provinsi').val(response.api_result.data.provinsi);
                        $('#kota').val(response.api_result.data.kota);
                        // $('#kecamatan').val(response.api_result.data.kecamatan);
                        // $('#kelurahan').val(response.api_result.data.kelurahan);
                        $('#alamat').val(response.api_result.data.alamat);
                        $('#telepon').val(response.api_result.data.telp);
                        $('#pendidikan_terakhir').val(response.api_result.data.pendidikan);
                        $('#pekerjaan').val(response.api_result.data.pekerjaan);
                        $('#alergi').val('~');
                        tabel_kosong();

                        for (let countOdontogram = 0; countOdontogram < response.api_result.data.rekam_medis.length; countOdontogram++) {
                            let keterangan  = '';
                            let total_biaya = 0;
                            for (let countBiaya = 0; countBiaya < response.api_result.data.rekam_medis[countOdontogram].biaya.length; countBiaya++) {
                                keterangan  = keterangan + 
                                                '<div style="display: flex;">' + 
                                                    '<span style="width: 70%;">' + 
                                                        response.api_result.data.rekam_medis[countOdontogram].biaya[countBiaya].kategori_biaya + 
                                                    '</span>' + 
                                                    '<span style="text-align: right; width: 30%;">' + 
                                                        numeral(response.api_result.data.rekam_medis[countOdontogram].biaya[countBiaya].harga_akhir).format() + 
                                                    '</span>' + 
                                                '</div>';
                                total_biaya = total_biaya + parseFloat(response.api_result.data.rekam_medis[countOdontogram].biaya[countBiaya].harga_akhir);
                            }
                            // Footer Biaya Detail
                            keterangan  = keterangan + 
                                                '<div style="display: flex; border-top: solid 1px #c5c2c2;">' + 
                                                    '<span style="width: 70%; font-weight: bold;">GrandTotal</span>' + 
                                                    '<span style="text-align: right; width: 30%; font-weight: bold;">' + 
                                                        numeral(total_biaya).format() + 
                                                    '</span>' + 
                                                '</div>';

                            let addTableRow     =   '<tr>' +
                                                        '<td>' + (countOdontogram + 1) + '</td>' + 
                                                        '<td>' + create_tanggal_indo(response.api_result.data.rekam_medis[countOdontogram].created) + '</td>' + 
                                                        '<td>' + response.api_result.data.rekam_medis[countOdontogram].idodontogram + '</td>' + 
                                                        '<td>' + response.api_result.data.rekam_medis[countOdontogram].elemen_gigi + '</td>' + 
                                                        '<td>' + response.api_result.data.rekam_medis[countOdontogram].sisi_gigi + '</td>' + 
                                                        '<td>' + response.api_result.data.rekam_medis[countOdontogram].kode_diagnosis + '</td>' + 
                                                        '<td>' + response.api_result.data.rekam_medis[countOdontogram].kode_terapi + '</td>' + 
                                                        '<td>' + keterangan + '</td>' + 
                                                    '<tr>';
                            $('#tabel-odontogram').append(addTableRow);
                        }
                    } else {
                        $('#id_pasien').val('');
                        $('#nomor_rm').val('');
                        $('#nama_pasien').val('');
                        $('#ktp').val('');
                        $('#jenis_kelamin').val('');
                        $('#status_pernikahan').val('');
                        $('#tanggal_lahir').val('');
                        $('#golongan_darah').val('');
                        $('#agama').val('');
                        $('#provinsi').val('');
                        $('#kota').val('');
                        // $('#kecamatan').val('');
                        // $('#kelurahan').val('');
                        $('#alamat').val('');
                        $('#telepon').val('');
                        $('#pendidikan_terakhir').val('');
                        $('#pekerjaan').val('');
                        $('#alergi').val('');
                        tabel_kosong();
                        swal({
                            title: response.api_result.message,
                            type: 'error',
                            icon: 'error'
                        });
                    }
                },
                error: function () {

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
                { data: 'log_pendaftaran.datetime', class: 'text-center',  width: '100px', render: function (data, type, row) {
                        return create_tanggal_indo(data);
                    }
                },
                { data: 'pasien.nomor_rm', class: 'text-center',  width: '100px' },
                { data: 'pasien.nama' },
                { data: 'pasien.kelamin'},
                { data: 'grandTotal', class: 'text-right'},
                { data: 'action', class: 'text-center',  width: '20px', orderable: false, searchable: false }
            ]
        });
    }

    function tabel_kosong(){
        let tabel   = document.getElementById("tabel-odontogram");
        let rows    = tabel.rows.length;
        if (rows>1){
            for (i = 1; i < rows-1; i++) {
                tabel.deleteRow(1);
            }
        }
    }
</script>
@endpush
