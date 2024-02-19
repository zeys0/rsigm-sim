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
                <h2 class="text-white pb-2 fw-bold">Data Kunjungan Pasien</h2>
                <!-- <h5 class="text-white op-7 mb-3">Transaksi Pencatatan Pendaftaran Seluruh Pasien RSIGM Sultan Agung</h5> -->
            </div>
            <div class="ml-md-auto py-2 py-md-0">
                <button type="button" id="btn-pendaftaran-online" class="btn btn-white btn-border btn-round mr-2" style="border: 2px solid white !important; margin-bottom: 10px; font-weight: bold;">
                    Data Pendaftaran Online
                </button>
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
                                <button type="button" id="export_button" class="ml-2 btn btn-success" onclick="export_excel()">Export</button>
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
                                    <th style="text-align: center; vertical-align: middle;">Jenis Kelamin</th>
                                    <th style="text-align: center; vertical-align: middle;">BPJS</th>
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

<!-- Modal Detail Pasien -->
<div class="modal" id="modal-detail">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content"  style="width: auto;">
            <div id="header-modal" class="modal-header">
                <h4 class="modal-title" id="modal-title">Data Pasien Detail</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body" id="modal-body">
                <div class="row mb-5">
                    <div class="col-md-6 col-12">
                        <span class="no-rm"></span><br>
                        <span class="tanggal-pendaftaran"></span><br>
                        <span class="nomor-pendaftaran"></span><br>
                        <span class="nama-pasien"></span><br>
                    </div>
                    <div class="col-md-6 col-12">
                        <span class="umur"></span><br>
                        <span class="kelamin"></span><br>
                        <span class="status-nikah"></span>
                        <br>
                        <span class="telp"></span><br>
                        <span class="alamat"> </span><br>
                    </div>
                </div>

            </div>
            <div class="modal-footer justify-content-between">
            </div>
        </div>
    </div>
</div>

