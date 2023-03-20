@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">{{ $title }}</h2>
                <h5 class="text-white op-7 mb-3">{{ $subtitle }}</h5>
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
                      <table id="tabel-data" class="display table table-striped" style="width: 100%;">
                          <thead>
                              <tr>
                                  <th style="text-align: center; vertical-align: middle; white-space: nowrap;">No</th>
                                  <th style="text-align: center; vertical-align: middle;">Kode</th>
                                  <th style="text-align: center; vertical-align: middle;">Nama</th>
                                  <th style="text-align: center; vertical-align: middle;">Anastesi</th>
                                  <th style="text-align: center; vertical-align: middle;">DSC Cost</th>
                                  <th style="text-align: center; vertical-align: middle;">Harga Lab</th>
                                  <th style="text-align: center; vertical-align: middle;">Harga</th>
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

@endsection

@push('javascript')
<script>
    $(document).ready(function () {
      refresh_data();
      function refresh_data() {
        tabel = $('#tabel-data').DataTable({
            destroy: true,
            paginate: true,
            info: true,
            sort: true,
            processing: true,
            serverSide: true,
            order: [ [1, 'asc'] ],
            ajax: {
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: "{{ action('TindakanController@labData') }}",
                method: 'GET'
            },
            columns: [
                { data: 'DT_RowIndex', class: 'text-center nowrap', width: '20px', orderable: false, searchable: false },
                { data: 'kode_tindakan', class: 'nowrap' },
                { data: 'tindakan', class: 'nowrap' },
                { data: 'anastesi', class: 'text-center', width: '110px' },
                { data: 'harga', class: 'text-center nowrap', width: '110px' },
                { data: 'harga', class: 'text-center nowrap', width: '110px' },
                { data: 'harga', class: 'text-center nowrap', width: '110px' }

            ],
            "drawCallback": function (settings) {
              // Here the response
              var response = settings.json;
              $('.nowrap').css('white-space', 'nowrap')
          },
        });
      }
    });

</script>

@endpush
