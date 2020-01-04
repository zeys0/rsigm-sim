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
        <h2 class="text-white pb-2 fw-bold">Data Kategori Obat</h2>
        <h5 class="text-white op-7 mb-3"></h5>
      </div>
      <div class="ml-md-auto py-2 py-md-0">
        <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2" style="border: 2px solid white !important; margin-bottom: 10px;">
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
                  <th>Kategori</th>
                  <th><i class="icon-grid"></i>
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

<div class="modal fade" id="modal-detail" data-backdrop="static" tabindex="-1" role="dialog"
  aria-labelledby="tambahTaskLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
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
                <label class="col-md-4 col-form-label" style="text-align: left;">Kategori Obat</label>
                <div class="col-md-8 p-0">
                  <input id="id" name="id" type="hidden">
                  <input type="text" id="nama_kategori" name="nama_kategori" class="form-control input-full required" placeholder="Kategori Obat" required data-parsley-errors-messages-disabled>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
        <button id="btn-simpan" type="button" class="btn btn-primary">Simpan</button>
      </div>
    </div>
  </div>
</div>
@endsection('body')

@push('javascript')
<!-- javascript body here -->
<script>
  $(document).ready(function () {
    var tabel = $('#tabel-data').DataTable({
      paginate:   true,
      info:       true,
      sort:       true,
      processing: true,
      serverSide: true,
      order:      [],
      ajax: {
              headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
              url: "{{ route('obat-kategori.data') }}",
              method: 'POST',
            },
      columns:  [
                  { data: 'DT_RowIndex',      width: '40px', class: 'text-center', 	orderable: false, 	searchable: false	},
                  { data: 'nama_kategori', },
                  { data: 'action',           width: '50px', class: 'text-center', name: 'action', orderable: false, searchable: false                 }
                ]
    });

    $('#btn-tambah').click(function () {
      $('#header-modal').css('background-color', '#31CE36');
      $('#header-modal').css('color', '#fff');
      $('#modal-title').html('Tambah Data');
      $('#btn-simpan').html('Simpan');
      $('#btn-simpan').attr('class', 'btn btn-success');
      $('#form-detail').attr('action', "{{ route('obat-kategori.store') }}")
      $('#form-detail')[0].reset();
      $('#form-detail').parsley().validate();
      $('#btn-simpan').attr('disabled', 'disabled');
      $('#modal-detail').modal('show');
      $('#nama_kategori').select();
      $('#nama_kategori').focus();
    });

    $('#tabel-data').on('click', '#btn-ubah', function(){
      $('#header-modal').css('background-color', '#FFAD46');
      $('#header-modal').css('color', '#fff');
      $('#modal-title').html('Edit Data');
      $('#btn-simpan').html('Simpan');
      $('#btn-simpan').attr('class', 'btn btn-warning');
      $('#form-detail').attr('action', '{{ route("obat-kategori.index") }}' + '/' + $(this).data('id'))
      $('#id').val($(this).data('id'));
      $('#nama_kategori').val($(this).data('nama_kategori'));
      $('#btn-simpan').removeAttr('disabled');
      $('#form-detail').parsley().validate();
      $('#modal-detail').modal('show');
      $('#nama_kategori').select();
      $('#nama_kategori').focus();
    });

    $('#tabel-data').on('click', '#btn-hapus', function(){
      swal({
        title: 'Hapus data',
        text: "Apakah anda yakin akan menghapus data ini ?",
        type: 'warning',
        icon : "warning",
        showLoaderOnConfirm: true,
        buttons:{
          cancel: {
            visible: true,
            text: 'Batal',
            className: 'btn btn-warning'
          },
          confirm: {
            text : 'Hapus',
            className : 'btn btn-danger'
          }
        }
      }).then((Delete) => {
        if (Delete) {
          $.ajax({
            type: 		'ajax',
            method: 	'DELETE',
            url: 		'{{ route("obat-kategori.index") }}' + '/' + $(this).data('id'),
            data: 		{
                    "_token": "{{ csrf_token() }}",
                    "id": $(this).data('id')
                  },
            async: 		true,
            dataType: 	'json',
            success: 	function(response){
              tabel.ajax.reload();
              swal({
                title: 		response.message,
                type: 		'success',
                icon: 		'success'
              });
            },
            error: function(){
              tabel.ajax.reload();
              swal({
                title: 		response.message,
                type: 		'error',
                icon: 		'error'
              });
            }
          });
        } else {
          swal.close();
        }
      });
    });

    $('#btn-simpan').on('click',function(){
      if ($('#form-detail').parsley().validate()==true){
        $('#overlay').show();
        $('#form-detail').ajaxForm({
          success: 	function(response){
            if(response.status==true){
              tabel.ajax.reload();
              swal({
                title: 		response.message,
                type: 		'success',
                icon: 		'success'
              });
              $('#form-detail')[0].reset();
              $('#modal-detail').modal('hide');
            }else{
              swal({
                title: 		response.message,
                type: 		'error',
                icon: 		'error'
              });
            }
            $('#overlay').hide();
          },
          error: function(){
            swal({
              title: 		$('.modal-title').html(),
              type: 		'error',
              icon: 		'error'
            });
            $('#overlay').hide();
          }
        }).submit();
      }
    });

    $('#form-detail').on('keyup', function(){
      var kosong = 0;
      $('.required').each(function(i, obj) {
        if ($(this).val()==''){
          kosong = kosong + 1;
        }
      });
      if (kosong>0) {
        $('#btn-simpan').attr('disabled', 'disabled');
      } else {
        $('#btn-simpan').removeAttr('disabled');
      }
    })
    });

  //   $('#form-detail').on('submit', function (event) {
  //     event.preventDefault();
  //     var action_url = '';

  //     if ($('#action').val() == 'Add') {
  //       $('#action_button').val('Menambahkan...');
  //       resource_method = "POST";
  //       action_url = "{{ route('obat-kategori.store') }}";
  //     }
        
  //     if ($('#action').val() == 'Edit') {
  //       obat_kategori_id = $(this).data('id');
  //       $('#action_button').val('Menyimpan...');
  //       resource_method = "PUT";
  //       action_url = "{{ route('obat-kategori.index') }}" + "/" + obat_kategori_id;
  //     }

  //     $.ajax({
  //       url: action_url,
  //       method: resource_method,
  //       data: $(this).serialize(),
  //       dataType: "json",
  //       success: function (response) {
  //         var html = '';
  //         if (response.errors) {
  //           html = '<div class="alert alert-danger">';
  //           for (var count = 0; count < response.errors.length; count++) {
  //             html += '<p>' + response.errors[count] + '</p>';
  //           }
  //           html += '</div>';
  //         }
  //         if (response.success) {
  //           $('#modal-detail').modal('hide');
  //           swal(response.success, {
  //             icon: "success",
  //             buttons: {
  //               confirm: {
  //                 className: 'btn btn-success'
  //               }
  //             },
  //           });
  //           $('#form-detail')[0].reset();
  //           $('#tabel-data').DataTable().ajax.reload();
  //         }
  //       }
  //     });
  //   });

  //   $(document).on('click', '#btn-ubah', function () {
  //     var id = $(this).attr('data-id');
  //     $('#form-hasil').html('');
  //     $.ajax({
  //       url: "/admin/obat-kategori/" + id + "/edit",
  //       dataType: "JSON",
  //       success: function (data) {
  //         $('#nama_kategori').val(data.result.nama_kategori);
  //         $('#hidden_id').val(id);
  //         $('#modal-title').text('Sunting Kategori Obat');
  //         $('#action_button').val('Simpan');
  //         $('#action').val('Edit');
  //         $('#modal-detail').modal('show');
  //       }
  //     })
  //   });

  //   var obat_kategori_id;

  //   $(document).on('click', '#btn-hapus', function () {
  //     obat_kategori_id = $(this).attr('data-id');
  //     swal({
  //       title: 'Anda yakin??',
  //       text: "Data yang dihapus tidak dapat dikembalikan!!",
  //       type: 'warning',
  //       buttons:{
  //       cancel: {
  //         visible: true,
  //         text : 'Tidak, batal!',
  //         className: 'btn btn-danger'
  //       },
  //       confirm: {
  //         text : 'Ya, hapus data!',
  //         className : 'btn btn-success'
  //       }
  //       }
  //     }).then((willDelete) => {
  //       if (willDelete) {
  //       $.ajaxSetup({
  //       headers: {
  //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  //       }
  //       });
  //       $.ajax({
  //         type: "DELETE",
  //         url: "{{ route('obat-kategori.index') }}" + "/" + obat_kategori_id,
  //         dataType: "JSON",
  //         beforeSend: function () {
  //           $('#ok_button').text('Menghapus...');
  //         },
  //         success: function (response) {
  //           setTimeout(function () {
  //             $('#confirmModal').modal('hide');
  //             swal(response.success, "Klik tombol ok!", {
  //               icon: "success",
  //               buttons: {
  //                 confirm: {
  //                   className: 'btn btn-success'
  //                 }
  //               },
  //             });
  //             $('#tabel-data').DataTable().ajax.reload();
  //             $('#ok_button').text('Hapus');
  //           }, 2000);
  //         }
  //       });
  //       } else {
  //       swal("Data batal dihapus!", {
  //         buttons : {
  //         confirm : {
  //           className: 'btn btn-success'
  //         }
  //         }
  //       });
  //       }
  //     });
  //   });

  //   $('#ok_button').click(function () {
  //     $.ajaxSetup({
  //       headers: {
  //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  //       }
  //     });
  //     $.ajax({
  //       type: "DELETE",
  //       url: "{{ route('obat-kategori.index') }}" + "/" + obat_kategori_id,
  //       dataType: "JSON",
  //       beforeSend: function () {
  //         $('#ok_button').text('Menghapus...');
  //       },
  //       success: function (response) {
  //         setTimeout(function () {
  //           $('#confirmModal').modal('hide');
  //           swal(response.success, "klik tombol ok!", {
  //             icon: "success",
  //             buttons: {
  //               confirm: {
  //                 className: 'btn btn-success'
  //               }
  //             },
  //           });
  //           $('#tabel-data').DataTable().ajax.reload();
  //           $('#ok_button').text('Hapus');
  //         }, 2000);
  //       }
  //     });
  //   });
  // });

</script>


@endpush