<div class="modal" id="modal-data-pendaftaran">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div id="header-modal" class="modal-header">
                <h4 class="modal-title" id="modal-title">Pendaftaran Online</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body" id="modal-body">
                <div class="row mb-3 ml-2 d-flex align-items-end">
                    <div class="form-group col-2">
                        <label for="tanggal_awal_online">Tanggal awal</label>
                        <input type="text" name="tanggal_awal_online" id="tanggal_awal_online" class="form-control tanggal" autocomplete="off" value="{{ date('d-m-Y') }}">
                    </div>
                    <div class="form-group col-2">
                        <label for="tanggal_akhir_online">Tanggal akhir</label>
                        <input type="text" name="tanggal_akhir_online" id="tanggal_akhir_online" class="form-control input-full tanggal" autocomplete="off" value="{{ date('d-m-Y') }}">
                    </div>
                    <div class="form-group col-2">
                        <button id="btn-filter-online" class="btn btn-success">Filter</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table display table-striped" id="data-pendaftaran-online" width="100%">
                        <thead>
                            <tr>
                                <th style="text-align: center; vertical-align: middle;">No</th>
                                <th style="text-align: center; vertical-align: middle;">No. Pendaftaran</th>
                                <th style="text-align: center; vertical-align: middle;">NIK</th>
                                <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                                <th style="text-align: center; vertical-align: middle;">Unit</th>
                                <th style="text-align: center; vertical-align: middle;">Tanggal Kunjungan</th>
                                <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <div class='btn-group'>
                    <a id="cetakLabelonline" class='btn btn-info' target='_blank'>
                        <i class='icon-printer'> </i>&nbsp;&nbsp;Cetak label
                    </a>
                    <a id="cetakkartuonline" class='btn btn-success' target='_blank'>
                        <i class='icon-printer'> </i>&nbsp;&nbsp;Cetak kartu
                    </a>
                    <a id="cetakformulironline" class='btn btn-warning' target='_blank'>
                        <i class='icon-printer'> </i>&nbsp;&nbsp;Cetak Formulir
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
    var informasiPasien1;
    var informasiPasien2;

    $('.select2').select2();

    $(document).ready(function () {
        refresh_data();
        $('#btn-tambah').on('click', function () {
            location.replace('{{ url("pendaftaran/form") }}');
        });

        $('#tabel-data').on('click', '#btn-edit', function () {
            view_pasien_detail($(this).data('kode'));
        });

        $('#btn-filter-online').on('click', function() {
            data_pendaftaran_online();
        });


        $('#data-pendaftaran-online tbody').on('click', 'tr', function() {
            if($(this).hasClass('bg-info')) {
                $(this).removeClass('bg-info');
            } else {
                var nomorpendaftaran = $(this).find('td:nth-child(2)').html();
                var nik = $(this).find('td:nth-child(3)').html();
                var idpendaftarantemp = $(this).find('button').data('id');
                var idpasientemp = $(this).find('button').data('pasienid');
                $('tr.bg-info').removeClass('bg-info');
                $(this).addClass('bg-info');
                if (idpendaftarantemp && idpasientemp) {
                    $('#cetakLabelonline').show();
                    $('#cetakkartuonline').show();
                    $('#cetakformulironline').show();
                }
                $('#cetakLabelonline').attr('href', '/pendaftaran/cetaklabel/' + idpasientemp + '/temp');
                $('#cetakkartuonline').attr('href', '/pendaftaran/cetakkartu/' + idpasientemp + '/temp');
                $('#cetakformulironline').attr('href', '/pendaftaran/cetakformulir/' + idpendaftarantemp + '/temp');
            }
        });
    });

    function data_pendaftaran_online() {
        table = $('#data-pendaftaran-online').DataTable({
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
                url: "{{ action('PendaftaranTmpController@getDataPendaftaranOnline') }}",
                method: 'POST',
                data: {
                    tanggal_awal_online: $('#tanggal_awal_online').val(),
                    tanggal_akhir_online: $('#tanggal_akhir_online').val(),
                }
            },
            columns: [
                { data: 'DT_RowIndex', class: 'text-center', width: '20px', orderable: false, searchable: false },
                { data: 'nomor_pendaftaran', class: 'text-center', width: '120px' },
                { data: 'pasien_ktp', defaultContent:'Belum terdaftar' },
                { data: 'pasien_name' },
                { data: 'poli_unit', class:'text-center',  width: '100px' },
                { data: 'tanggal_kunjungan', class:'text-center', width: '150px'},
                { data: 'action', class: 'text-center', width: '20px', orderable: false, searchable: false }
            ]
        });
    }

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
                url: "{{ action('PendaftaranController@dataPendaftaranPasien') }}",
                method: 'POST',
                data: {
                    tanggal_awal: $('#tanggal_awal').val(),
                    tanggal_akhir: $('#tanggal_akhir').val(),
                    pasien_type: $('#pasien_type').val(),
                }
            },
            columns: [
                { data: 'DT_RowIndex',        class: 'text-center', width: '20px', orderable: false, searchable: false },
                { data: 'nomor_pendaftaran',  class: 'text-center', width: '120px' },
                { data: 'nomor_rm',    class: 'text-center', width: '110px' },
                { data: 'created_at',         class: 'text-center', width: '140px' },
                { data: 'pasien.nama'},
                { data: 'pasien.kelamin' },
                { data: 'sep' },
                { data: 'instalasi',          width: '200px',       orderable: false, searchable: false },
                { data: 'action',             class: 'text-center', width: '20px', orderable: false, searchable: false }
            ]
        });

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
            if(element.nosep == '' || element.nosep == null) {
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
            } else {
              $('.modal-footer').html("<div class='btn-group'> " +
                "<a href='/bpjsService/printSep/" + element.nosep + "' class='btn btn-primary' target='_blank'>" +
                "<i class='icon-printer'> </i>&nbsp;&nbsp;Cetak SEP</a>" +
                "<a href='/pendaftaran/cetaklabel/" + idPasien + cetakdetail + "' class='btn btn-info' target='_blank'>" +
                "<i class='icon-printer'> </i>&nbsp;&nbsp;Cetak label</a>" +
                "<a href='/pendaftaran/cetakkartu/" + idPasien + cetakdetail +
                "' class='btn btn-success' target='_blank'>" +
                "<i class='icon-printer'> </i>&nbsp;&nbsp;Cetak kartu</a>" +
                "<a href='/pendaftaran/" + isradiologi + "/" + idPendaftaran +
                "' class='btn btn-warning' target='_blank'>" +
                "<i class='icon-printer'> </i>&nbsp;&nbsp;Cetak Formulir</a>" +
                " </div>");
            }
        });
    }

    $('#btn-pendaftaran-online').on('click', function() {
        $('#cetakLabelonline').hide();
        $('#cetakkartuonline').hide();
        $('#cetakformulironline').hide();
        data_pendaftaran_online();
        $('#modal-data-pendaftaran').modal('show');
    });

    $(document).on('click', '.btn-import-data', function(){
        swal({
            title: 'Tambahkan data',
            text: 'Apakah anda yakin menambahkan data ini?',
            icon: 'warning',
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
                        text: 'Tambahkan',
                        className: 'btn btn-success'
                    }
                }

        }).then((Confirm) => {
            if (Confirm) {
                $('#overlay').show();
                var id = $(this).data('id');
                $.ajax({
                    url: "{{ action('PendaftaranTmpController@importDataToPendaftaran') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        id: id
                    },
                    method: 'POST',
                    success: function(response) {
                        if (response.status) {
                            $('#overlay').hide();
                            swal({
                                title: response.message,
                                type: 'success',
                                icon: 'success'
                            }).then((Confirm) => {
                                location.reload();
                            });
                        } else {
                            $('#overlay').hide();
                            swal({
                                title: response.message,
                                type: 'error',
                                icon: 'error'
                            });
                        }
                    }
                });
            }
        })
    });

    $('#filter_button').on('click', function() {
        refresh_data();
    })

    function export_excel() {
        var tanggal_awal = $('#tanggal_awal').val();
        var tanggal_akhir = $('#tanggal_akhir').val();
        var pasien_type = $('#pasien_type').val();
        var nama_laporan = 'Data Pendaftaran'

        window.location = '{{ url("pendaftaran/print/excel?") }}' +
            'tanggal_awal=' + tanggal_awal + '&tanggal_akhir=' + tanggal_akhir +'&nama_laporan=' + nama_laporan +
            '&pasien_type=' + pasien_type;
    }
</script>
@endpush
