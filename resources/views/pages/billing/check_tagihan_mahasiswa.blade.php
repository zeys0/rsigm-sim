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
                <h2 class="text-white pb-2 fw-bold">Check Tagihan Mahasiswa</h2>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group form-inline">
                        <label class="col-form-label" style="text-align: left; width: 130px;">Nama Mahasiswa</label>
                        <select id="mahasiswa_id" name="mahasiswa_id" class="form-group input-full required select2" style="width: 300px;">
                        </select>
                      </div>
                    </div>
                  </div>
                  <hr>
                    <div class="table-responsive">
                        <table id="tabel-data" class="display table table-striped" width="100%">
                            <thead>
                                <tr>
                                    <th style="text-align: center; vertical-align: middle;">No</th>
                                    <th style="text-align: center; vertical-align: middle;">No Pendaftaran</th>
                                    <th style="text-align: center; vertical-align: middle;">Tgl. Daftar</th>
                                    <th style="text-align: center; vertical-align: middle;">Nomor RM</th>
                                    <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                                    <th style="text-align: center; vertical-align: middle;">Total</th>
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
@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
    function refresh_data(mahasiswaId) {
        tabel = $('#tabel-data').DataTable({
            destroy: true,
            paginate: true,
            info: true,
            sort: true,
            processing: true,
            serverSide: true,
            order: [ [1, 'desc'] ],
            ajax: {
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: "{{ action('BillingController@getDataTagihanMahasiswa') }}",
                method: 'GET',
                data: {
                  mahasiswaId
                }
            },
            columns: [
                { data: 'DT_RowIndex', class: 'text-center',  width: '20px', orderable: false, searchable: false },
                { data: 'nomor_pendaftaran', class: 'text-center',  width: '130px' },
                { data: 'created_at', class: 'text-center', width: '175px'},
                { data: 'nomor_rm', class: 'text-center',  width: '100px' },
                { data: 'nama_pasien' },
                { data: 'total_tagihan', class: 'text-right'},
                { data: 'action', class: 'text-center',  width: '20px', orderable: false, searchable: false }
            ]
        });
    }

    $('#mahasiswa_id').select2({
        ajax: {
            url: '{{ url("master/optionMahasiswa") }}',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                return {
                    q: params.term, // search term
                    page: 30
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;

                return {
                    results: data.items,
                    pagination: {
                        more: (params.page * 30) < data.total_count
                    }
                };
            },
            cache: true
        },
        placeholder: '-- Pilih Nama Mahasiswa --',
        minimumInputLength: 0,
        templateResult: formatRepoMahasiswa,
        templateSelection: formatRepoMahasiswaSelection
    });

    function formatRepoMahasiswa(repo) {
      if (repo.loading) {
            return repo.text;
        }

        var $container = $(
            "<div class='select2-result-repository clearfix'>" +
            "<div class='select2-result-repository__meta'>" +
            "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
            "<div class='select2-result-repository__statistics'>" +
            "<div class='select2-result-repository__number'>NIM: </div>" +
            "<div class='select2-result-repository__money'><i class='fas fa-money-bill'></i> </div>" +
            "</div>" +
            "</div>" +
            "</div>"
        );

        $container.find(".select2-result-repository__title").text(repo.name);
        $container.find(".select2-result-repository__number").append(repo.username);
        $container.find(".select2-result-repository__money").append(numeral(repo.deposit).format('0,0'));

        return $container;
    }

    function formatRepoMahasiswaSelection(repo) {
      return repo.name || repo.name;
    };

    $('#mahasiswa_id').on('change', function() {
      if ($(this).val() != null) {
        refresh_data($(this).val());
      };
    });
</script>
@endpush

