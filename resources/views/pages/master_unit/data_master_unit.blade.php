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
                <h2 class="text-white pb-2 fw-bold">Data Master Unit</h2>
            </div>
            <div class="ml-md-auto py-2 py-md-0">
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
                                    <th class="text-center">Instalasi</th>
                                    <th class="text-center">Departemen</th>
                                    <th class="text-center">Unit</th>
                                    <th class="text-center">Deskripsi</th>
                                    <th class="text-center">Jenis Tarif</th>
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
                <form id="form-detail" data-parsley-validate method="POST" action="">
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Unit</label>
                                <div class="col-md-8 p-0">
                                    <input id="id" name="id" type="hidden">
                                    <input type="text" id="unit" name="unit" class="form-control input-full required"
                                        required data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Deskripsi</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="deskripsi" name="deskripsi"
                                        class="form-control input-full required">
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Tarif</label>
                                <div class="col-md-8 p-0">
                                    <select id="jenis_tarif_id" name="jenis_tarif_id"
                                        class="form-control select2 required" style="width: 100%;">
                                        @foreach($tarifJenis as $tarif)
                                        <option value="{{ $tarif->id }}">{{ $tarif->nama_tarif_jenis }}</option>
                                        @endforeach
                                    </select>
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
<!-- javascript body here -->
<script type="text/javascript">
    $(document).ready(function () {
        var tabel = $('#tabel-data').DataTable({
            paginate: true,
            info: true,
            sort: true,
            processing: true,
            serverSide: true,
            order: [
                [1, 'asc'],
                [2, 'asc'],
                [3, 'asc']
            ],
            ajax: {
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ url('admin/masterUnit/data') }}",
                method: 'POST',
            },
            columns: [{
                    data: 'DT_RowIndex',
                    width: '40px',
                    class: 'text-center',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'master_departemen.master_instalasi.nama'
                },
                {
                    data: 'master_departemen.nama'
                },
                {
                    data: 'unit'
                },
                {
                    data: 'deskripsi'
                },
                {
                    data: 'master_jenis_tarif.nama_tarif_jenis'
                },
                {
                    data: 'action',
                    width: '50px',
                    class: 'text-center',
                    orderable: false,
                    searchable: false
                }
            ]
        });


        $('#tabel-data').on('click', '#btn-ubah', function () {
            $('#header-modal').css('background-color', '#FFAD46');
            $('#header-modal').css('color', '#fff');
            $('#modal-title').html('Edit Data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-warning');
            $('#id').val($(this).data('id'));
            $('#unit').val($(this).data('unit'));
            $('#deskripsi').val($(this).data('deskripsi'));
            setSelectedIndex($('#jenis_tarif_id'), $(this).data('jenistarifid'));
            $('#form-detail').attr('action', '{{ url("admin/masterUnit/update") }}');
            $('#btn-simpan').removeAttr('disabled');
            $('#form-detail').parsley().validate();
            $('#modal-detail').modal('show');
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
        })
    });

    function setSelectedIndex(s, v) {
        s.find('option').each(function (index, element) {
            if (element.value == v) {
                element.selected = true;
            }
        });
        return;
    }

</script>
@endpush
