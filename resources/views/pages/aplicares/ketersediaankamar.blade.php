@extends('layouts.master')

@section('css')
@endsection

@section('body')
    <div class="panel-header bg-primary-gradient">
        <div class="page-inner py-5">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                <div>
                    <h2 class="text-white pb-2 fw-bold">Ketersediaan Tempat Tidur</h2>
                </div>
                <div class="ml-md-auto py-2 py-md-0">
                    <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2"
                        style="border: 2px solid white !important; margin-bottom: 10px">
                        Tambah Data
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="page-inner mt--5">
        <div class="row mt--2">
            <div class="col-nd-12">
                <div class="card full-hight">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tabel-data" class="display table table-striped" width="100%">
                                <thead>
                                    <tr>
                                        <th style="text-align: center; vertical-align: middle">No</th>
                                        <th style="text-align: center; vertical-align: middle">
                                            Kode Kelas
                                        </th>
                                        <th style="text-align: center; vertical-align: middle">
                                            Nama Kelas
                                        </th>
                                        <th style="text-align: center; vertical-align: middle">
                                            Kode Ruang
                                        </th>
                                        <th style="text-align: center; vertical-align: middle">
                                            Nama Ruang
                                        </th>
                                        <th style="text-align: center; vertical-align: middle">
                                            Kapasitas
                                        </th>
                                        <th style="text-align: center; vertical-align: middle">
                                            Tersedia
                                        </th>
                                        <th style="text-align: center; vertical-align: middle">
                                            Tersedia(L)
                                        </th>
                                        <th style="text-align: center; vertical-align: middle">
                                            Tersedia(P)
                                        </th>
                                        <th style="text-align: center; vertical-align: middle">
                                            Tersedia(L & P)
                                        </th>
                                        <th style="text-align: center; vertical-align: middle">
                                            Update
                                        </th>
                                        <th style="text-align: center; vertical-align: middle">
                                            <i class="icon-grid"></i>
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
    <div class="flashdata-success" data-flashdata="{{ Session::get('success') }}"></div>
    <div class="flashdata-failed" data-flashdata="{{ Session::get('failed') }}"></div>

    <div class="modal" id="modal-detail">
        <div class="modal-dialog">
            <div class="modal-content">
                <div id="header-modal" class="modal-header">
                    <h4 class="modal-title" id="modal-title">Data Detail</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="form-detail" data-parsley-validate method="POST" action="">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group form-inline">
                                    <label class="col-md-5 col-form-label" style="text-align: left">Kode Kelas</label>
                                    <div class="col-md-7 p-0">
                                        <input type="hidden" name="_method" value="POST" id="ajax-method" />
                                        <input id="id" name="id" type="hidden" />
                                        <input type="text" id="kode_kelas" name="kode_kelas"
                                            class="form-control input-full required" placeholder="Kode Kelas" required
                                            data-parsley-errors-messages-disabled />
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-5 col-form-label" style="text-align: left">Nama Kelas</label>
                                    <div class="col-md-7 p-0">
                                        <input type="text" id="nama_kelas" name="nama_kelas"
                                            class="form-control input-full required" placeholder="Nama Kelas" required
                                            data-parsley-errors-messages-disabled />
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-5 col-form-label" style="text-align: left">Kode Ruang</label>
                                    <div class="col-md-7 p-0">
                                        <input type="text" id="kode_ruang" name="kode_ruang"
                                            class="form-control input-full required" placeholder="Kode Ruang" required
                                            data-parsley-errors-messages-disabled />
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-5 col-form-label" style="text-align: left">Nama Ruang</label>
                                    <div class="col-md-7 p-0">
                                        <input type="text" id="nama_ruang" name="nama_ruang"
                                            class="form-control input-full required" placeholder="Nama ruang" required
                                            data-parsley-errors-messages-disabled />
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-5 col-form-label" style="text-align: left">Kapasitas</label>
                                    <div class="col-md-7 p-0">
                                        <input type="text" id="kapasitas" name="kapasitas"
                                            class="form-control input-full required" placeholder="kapasitas" required
                                            data-parsley-errors-messages-disabled />
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-5 col-form-label" style="text-align: left">Tersedia</label>
                                    <div class="col-md-7 p-0">
                                        <input type="text" id="tersedia" name="tersedia"
                                            class="form-control input-full required" placeholder="tersedia" required
                                            data-parsley-errors-messages-disabled />
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-5 col-form-label" style="text-align: left">Tersedia L</label>
                                    <div class="col-md-7 p-0">
                                        <input type="text" id="tersedia_l" name="tersedia_l"
                                            class="form-control input-full required" placeholder="tersedia_l" required
                                            data-parsley-errors-messages-disabled />
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-5 col-form-label" style="text-align: left">Tersedia P</label>
                                    <div class="col-md-7 p-0">
                                        <input type="text" id="tersedia_p" name="tersedia_p"
                                            class="form-control input-full required" placeholder="tersedia_p" required
                                            data-parsley-errors-messages-disabled />
                                    </div>
                                </div>
                                <div class="form-group form-inline">
                                    <label class="col-md-5 col-form-label" style="text-align: left">Tersedia L/P</label>
                                    <div class="col-md-7 p-0">
                                        <input type="text" id="tersedia_lp" name="tersedia_lp"
                                            class="form-control input-full required" placeholder="tersedia_lp" required
                                            data-parsley-errors-messages-disabled />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">
                        Batal
                    </button>
                    <button id="btn-simpan" type="button" class="btn btn-primary">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('javascript')
    <script type="text/javascript">
        $(document).ready(function() {
            var tabel = $('#tabel-data').DataTable({
                paginate: true,
                info: true,
                sort: true,
                processing: true,
                serverSide: true,
                order: [],
                ajax: {
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                    },
                    url: "{{ url('aplicares/dataketersediaantt') }}",
                    method: "POST",
                },
                columns: [{
                        data: "DT_RowIndex",
                        class: "text-center",
                        width: "20px",
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: "kode_kelas",
                        name: "kode_kelas"
                    },
                    {
                        data: "nama_kelas",
                        name: "nama_kelas"
                    },
                    {
                        data: "koderuang",
                        name: "koderuang"
                    },
                    {
                        data: "namaruang",
                        name: "namaruang"
                    },
                    {
                        data: "kapasitas",
                        name: "kapasitas"
                    },
                    {
                        data: "tersedia",
                        name: "tersedia"
                    },
                    {
                        data: "tersedia_l",
                        name: "tersedia_l"
                    },
                    {
                        data: "tersedia_p",
                        name: "tersedia_p"
                    },
                    {
                        data: "tersedia_lp",
                        name: "tersedia_lp"
                    },
                    {
                        data: "updatee",
                        name: "updatee"
                    },
                    {
                        data: "action",
                        width: "50px",
                        class: "text-center"
                    },
                ]
            });

            $("#btn-tambah").click(function() {
                $("#header-modal").css("background-color", "#31CE36");
                $("#header-modal").css("color", "#fff");
                $("#modal-title").html("Tambah Data");
                $("#btn-simpan").html("Simpan");
                $("#btn-simpan").attr("class", "btn btn-success");
                $("#form-detail").attr("action", '{{ url("aplicares/create") }}');
                $("#form-detail")[0].reset();
                $("#ajax-method").val("POST");
                $("#form-detail").parsley().validate();
                $("#btn-simpan").attr("disabled", "disabled");
                $("#modal-detail").modal("show");
                $("#nama").select();
                $("#nama").focus();
            });

            $("#tabel-data").on("click", "#btn-ubah", function() {
                var id = $("#id").val();
                var data_id = $("#kode_kelas").val($(this).data("kode_kelas"));
                console.log(data_id);
                $("#header-modal").css("background-color", "#FFAD46");
                $("#header-modal").css("color", "#fff");
                $("#modal-title").html("Edit Data Kamar");
                $("#btn-simpan").html("Simpan");
                $("#btn-simpan").attr("class", "btn btn-warning");
                $("#form-detail").attr(
                    "action",
                    '{{ url("aplicares/update") }}'
                );
                $("#kode_kelas").val($(this).data("kode_kelas"));
                $("#nama_kelas").val($(this).data("nama_kelas"));
                $("#kode_ruang").val($(this).data("koderuang"));
                $("#nama_ruang").val($(this).data("namaruang"));
                $("#kapasitas").val($(this).data("kapasitas"));
                $("#tersedia").val($(this).data("tersedia"));
                $("#tersedia_l").val($(this).data("tersedia_l"));
                $("#tersedia_p").val($(this).data("tersedia_p"));
                $("#tersedia_lp").val($(this).data("tersedia_lp"));
                $("#btn-simpan").removeAttr("disabled");
                $("#form-detail").parsley().validate();
                $("#modal-detail").modal("show");
                $("#nama").select();
                $("#nama").focus();
            });

            $('#tabel-data').on('click', '#btn-hapus', function() {
                swal({
                    title: "Hapus data",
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
                        $.ajax({
                            type: 'ajax',
                            method: 'post',
                            url: '{{ url("aplicares/delete") }}',
                            data: {
                                "_token": "{{ csrf_token() }}",
                                "kode_ruang": $(this).data('koderuang'),
                                "kodekelas": $(this).data('kode_kelas'),
                            },
                            async: true,
                            dataType: 'json',
                            success: function(response) {
                                tabel.ajax.reload();
                                swal({
                                    title: response.message,
                                    type: 'success',
                                    icon: 'success'
                                });
                            },
                            error: function(response) {
                                tabel.ajax.reload();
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
            });

            $('#btn-simpan').on('click', function() {
                if ($('#form-detail').parsley().validate() == true) {
                    $('#overlay').show();
                    $('#form-detail').ajaxForm({
                        success: function(response) {
                            if (response.status == true) {
                                tabel.ajax.reload();
                                swal({
                                    title: response.message,
                                    type: 'success',
                                    icon: 'success'
                                });
                                $('#form-detail')[0].reset();
                                $('#modal-detail').modal('hide');
                            } else {
                                swal({
                                    title: response.message,
                                    type: 'error',
                                    icon: 'error'
                                });
                            }
                            $('#overlay').hide();
                        },
                        error: function() {
                            swal({
                                title: $('.modal-title').html(),
                                type: 'error',
                                icon: 'error'
                            });
                            $('#overlay').hide();
                        }
                    }).submit();
                }
            });

            $('#form-detail').on('keyup', function() {
                var kosong = 0;
                $('.required').each(function(i, obj) {
                    if ($(this).val() == '') {
                        kosong = kosong + 1;
                    }
                });
                if (kosong > 0) {
                    $('#btn-simpan').attr('disabled', 'disabled');
                } else {
                    $('#btn-simpan').removeAttr('disabled');
                }
            })
        });
    </script>
@endpush
