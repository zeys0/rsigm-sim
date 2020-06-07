@extends('layouts.master')

@section('css')
<!-- code css here -->
@endsection

@section('body')
<!-- code body here -->
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Setting Aproval Keuangan Direksi</h2>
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
                        <table id="tabel-data" class="display table table-striped" width="100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tingkat</th>
                                    <th>Karyawan</th>
                                    <th>Jabatan</th>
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
                <form id="form-detail" data-parsley-validate action="" method="POST">
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Tingkat</label>
                                <div class="col-md-8 p-0">
                                    <input type="hidden" name="_method" value="POST" id="ajax-method">
                                    <input id="id" name="id" type="hidden">
                                    <input type="number" id="tingkat" name="tingkat" min="0"
                                        class="form-control input-full" placeholder="Tingkat" required
                                        data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Karyawan</label>
                                <div class="col-md-8 p-0">
                                    <select name="karyawan_id" id="karyawan" class="form-group input-full select2" style="width: 100%;">
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Jabatan</label>
                                <div class="col-md-8 p-0">
                                    <input id="jabatan" class="form-control input-full" name="jabatan" placeholder="Jabatan" required data-parsley-errors-messages-disabled>
                                </div>
                            </div>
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
<script type="text/javascript">
    $('#karyawan').select2({
        placeholder: '-- Pilih Nama Karyawan --',
        allowClear: true ,
            ajax: {
                url: '{{ url("dashboard_direksi/getKaryawan") }}',
                dataType: 'json',
                type: 'GET', 
                delay: 500, 
                data: function (params) {
                    return {
                    q: params.term, // search term
                    page: params.page || 20

                    };
                },
                processResults: function (data, params) {
                    params.page = params.page || 1;
                    return {
                        results: data.items,
                    };
                }, 
                cache: true
            },
            minimumInputLength: 3,
            templateResult: formatRepo,
            templateSelection: formatRepoSelection 
    });

    function formatRepo(repo) {
        if (repo.loading) {
            return repo.text;
        }
        
        var $container = $(
            "<div class='select2-result-repository clearfix'>" +
            "<div class='select2-result-repository__meta'>" +
            "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
            "</div>"
        );
        $container.find(".select2-result-repository__title").text(repo.name);
        return $container;
    }

    function formatRepoSelection(repo) {
        if (repo.id === '') { 
            return '-- Pilih Nama Karyawan --';
        }
        return repo.name || repo.name;
    }

    $(document).ready(function () {
        var tabel = $('#tabel-data').DataTable({
            paginate: true,
            info: true,
            sort: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ url('dashboard_direksi/settingApproval/data') }}",
                method: 'POST',
            },
            columns: [
                { data: 'DT_RowIndex', width: '40px', class: 'text-center', orderable: false, searchable: false },
                { data: 'tingkat' },
                { data: 'nama_karyawan' },
                { data: 'jabatan' },
                { data: 'action',      width: '50px', class: 'text-center', orderable: false, searchable: false }
            ]
        });

        $('#btn-tambah').click(function () {
            $('#header-modal').css('background-color', '#31CE36');
            $('#header-modal').css('color', '#fff');
            $('#modal-title').html('Tambah Data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-success');
            $('#form-detail').attr('action', '{{ url("dashboard_direksi/settingApproval/store") }}')
            $('#form-detail')[0].reset();
            $('#ajax-method').val('POST')
            $('#form-detail').parsley().validate();
            $('#btn-simpan').attr('disabled', 'disabled');
            $('#modal-detail').modal('show');
        }); 

        $('#tabel-data').on('click', '#btn-ubah', function () {
            $('#ajax-method').val('PUT');
            $('#id').val($(this).data('id'));
            $('#header-modal').css('background-color', '#FFAD46');
            $('#header-modal').css('color', '#fff');
            $('#modal-title').html('Edit Data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-warning');
            $('#form-detail').attr('action', '{{ url("dashboard_direksi/settingApproval/update") }}' + '/' + $(this).data('id'), );
            $('#jabatan').val($(this).data('jabatan'));
            $('#tingkat').val($(this).data('tingkat'));
            $('#btn-simpan').removeAttr('disabled');
            $('#form-detail').parsley().validate();
            $('#modal-detail').modal('show');
        });

        $('#tabel-data').on('click', '#btn-hapus', function () {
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
                    $.ajax({
                        type: 'ajax',
                        method: 'delete',
                        url: '{{ url("dashboard_direksi/settingApproval/delete") }}' + '/' + $(this)
                            .data(
                                'id'),
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": $(this).data('id')
                        },
                        async: true,
                        dataType: 'json',
                        success: function (response) {
                            tabel.ajax.reload();
                            swal({
                                title: response.message,
                                type: 'success',
                                icon: 'success'
                            });
                        },
                        error: function (response) {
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

        $('#btn-simpan').on('click', function () {
            if ($('#form-detail').parsley().validate() == true) {
                $('#overlay').show();
                $('#form-detail').ajaxForm({
                    success: function (response) {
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

        $('#form-detail').on('keyup', function () {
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
        });
    });

</script>
@endpush
