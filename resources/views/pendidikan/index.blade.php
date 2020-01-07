@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
  <div class="page-inner py-5">
      <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
          <div>
              <h2 class="text-white pb-2 fw-bold">List Pendidikan Pasien- RSIGM Sultan Agung</h2>
              <h5 class="text-white op-7 mb-3"></h5>
          </div>
      </div>
  </div>
</div>
<div class="page-inner mt--5">
  <div class="row mt--2">
    <div class="col-md-12">
      <div class="card full-height">
        <div class="card-body">
                <button  type="button" name="btn-tambah" id="btn-tambah" class="btn btn-primary btn-sm float-right mb-2 mr-3">
                  <i class="fa fa-plus" aria-hidden="true"></i> Tambah Pendidikan
                </button>
           <div class="table-responsive">
            <table id="tabel-data" class="display table table-striped" width="100%">
              <thead>
                <tr>
                  <th style="text-align: center; vertical-align: middle;">No</th>
                  <th style="text-align: center; vertical-align: middle;">Pendidikan</th>
                  <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i></th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
 
<div class="modal fade" id="modal-pendidikan" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="tambahTaskLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title">Tambah Pendidikan Pasien Baru</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </div>
          <div class="modal-body">
            <span id="form-hasil"></span>
              <form method="post" id="form-pendidikan" class="form-horizontal" >
                  @csrf
                  <div class="form-group">
                      <label for="nama"><b>Pendidikan</b></label>
                      <input type="text" class="form-control" id="pendidikan" name="pendidikan" placeholder="Masukan Jenjang Pendidikan">
                  </div>
                  <div class="modal-footer">
                    <input type="hidden" name="action" id="action" value="Add" />
                    <input type="hidden" name="hidden_id" id="hidden_id" />
                    <input type="submit" class="btn btn-danger btn-md" data-dismiss="modal" value="Batal" >
                    <input type="submit" name="action_button btn-md" id="action_button" class="btn btn-primary" value="Simpan" />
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
           <button type="button" name="ok_button" id="ok_button" class="btn btn-danger">OK</button>
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          </div>
      </div>
  </div>
</div>

@endsection('body')

@push('javascript')
  <!-- javascript body here -->
  <script>
    $(document).ready(function(){
    
     $('#tabel-data').DataTable({
      processing: true,
      serverSide: true,
      pagination: true, 
      destroy: true, 
      ajax: {
       url: "{{ route('pendidikan.index') }}",
      },
      columns: [
       {
        data: 'DT_RowIndex',   name: 'DT_RowIndex',         class:'text-center',   orderable: false
       },
       {
        data: 'pendidikan',    class: 'text-center',        name: 'pendidikan'
       },
       {
        data: 'action',        class: 'text-center',        name: 'action',        orderable: false
       }
      ]
     });

    $('#btn-tambah').click(function(){
      $('.modal-title').text('Menambah Pendidikan Baru');
      $('#action_button').val('Simpan');
      $('#action').val('Add');
      $('#form-hasil').html('');
      $('#modal-pendidikan').modal('show');
  });

  $('#form-pendidikan').on('submit', function(event){
      event.preventDefault();
      var action_url = '';

      if($('#action').val() == 'Add')
      {
      action_url = "{{ route('pendidikan.store') }}";
      }

      if($('#action').val() == 'Edit')
      {
      action_url = "{{ route('pendidikan.update') }}";
      }

      $.ajax({
      url: action_url,
      method:"POST",
      data:$(this).serialize(),
      dataType:"json",
      success:function(data)
      {
        var html = '';
        if(data.errors)
        {
        html = '<div class="alert alert-danger">';
        for(var count = 0; count < data.errors.length; count++)
        {
          html += '<p>' + data.errors[count] + '</p>';
        }
        html += '</div>';
        }
        if(data.success)
        {
        html = '<div class="alert alert-success">' + data.success + '</div>';
        $('#form-pendidikan')[0].reset();
        $('#tabel-data').DataTable().ajax.reload();
        }
        $('#form-hasil').html(html);
      }
    });
  });

  $(document).on('click', '.edit', function(){
    var id = $(this).attr('id');
    $('#form-hasil').html('');
    $.ajax({
    url :"/admin/pendidikan/"+id+"/edit",
    dataType:"json",
    success:function(data)
    {
      $('#pendidikan').val(data.result.pendidikan);
      $('#hidden_id').val(id);
      $('.modal-title').text('Sunting Pekerjaan');
      $('#action_button').val('Edit');
      $('#action').val('Edit');
      $('#modal-pendidikan').modal('show');
    }
    })
  });

  var pendidikan_id;

  $(document).on('click', '.delete', function(){
    pendidikan_id = $(this).attr('id');
    $('#confirmModal').modal('show');
  });

  $('#ok_button').click(function(){
    $.ajax({
    url:"pendidikan/destroy/"+pendidikan_id,
    beforeSend:function(){
      $('#ok_button').text('Deleting...');
    },
    success:function(data)
    {
      setTimeout(function(){
      $('#confirmModal').modal('hide');
      $('#data-tabel').DataTable().ajax.reload();
      alert('Data Telah Terhapus');
      }, 2000);
    }
    });
 });
 });

    </script>

  
@endpush
