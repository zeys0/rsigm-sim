@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Daftar Kategori Obat - RSIGM Sultan Agung</h2>
                <h5 class="text-white op-7 mb-3"></h5>
            </div>
            <div class="ml-md-auto py-md-3">
                <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2"
                    style="border: 2px solid white !important;">
                    <i class="fa fa-plus"></i> Tambah Kategori Obat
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
                                    <th style="text-align: center; vertical-align: middle;">Kategori</th>
                                    <th style="text-align: center; vertical-align: middle;">Action</th>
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

<div class="modal fade" id="modal-obat-kategori" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="tambahTaskLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Kategori Obat Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <span id="form-hasil"></span>
                <form method="post" id="form-obat-kategori" class="form-horizontal">
                    @csrf
                    <div class="form-group">
                        <label for="nama_kategori"><b>Kategori Obat</b></label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori"
                            placeholder="Masukan Nama Kategori Obat">
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="action" id="action" value="Add" />
                        <input type="hidden" name="hidden_id" id="hidden_id" />
                        <input type="submit" class="btn btn-danger btn-md" data-dismiss="modal" value="Batal">
                        <input type="submit" name="action_button btn-md" id="action_button" class="btn btn-primary"
                            value="Tambah" />
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="confirmModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Konfirmasi</h2>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <h5>Apakah yakin ingin menghapus data?</h5>
            </div>
            <div class="modal-footer">
                <button type="button" name="ok_button" id="ok_button" class="btn btn-danger">Hapus</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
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
                url: "{{ route('obat-kategori.index') }}",
            },
            columns:
                [
                    { data: 'DT_RowIndex', class: 'text-center', width: '20px', orderable: false, searchable: false },
                    { data: 'nama_kategori', },
                    {
                        data: 'action',
                        class: 'text-center',
                        name: 'action',
                        orderable: false
                    }
                ]
        });

        $('#btn-tambah').click(function () {
            $('.modal-title').text('Menambah Kategori Obat Baru');
            $('#action_button').val('Tambah');
            $('#action').val('Add');
            $('#form-hasil').html('');
            $('#modal-obat-kategori').modal('show');
        });

        $('#form-obat-kategori').on('submit', function (event) {
            event.preventDefault();
            var action_url = '';

            if ($('#action').val() == 'Add') {
                $('#action_button').val('Menambahkan...');
                resource_method = "POST";
                action_url = "{{ route('obat-kategori.store') }}";
            }
              
            if ($('#action').val() == 'Edit') {
                obat_kategori_id = $(".hidden_id").val();
                $('#action_button').val('Menyimpan...');
                resource_method = "PUT";
                action_url = "{{ route('obat-kategori.index') }}" + "/" + obat_kategori_id;
            }

            $.ajax({
                url: action_url,
                method: resource_method,
                data: $(this).serialize(),
                dataType: "json",
                success: function (response) {
                    var html = '';
                    if (response.errors) {
                        html = '<div class="alert alert-danger">';
                        for (var count = 0; count < response.errors.length; count++) {
                            html += '<p>' + response.errors[count] + '</p>';
                        }
                        html += '</div>';
                    }
                    if (response.success) {
                        $('#modal-obat-kategori').modal('hide');
                        swal(response.success, {
                            icon: "success",
                            buttons: {
                                confirm: {
                                    className: 'btn btn-success'
                                }
                            },
                        });
                        $('#form-obat-kategori')[0].reset();
                        $('#tabel-data').DataTable().ajax.reload();
                    }
                }
            });
        });

        $(document).on('click', '.edit', function () {
            var id = $(this).attr('id');
            $('#form-hasil').html('');
            $.ajax({
                url: "/admin/obat-kategori/" + id + "/edit",
                dataType: "JSON",
                success: function (data) {
                    $('#nama_kategori').val(data.result.nama_kategori);
                    $('#hidden_id').val(id);
                    $('.modal-title').text('Sunting Kategori Obat');
                    $('#action_button').val('Simpan');
                    $('#action').val('Edit');
                    $('#modal-obat-kategori').modal('show');
                }
            })
        });

        var obat_kategori_id;

        $(document).on('click', '.delete', function () {
            obat_kategori_id = $(this).attr('id');
            swal({
              title: 'Anda yakin??',
              text: "Data yang dihapus tidak dapat dikembalikan!!",
              type: 'warning',
              buttons:{
                cancel: {
                  visible: true,
                  text : 'Tidak, batal!',
                  className: 'btn btn-danger'
                },
                confirm: {
                  text : 'Ya, hapus data!',
                  className : 'btn btn-success'
                }
              }
            }).then((willDelete) => {
              if (willDelete) {
                $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
                });
                $.ajax({
                    type: "DELETE",
                    url: "{{ route('obat-kategori.index') }}" + "/" + obat_kategori_id,
                    dataType: "JSON",
                    beforeSend: function () {
                        $('#ok_button').text('Menghapus...');
                    },
                    success: function (response) {
                        setTimeout(function () {
                            $('#confirmModal').modal('hide');
                            swal(response.success, "Klik tombol ok!", {
                                icon: "success",
                                buttons: {
                                    confirm: {
                                        className: 'btn btn-success'
                                    }
                                },
                            });
                            $('#tabel-data').DataTable().ajax.reload();
                            $('#ok_button').text('Hapus');
                        }, 2000);
                    }
                });
              } else {
                swal("Data batal dihapus!", {
                  buttons : {
                    confirm : {
                      className: 'btn btn-success'
                    }
                  }
                });
              }
            });
        });

        $('#ok_button').click(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "DELETE",
                url: "{{ route('obat-kategori.index') }}" + "/" + obat_kategori_id,
                dataType: "JSON",
                beforeSend: function () {
                    $('#ok_button').text('Menghapus...');
                },
                success: function (response) {
                    setTimeout(function () {
                        $('#confirmModal').modal('hide');
                        swal(response.success, "klik tombol ok!", {
                            icon: "success",
                            buttons: {
                                confirm: {
                                    className: 'btn btn-success'
                                }
                            },
                        });
                        $('#tabel-data').DataTable().ajax.reload();
                        $('#ok_button').text('Hapus');
                    }, 2000);
                }
            });
        });
    });

</script>


@endpush
