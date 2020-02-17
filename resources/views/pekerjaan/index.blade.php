index.blade.php
@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Pekerjaan Pasien</h2>
                <h5 class="text-white op-7 mb-3">Master Pekerjaan Seluruh Pasien RSIGM Sultan Agung</h5>
            </div>
            <div class="ml-md-auto py-2 py-md-0">
                <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2"
                    style="border: 2px solid white !important;">
                    <i class="la flaticon-add-user"></i> Pekerjaan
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
                        <table id="tabel-data" class="display table table-striped" width="100%">
                            <thead>
                                <tr>
                                    <th style="text-align: center; vertical-align: middle;">No</th>
                                    <th style="text-align: center; vertical-align: middle;">Pekerjaan</th>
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

<div class="modal fade" id="modal-pekerjaan" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="tambahTaskLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pekerjaan Pasien Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <span id="form-hasil"></span>
                <form method="post" id="form-pekerjaan" class="form-horizontal">
                    @csrf
                    <div class="form-group">
                        <label for="nama"><b>Pekerjaan</b></label>
                        <input type="text" class="form-control" id="pekerjaan" name="pekerjaan"
                            placeholder="Masukan Pekerjaan">
                        <input type="hidden" name="hidden_id" id="hidden_id" />
                        <input type="hidden" name="action" id="action" value="Add" />
                    </div>
                    <div class="modal-footer">
                        <input type="submit" name="action_button btn-md" id="action_button" class="btn btn-primary"
                            value="Tambah" />
                        <input type="submit" class="btn btn-danger btn-md" data-dismiss="modal" value="Batal">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection('body')
@push('javascript')
<!-- javascript body here -->
<script>
    $(document).ready(function () {
        $('#tabel-data').DataTable({
            processing: true,
            serverSide: true,
            pagination: true,
            destroy: true,
            ajax: {
                url: "{{ url('admin/pekerjaan') }}",
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    class: 'text-right',
                    orderable: false
                },
                {
                    data: 'pekerjaan',
                    class: 'text-left',
                    name: 'pekerjaan'
                },
                {
                    data: 'action',
                    class: 'text-center',
                    name: 'action',
                    width: '150px',
                    orderable: false,
                    searchable: false
                }
            ]
        });

        $('#btn-tambah').click(function () {
            $('.modal-title').text('Menambah Pekerjaan Baru');
            $('#action_button').val('Tambah');
            $('#action').val('Add');
            $('#form-hasil').html('');
            $('#modal-pekerjaan').modal('show');
        });

        $('#form-pekerjaan').on('submit', function (event) {
            event.preventDefault();
            var action_url = '';

            if ($('#action').val() == 'Add') {
                action_url = "{{ url('admin/pekerjaan/store') }}";
            }
            if ($('#action').val() == 'Edit') {
                action_url = "{{ url('admin/pekerjaan/update') }}";
            }

            $.ajax({
                url: action_url,
                method: "POST",
                data: $(this).serialize(),
                dataType: "json",
                success: function (response) {
                    swal(response.success, {
                        buttons: {
                            confirm: {
                                className: 'btn btn-success'
                            }
                        },
                    });
                    $('#modal-pekerjaan').modal('hide');
                    $('#tabel-data').DataTable().ajax.reload();

                }
            });
        });

        $(document).on('click', '.edit', function () {
            var id = $(this).attr('id');
            $('#form-hasil').html('');
            $.ajax({
                url: "/admin/pekerjaan/" + id + "/edit",
                dataType: "json",
                success: function (data) {
                    $('#pekerjaan').val(data.result.pekerjaan);
                    $('#hidden_id').val(id);
                    $('.modal-title').text('Edit Pekerjaan');
                    $('#action_button').val('Edit');
                    $('#action').val('Edit');
                    $('#modal-pekerjaan').modal('show');
                }
            })
        });

        var pekerjaan_id;
        $(document).on('click', '.delete', function () {
            pekerjaan_id = $(this).attr('id');
            swal({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                type: 'warning',
                buttons: {
                    confirm: {
                        text: 'Hapus',
                        className: 'btn btn-primary'
                    },
                    cancel: {
                        visible: true,
                        text: 'Batal',
                        className: 'btn btn-danger'
                    }
                }
            }).then((Delete) => {
                if (Delete) {
                    var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                            type: 'DELETE',
                            url: "{{ url('admin/pekerjaan') }}" + "/" + pekerjaan_id,
                            data: {
                                _token: CSRF_TOKEN
                            },
                            dataType: 'JSON',
                        }),
                        swal({
                            title: 'Terhapus',
                            text: 'Pekerjaan yang dipilih telah terhapus',
                            type: 'success',
                            buttons: {
                                confirm: {
                                    className: 'btn btn-success'
                                }
                            }
                        });
                } else {
                    swal.close();
                }
                $('#tabel-data').DataTable().ajax.reload()
            });
        });
    });

</script>


@endpush
