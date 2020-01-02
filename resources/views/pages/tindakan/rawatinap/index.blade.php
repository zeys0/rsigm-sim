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
                <a href="{{route('rawatinap.create')}}" class="btn btn-white btn-border btn-round mr-2">Tambah tindakan
                </a>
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
                                <th>Id</th>
                                <th>Tindakan</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="tindakanModal" tabindex="-1" role="dialog" aria-labelledby="tindakanModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tindakanModalLabel">Tambah Tindakan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" id="formTindakan">
                    @csrf
                    <input type="text" id="type-submit" hidden>
                    <input type="hidden" id="hidden_id" name="hidden_id">
                    <input type="hidden" id="_method" name="_method">
                    <div class="form-group row align-items-center">
                        <div class="col-md-1">
                            <label for="tindakan">Tindakan</label>
                        </div>
                        <div class="col-md-10">
                            <textarea type="text" name="tindakan" id="tindakan" class="form-control"
                                placeholder="Tindakan"></textarea>
                        </div>
                    </div>
                    <div class="form-group row align-items-center">
                        <div class="col-md-1">
                            <label for="harga">Harga</label>
                        </div>
                        <div class="col-md-10">
                            <input type="number" name="harga" id="harga" class="form-control" placeholder="Rp">
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" id="btn-confirm">Tambahkan tindakan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Notifikasi -->
<div class="flashdata-success" data-flashdata="{{Session::get('success')}}"></div>
<div class="flashdata-error" data-flashdata="{{Session::get('error')}}"></div>
@endsection

@push('javascript')
<script>
    $(document).ready(function () {
        $('#table_tindakan').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('rawatinap.index') }}",
            },
            columns: [{
                    data: 'id',
                    name: 'id',
                },
                {
                    data: 'tindakan',
                    name: 'tindakan',
                },
                {
                    data: 'harga',
                    name: 'harga',
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false
                },
            ]
        });

        $('#btn-tambah').on('click', function () {
            $('#type-submit').val('add');
            $('#tindakanModal').modal('show');
        });

        $(document).on('click', '.btn-edit', function () {

            let id = $(this).data('id');
            let tindakan = $(this).data('tindakan');
            let harga = $(this).data('harga');

            $('.modal-title').text('Sunting tindakan');
            $('#btn-confirm').text('Sunting tindakan');
            $('#type-submit').val('edit');
            $('#tindakan').val(tindakan);
            $('#harga').val(harga);
            $('#hidden_id').val(id);
            $('#_method').val('PUT');
            $('#tindakanModal').modal('show');
        });

        $('#formTindakan').on('submit', function (e) {
            e.preventDefault();
            var action = '';
            let id = $('#hidden_id').val();

            if ($('#type-submit').val() == 'add') {
                $('#btn-confirm').text('Menambahkan...');

                $.ajax({
                    url: "{{ route('rawatinap.store') }}",
                    method: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function () {
                        swal({
                            title: 'Berhasil menambahkan data',
                            icon: 'success',
                            timer: 3000
                        });
                        location.reload();
                        $('#tindakanModal').modal('hide');
                        $('#formTindakan').reset();
                    },
                    fail: function () {
                        swal({
                            title: 'Gagal menambahkan data',
                            icon: 'error',
                            timer: 3000
                        });
                        location.reload();
                        $('#tindakanModal').modal('hide');
                        $('#formTindakan').reset();

                    },


                })

            }

            if ($('#type-submit').val() == 'edit') {
                $('#btn-confirm').text('Menyunting...');

                $.ajax({
                    url: "rawatinap/" + id,
                    method: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function () {
                        swal({
                            title: 'Berhasil menyunting data',
                            icon: 'success',
                            timer: 3000
                        });
                        location.reload();
                        $('#tindakanModal').modal('hide');
                        $('#formTindakan').reset();
                    },
                    fail: function () {
                        swal({
                            title: 'Gagal menyunting data',
                            icon: 'error',
                            timer: 3000
                        });
                        location.reload();
                        $('#tindakanModal').modal('hide');
                        $('#formTindakan').reset();

                    },


                })

            }


        });

        $(document).on('click', '.btn-delete', function () {
            var id = $(this).data("id");
            var token = $(this).data("token");
            swal({
                title: 'Apakah Anda yakin menghapusnya?',
                icon: 'info',
                showCancelButton: true,
                showLoaderOnConfirm: true,
                buttons: {
                    cancel: {
                        visible: true,
                        text: 'Tidak',
                        className: 'btn btn-warning'
                    },
                    confirm: {
                        text: 'Hapus',
                        className: 'btn btn-success'
                    }
                }
            }).then((Confirm) => {
                if (Confirm) {
                    $.ajax({
                        headers: {

                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                .attr('content')
                        },
                        url: "rawatinap/" + id,
                        type: "DELETE",
                        dataType: "JSON",
                        data: {
                            "id": id,
                            "_method": "DELETE",
                            "_token": token,
                        },
                        success: function () {
                            swal({
                                title: "data berhasil dihapus",
                                type: "success",
                                icon: "success",
                                timer: 3000
                            });
                            location.reload();
                        },
                        fail: function () {
                            swal({
                                title: "data gagal dihapus",
                                type: "error",
                                icon: "error",
                                timer: 3000
                            });
                            location.reload();
                        },

                    });
                }
            });
        });


    });

</script>
<script>
    const flashDataSuccess = $('.flashdata-success').data('flashdata');
    const flashDataFailed = $('.flashdata-error').data('flashdata');
    if (flashDataSuccess) {
        swal({
            title: flashDataSuccess,
            type: 'success',
            icon: 'success'
        });
    }
    if (flashDataFailed) {
        swal({
            title: flashDataFailed,
            type: 'error',
            icon: 'error'
        });

    }

</script>

@endpush
