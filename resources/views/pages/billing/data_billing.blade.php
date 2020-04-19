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
            <div id="header-modal" class="modal-header">
                <h4 class="modal-title" id="modal-title">Import Data dari Klinik Integrasi</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-detail" data-parsley-validate method="POST" action="">
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <div class="row" style="border-bottom: 1px solid #e9ecef;">
                        <div class="col-md-6 col-sm-6 col-12">
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Nomor Pendaftaran</label>
                                <div class="col-md-8 p-0">
                                    <div class="input-group">
                                        <input type="text" id="nomor_pendaftaran" class="form-control" placeholder="Nomor Pendaftaran" value="20-03-028569">
                                        <div class="input-group-prepend">
                                            <button type="button" id="btn-cari" class="btn btn-border btn-info" type="button">Cari Data</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 col-sm-6 col-12">
                            <!-- <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Nomor Pendaftaran</label>
                                <div class="col-md-8 p-0">
                                    <div class="input-group">
                                        <input type="text" id="nomor_pendaftaran" class="form-control" placeholder="Nomor Pendaftaran">
                                        <div class="input-group-prepend">
                                            <button type="button" class="btn btn-border btn-info" type="button">Cari Data</button>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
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
            // $.ajax({
            //     type: 'ajax',
            //     method: 'get',
            //     url: 'http://103.28.220.98:8084/?no_pasien=' + $('#nomor_pendaftaran').val(),
            //     // async: true,
            //     // dataType: 'json',
            //     success: function (response) {

            //     },
            //     error: function () {
            //     }
            // });

            // var x = document.forms["myForm"]["ip_address"].value;
            var Url = "http://103.28.220.98:8084/?no_pasien=20-03-028568";
            var xhr = new XMLHttpRequest();
            xhr.open('GET', Url, true);
            xhr.send();
            xhr.onreadystatechange = processRequest;
            function processRequest(e) {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    alert(xhr.responseText);
                    // var response1 = JSON.parse(xhr.responseText);
                    // document.getElementById("statusCode").innerHTML = response1.name + ", " + response1.statusCode;
                    // document.getElementById("statusCode").innerHTML = response1.statusCode;
                    // document.getElementById("statusMessage").innerHTML = response1.statusMessage;
                    // document.getElementById("ipAddress").innerHTML = response1.ipAddress;
                    // document.getElementById("countryCode").innerHTML = response1.countryCode;
                    // document.getElementById("countryName").innerHTML = response1.countryName;
                    // document.getElementById("regionName").innerHTML = response1.regionName;
                    // document.getElementById("cityName").innerHTML = response1.cityName;
                    // document.getElementById("zipCode").innerHTML = response1.zipCode;
                    // document.getElementById("latitude").innerHTML = response1.latitude;
                    // document.getElementById("longitude").innerHTML = response1.longitude;
                    // document.getElementById("timeZone").innerHTML = response1.timeZone;
                }
            }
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
                { data: 'action', class: 'text-center',  width: '20px', orderable: false, searchable: false }
            ]
        });
    }
</script>
@endpush
