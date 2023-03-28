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
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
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
                        <b>{{ $pasien->nama }} </b>
                    </h2>
                    <div class="row">
                        <div class="col-md-4 col-12">
                            <span><i class="icon-notebook"></i>&nbsp;&nbsp;Nomor
                                RM : <b>{{ $pasien->nomor_rm}}</b></span><br />
                            @if($pasien->ktp != null)
                            <span><i class="icon-user"></i>&nbsp;&nbsp;KTP :
                                <b>{{ $pasien->ktp}}</b></span><br />
                            @endif @if($pasien->sim != null)
                            <span><i class="icon-user"></i>&nbsp;&nbsp;SIM :
                                <b>{{ $pasien->sim}}</b></span><br />
                            @endif @if($pasien->passport != null)
                            <span><i class="icon-user"></i>&nbsp;&nbsp;Passport :
                                <b>{{ $pasien->passport}}</b></span><br />
                            @endif
                            <span><i class="icon-drawer"></i>&nbsp;&nbsp;{{ $pasien->pasien_pekerjaan->pekerjaan}}</span><br />
                            <span><i class="icon-trophy"></i>&nbsp;&nbsp;{{ $pasien->pasien_pendidikan->pendidikan}}</span><br />
                            <span><i class="icon-emotsmile"></i>&nbsp;&nbsp;{{ $pasien->ras->ras ?? '-'}}</span><br />
                        </div>
                        <div class="col-md-4 col-12">
                            <span><i class="icon-present"></i>&nbsp;&nbsp;{{ $pasien->tanggal_lahir}} (<span id="usia">0
                                    Tahun</span>)</span><br />
                            @if($pasien->kelamin == 'Laki-laki')
                            <span><i class="icon-symbol-male"></i>&nbsp;&nbsp;{{ $pasien->kelamin}}</span><br />
                            @elseif($pasien->kelamin == 'Perempuan')
                            <span><i class="icon-symbol-female"></i>&nbsp;&nbsp;{{ $pasien->kelamin}}</span><br />
                            @endif
                            <span><i class="fas fa-heart"
                                    style="color: red;"></i>&nbsp;&nbsp;{{ $pasien->status_pernikahan}}</span><br />
                            <span><i class="icon-phone"></i>&nbsp;&nbsp;{{ $pasien->telp }}</span><br />
                            <span><i class="icon-map"></i>&nbsp;&nbsp;{{ $pasien->alamat }}<br />
                                <span id="alamat"></span></span>
                        </div>
                    </div>
                    <div class="row mt-5">
                        <div class="col-md-12">
                            <div class="btn-group">
                                <a href="{{ url('admin/pasien') }}" class="btn btn-warning">Kembali</a>
                                <a href="{{ url('pendaftaran/cetaklabel/'. $pasien->id) }}" class="btn btn-info"
                                    target="_blank"><i class="icon-printer"></i>&nbsp;&nbsp;Cetak label</a>
                                <a href="{{ url('pendaftaran/cetakkartu/'. $pasien->id) }}" class="btn btn-success"
                                    target="_blank"><i class="icon-printer"></i>&nbsp;&nbsp;Cetak kartu</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
      <div class="card-body">
        <h2>
            <b>Riwayat Perawatan </b>
        </h2>
        <div class="table-responsive">
            <table id="tabel-data" class="display table table-striped table-bordered" style="width:100%;">
                <thead>
                    <tr>
                        <th style="text-align: center; vertical-align: middle; white-space: nowrap;">No</th>
                        <th style="text-align: center; vertical-align: middle;">Tanggal Masuk</th>
                        <th style="text-align: center; vertical-align: middle;">Tanggal Keluar</th>
                        <th style="text-align: center; vertical-align: middle;">Diagnosa</th>
                        <th style="text-align: center; vertical-align: middle;">Dokter</th>
                        <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i></th>
                    </tr>
                </thead>
            </table>
        </div>
      </div>
    </div>
</div>
<div class="flashdata-success" data-flashdata="{{Session::get('success')}}"></div>
<div class="flashdata-failed" data-flashdata="{{Session::get('failed')}}"></div>
@endsection
@push('javascript')
<script>
    $(document).ready(function () {
        refresh_data()
        var today = new Date();
        var tgl = "{{ $pasien->tanggal_lahir }}";
        tglLahir = new Date(tgl);
        var age = Math.floor(
            (today - tglLahir) / (365.25 * 24 * 60 * 60 * 1000)
        );
        $("#usia").html(age + " Tahun");

        @if($pasien->kecamatan_id != null)
            $("#alamat").html(
                "{{ $pasien->kelurahan_nama }}, " +
                "{{ $pasien->kecamatan_nama }}, " +
                "{{ $pasien->kota_nama}}, " +
                "{{ $pasien->provinsi_nama}}"
            );
        @else
            $.ajax({
                url: '{{ url("wilayah/get") }}',
                type: "GET",
                dataType: "json",
                data: {
                    id: "{{ $pasien->kelurahan_id }}"
                },
                success: function (data) {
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
                fail: function () {
                    $("#alamat").html("Alamat belum ditentukan");
                }
            });
        @endif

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
                  url: "{{ action('PasienController@dataRiwayatPerawatan') }}",
                  method: 'POST',
                  data: {
                      'pasien_id': "{{ $pasien->id }}",
                  },
              },
              columns: [
                  { data: 'DT_RowIndex', class: 'text-center nowrap', width: '20px', orderable: false, searchable: false },
                  { data: 'tanggal_mulai', class: 'text-center nowrap' },
                  { data: 'tanggal_keluar', class: 'text-center nowrap' },
                  { data: 'diagnosa', class: 'text-center nowrap', width: '110px' },
                  { data: 'dokter', class: 'text-center nowrap', width: '110px' },
                  { data: 'action', class: 'text-center nowrap' },

              ],
              "drawCallback": function (settings) {
                // Here the response
                var response = settings.json;
                $('.nowrap').css('white-space', 'nowrap')
            },
          });
        }
    });
</script>
@endpush
