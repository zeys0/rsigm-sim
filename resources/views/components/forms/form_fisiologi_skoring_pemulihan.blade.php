<style>
  .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
    color: #ffffff;
    background-color: #2e81ea;
    border-color: #dee2e6 #dee2e6 #fff;
    font-weight: bold;
  }
</style>

<!-- Button trigger modal -->
<div class="col-12 mb-4">
  <div class="col-12">
        <table class="table table-bordered table-striped">
          <thead class="text-center">
            <th style="width: 25px">Jam</th>
            <th>Tekanan Darah<br>(mmHg)</th>
            <th>Nadi<br>(X/menit)</th>
            <th>Frekuensi Nafas<br>(X/menit)</th>
            <th>Saturasi Oksigen<br>(%)</th>
            <th>Skala Nyeri<br>(1-10)</th>
            <th>Skoring</th>
            <th>Skor</th>
            <th>Keterangan Obat Masuk<br>(Obat, Dosis, Rute)</th>
            <th style="width: 50px">
              <i class="icon-grid"></i>
            </th>
          </thead>
          <tbody id="">
            @foreach($detail->logRekamMedisCppt->where('tipe', 'Fisiologi dan Skoring') as $cppt)
              @php
                $information = json_decode($cppt->information, true);
                if (is_array($information) && !empty($information['jam_fisiologi_skoring'])) {
                  $rawTime = $information['jam_fisiologi_skoring'];
                  try {
                    $labels[] = \Carbon\Carbon::parse($rawTime)->format('H:i');
                  } catch (\Exception $e) {
                    $labels[] = $rawTime;
                  }
                }
              @endphp
              <tr>
                <td class="text-center">{{ $rawTime }}</td>
                <td class="text-center">
                  {{ isset($information['sistole']) ? (float)$information['sistole'] : '' }} /
                  {{ isset($information['diastole']) ? (float)$information['diastole'] : '' }}
                </td>
                <td class="text-center">{{ isset($information['nadi']) ? (float)$information['nadi'] : '' }}</td>
                <td class="text-center">{{ isset($information['nafas']) ? (float)$information['nafas'] : '' }}</td>
                <td class="text-center">{{ isset($information['oksigen']) ? (float)$information['oksigen'] : '' }}</td>
                <td class="text-center">{{ isset($information['skala_nyeri']) ? (float)$information['skala_nyeri'] : '' }}</td>
                <td class="text-center">{{ isset($information['skoring']) ? (float)$information['skoring'] : '' }}</td>
                <td class="text-center">{{ isset($information['nilai_skor']) ? (float)$information['nilai_skor'] : '' }}</td>
                <td class="text-left">
                  @if(isset($information['obat']) && is_array($information['obat']) && isset($information['dosis']) && is_array($information['dosis']) && isset($information['rute']) && is_array($information['rute']))
                    <ul style="padding-left: 15px; text-align: left;">
                      @for($i = 0; $i < count($information['obat']); $i++)
                        <li>
                          {{ $information['obat'][$i] ?? '' }},
                          {{ $information['dosis'][$i] ?? '' }},
                          {{ $information['rute'][$i] ?? '' }}
                        </li>
                      @endfor
                    </ul>
                  @endif
                </td>
                <td class="text-center">
                  <button type="button" class="btn btn-xs btn-danger" title="Delete" data-cppt_id="{{ $cppt->id }}" onclick="deleteFisioSkoring(this);">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>

  </div>
  <hr>
  <button type="button" class="btn btn-primary btn-border" onclick="resetFisiologiSkoringPemulihan(); $('#FisiologiSkoringPemulihan').modal('show');">
    Tambah Pemantauan Status Fisiologi dan Skoring Pemulihan
  </button>
</div>

