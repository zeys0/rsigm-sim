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
        @if(
          $detail->logRekamMedisCppt
            ->where('tipe', 'Intra Anestesi')
            ->count() > 0
        )
          <div class="chart-container">
            <canvas id="multipleLineChart"></canvas>
          </div>
          <input type="hidden" id="{{ $name }}_base64" name="{{ $name }}_base64" value=""/>
        @else
          <div class="alert alert-info text-center" role="alert">
            Belum ada data intra anestesi yang dapat ditampilkan.
          </div>
        @endif
        <hr>
        <table class="table table-bordered table-striped">
          <thead class="text-center">
            <th style="width: 25px">Jam</th>
            <th>Sistole</th>
            <th>Diastole</th>
            <th>Nadi</th>
            <th>Nafas</th>
            <th>SpO2</th>
            <th>Suhu</th>
            <th>O2</th>
            <th>N2O</th>
            <th>Air</th>
            <th>Inhalasi</th>
            <th>Obat dan Cairan</th>
            @if($detail->status != 'Done')
            <th style="width: 50px">
              <i class="icon-grid"></i>
            </th>
            @endif
          </thead>
          <tbody id="">
            @php
              $labels = [];
              $sistoleData = [];
              $diastoleData = [];
              $nadiData = [];
              $nafasData = [];
              $spo2Data = [];
              $suhuData = [];
              $o2Data = [];
              $n2oData = [];
              $airData = [];
            @endphp

            @foreach($detail->logRekamMedisCppt->where('tipe', 'Intra Anestesi') as $cppt)
              @php
                $information = json_decode($cppt->information, true);
                if (is_array($information) && !empty($information['jam_intra_anestesi'])) {
                  $rawTime = $information['jam_intra_anestesi'];
                  try {
                    $labels[] = \Carbon\Carbon::parse($rawTime)->format('H:i');
                  } catch (\Exception $e) {
                    $labels[] = $rawTime;
                  }
                  $sistoleData[] = isset($information['sistole']) ? (float)$information['sistole'] : null;
                  $diastoleData[] = isset($information['diastole']) ? (float)$information['diastole'] : null;
                  $nadiData[] = isset($information['nadi']) ? (float)$information['nadi'] : null;
                  $nafasData[] = isset($information['nafas']) ? (float)$information['nafas'] : null;
                  $spo2Data[] = isset($information['spo2']) ? (float)$information['spo2'] : null;
                  $suhuData[] = isset($information['suhu']) ? (float)$information['suhu'] : null;
                  $o2Data[] = isset($information['o2']) ? (float)$information['o2'] : null;
                  $n2oData[] = isset($information['no2']) ? (float)$information['no2'] : null;
                  $airData[] = isset($information['air']) ? (float)$information['air'] : null;
                }
              @endphp
              <tr>
                <td class="text-center">{{ $rawTime }}</td>
                <td class="text-center">{{ isset($information['sistole']) ? (float)$information['sistole'] : '' }}</td>
                <td class="text-center">{{ isset($information['diastole']) ? (float)$information['diastole'] : '' }}</td>
                <td class="text-center">{{ isset($information['nadi']) ? (float)$information['nadi'] : '' }}</td>
                <td class="text-center">{{ isset($information['nafas']) ? (float)$information['nafas'] : '' }}</td>
                <td class="text-center">{{ isset($information['spo2']) ? (float)$information['spo2'] : '' }}</td>
                <td class="text-center">{{ isset($information['suhu']) ? (float)$information['suhu'] : '' }}</td>
                <td class="text-center">{{ isset($information['o2']) ? (float)$information['o2'] : '' }}</td>
                <td class="text-center">{{ isset($information['no2']) ? (float)$information['no2'] : '' }}</td>
                <td class="text-center">{{ isset($information['air']) ? (float)$information['air'] : '' }}</td>
                <td class="text-center">
                  @if(isset($information['inhalasi']) && is_array($information['inhalasi']))
                    <ul style="padding-left: 15px; text-align: left;">
                      @foreach($information['inhalasi'] as $inhalasi)
                        <li>{{ $inhalasi }}</li>
                      @endforeach
                    </ul>
                  @endif
                </td>
                <td class="text-left">
                  @if(isset($information['obat']) && is_array($information['obat']) && isset($information['dosis']) && is_array($information['dosis']) && isset($information['teknik_injeksi']) && is_array($information['teknik_injeksi']))
                    <ul style="padding-left: 15px; text-align: left;">
                      @for($i = 0; $i < count($information['obat']); $i++)
                        <li>
                          {{ $information['obat'][$i] ?? '' }} -
                          {{ $information['dosis'][$i] ?? '' }} -
                          {{ $information['teknik_injeksi'][$i] ?? '' }}
                        </li>
                      @endfor
                    </ul>
                  @endif
                </td>
                @if($detail->status != 'Done')
                <td class="text-center">
                  <button type="button" class="btn btn-xs btn-danger" title="Delete" data-cppt_id="{{ $cppt->id }}" onclick="deleteIntraAnestesi(this);">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                </td>
                @endif
              </tr>
            @endforeach
          </tbody>
        </table>

  </div>
  <hr>
  @if($detail->status != 'Done')
  <button type="button" class="btn btn-primary btn-border" onclick="resetFormIntraAnestesi(); $('#IntraAnestesiModal').modal('show');">
    Tambah Intra Anestesi
  </button>
  @endif
