@extends('layouts.master') @section('css')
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
@endsection @section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div
            class="d-flex align-items-left align-items-md-center flex-column flex-md-row"
        >
            <div>
                <h2 class="text-white pb-2 fw-bold">Detail Pasien</h2>
                <h5 class="text-white op-7 mb-3">
                    Penambahan data pasien hanya bisa melalui menu pendaftaran
                </h5>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <h2>
                        <b>{{ $pasien->nama }}</b>
                    </h2>
                    <div class="row">
                        <div class="col-md-4 col-12">
                            <span
                                ><i class="icon-notebook"></i>&nbsp;&nbsp;Nomor
                                RM : <b>{{ $pasien->nomor_rm}}</b></span
                            ><br />
                            @if($pasien->ktp != null)
                            <span
                                ><i class="icon-user"></i>&nbsp;&nbsp;KTP :
                                <b>{{ $pasien->ktp}}</b></span
                            ><br />
                            @endif @if($pasien->sim != null)
                            <span
                                ><i class="icon-user"></i>&nbsp;&nbsp;SIM :
                                <b>{{ $pasien->sim}}</b></span
                            ><br />
                            @endif @if($pasien->passport != null)
                            <span
                                ><i class="icon-user"></i>&nbsp;&nbsp;Passport :
                                <b>{{ $pasien->passport}}</b></span
                            ><br />
                            @endif
                            <span
                                ><i class="icon-drawer"></i
                                >&nbsp;&nbsp;{{ $pekerjaan->pekerjaan}}</span
                            ><br />
                            <span
                                ><i class="icon-present"></i
                                >&nbsp;&nbsp;{{ $pasien->tanggal_lahir}} (<span
                                    id="usia"
                                    >0 Tahun</span
                                >)</span
                            ><br />
                            @if($pasien->kelamin == 'Laki-laki')
                            <span
                                ><i class="icon-symbol-male"></i
                                >&nbsp;&nbsp;{{ $pasien->kelamin}}</span
                            ><br />
                            @elseif($pasien->kelamin == 'Perempuan')
                            <span
                                ><i class="icon-symbol-female"></i
                                >&nbsp;&nbsp;{{ $pasien->kelamin}}</span
                            ><br />
                            @endif
                            <span
                                ><i class="fas fa-heart" style="color: red;"></i
                                >&nbsp;&nbsp;{{ $pasien->status_pernikahan}}</span
                            ><br />
                        </div>
                        <div class="col-md-4 col-12">
                            <span
                                ><i class="icon-phone"></i
                                >&nbsp;&nbsp;{{ $pasien->telp }}</span
                            ><br />
                            <span
                                ><i class="icon-map"></i
                                >&nbsp;&nbsp;{{ $pasien->alamat }}<br />
                                <span id="alamat"></span
                            ></span>
                        </div>
                    </div>
                    <div class="row mt-5">
                        <div class="col-md-12">
                            <div class="btn-group">
                                <a
                                    href="{{ url('admin/pasien') }}"
                                    class="btn btn-warning"
                                    >Kembali</a
                                >
                                <a
                                    href="{{ route('pasien.cetakLabel', $pasien->id) }}"
                                    class="btn btn-info"
                                    target="_blank"
                                    ><i class="icon-printer"></i
                                    >&nbsp;&nbsp;Cetak label</a
                                >
                                <a
                                    href="{{ route('pasien.cetakKartu', $pasien->id) }}"
                                    class="btn btn-success"
                                    target="_blank"
                                    ><i class="icon-printer"></i
                                    >&nbsp;&nbsp;Cetak kartu</a
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <form
                        class="m-form m-form--label-align-left- m-form--state-"
                        id="form_pendaftaran"
                        method="POST"
                        action="{{ url('pendaftaran/create') }}"
                    >
                        <ul
                            class="nav nav-pills nav-secondary"
                            id="pills-tab"
                            role="tablist"
                            style="padding-left: 20px;"
                        >
                            <li
                                class="nav-item"
                                style="background-color: white;"
                            >
                                <a
                                    class="nav-link active"
                                    id="pills-home-tab"
                                    data-toggle="pill"
                                    href="#pills-home"
                                    role="tab"
                                    aria-controls="pills-home"
                                    aria-selected="true"
                                >
                                    <i> Rekam Medis</i>
                                </a>
                            </li>
                            <li
                                class="nav-item"
                                style="background-color: white;"
                            >
                                <a
                                    class="nav-link"
                                    id="pills-profile-tab"
                                    data-toggle="pill"
                                    href="#pills-profile"
                                    role="tab"
                                    aria-controls="pills-profile"
                                    aria-selected="false"
                                >
                                    <i> Odontogram</i>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content mt-2 mb-3" id="pills-tabContent" style="border: 1px solid #ebedf2; margin-top: -24px !important; padding-top: 30px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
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
                                                                <th style="text-align: center; vertical-align: middle;">Instalasi</th>
                                                                <th style="text-align: center; vertical-align: middle;">Nomor RM</th>
                                                                <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                                                                <th style="text-align: center; vertical-align: middle;">Alamat Lengkap</th>
                                                                <th style="text-align: center; vertical-align: middle;">Kelamin</th>
                                                                <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i></th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" style="min-height: 150px;">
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
                                                                <th style="text-align: center; vertical-align: middle;">Instalasi</th>
                                                                <th style="text-align: center; vertical-align: middle;">Nomor RM</th>
                                                                <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                                                                <th style="text-align: center; vertical-align: middle;">Alamat Lengkap</th>
                                                                <th style="text-align: center; vertical-align: middle;">Kelamin</th>
                                                                <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i></th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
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

