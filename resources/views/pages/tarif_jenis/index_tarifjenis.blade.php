@extends('layouts.master')

@section('css')
<!-- code css here -->
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Jenis Tarif</h2>
            </div>
            <div class="ml-md-auto py-2 py-md-0">
                <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2" style="border: 2px solid white !important; margin-bottom: 10px;">Tambah Data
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
                                    <th style="width: 20px; text-align: center;">No</th>
                                    <th>Nama Jenis Tarif</th>
                                    <th>Nama Alias</th>
                                    <th><i class="icon-grid"></i></th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal" id="tarifjenisModal" tabindex="-1" role="dialog" aria-labelledby="tarifjenisModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" id="header-modal">
                <h5 class="modal-title" id="tarifjenisModalLabel">Modal title</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" id="formdata" method="POST">
                    @csrf
                    <input type="hidden" name="id" id="id_tarif">
                    <div class="form-group">
                        <label for="nama_tarif_jenis">Nama Tarif Jenis</label>
                        <input type="text" name="nama_tarif_jenis" id="nama_tarif_jenis" placeholder="Nama Tarif Jenis" class='form-control'>
                    </div>
                    <div class="form-group">
                        <label for="nama_alias">Nama Alias</label>
                        <input type="text" name="nama_alias" id="nama_alias" placeholder="Nama Alias" class='form-control'>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Kembali</button>
                <button type="button" class="btn btn-success" id="btn-simpan">Tambah Data</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
    function refreshData() {
        var tabel = $('#tabel-data').DataTable({
            paginate: true,
            info: true,
            destroy: true,
            sort: true,
            processing: true,
            serverSide: true,
            order: [1, 'ASC'],
            ajax: {
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{  url('admin/jenistarif/getData') }}",
                method: 'POST',
            },
            columns: [
                { data: 'DT_RowIndex', width: '40px', class: 'text-center', orderable: false, searchable: false },
                { data: 'nama_tarif_jenis' },
                { data: 'nama_alias' },
                { data: 'action', width: '50px', class: 'text-center', orderable: false, searchable: false }
            ]
        });
    }

    $(document).ready(function () {
        refreshData();
        $(window).keydown(function (event) {
            if (event.keyCode == 13) {
                event.preventDefault();
                return false;
            }
        });
    });

    $('#btn-tambah').on('click', function () {
        $('#formdata')[0].reset();
        $('#tarifjenisModal').modal('show');
        $('#header-modal').css('background-color', '#31CE36');
        $('#header-modal').css('color', '#fff');
        $('#tarifjenisModalLabel').html('Tambah Data');
        $('#btn-simpan').html('Tambah Data');
        $('#id_tarif').val(null);
        $('#formdata').attr('action', "{{ url('admin/jenistarif/createData') }}");
        $('#nama_tarif_jenis').focus();
    });

    $(document).on('click', '.btn-ubah', function () {
        $('#formdata')[0].reset();
        $('#tarifjenisModal').modal('show');
        $('#header-modal').css('background-color', '#FFAD46');
        $('#header-modal').css('color', '#fff');
        $('#tarifjenisModalLabel').html('Edit Data');
        $('#btn-simpan').html('Simpan Data');
        $('#id_tarif').val($(this).data('id'));
        $('#nama_tarif_jenis').val($(this).data('nama'));
        $('#nama_alias').val($(this).data('alias'));
        $('#formdata').attr('action', "{{ url('admin/jenistarif/editData') }}");
        $('#nama_tarif_jenis').focus();
    });

    $(document).on('click', '.btn-hapus', function () {
        var id = $(this).data('id');
        swal({
            title: 'Hapus data',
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
                $('#overlay').show();
                $.ajax({
                    type: 'ajax',
                    method: 'post',
                    url: '{{ url("admin/jenistarif/deleteData") }}',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "id": id
                    },
                    success: function (res) {
                        swal({
                            title: res.message,
                            text: res.notes,
                            icon: res.icon,
                        });
                        refreshData();
                        $('#overlay').hide();
                    }
                });
            }
        });
    });

    function simpanData() {
        if ($('#id_tarif').val() == '') {
            var url = "{{ url('admin/jenistarif/createData') }}";
        } else {
            var url = "{{ url('admin/jenistarif/editData') }}";
        }
        var data = $('#formdata').serialize();
        $('#overlay').show();
        $.ajax({
            type: 'ajax',
            method: 'post',
            url: url,
            data: data,
            success: function (res) {
                swal({
                    title: res.message,
                    text: res.notes,
                    icon: res.icon,
                });
                $('#overlay').hide();
                $('#tarifjenisModal').modal('hide');
                refreshData();
            }
        });
    }

    $('#btn-simpan').on('click', function () {
        simpanData();
    });

</script>
@endpush