</div>

<!-- Modal -->
@push('modal')
  <div class="modal fade" id="IntraAnestesiModal" tabindex="-1" role="dialog" aria-labelledby="IntraAnestesiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">

        <!-- Header -->
        <div class="modal-header card-success">
          <h3 class="modal-title" id="IntraAnestesiModalLabel">Monitoring Intra Anestesi</h3>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup" onclick="$('#IntraAnestesiModal').modal('hide');">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <!-- Body -->
        <div class="modal-body p-4">
          <form id="form_intra_anestesi" method="POST" data-parsley-validate action="/logRekamMedisCppt">
            @csrf
            <input type="hidden" name="cppt_id" value="">
            <input type="hidden" name="log_rekam_medis_id" value="{{ $detail->id ?? '' }}">
            <input type="hidden" name="log_pendaftaran_id" value="{{ $detail->log_pendaftaran_id ?? '' }}">
            <input type="hidden" name="dokter_id" value="">
            <input type="hidden" name="tipe" value="Intra Anestesi">
            <div class="row">
              <div class="col-md-6 col-12">
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">Tanggal</label>
                  <div class="col-md-8 col-12">
                    <input type="text" name="tanggal_intra_anestesi" class="form-control input-full tanggal" placeholder="Tanggal" value="{{ date('d-m-Y') }}" required data-parsley-errors-messages-disabled>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-12">
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">Jam</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="time" name="jam_intra_anestesi" class="form-control" placeholder="Jam" value="{{ date('H:i') }}" step="60" required data-parsley-errors-messages-disabled>
                      <div class="input-group-append">
                        <span class="input-group-text">WIB</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12">
                <hr>
              </div>
              <div class="col-md-6 col-12">
                <div class="form-group form-inline {{ $formClass ?? 'col-12' }}">
                  <label class="col-md-4 col-form-label" style="text-align: left;">
                    Tekanan Darah
                  </label>
                  <div class="col-md-8">
                    <div class="input-group">
                      <input type="text" name="sistole" class="form-control" placeholder="Sistole" value="" data-parsley-type="number" data-parsley-errors-messages-disabled />
                      <div class="input-group-append input-group-prepend">
                        <span class="input-group-text" style="padding: 4px;">/</span>
                      </div>
                      <input type="text" name="diastole" class="form-control" placeholder="Diastole" value="" data-parsley-type="number" data-parsley-errors-messages-disabled />
                      <div class="input-group-append">
                        <span class="input-group-text">mmHg</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">Nadi</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="text" name="nadi" class="form-control" placeholder="Nadi" value="" data-parsley-type="number" data-parsley-errors-messages-disabled>
                      <div class="input-group-append">
                        <span class="input-group-text">/menit</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">Nafas</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="text" name="nafas" class="form-control" placeholder="Nafas" value="" data-parsley-type="number" data-parsley-errors-messages-disabled>
                      <div class="input-group-append">
                        <span class="input-group-text">/menit</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">SpO2</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="text" name="spo2" class="form-control" placeholder="SpO2" value="" data-parsley-type="number" data-parsley-errors-messages-disabled>
                      <div class="input-group-append">
                        <span class="input-group-text">%</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-12">
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">Suhu</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="text" name="suhu" class="form-control" placeholder="Suhu" value="" data-parsley-type="number" data-parsley-errors-messages-disabled>
                      <div class="input-group-append">
                        <span class="input-group-text">°C</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">O2</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="text" name="o2" class="form-control" placeholder="O2" value="" data-parsley-type="number" data-parsley-errors-messages-disabled>
                      <div class="input-group-append">
                        <span class="input-group-text">L/menit</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">N2O</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="text" name="no2" class="form-control" placeholder="NO2" value="" data-parsley-type="number" data-parsley-errors-messages-disabled>
                      <div class="input-group-append">
                        <span class="input-group-text">L/menit</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">Air</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="text" name="air" class="form-control" placeholder="Air" value="" data-parsley-type="number" data-parsley-errors-messages-disabled>
                      <div class="input-group-append">
                        <span class="input-group-text">L/menit</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12">
                <hr>
              </div>
              <div class="col-md-12 col-12">
                <div class="form-group form-inline">
                  <label class="col-md-2 col-12 col-form-label" style="text-align: left;">Inhalasi</label>
                  <div class="col-md-10 col-12" id="inhalasi_container" name="inhalasi_container">
                    <div class="input-group mb-2" style="display: flex;">
                      <div class="input-group-prepend">
                        <button class="btn btn-default btn-border" type="button" style="height: 42px;" onclick="addInhalasi();">
                          <i class="fas fa-plus"></i>
                        </button>
                      </div>
                      <div style="flex-grow: 2; flex-basis: 5em; padding-left: 5px;">
                        <input type="text" name="inhalasi[]" class="form-control input-full" style="width: 100%;" placeholder="Inhalasi" onchange=""/>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-12 col-12">
                <div class="form-group form-inline">
                  <label class="col-md-2 col-12 col-form-label" style="text-align: left;">Obat dan Cairan</label>
                  <div class="col-md-10 col-12 table-responsive" id="">
                    <table class="table" style="width: 100%;" id="table_teknik_injeksi">
                      <thead>
                        <th style="width: 30%;">Obat</th>
                        <th style="width: 30%;">Dosis</th>
                        <th style="width: 40%;">Teknik Injeksi</th>
                      </thead>
                      <tbody>
                        <tr>
                          <td>
                            <input type="text" class="form-control input-full" name="obat[]" placeholder="Obat">
                          </td>
                          <td>
                            <input type="text" class="form-control input-full" name="dosis[]" placeholder="Dosis">
                          </td>
                          <td>
                            <div class="input-group layanan" style="display: flex;">
                              <div style="flex-grow: 2; flex-basis: 5em; padding-right: 5px;">
                                <select id="" name="teknik_injeksi[]" class="form-control input-full select2 sebagai" style="width: 100%;display:block;" required>
                                  <option value="Intravena">Intravena</option>
                                  <option value="Intramuskular">Intramuskular</option>
                                </select>
                              </div>
                              <div class="input-group-prepend">
                                <button class="btn btn-success btn-border" type="button" style="height: 42px;" onclick="addRowTeknikInjeksi();">
                                  <i class="fas fa-plus"></i>
                                </button>
                              </div>
                            </div>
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
          <button type="button" class="btn btn-warning" data-dismiss="modal" onclick="$('#IntraAnestesiModal').modal('hide');">Batal</button>
          <button type="button" id="btn-simpan-intra-anestesi" form="formCppt" class="btn btn-secondary" data-form="form_intra_anestesi">Simpan Intra Anestesi</button>
        </div>
      </div>
    </div>
  </div>
