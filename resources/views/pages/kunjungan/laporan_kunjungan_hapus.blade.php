@extends('layouts.master')

@section('css')
<!-- code css here -->
<style>
    #header-modal {
        background-color: #31CE36;
        color: #fff;
    }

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
        align-items: left;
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
                <h2 class="text-white pb-2 fw-bold">Hapus Data Kunjungan Pasien</h2>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <div class="row d-flex align-items-end">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tanggal_awal">Tanggal Awal</label>
                                <input type="text" class="form-control tanggal" name="tanggal_awal" id="tanggal_awal" value="{{ date('d-m-Y') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tanggal_akhir">Tanggal Akhir</label>
                                <input type="text" class="form-control tanggal" name="tanggal_akhir" id="tanggal_akhir" value="{{ date('d-m-Y') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="pasien_type">Tipe Pasien</label>
                                <select name="pasien_type" id="pasien_type" class="custom-select">
                                    <option value="all">Semua Pasien</option>
                                    <option value="pasien">Pasien</option>
                                    <option value="pasien_luar">Pasien Luar</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <button type="button" id="filter_button" class="btn btn-success">Filter</button>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="table-responsive">
                        <table id="tabel-data" class="display table table-striped" width="100%">
                            <thead>
                                <tr>
                                    <th style="text-align: center; vertical-align: middle;">No</th>
                                    <th style="text-align: center; vertical-align: middle;">No Pendaftaran</th>
                                    <th style="text-align: center; vertical-align: middle;">Nomor RM</th>
                                    <th style="text-align: center; vertical-align: middle;">Tanggal</th>
                                    <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                                    <th style="text-align: center; vertical-align: middle;">Instalasi</th>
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
@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
    $(document).ready(function () {
        refresh_data();

        $('#filter_button').on('click', function() {
            refresh_data();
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
            order: [
                [1, 'desc']
            ],
            ajax: {
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ action('KunjunganController@data') }}",
                method: 'POST',
                data: {
                    tanggal_awal: $('#tanggal_awal').val(),
                    tanggal_akhir: $('#tanggal_akhir').val(),
                    pasien_type: $('#pasien_type').val(),
                }
            },
            columns: [
                { data: 'DT_RowIndex', class: 'text-center', width: '20px', orderable: false, searchable: false },
                { data: 'nomor_pendaftaran', class: 'text-center', width: '120px' },
                { data: 'nomor_rm', class: 'text-center', width: '110px' },
                { data: 'created_at', class: 'text-center', width: '140px' },
                { data: 'namaPasien' },
                { data: 'instalasi', width: '200px', orderable: false, searchable: false },
                { data: 'action', class: 'text-center', width: '20px', orderable: false, searchable: false }
            ]
        });
    }

    $('#tabel-data').on('click', '.btn-trig', function () {
            $('#modal-detail').modal('show');
            var element = $(this).data();

            function getAge(dateString) {
                var today = new Date();
                var birthDate = new Date(dateString);
                var age = today.getFullYear() - birthDate.getFullYear();
                var m = today.getMonth() - birthDate.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }
                return age;
            }
            var idPasien = element.id;
            var idPendaftaran = element.iddaftar;
            var no_pendaftaran = element.nopendaftaran.slice(9, 13);
            var tahun = element.tglpendaftaran.slice(0, 4);
            var bulan = element.tglpendaftaran.slice(5, 7);
            var hari = element.tglpendaftaran.slice(8, 10);
            var tgl_pendaftaran = hari + "-" + bulan + "-" + tahun;

            var jenis_kelamin = element.kelamin;
            var icon_jenis_kelamin = "";
            if (jenis_kelamin == "Laki-laki") {
                icon_jenis_kelamin = "<i class='icon-symbol-male'> </i> &nbsp;&nbsp;";
            } else {
                icon_jenis_kelamin = "<i class='icon-symbol-female'> </i> &nbsp;&nbsp;";
            }

            var status_menikah = element.nikah;
            var icon_nikah = "";
            if (status_menikah == "Belum Menikah") {
                icon_nikah = "<i class='flaticon-like-1'> </i> &nbsp;&nbsp;";
            } else {
                icon_nikah = "<i class='fas fa-heart' style='color: red;'> </i> &nbsp;&nbsp;";
            }
            var type = element.type;
            var cetakdetail = (type == 'pasien_luar') ? '/luar' : '';
            var isradiologi = (element.instalasi == 'radiologi') ? 'cetakformulirRadiologi' : 'cetakformulir';

            $('.nomor-pendaftaran').html("<i class='fas fa-list-ol'></i>  &nbsp;&nbsp;" + no_pendaftaran);
            $('.tanggal-pendaftaran').html("<i class='icon-calendar'></i> &nbsp;&nbsp;" + tgl_pendaftaran);
            $('.no-rm').html("<strong> <i class='icon-notebook'></i>&nbsp;&nbsp;" + element.norm + "</strong>");
            $('.nama-pasien').html("<i class='icon-user'></i> &nbsp;&nbsp;" + element.nama);
            $('.umur').html("<i class='icon-present'></i> &nbsp;&nbsp;" + getAge(element.tgllhr) + " tahun");
            $('.kelamin').html(icon_jenis_kelamin + "" + element.kelamin);
            $('.status-nikah').html(icon_nikah + "" + element.nikah);
            $('.telp').html("<i class='icon-phone'></i> &nbsp;&nbsp;" + element.telp);
            if(element.kelurahan != '') {
                $('.alamat').html("<i class='icon-map'></i> &nbsp;&nbsp;" + element.alamat + ", " + element
                    .kelurahan + ", " + element.kecamatan + ", " + element.kota + ", " + element.provinsi);
            } else {
                $('.alamat').html("<i class='icon-map'></i> &nbsp;&nbsp;" + element.alamat);
            }
            $('.modal-footer').html("<div class='btn-group'> " +
                "<a href='/pendaftaran/cetaklabel/" + idPasien + cetakdetail +"' class='btn btn-info' target='_blank'>" +
                "<i class='icon-printer'> </i>&nbsp;&nbsp;Cetak label</a>" +
                "<a href='/pendaftaran/cetakkartu/" + idPasien + cetakdetail +
                "' class='btn btn-success' target='_blank'>" +
                "<i class='icon-printer'> </i>&nbsp;&nbsp;Cetak kartu</a>" +
                "<a href='/pendaftaran/" + isradiologi + "/" + idPendaftaran +
                "' class='btn btn-warning' target='_blank'>" +
                "<i class='icon-printer'> </i>&nbsp;&nbsp;Cetak Formulir</a>" +
                " </div>");
        });
</script>
@endpush
