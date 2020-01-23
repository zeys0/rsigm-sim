@extends('layouts.master')

@section('css')
<!-- code css here -->
<style>
    .nav-pills.nav-secondary .nav-link.active {
        background: #28a745;
        border: 1px solid #28a745;
    }

    .form-check,
    .form-group {
        padding: 5px;
    }

    .form-inline label {
        display: -ms-flexbox;
        display: flex;
        -ms-flex-align: center;
        align-items: flex-start;
        -ms-flex-pack: center;
        justify-content: left;
        margin-bottom: 0;
        vertical-align: top;
    }

    @media (min-width: 992px) {
        .modal-lg {
            width: 950px !important;
            max-width: 950px !important;
        }
    }

    @media (min-width: 1200px) {
        .modal-lg {
            width: 1100px !important;
            max-width: 1100px !important;
        }
    }

</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">{{ $title }}</h2>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    @if(session('info'))
    <div class="alert alert-info" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                aria-hidden="true">&times;</span></button>
        {{ session('info') }}
    </div>
    @endif
    <div class="row mt--2">
        <div class="col-md-12">

            <div class="form-group col-md-2 float-left">
                <button type="button" id="btn-refresh" class="btn btn-default btn-border btn-round"
                    style="margin-top: 29px; height: 42px !important;" onclick="refresh_data();">
                    <i class="icon-refresh"></i> Filter
                </button>
            </div>
            <div class="table-responsive">
                <table id="tabel-data" class="display table table-striped" width="100%">
                    <thead>
                        <tr>
                            <th style="text-align: center; vertical-align: middle;">No</th>
                            <th style="text-align: center; vertical-align: middle;">No Pendaftaran</th>
                            <th style="text-align: center; vertical-align: middle;">Tgl. Daftar</th>
                            <th style="text-align: center; vertical-align: middle;">Nomor RM</th>
                            <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                            <th style="text-align: center; vertical-align: middle;">Alamat Lengkap</th>
                            <th style="text-align: center; vertical-align: middle;">Kelamin</th>
                            @if(@isset($columns))
                            @foreach($columns as $column)
                            <th style="text-align: center; vertical-align: middle;">{{ $column }}</th>
                            @endforeach
                            @endif
                            <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i></th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
    $(document).ready(function () {
        refresh_data();
    });

    function refresh_data() {
        tabel = $('#tabel-data').DataTable({
            destroy: true,
            paginate: true,
            info: true,
            sort: true,
            processing: true,
            serverSide: true,
            order: [
                [1, 'desc']
            ],
            ajax: {
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ $url }}",
                method: 'POST',
                data: {
                    'tanggal_awal': $('#tanggal_awal').val(),
                    'tanggal_akhir': $('#tanggal_akhir').val(),
                    'status_finalisasi': 'Ready'
                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    class: 'text-center',
                    width: '20px',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'pendaftaran.nomor_pendaftaran',
                    class: 'text-center',
                    width: '110px'
                },
                {
                    data: 'created_at',
                    class: 'text-center',
                    width: '100px',
                    render: function (data, type, row) {
                        return create_tanggal_indo(data);
                    }
                },
                {
                    data: 'pasien.nomor_rm',
                    class: 'text-center',
                    width: '100px'
                },
                {
                    data: 'pasien.nama'
                },
                {
                    data: 'pasien.alamat'
                },
                {
                    data: 'pasien.kelamin'
                },
                @if(@isset($datas))
                @foreach($datas as $data) {
                    data: '{{ $data }}'
                },
                @endforeach
                @endif {
                    data: 'action',
                    class: 'text-center',
                    width: '20px',
                    orderable: false,
                    searchable: false
                }
            ]
        });
    }

<<<<<<< HEAD
      function refresh_data() {
          tabel = $('#tabel-data').DataTable({
              destroy: true,
              paginate: true,
              info: true,
              sort: true,
              processing: true,
              serverSide: true,
              order: [[1, 'desc']],
              ajax: {
                  headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                  url: "{{ $url }}",
                  method: 'POST',
                  data: {
                      'tanggal_awal': $('#tanggal_awal').val(),
                      'tanggal_akhir': $('#tanggal_akhir').val(),
                      'status_finalisasi': 'Ready'
                  }
              },
              columns:
                  [
                      { data: 'DT_RowIndex', class: 'text-center', width: '20px', orderable: false, searchable: false },
                      { data: 'pendaftaran.nomor_pendaftaran', class: 'text-center', width: '110px' },
                      {
                          data: 'created_at', class: 'text-center', width: '100px', render: function (data, type, row) {
                              return create_tanggal_indo(data);
                          }
                      },
                      { data: 'pasien.nomor_rm', class: 'text-center', width: '100px' },
                      { data: 'pasien.nama' }, 
                      { data: 'pasien.alamat' },
                      { data: 'pasien.kelamin' },
                      @if(@isset($datas))
                        @foreach($datas as $data)
                          { data: '{{ $data }}' },
                        @endforeach
                      @endif
                      { data: 'action', class: 'text-center', width: '20px', orderable: false, searchable: false }
                  ]
          });
      }
  </script>
=======
</script>
>>>>>>> 399233781d0766e4ea72ac278e9e36cee2d209aa
@endpush