<!-- Modal -->
@push('modal')
  <div class="modal fade" id="FisiologiSkoringPemulihan" tabindex="-1" role="dialog" aria-labelledby="FisiologiSkoringPemulihanLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">

        <!-- Header -->
        <div class="modal-header card-success">
          <h3 class="modal-title" id="FisiologiSkoringPemulihanLabel">Pemantauan Status Fisiologi dan Skoring Pemulihan</h3>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup" onclick="$('#FisiologiSkoringPemulihan').modal('hide');">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <!-- Body -->
        <div class="modal-body p-4">
          <form id="form_fisiologi_skoring_pemulihan" method="POST" data-parsley-validate action="/logRekamMedisCppt">
            @csrf
            <input type="hidden" name="cppt_id" value="">
            <input type="hidden" name="log_rekam_medis_id" value="{{ $detail->id ?? '' }}">
            <input type="hidden" name="log_pendaftaran_id" value="{{ $detail->log_pendaftaran_id ?? '' }}">
            <input type="hidden" name="dokter_id" value="">
            <input type="hidden" name="tipe" value="Fisiologi dan Skoring">
            <div class="row">
              <div class="col-md-6 col-12">
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">Jam</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="time" name="jam_fisiologi_skoring" class="form-control" placeholder="Jam" value="{{ date('H:i') }}" step="60" required data-parsley-errors-messages-disabled>
                      <div class="input-group-append">
                        <span class="input-group-text">WIB</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">
                    Tekanan Darah
                  </label>
                  <div class="col-md-8">
                    <div class="input-group">
                      <input type="text" name="sistole" class="form-control" placeholder="Sistole" value="" required data-parsley-type="number" data-parsley-errors-messages-disabled />
                      <div class="input-group-append input-group-prepend">
                        <span class="input-group-text" style="padding: 4px;">/</span>
                      </div>
                      <input type="text" name="diastole" class="form-control" placeholder="Diastole" value="" required data-parsley-type="number" data-parsley-errors-messages-disabled />
                      <div class="input-group-append">
                        <span class="input-group-text">mmHG</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">Nadi</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="text" name="nadi" class="form-control" placeholder="Nadi" value="" required data-parsley-type="number" data-parsley-errors-messages-disabled>
                      <div class="input-group-append">
                        <span class="input-group-text">/menit</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">Frekuensi Nafas</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="text" name="nafas" class="form-control" placeholder="Nafas" value="" required data-parsley-type="number" data-parsley-errors-messages-disabled>
                      <div class="input-group-append">
                        <span class="input-group-text">%</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-12">
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">Saturasi Oksigen</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="text" name="oksigen" class="form-control" placeholder="Saturasi Oksigen" value="" required data-parsley-type="number" data-parsley-errors-messages-disabled>
                      <div class="input-group-append">
                        <span class="input-group-text">%</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">Skala Nyeri (1-10)</label>
                  <div class="col-md-8 col-12">
                    <input type="text" name="skala_nyeri" class="form-control input-full" placeholder="Skala Nyeri (1-10)" value="" required data-parsley-type="number" data-parsley-errors-messages-disabled>
                  </div>
                </div>
                <div class="form-group form-inline col-12">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Skoring</label>
                  <div class="col-md-8 form-inline">
                    <div class="form-check" style="justify-content: left;">
                      <label class="form-radio-label" style="cursor: pointer;">
                        <input class="form-radio-input" type="radio" name="skoring" value="Rawat Jalan" data-parsley-errors-messages-disabled="" data-parsley-multiple="skoring">
                        <span class="form-radio-sign ml-2">Bromage </span>
                      </label>
                      <label class="form-radio-label" style="cursor: pointer;">
                        <input class="form-radio-input" type="radio" name="skoring" value="Rawat Inap" data-parsley-errors-messages-disabled="" data-parsley-multiple="skoring">
                        <span class="form-radio-sign ml-2">Alderete </span>
                      </label>
                      <label class="form-radio-label" style="cursor: pointer;">
                        <input class="form-radio-input" type="radio" name="skoring" value="Rawat Intensif (ICU)" data-parsley-errors-messages-disabled="" data-parsley-multiple="skoring">
                        <span class="form-radio-sign ml-2">Steward </span>
                      </label>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;"></label>
                  <div class="col-md-8 col-12">
                    <input type="text" name="nilai_skor" class="form-control input-full" placeholder="Nilai Skor" value="" required data-parsley-type="number" data-parsley-errors-messages-disabled>
                  </div>
                </div>
              </div>
              <div class="col-12">
                <hr>
              </div>
              <div class="col-md-12 col-12">
                <div class="form-group form-inline">
                  <label class="col-md-2 col-12 col-form-label" style="text-align: left;">Keterangan Obat Masuk</label>
                  <div class="col-md-10 col-12 table-responsive" id="">
                    <table class="table" style="width: 100%;" id="table_fisiologi_skoring">
                      <thead>
                        <th style="width: 30%;">Obat</th>
                        <th style="width: 30%;">Dosis</th>
                        <th style="width: 40%;">Rute</th>
                      </thead>
                      <tbody>
                        <tr>
                          <td>
                            <div class="input-group layanan" style="display: flex;">
                              <div class="input-group-prepend">
                                <button class="btn btn-success" type="button" style="height: 42px; margin-right: 5px; width: 58px;" onclick="addRowFisiologiSkoring();">
                                  <i class="fas fa-plus"></i>
                                </button>
                              </div>
                              <div style="flex-grow: 2; flex-basis: 5em;">
                                <input type="text" class="form-control input-full" name="obat[]" placeholder="Obat">
                              </div>
                            </div>
                          </td>
                          <td>
                            <input type="text" class="form-control input-full" name="dosis[]" placeholder="Dosis">
                          </td>
                          <td>
                            <input type="text" class="form-control input-full" name="rute[]" placeholder="Rute">
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>

        <!-- Footer -->
        <div class="modal-footer px-4">
          <button type="button" class="btn btn-warning" data-dismiss="modal" onclick="$('#FisiologiSkoringPemulihan').modal('hide');">Batal</button>
          <button type="button" id="btn-simpan-fisiologi-skoring-pemulihan" form="formCppt" class="btn btn-secondary" data-form="form_fisiologi_skoring_pemulihan">Simpan</button>
        </div>
      </div>
    </div>
  </div>