@endpush

@push('javascript')
  <!-- Pastikan Bootstrap JS sudah dimuat -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Chart JS -->
	<script src="{{ asset('/atlantis/js/plugin/chart.js/chart.min.js') }}"></script>

  <script>
    const chartCanvas = document.getElementById('multipleLineChart');
    const chartLabels = @json($labels);
    const chartSistoleData = @json($sistoleData);
    const chartDiastoleData = @json($diastoleData);
    const chartNadiData = @json($nadiData);
    const chartNafasData = @json($nafasData);
    const chartSpO2Data = @json($spo2Data);
    const chartSuhuData = @json($suhuData);

    const elementInhalasi = `<div class="input-group mb-2" style="display: flex;">
                              <div class="input-group-prepend">
                                <div class="btn-group">
                                  <button class="btn btn-success btn-sm" type="button" style="height: 40px;" onclick="addInhalasi();">
                                    <i class="fas fa-plus"></i>
                                  </button>
                                  <button class="btn btn-danger btn-sm" type="button" style="height: 40px;" onclick="removeInhalasi(this);">
                                    <i class="fas fa-minus"></i>
                                  </button>
                                </div>
                              </div>
                              <div style="flex-grow: 2; flex-basis: 5em; padding-left: 5px;">
                                <input type="text" name="inhalasi[]" class="form-control input-full" style="width: 100%;" placeholder="Inhalasi" onchange=""/>
                              </div>
                            </div>`;
    var rowTableObatCairan = `<tr>
                                <td>
                                  <input type="text" class="form-control input-full" name="obat[]" placeholder="Obat">
                                </td>
                                <td>
                                  <input type="text" class="form-control input-full" name="dosis[]" placeholder="Dosis">
                                </td>
                                <td>
                                  <div class="input-group layanan" style="display: flex;">
                                    <div style="flex-grow: 2; flex-basis: 5em; padding-right: 5px;">
                                      <select id="" name="teknik_injeksi[]" class="form-control input-full select2 sebagai" style="width: 100%;display:block;" required>
                                        <option value="Intravena">Intravena</option>
                                        <option value="Intramuskular">Intramuskular</option>
                                      </select>
                                    </div>
                                    <div class="input-group-prepend">
                                      <div class="btn-group">
                                        <button class="btn btn-sm btn-success" type="button" style="height: 40px;" onclick="addRowTeknikInjeksi();">
                                          <i class="fas fa-plus"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" type="button" style="height: 40px;" onclick="removeRowTeknikInjeksi(this);">
                                          <i class="fas fa-minus"></i>
                                        </button>
                                      </div>
                                    </div>
                                  </div>
                                </td>
                              </tr>`;

    if (chartCanvas && chartLabels.length) {
      const multipleLineChart = chartCanvas.getContext('2d');

      var chart = new Chart(multipleLineChart, {
        type: 'line',
        data: {
          labels: chartLabels,
        datasets:
          [
            {
              label: "Sistole",
              borderColor: "#ff1f1f", // merah terang
              pointBorderColor: "#fff",
              pointBackgroundColor: "#ff1f1f",
              pointBorderWidth: 2,
              pointHoverRadius: 5,
              pointHoverBorderWidth: 2,
              pointRadius: 4,
              backgroundColor: "transparent",
              fill: false,
              borderWidth: 3,
              data: chartSistoleData
            },
            {
              label: "Diastole",
              borderColor: "#00ff7f", // hijau neon
              pointBorderColor: "#fff",
              pointBackgroundColor: "#00ff7f",
              pointBorderWidth: 2,
              pointHoverRadius: 5,
              pointHoverBorderWidth: 2,
              pointRadius: 4,
              backgroundColor: "transparent",
              fill: false,
              borderWidth: 3,
              data: chartDiastoleData
            },
            {
              label: "Nadi",
              borderColor: "#ff8c00", // oranye terang
              pointBorderColor: "#fff",
              pointBackgroundColor: "#ff8c00",
              pointBorderWidth: 2,
              pointHoverRadius: 5,
              pointHoverBorderWidth: 2,
              pointRadius: 4,
              backgroundColor: "transparent",
              fill: false,
              borderWidth: 3,
              data: chartNadiData
            },
            {
              label: "Nafas",
              borderColor: "#00bfff", // biru muda terang
              pointBorderColor: "#fff",
              pointBackgroundColor: "#00bfff",
              pointBorderWidth: 2,
              pointHoverRadius: 5,
              pointHoverBorderWidth: 2,
              pointRadius: 4,
              backgroundColor: "transparent",
              fill: false,
              borderWidth: 3,
              data: chartNafasData
            },
            {
              label: "SpO₂",
              borderColor: "#9400d3", // ungu terang
              pointBorderColor: "#fff",
              pointBackgroundColor: "#9400d3",
              pointBorderWidth: 2,
              pointHoverRadius: 5,
              pointHoverBorderWidth: 2,
              pointRadius: 4,
              backgroundColor: "transparent",
              fill: false,
              borderWidth: 3,
              data: chartSpO2Data
            },
            {
              label: "Suhu",
              borderColor: "#ffd700", // kuning keemasan
              pointBorderColor: "#fff",
              pointBackgroundColor: "#ffd700",
              pointBorderWidth: 2,
              pointHoverRadius: 5,
              pointHoverBorderWidth: 2,
              pointRadius: 4,
              backgroundColor: "transparent",
              fill: false,
              borderWidth: 3,
              data: chartSuhuData
            }
          ]
        },
        options : {
          responsive: true,
          // responsive: false,        // 🔥 PENTING
          devicePixelRatio: 2,      // 🔥 BIAR TAJAM
          maintainAspectRatio: false,
          legend: {
            position: 'top',
          },
          tooltips: {
            bodySpacing: 4,
            mode:"nearest",
            intersect: 0,
            position:"nearest",
            xPadding:10,
            yPadding:10,
            caretPadding:10
          },
          layout:{
            padding:{left:15,right:15,top:15,bottom:15}
          },
          animation: {
            onComplete: function () {
              const base64Image = chart.toBase64Image('image/png', 1);
              $('#{{ $name }}_base64').val(base64Image);
            }
          }
        }
      });
    }

    $('#btn-simpan-intra-anestesi').on('click', function () {
      const formName = $(this).data('form');
      if ($('#' + formName).parsley().validate()==true){
        swal({
          title: "Simpan data Intra Anestesi?",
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
              text: 'Simpan Intra Anestesi',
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

    function addInhalasi() {
      $('#form_intra_anestesi').find('div[name="inhalasi_container"]').append(elementInhalasi);
    }

    function removeInhalasi(thisButton) {
      $(thisButton).closest('div.input-group').remove();
    }

    function addRowTeknikInjeksi() {
      $('#table_teknik_injeksi tbody').append(rowTableObatCairan);
    }

    function removeRowTeknikInjeksi(thisButton) {
      $(thisButton).closest('tr').remove();
    }

    function resetFormIntraAnestesi() {
      $('#form_intra_anestesi')[0].reset();
      $('#form_intra_anestesi').find('div[name="inhalasi_container"]').html(elementInhalasi);
      $('#table_teknik_injeksi tbody').html(rowTableObatCairan);
    }

    function deleteIntraAnestesi(thisForm) {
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
            text: 'Hapus Intra Anestesi',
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
