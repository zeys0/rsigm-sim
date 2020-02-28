@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Teknik Radiologi</h2>
                <h5 class="text-white op-7 mb-3">Mengelola teknik radiologi</h5>
            </div>

            <div class="ml-md-auto py-2 py-md-0">
                <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2"
                    style="border: 2px solid white !important; margin-bottom: 10px;">
                    Tambah Data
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
                    <div class="table-responsive">
                        <table class="table table-striped" id="table_tindakan">
                            <thead>
                                <th>No</th>
                                <th style="text-align: center !important;">Kode</th>
                                <th style="text-align: center !important;">Nama</th>
                                <th style="text-align: center !important;">Tipe</th>
                                <th style="text-align: center !important;">Tarif</th>
                                <th style="text-align: center !important;"><i class="icon-grid"></i></th>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="teknikRadiologiModal" tabindex="-1" role="dialog"
    aria-labelledby="teknikRadiologiModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" id="header-modal">
                <h5 class="modal-title" id="teknikRadiologiModalLabel">Modal title</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" id="teknikRadiologiForm" method="post">
                    @csrf

                    <input type="hidden" name="id" id="id">
                    <input type="hidden" name="_method" id="tipeRequest">
                    <div class="form-group form-inline">
                        <label for="kode" class="col-md-2 col-form-label">Kode</label>
                        <div class="col-md-10 p-0">
                            <input type="text" name="kode" id="kode" class="form-control input-full required"
                                placeholder="Kode Teknik Radiologi" required>
                        </div>
                    </div>
                    <div class="form-group form-inline">
                        <label for="nama" class="col-md-2 col-form-label">Nama</label>
                        <div class="col-md-10 p-0">
                            <input type="text" name="nama" id="nama" class="form-control input-full required"
                                placeholder="Nama Teknik Radiologi" required>
                        </div>
                    </div>
                    <div class="form-group form-inline">
                        <label for="tipe" class="col-md-2 col-form-label">Tipe</label>
                        <div class="col-md-10 p-0">
                            <select name="tipe" id="tipe" class="custom-select form-control input-full required">
                                <option value="normal">Normal</option>
                                <option value="cbct">CBCT</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group form-inline">
                        <label for="tarif" class="col-md-2 col-form-label">Tarif</label>
                        <div class="col-md-10 p-0">
                            <input type="text" id="tarif" class="form-control input-full required"
                                placeholder="Tarif Teknik Radiologi" required>
                            <input type="number" min="0" name="tarif" id="tarif_asli"
                                class="form-control input-full required" placeholder="Tarif Teknik Radiologi" required
                                hidden>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Kembali</button>
                <button type="button" class="btn btn-primary" id="btn-simpan">Simpan</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('javascript')
<script>
    $(document).ready(function () {
        var tabel = $('#table_tindakan').DataTable({
            processing: true,
            serverSide: true,
            order: [
                [1, 'asc']
            ],
            ajax: {
                url: "{{ url('admin/teknikRadiologi') }}",
            },
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    orderable: false,
                    width: '40px',
                    class: 'text-center',

                },
                {
                    data: 'kode',
                    name: 'kode',
                    width: '120px'
                },
                {
                    data: 'nama',
                    name: 'nama',
                },
                {
                    data: 'tipe',
                },
                {
                    data: 'tarif',
                    name: 'tarif',
                    class: 'text-right',
                    render: $.fn.dataTable.render.number(',', '.', 0),
                    width: '300px',
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    width: '50px',
                    class: 'text-center',
                },
            ]
        });

        $('#btn-tambah').on('click', function () {
            $('#teknikRadiologiForm')[0].reset();
            $('#header-modal').css('background-color', '#31CE36');
            $('#header-modal').css('color', '#fff');
            $('#btn-simpan').attr('class', 'btn btn-success float-right');
            $('#btn-simpan').html('Simpan');
            $('.modal-title').text('Tambah data');
            $('.modal-title').text('Tambah data');
            $('#teknikRadiologiForm').attr('action', '{{ url("admin/teknikRadiologi/store") }}');
            $('#tipeRequest').val('post');
            // $('#teknikRadiologiForm').parsley().validate();
            $('#teknikRadiologiModal').modal('show');
            $('#kode').focus();
        });

        $(document).on('click', '.btn-edit', function () {

            let id = $(this).data('id');
            let nama = $(this).data('nama');
            let kode = $(this).data('kode');
            let tarif = $(this).data('tarif');
            let tipe = $(this).data('tipe');
            // console.log(tarif);
            // console.log(numeral(tarif).format('0,0'));

            $('#header-modal').css('background-color', '#FFAD46');
            $('#header-modal').css('color', '#fff');
            $('.modal-title').text('Edit data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-warning float-right');
            $('#teknikRadiologiForm').attr('action', '{{ url("admin/teknikRadiologi/update") }}');
            // $('#teknikRadiologiForm').parsley().validate();
            $('#type-submit').val('edit');
            $('#nama').val(nama);
            $('#kode').val(kode);
            $('#id').val(id);
            $('#tarif').val(numeral($(this).data('tarif')).format('0,0'));
            $('#tarif_asli').val(tarif);
            $('#tipe').val(tipe);
            $('#tipeRequest').val('post');
            $('#teknikRadiologiModal').modal('show');
            $('#kode').focus();
        });

        $('#tarif').on('keyup', function () {
            $('#tarif_asli').val(numeral($('#tarif').val()).value());
            $('#tarif').val(numeral($('#tarif').val()).format('0,0'));
        });

        $('#btn-simpan').on('click', function () {
            if ($('#teknikRadiologiForm').parsley().validate() == true) {
                $('#overlay').show();
                $('#teknikRadiologiForm').ajaxForm({
                    success: function (response) {
                        $('#overlay').hide();
                        $('#teknikRadiologiModal').modal('hide');
                        if (response.status == true) {
                            tabel.ajax.reload();
                            swal({
                                title: response.message,
                                type: 'success',
                                icon: 'success'
                            });
                        } else {
                            tabel.ajax.reload();
                            swal({
                                title: response.message,
                                type: 'error',
                                icon: 'error'
                            });
                        }
                    },
                    error: function () {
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

        $(document).on('click', '.btn-delete', function () {
            var id = $(this).data("id");
            var token = $(this).data("token");
            swal({
                title: 'Hapus data',
                text: "Apakah anda yakin akan menghapus data ini ?",
                icon: 'warning',
                type: 'warning',
                showCancelButton: true,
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
            }).then((Confirm) => {
                $('#overlay').show();
                if (Confirm) {
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: "{{ url('admin/teknikRadiologi/delete') }}",
                        type: "ajax",
                        method: "delete",
                        dataType: "JSON",
                        data: {
                            "id": id,
                            "_token": token,
                        },
                        success: function (response) {
                            tabel.ajax.reload();
                            $('#overlay').hide();
                            $('#teknikRadiologiModal').modal('hide');
                            if (response.status) {
                                swal({
                                    title: response.message,
                                    type: "success",
                                    icon: "success",
                                });
                            } else {
                                swal({
                                    title: response.message,
                                    type: "error",
                                    icon: "error",
                                });
                            }
                        },
                        fail: function (response) {
                            tabel.ajax.reload();
                            $('#overlay').hide();
                            $('#teknikRadiologiModal').modal('hide');
                            swal({
                                title: response.message,
                                type: "error",
                                icon: "error",
                            });
                        },

                    });
                }
            });
        });
    });

</script>

@endpush