<div
    class="flashdata-success"
    data-flashdata="{{Session::get('success')}}"
></div>
<div class="flashdata-failed" data-flashdata="{{Session::get('failed')}}"></div>
@endsection @push('javascript')
<script>
    $(document).ready(function() {
        refresh_data();
        var today = new Date();
        var tgl = "{{ $pasien->tanggal_lahir }}";
        tglLahir = new Date(tgl);
        var age = Math.floor(
            (today - tglLahir) / (365.25 * 24 * 60 * 60 * 1000)
        );
        $("#usia").html(age + " Tahun");

        $.ajax({
            url: '{{ url("wilayah/get") }}',
            type: "GET",
            dataType: "json",
            data: {
                id: "{{ $pasien->kelurahan_id }}"
            },
            success: function(data) {
                $("#alamat").html(
                    data.wilayah.kelurahan +
                        ", " +
                        data.wilayah.kecamatan +
                        ", " +
                        data.wilayah.kota +
                        ", " +
                        data.wilayah.provinsi
                );
            },
            fail: function() {
                $("#alamat").html("Alamat belum ditentukan");
            }
        });
    });

    function refresh_data() {
      tabel = $('#tabel-data').DataTable({
        destroy:    true,
        paginate:   true,
        info:       true,
        sort:       true,
        processing: true,
        serverSide: true,
        order:      [[1, 'desc']],
        ajax: {
          headers:    { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
          url:        "store",
          method:     'POST',
        },
        columns: 
          [
            { data: 'DT_RowIndex',            class: 'text-center',   width: '20px',  orderable: false, searchable: false },
            { data: 'nomor_pendaftaran',      class: 'text-center',   width: '110px'  },
            { data: 'created_at',             class: 'text-center',   width: '100px', render: function (data, type, row) {
                return create_tanggal_indo(data);
              }
            },
            { data: 'instalasi',  width: '100px'},
            { data: 'pasien.nomor_rm',        class: 'text-center',   width: '100px' },
            { data: 'pasien.nama'             },
            { data: 'pasien.alamat'           },
            { data: 'pasien.kelamin'          },
            { data: 'action',                 class: 'text-center', width: '20px', orderable: false, searchable: false }
          ]
      });
    }
    
</script>
@endpush
