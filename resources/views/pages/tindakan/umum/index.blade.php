@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Tindakan Umum</h2>
                <h5 class="text-white op-7 mb-3">Menambahkan tindakan umum</h5>
            </div>

            <div class="ml-md-auto py-2 py-md-0">
                <a href="{{route('tindakan.create')}}" class="btn btn-white btn-border btn-round mr-2">Tambah tindakan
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
                                <!-- <th>Id</th> -->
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
                url: "{{ route('tindakan.index') }}",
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

        $('#btn-delete').on('click', function () {
            const idData = $(this).val();
            console.log(idData);
            swal({
                title: 'Apakah Anda yakin menghapusnya?',
                type: 'info',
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
                        text: 'Simpan',
                        className: 'btn btn-success'
                    }
                }
            });
        });
    });

</script>
<<<<<<< HEAD

<script>
    // $('.btn-delete').on('click', function () {
    //     const idData = $(this).val();
    //     console.log(idData);
    //     swal({
    //         title: "Apakah Anda yakin menghapus tindakan ini?",
    //         type: "info",
    //         icon: "info",
    //         showCancelButton: true,
    //         showLoaderOnConfirm: true,
    //         buttons: {
    //             cancel: {
    //                 visible: true,
    //                 text: 'Tidak',
    //                 className: 'btn btn-warning'
    //             },
    //             confirm: {
    //                 text: 'Hapus',
    //                 className: 'btn btn-success'
    //             }
    //         }
    //     }).then((Confirm) => {
    //         $.ajax({
    //             headers: {
    //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //             },
    //             url: "{{ route('tindakan.destroy', id) }}",
    //             type: "post",
    //             data: dataForm,
    //         });
    //     });
    // });
=======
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
>>>>>>> feature/admin/tindakan

</script>

@endpush
