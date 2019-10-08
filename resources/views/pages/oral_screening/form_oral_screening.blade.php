<div class="row">
    <div class="col-md-12">
        <div class="card full-height" style="margin-top: 35px;">
            <div class="card-header-custom">
              ORAL SCREENING
            </div>
            <div class="card-body">
              <form class="m-form m-form--label-align-left- m-form--state-" id="form_igd" method="POST" action="{{ url('igd/update') }}">
                <div class="row">
                  <div class="col-md-12 col-12">
                    <ul class="nav nav-tabs  m-tabs-line m-tabs-line--2x m-tabs-line--success" role="tablist">
                      <li class="nav-item m-tabs__item">
                        <a class="nav-link m-tabs__link active" data-toggle="tab" href="#m_tabs_6_1" role="tab"><b>1.</b> Ortodogram Awal</a>
                      </li>
                      <li class="nav-item m-tabs__item">
                        <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_2" role="tab"><b>2.</b> Rujukan</a>
                      </li>
                    </ul>
                      <div class="tab-content">

                        <div class="tab-pane active" id="m_tabs_6_1" role="tabpanel" style="min-height: 200px;">
                          <div class="row">
                            <div class="col-md-12 col-12">
                              <div class="col-md-6 col-12 float-left">
                                
                              </div>
                              <div class="col-md-6 col-12 float-right">
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="tab-pane" id="m_tabs_6_2" role="tabpanel" style="min-height: 200px;">
                          <div class="row">
                            <div class="col-md-12 col-12">
                            </div>
                          </div>
                        </div>
                      </div>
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