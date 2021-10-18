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
                <h2 class="text-white pb-2 fw-bold">Spesialis</h2>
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
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Jumlah Tindakan</th>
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
    <div class="modal-dialog" style="min-width: 700px;">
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
                                <label class="col-md-3 col-form-label" style="text-align: left;">Kode</label>
                                <div class="col-md-9 p-0">
                                    <input type="hidden" name="_method" value="POST" id="ajax-method">
                                    <input id="id" name="id" type="hidden">
                                    <input type="text" id="kode" name="kode"
                                        class="form-control input-full required" placeholder="Kode" required
                                        data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label for="" class="col-md-3 col-form-label" style="text-align: left;">Nama</label>
                                <div class="col-md-9 p-0">
                                    <input type="text" name="nama" id="nama" class="form-control input-full required" placeholder="Nama"
                                    required data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-3 col-form-label" style="text-align: left;">List Tindakan</label>
                                <div class="col-md-9 p-0">
                                    <select id="tindakan" class="form-group input-full required select2" style="width: 100%;">
                                        @foreach($tindakanList as $tindakanList1)
                                            <option value="{{ $tindakanList1->id }}">{{ $tindakanList1->tindakan }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-success btn-block" id="tambahTindakan" style="margin: 5px 0px;">Tambah Tindakan</button>
                                    <table id="listTindakanSpesialis">
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Batal</button>
                <button id="btn-simpan" type="button" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('javascript')
<script type="text/javascript">
    $('.select2').select2({
        placeholder: {
            text: 'Select an option',
            allowClear: true
        },
    });

    $('#tambahTindakan').click( function() {
        addIntoTable();
    });

    $('#modal-detail').on('show.bs.modal', function () {
        $('#tindakan').val('').trigger('change');
    });

    function addIntoTable () {
        let idTindakan = $('#tindakan').val();
        let namaTindakan = $('#tindakan').find('option:selected').text();
        let action = 'hapusRow(this)';
        let tambah = '<tr>'+ 
                            '<td style="text-align: center; width: 50px" padding-right:10px >'+
                                '<button type="button" data-toggle="tooltip" title="Hapus List Tindakan!" class="btn btn-danger btn-sm btn-border btn-round" onclick="'+action+';">'+
                                    '<i class="icon-trash"></i>'+
                                '</button>'+
                            '</td>'+
                            '<td style="width:100%" class="input-full">'+ 
                                '<input type="hidden" name="tindakanid[]" value="'+idTindakan+'">'+
                                '<input type="text" class="form-control input-full" name="tindakanList[]" readonly value="'+namaTindakan+'" style="background: transparent !important; border: transparent; color: black; font-weight: bold; padding: 0px;">'+
                            '</td>'+
                    '</tr>';                    
        $('#listTindakanSpesialis').append(tambah);
        $('#tindakan').val('').trigger('change');
    }

    function hapusRow(r) {
        var i           = r.parentNode.parentNode.rowIndex;
        document.getElementById('listTindakanSpesialis').deleteRow(i);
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
                url: "{{ action('SpesialisController@dataHalaman') }}", 
                method: 'POST',
            },
            columns: [
            { data: 'DT_RowIndex', width: '40px', class: 'text-center', orderable: false, searchable: false },
            { data: 'kode' },
            { data: 'nama' },
            { data: 'master_spesialis_tindakan_count', class: 'text-right' },
            { data: 'action',      width: '50px', class: 'text-center', orderable: false, searchable: false }
            ]
        });

        $('#btn-tambah').click(function () {
            $('#listTindakanSpesialis tbody').empty();
            $('#header-modal').css('background-color', '#31CE36');
            $('#header-modal').css('color', '#fff');
            $('#modal-title').html('Tambah Data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-success');
            $('#form-detail').attr('action', '{{ action("SpesialisController@storeHalaman") }}')
            $('#form-detail')[0].reset();
            $('#ajax-method').val('POST')
            $('#form-detail').parsley().validate();
            $('#btn-simpan').attr('disabled', 'disabled');
            $('#modal-detail').modal('show');
            $('#nama').select();
            $('#nama').focus();
        });
        
        $('#tabel-data').on('click', '#btn-ubah', function () {
            $('#listTindakanSpesialis tbody').empty();
            let id = $(this).data('id');
            let tambah = '';
            let action = 'hapusRow(this)';
            $.ajax({
                        type: 'ajax',
                        method: 'GET',
                        url: '{{ action("SpesialisController@getDataHalaman") }}',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": id
                        },
                        async: true,
                        dataType: 'json',
                        success: function (response) {
                            response.data.forEach(function (data) {
                                if(data.master_tindakan != null) {
                                    tambah += '<tr>'+ 
                                                '<td style="text-align: center; width: 50px" padding-right:10px >'+
                                                    '<button type="button" data-toggle="tooltip" title="Hapus List Tindakan!" class="btn btn-danger btn-sm btn-border btn-round" onclick="'+action+';">'+
                                                        '<i class="icon-trash"></i>'+
                                                    '</button>'+
                                                '</td>'+
                                                '<td style="width:100%" class="input-full">'+ 
                                                    '<input type="hidden" name="tindakanid[]" value="'+data.master_tindakan_id+'">'+
                                                    '<input type="text" class="form-control input-full" name="tindakanList[]" readonly value="'+data.master_tindakan.tindakan+'"  style="background: transparent !important; border: transparent; color: black; font-weight: bold; padding: 0px;">'+
                                                '</td>'+
                                            '</tr>'; 
                                }                                
                            });
                            $('#listTindakanSpesialis').append(tambah);
                        },
                        error: function (response) {
                            swal({
                                title: response.message,
                                type: 'error',
                                icon: 'error'
                            });
                        }
            });
            $('#header-modal').css('background-color', '#FFAD46');
            $('#header-modal').css('color', '#fff');
            $('#modal-title').html('Edit Data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-warning');
            $('#form-detail').attr('action', '{{ action("SpesialisController@updateHalaman", ["id" => '+id+']) }}');
            $('#ajax-method').val('PUT');
            $('#id').val($(this).data('id'));
            $('#nama').val($(this).data('nama'));
            $('#kode').val($(this).data('kode'));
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
                    let id = $(this).data('id');
                    $.ajax({
                        type: 'ajax',
                        method: 'delete',
                        url: '{{ action("SpesialisController@deleteHalaman", ["id" => '+id+']) }}',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": $(this).data('id')
                        },
                        async: true,
                        dataType: 'json',
                        success: function (response) {
                            tabel.ajax.reload();
                            if(response.status == true) {
                                swal({
                                    title: response.message,
                                    type: 'success',
                                    icon: 'success'
                                });
                            } else {
                                swal({
                                    title: response.message,
                                    type: 'error',
                                    icon: 'error'
                                });
                            }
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