@endpush

@push('javascript')
  <script>
    var rowTableFisiologiSkoring = `<tr>
                                      <td>
                                        <div class="input-group layanan" style="display: flex;">
                                          <div class="input-group-prepend">
                                            <button class="btn btn-default" type="button" style="height: 42px; margin-right: 5px; width: 58px;" onclick="addRowFisiologiSkoring();">
                                              <i class="fas fa-plus"></i>
                                            </button>
                                          </div>
                                          <div style="flex-grow: 2; flex-basis: 5em;">
                                            <input type="text" class="form-control input-full" name="obat[]" placeholder="Obat">
                                          </div>
                                        </div>
                                      </td>
                                      <td>
                                        <input type="text" class="form-control input-full" name="dosis[]" placeholder="Dosis">
                                      </td>
                                      <td>
                                        <input type="text" class="form-control input-full" name="rute[]" placeholder="Rute">
                                      </td>
                                    </tr>`;

    $('#btn-simpan-fisiologi-skoring-pemulihan').on('click', function () {
      const formName = $(this).data('form');
      if ($('#' + formName).parsley().validate()==true){
        swal({
          title: "Simpan data Fisiologi dan Skoring Pemulihan?",
          type: "info",
          icon: "info",
          showCancelButton: true,
          showLoaderOnConfirm: true,
          buttons: {
            cancel: {
              visible: true,
              text: 'Tidak',
              className: 'btn btn-warning'
            },
            confirm: {
              text: 'Simpan Fisiologi dan Skoring Pemulihan',
              className: 'btn btn-success'
            }
          }
        }).then((Confirm) => {
          if (Confirm) {
            $('#overlay').show();
            $('#' + formName).ajaxForm({
              success: function (response) {
                if (response.status == true) {
                  swal({
                    title: response.message,
                    type: 'success',
                    icon: 'success'
                  }).then(function () {
                    location.reload();
                  });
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
          } else {
            $('#overlay').hide();
            swal.close();
          }
        });
      }
    });

    function addRowFisiologiSkoring() {
      $('#table_fisiologi_skoring tbody').append(rowTableFisiologiSkoring);
    }

    function resetFisiologiSkoringPemulihan() {
      $('#form_fisiologi_skoring_pemulihan')[0].reset();
      $('#form_fisiologi_skoring_pemulihan').find('div[name="inhalasi_container"]').html(elementInhalasi);
      $('#table_fisiologi_skoring tbody').html(rowTableFisiologiSkoring);
    }

    function deleteFisioSkoring(thisForm) {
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
            text: 'Hapus Fisiologi dan Skoring Pemulihan',
            className: 'btn btn-danger'
          }
        }
      }).then((Delete) => {
        if (Delete) {
          $('#overlay').show();
          $.ajax({
            type: 'DELETE',
            url: '{{ url("logRekamMedisCppt") }}/' + $(thisForm).data('cppt_id'),
            data: {
              "_token": "{{ csrf_token() }}",
              "id": $(thisForm).data('cppt_id')
            },
            async: true,
            dataType: 'json',
            success: function (response) {
              $('#overlay').hide();
              if (response.status == true) {
                swal({
                  title: response.message,
                  type: 'success',
                  icon: 'success'
                }).then(function () {
                  location.reload();
                });
              } else {
                swal({
                  title: response.message,
                  text: response.error,
                  type: 'error',
                  icon: 'error'
                });
              }
            },
            error: function () {
              swal({
                title: response.message,
                type: 'error',
                icon: 'error'
              });
              $('#overlay').hide();
            }
          });
        } else {
          swal.close();
        }
      });
    };
  </script>
@endpush
