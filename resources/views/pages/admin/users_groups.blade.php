@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Autorisasi users</h2>
                <h5 class="text-white op-7 mb-3">Mengatur hak akses user ke dalam beberapa menu</h5>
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
                        <table class="table table-striped" id="tableData">
                            <thead>
                                <th>No</th>
                                <th style="text-align: center !important;">Nama</th>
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
<div class="modal" id="tambahModal" tabindex="-1" role="dialog" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header" id="header-modal">
                <h5 class="modal-title" id="tambahModalLabel">Tambah data</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" id="formAuth">
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <input type="hidden" name="id" id="id">
                    <div class="form-group">
                        <label for="groups_name">Nama akses</label>
                        <input type="text" name="groups_name" id="groups_name" class="form-control" required
                            placeholder="Nama akses">
                    </div>
                    <div class="form-group" id="akses-menu">
                        <label for="">Akses menu</label>
                        @foreach($dataUsersMenu as $userMenu)
                            @php($current_id)
                            @if($userMenu->menu_is_main == 0)
                                @php($current_id = $userMenu->menu_number)
                            <div class="checkbox ml-2">
                                <label>
                                    <input type="checkbox" name="permissions[]" class="input-icheck menu-{{$userMenu->id}}"
                                        value="{{ $userMenu->id }}"> {{$userMenu->menu_name}}
                                        @foreach($duplicates as $dupli)
                                            @if($dupli == ltrim(rtrim($userMenu->menu_name)))
                                                <i style="font-weight: normal; color: #5cb85c;"> {{ ($userMenu->menu_description == '') ? '' : "(". $userMenu->menu_description .")" }} </i>
                                            @endif
                                        @endforeach
                                </label>
                            </div>
                                @foreach($dataUsersSubMenu as $userSubMenu)
                                    @if($userSubMenu->menu_is_main == $current_id)
                                    <div class="checkbox ml-4">
                                        <input type="checkbox" name="permissions[]" class="input-icheck submenu-{{$current_id}} submenuid-{{ $userSubMenu->id }}"
                                            value="{{ $userSubMenu->id }}"> {{$userSubMenu->menu_name}}
                                        @foreach($duplicates as $dupli)
                                            @if($dupli == ltrim(rtrim($userSubMenu->menu_name)))
                                                <i style="font-weight: normal; color: #5cb85c;"> {{ ($userSubMenu->menu_description == '') ? '' : "(" . $userSubMenu->menu_description . ")" }} </i>
                                            @endif
                                        @endforeach
                                    </div>
                                    @endif
                                @endforeach
                            @endif
                        @endforeach
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Kembali</button>
                <button type="button" class="btn btn-primary" id="btn-simpan">Tambahkan akses</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('javascript')
<script>
    $(document).ready(function () {
        var tabel = $('#tableData').DataTable({
            processing: true,
            serverSide: true,
            order: [ [1, 'asc'] ],
            ajax: { url: "{{ action('UsersController@getUsersGroups') }}", },
            columns: [
                { data: 'DT_RowIndex',                                       searchable: false, orderable: false, width: '40px', class: 'text-center', },
                { data: 'groups_name', },
                { data: 'action',          name: 'action', orderable: false, searchable: false, width: '50px', class: 'text-center', },
            ]
        });

        $('#btn-tambah').on('click', function () {
            $('#formAuth')[0].reset();
            $('#header-modal').css('background-color', '#31CE36');
            $('#header-modal').css('color', '#fff');
            $('#btn-simpan').attr('class', 'btn btn-success');
            $('.modal-title').text('Tambah data');
            $('#formAuth').attr('action', '{{ action("UsersController@storeUsersGroups") }}');
            $('#tambahModal').modal('show');
            $('#akses-menu').css('height', '55vh');
            $('#akses-menu').css('overflow-y', 'auto');
        });

        $(document).on('click', '.btn-edit', function () {

            let id = $(this).data('id');
            let groups_name = $(this).data('nama');

            checkAccessMenu(id);

            $('#formAuth')[0].reset();
            $('#header-modal').css('background-color', '#FFAD46');
            $('#header-modal').css('color', '#fff');
            $('.modal-title').text('Edit data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-warning');
            // $('#btn-simpan').removeAttr('class', 'btn btn-warning');
            $('#formAuth').removeAttr('action');
            $('#formAuth').attr('action', '{{ action("UsersController@updateUsersGroups") }}');
            $('#id').val(id);
            $('#groups_name').val(groups_name);
            $('#tambahModal').modal('show');
            $('#akses-menu').css('height', '55vh');
            $('#akses-menu').css('overflow-y', 'auto');
        });

        $('#btn-simpan').on('click', function () {
            $('#overlay').show();
            $('#formAuth').ajaxForm({
                success: function (response) {
                    if (response.status == true) {
                        tabel.ajax.reload();
                        $('#overlay').hide();
                        $('#tambahModal').modal('hide');
                        $('#formAuth')[0].reset();
                        swal({
                            title: response.message,
                            type: 'success',
                            icon: 'success'
                        }).then((Confirm) => {
                            window.location.reload();
                        });
                    } else {
                        tabel.ajax.reload();
                        $('#overlay').hide();
                        $('#tambahModal').modal('hide');
                        $('#formAuth')[0].reset();
                        swal({
                            title: response.message,
                            type: 'error',
                            icon: 'error'
                        }).then((Confirm) => {
                            window.location.reload();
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
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        url: "{{ action('UsersController@deleteUsersGroups') }}",
                        type: "ajax",
                        method: "post",
                        dataType: "JSON",
                        data: {
                            "id": id,
                            "_token": token,
                        },
                        success: function (response) {
                            tabel.ajax.reload();
                            if (response.status == true) {
                                swal({
                                    title: response.message,
                                    type: "success",
                                    icon: "success",
                                }).then((Confirm) => {
                                    window.location.reload();
                                });
                            } else {
                                swal({
                                    title: response.message,
                                    type: "error",
                                    icon: "error",
                                }).then((Confirm) => {
                                    window.location.reload();
                                });
                            }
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
                } else {
                    $('#overlay').hide();
                }
            });
        });

    });

    @foreach($dataUsersMenu as $userMenu) $('.menu-{{$userMenu->id}}').click(function () {
        if ($(this).is(':checked')) {
            $('.submenu-{{$userMenu->id}}').prop('checked', true);
        } else {
            $('.submenu-{{$userMenu->id}}').prop('checked', false);
        }
    });
    @endforeach

    @foreach($dataUsersMenu as $userMenu) $('.submenu-{{$userMenu->id}}').click(function () {
        $('.menu-{{$userMenu->id}}').prop('checked', true);
    });
    @endforeach

    function checkAccessMenu(id) {
        $('#overlay').show();
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: '{{ action("UsersController@getGroupsMenu") }}  ',
            method: 'POST',
            data: {
                id: id
            },
            success: function (response) {
                $.each(response.data, function (index, value) {
                    if (value.users_menu!==null) {
                        if (value.users_menu.menu_is_main != '0') {
                            $('.submenuid-' + value.users_menu.id).prop('checked',
                                true);
                        } else {
                            $('.menu-' + value.users_menu_id).prop('checked', true);
                        }
                    }
                });
                $('#overlay').hide();
            }
        })
    }

</script>

@endpush
