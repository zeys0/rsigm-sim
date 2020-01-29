@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Tindakan Rawat Inap</h2>
                <h5 class="text-white op-7 mb-3">Menambahkan tindakan rawat inap</h5>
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
                                <th style="text-align: center !important;">Tindakan</th>
                                <th style="text-align: center !important;">Harga</th>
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
<div class="modal" id="tindakanModal" tabindex="-1" role="dialog" aria-labelledby="tindakanModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header" id="header-modal">
                <h5 class="modal-title" id="tindakanModalLabel">Tambah Tindakan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" id="formTindakan" data-parsley-validate>
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <input type="text" id="type-submit" hidden>
                    <input type="hidden" id="id" name="id">
                    <div class="form-group row align-items-center">
                        <div class="col-md-4">
                            <label for="kode">Kode</label>
                        </div>
                        <div class="col-md-8">
                            <input type="text" name="kode" id="kode" class="form-control required"
                                placeholder="Kode Tindakan">
                        </div>
                    </div>
                    <div class="form-group row align-items-center">
                        <div class="col-md-4">
                            <label for="tindakan">Tindakan</label>
                        </div>
                        <div class="col-md-8">
                            <input type="text" name="tindakan" id="tindakan" class="form-control required"
                                placeholder="Tindakan">
                        </div>
                    </div>
                    <div class="form-group row align-items-center">
                        <div class="col-md-4">
                            <label for="harga">Harga</label>
                        </div>
                        <div class="col-md-8">
                            <input type="text" name="harga" id="harga_asli" class="form-control required"
                                placeholder="Rp" value="0" hidden>
                            <input type="text" id="harga" class="form-control rupiah required" placeholder="Rp"
                                value="0" onkeyup="number_format();">
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="btn-simpan">Tambahkan tindakan</button>
                </form>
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
            order: [[1, 'asc']],
            ajax: {
                url: "{{ url('admin/tindakan/rawatinap/data') }}",
            },
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    orderable: false,
                    width: '40px',
                    class: 'text-center',

                },
                {
                    data: 'kode_tindakan',
                    name: 'kode_tindakan',
                },
                {
                    data: 'tindakan',
                    name: 'tindakan',
                },
                {
                    data: 'harga',
                    name: 'harga',
                    orderable: true,
                    class: 'text-right',
                    width: '120px',
                    render: $.fn.dataTable.render.number(',', '.', 0)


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
            $('#header-modal').css('background-color', '#31CE36');
            $('#header-modal').css('color', '#fff');
            $('#btn-simpan').attr('class', 'btn btn-success');
            $('#btn-simpan').html('Simpan');
            $('.modal-title').text('Tambah data');
            $('#formTindakan').attr('action', '{{ url("admin/tindakan/rawatinap/create") }}');
            $('#formTindakan')[0].reset();
            $('#formTindakan').parsley().validate();
            $('#tindakanModal').modal('show');
            $('#kode').focus();
        });

        $(document).on('click', '.btn-edit', function () {

            let id = $(this).data('id');
            let tindakan = $(this).data('tindakan');
            let kode = $(this).data('kode');
            let harga = $(this).data('harga');

            $('#header-modal').css('background-color', '#FFAD46');
            $('#header-modal').css('color', '#fff');
            $('.modal-title').text('Edit data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-warning');
            $('#formTindakan').attr('action', '{{ url("admin/tindakan/rawatinap/update") }}');
            $('#formTindakan').parsley().validate();
            $('#type-submit').val('edit');
            $('#tindakan').val(tindakan);
            $('#harga').val(numeral($(this).data('harga')).format('0,0'));
            $('#harga_asli').val(harga);
            $('#kode').val(kode);
            $('#id').val(id);
            $('#tindakanModal').modal('show');
            $('#kode').focus();
        });

        $('#btn-simpan').on('click', function () {
            if ($('#formTindakan').parsley().validate() == true) {
                $('#overlay').show();
                $('#formTindakan').ajaxForm({
                    success: function (response) {
                        if (response.status == true) {
                            tabel.ajax.reload();
                            swal({
                                title: response.message,
                                type: 'success',
                                icon: 'success'
                            });
                            $('#formTindakan')[0].reset();
                            $('#tindakanModal').modal('hide');
                        } else {
                            tabel.ajax.reload();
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
                        url: "{{ url('admin/tindakan/rawatinap/delete') }}",
                        type: "ajax",
                        method: "post",
                        dataType: "JSON",
                        data: {
                            "id": id,
                            "_token": token,
                        },
                        success: function (response) {
                            tabel.ajax.reload();
                            swal({
                                title: response.message,
                                type: "success",
                                icon: "success",
                            });
                            $('#overlay').hide();
                        },
                        fail: function (response) {
                            tabel.ajax.reload();
                            swal({
                                title: response.message,
                                type: "error",
                                icon: "error",
                            });
                            $('#overlay').hide();
                        },

                    });
                }
            });
        });

        $('#formTindakan').on('keyup', function () {
            var kosong = 0;
            $('.required').each(function (i, obj) {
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


    function number_format() {
        $('#harga_asli').val(numeral($('#harga').val()).value());
    };

</script>

@endpush
