<div class="row">
    <div class="col-md-12">
        <div class="card" style="margin-top: 30px;">
            <div class="card-header-custom">
              ORAL SCREENING
            </div>
            <div class="card-body">
              <form class="m-form m-form--label-align-left- m-form--state-" id="form_igd" method="POST" action="{{ url('igd/update') }}">
                <div class="row">
                  <div class="div col-md-12 col-12">
                      <form id="form_pendaftaran" method="POST" action="{{ url('igd/update') }}">
                        {{ csrf_field() }} {{ method_field('POST') }}
                        <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist" style="padding-left: 20px;">
                          <li class="nav-item" style="background-color: white;">
                            <a class="nav-link active" id="btn-tab-1" data-toggle="pill" href="#area-tab-1" role="tab">
                              1. Ortodogram Awal
                            </a>
                          </li>
                          <li class="nav-item" style="background-color: white;">
                            <a class="nav-link" id="btn-tab-2" data-toggle="pill" href="#area-tab-2" role="tab">
                              2. Rujukan
                            </a>
                          </li>
                        </ul>
                        <div class="tab-content mt-2 mb-3" id="pills-tabContent" style="border: 1px solid #ebedf2; margin-top: -24px !important; padding-top: 30px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                          <!-- 1. Identitas -->
                          <div class="tab-pane fade show active" id="area-tab-1" role="tabpanel" style="min-height: 300px;">
                            <div class="row"> 
                              <div class="col-12">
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
                                            <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i></th>
                                          </tr>
                                        </thead>
                                      </table>
                                    </div>
                              </div>
                          </div>
            
                          <!-- 2. Keluhan Utama -->
                          <div class="tab-pane fade" id="area-tab-2" role="tabpanel" style="min-height: 300px;">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group form-inline">
                                  <label class="col-md-4 col-form-label" style="text-align: left;">Keluhan Utama</label>
                                  <div class="col-md-8">
                                    <textarea id="keluhan_utama" name="keluhan_utama" rows="6" class="form-control input-full" placeholder="Keluhan Utama"></textarea>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                        <div class="row">
                          <div class="col-md-6">
                            <div class="form-group form-inline">
                              <div class="btn-group" style="margin-top: 20px;">
                                <button id="btn-batal" type="button" class="btn btn-lg btn-warning">Batal</button>
                                <button id="btn-simpan" type="submit" class="btn btn-lg btn-success">Simpan</button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </form>
                  </div>
                </div>
              </form>
            </div>
          </div>
      </div>
  </div>
<script>
  $('.tanggal').datepicker({
    format : "dd-mm-yyyy",
    autoclose : true
  });

  $('.pukul').timepicker({
    format : 'HH:mm',
    defaultTime: 'value',
    use24hours: true
  });

  $('#id_dokter').select2({
    ajax: {
      url:        'get_data_dokter',
      dataType:   'json',
      delay:      500,
      data: function (params) {
        return {
          q: params.term,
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
    placeholder: '-- Pilih Nama Pasien --',
    minimumInputLength: 3,
    templateResult: formatRepoDokter,
    templateSelection: formatRepoSelectionDokter
  });

  function formatRepoDokter (repo) {
    if (repo.loading) {
      return repo.text;
    }

    var $container = $(
      "<div class='select2-result-repository clearfix'>" +
        "<div class='select2-result-repository__meta'>" +
          "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
        "</div>" +
      "</div>"
    );

    $container.find(".select2-result-repository__title").text(repo.nm);

    return $container;
  }

  function formatRepoSelectionDokter (repo) {
    return repo.nm || repo.nm;
  }
</script>