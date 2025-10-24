<style>
  .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
    color: #ffffff;
    background-color: #2e81ea;
    border-color: #dee2e6 #dee2e6 #fff;
    font-weight: bold;
  }
</style>

@foreach($detail->logRekamMedisCppt as $cppt)
  @php
    $information = json_decode($cppt->information, true);
  @endphp
  <div class="col-12">
    <div class="card" style="box-shadow: 1px 1px 3px 0px rgba(69, 65, 78, .5); border: solid 1px #eaebef;">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <h3 style="color: #28a745;">{{ $cppt->tipe }}</h3>
          <div>
            <button type="button" class="btn btn-xs btn-warning mr-1" title="Edit" data-cppt_id="{{ $cppt->id }}" onclick="showFormCppt(this);">
              <i class="fas fa-edit"></i>
            </button>
            <button type="button" class="btn btn-xs btn-danger" title="Delete" data-cppt_id="{{ $cppt->id }}" onclick="deleteFormCppt(this);">
              <i class="fas fa-trash-alt"></i>
            </button>
          </div>
        </div>
        @if($cppt->is_verified)
          <div class="alert alert-info mt-2" role="alert">
            <div class="row">
              <div class="col-auto mr-auto">
                <span>
                  <strong>
                    <i class="fas fa-check-circle text-info mr-2" style="font-size: 20px;"></i>Dokumen telah diverifikasi oleh {{ $cppt->verifiedBy->name }} pada {{ \Carbon\Carbon::parse($cppt->verified_at)->translatedFormat('d F Y, H:i:s') }}
                  </strong>
                </span>
              </div>
            </div>
          </div>
        @endif

        @switch($cppt->tipe)
          @case('CPPT DPJP')
            <table style="width: 100%;">
              <tr>
                <td style="width: 250px; font-weight: bold;">Tanggal dan Jam</td>
                <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                <td>{{ \Carbon\Carbon::parse($cppt->datetime)->translatedFormat('d F Y, H:i:s') }}</td>
              </tr>
              <tr>
                <td style="width: 250px; font-weight: bold;">Profesional Pemberi Asuhan</td>
                <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                <td>{{ ( $cppt->dokter != null ? $cppt->dokter->name : '~' ) }}</td>
              </tr>
            </table>
            <div class="collapse" id="detailCollapse{{ $cppt->id }}">
              <table style="width: 100%;">
                <tr>
                  <td style="width: 250px; font-weight: bold;">Subjective</td>
                  <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                  <td>{{ $information['cppt_subjective'] ?? '~' }}</td>
                </tr>
                <tr>
                  <td style="width: 250px; font-weight: bold;">Objective</td>
                  <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                  <td>{{ $information['cppt_objective'] ?? '~' }}</td>
                </tr>
                <tr>
                  <td style="width: 250px; font-weight: bold; vertical-align: top;">Assessment/Diagnosa</td>
                  <td style="width: 020px; text-align: center; font-weight: bold; vertical-align: top;">:</td>
                  <td style="vertical-align: top;">
                    @for ($i = 0; $i < count($cppt->info['icd9id']); $i++)
                      {{ $cppt->info['icd9kode'][$i] }} - {{ $cppt->info['icd9nama'][$i] }}<br>
                    @endfor
                  </td>
                </tr>
                <tr>
                  <td style="width: 250px; font-weight: bold;">Diagnosa Primer</td>
                  <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                  <td>{{ $information['cppt_diagnosa_primer'] ?? '~' }}</td>
                </tr>
                <tr>
                  <td style="width: 250px; font-weight: bold;">Diagnosa Sekunder</td>
                  <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                  <td>{{ $information['cppt_diagnosa_sekunder'] ?? '~' }}</td>
                </tr>
                <tr>
                  <td style="width: 250px; font-weight: bold; vertical-align: top;">Planning</td>
                  <td style="width: 020px; text-align: center; font-weight: bold; vertical-align: top;">:</td>
                  <td style="vertical-align: top;">
                    @for ($i = 0; $i < count($cppt->info['icd10id']); $i++)
                      {{ $cppt->info['icd10kode'][$i] }} - {{ $cppt->info['icd10nama'][$i] }}<br>
                    @endfor
                  </td>
                </tr>
                <tr>
                  <td style="width: 250px; font-weight: bold;">Intruksi PPA Termasuk Pasca Tindakan</td>
                  <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                  <td>{{ $information['cppt_intruksi_ppa'] ?? '~' }}</td>
                </tr>
                <tr>
                  <td style="width: 250px; font-weight: bold;">Ditulis oleh</td>
                  <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                  <td>{{ $cppt->user->name }}</td>
                </tr>
              </table>
              <hr>
              <div class="col-12 d-flex justify-content-between mb-4 p-0">
                <button type="button" id="cppt_dsc" data-name="cppt_dsc" data-id="18366" data-pendaftaran="70089" class="btn btn-default btn-border"
                  onclick="window.open(`/logRekamMedisCppt/print/{{ $cppt->id }}`, '_blank')">
                  Cetak CPPT
                </button>
                @if(!$cppt->is_verified)
                  <button type="button" id="cppt_dsc" data-name="cppt_dsc" data-id="18366" data-pendaftaran="70089" class="btn btn-info"
                    onclick="setVerification(`{{ $cppt->id }}`, `CPPT`);">
                    Verifikasi DPJP
                  </button>
                @endif
              </div>
            </div>
            @break
          @case('CPPT Perawat')
            <table style="width: 100%;">
              <tr>
                <td style="width: 250px; font-weight: bold;">Tanggal dan Jam</td>
                <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                <td>{{ \Carbon\Carbon::parse($cppt->datetime)->translatedFormat('d F Y, H:i:s') }}</td>
              </tr>
              <tr>
                <td style="width: 250px; font-weight: bold;">Profesional Pemberi Asuhan</td>
                <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                <td>{{ ( $cppt->dokter != null ? $cppt->dokter->name : '~' ) }}</td>
              </tr>
            </table>
            <div class="collapse" id="detailCollapse{{ $cppt->id }}">
              <table style="width: 100%;">
                <tr>
                  <td style="width: 250px; font-weight: bold;">Subjective</td>
                  <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                  <td>{{ $information['cppt_subjective'] ?? '~' }}</td>
                </tr>
                <tr>
                  <td style="width: 250px; font-weight: bold;">Objective</td>
                  <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                  <td>{{ $information['cppt_objective'] ?? '~' }}</td>
                </tr>
                <tr>
                  <td style="width: 250px; font-weight: bold;">Planning</td>
                  <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                  <td>{{ $information['cppt_planning'] ?? '~' }}</td>
                </tr>
                <tr>
                  <td style="width: 250px; font-weight: bold;">Intruksi PPA Termasuk Pasca Tindakan</td>
                  <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                  <td>{{ $information['cppt_intruksi_ppa'] ?? '~' }}</td>
                </tr>
                <tr>
                  <td style="width: 250px; font-weight: bold;">Ditulis oleh</td>
                  <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                  <td>{{ $cppt->user->name }}</td>
                </tr>
              </table>
              <hr>
              <div class="col-12 d-flex justify-content-between mb-4 p-0">
                <button type="button" id="cppt_dsc" data-name="cppt_dsc" data-id="18366" data-pendaftaran="70089" class="btn btn-default btn-border"
                  onclick="window.open(`/logRekamMedisCppt/print/{{ $cppt->id }}`, '_blank')">
                  Cetak CPPT
                </button>
                @if(!$cppt->is_verified)
                  <button type="button" id="cppt_dsc" data-name="cppt_dsc" data-id="18366" data-pendaftaran="70089" class="btn btn-info"
                    onclick="setVerification(`{{ $cppt->id }}`, `CPPT`);">
                    Verifikasi DPJP
                  </button>
                @endif
              </div>
            </div>
            @break
          @case('CPPT ADIME Nutrisionis')
            <table style="width: 100%;">
              <tr>
                <td style="width: 250px; font-weight: bold;">Tanggal dan Jam</td>
                <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                <td>{{ \Carbon\Carbon::parse($cppt->datetime)->translatedFormat('d F Y, H:i:s') }}</td>
              </tr>
              <tr>
                <td style="width: 250px; font-weight: bold;">Profesional Pemberi Asuhan</td>
                <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                <td>{{ ( $cppt->dokter != null ? $cppt->dokter->name : '~' ) }}</td>
              </tr>
            </table>
            <div class="collapse" id="detailCollapse{{ $cppt->id }}">
              <table style="width: 100%;">
                <tr>
                  <td style="width: 250px; font-weight: bold;">Assessment</td>
                  <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                  <td>{{ $information['cppt_assessment'] ?? '~' }}</td>
                </tr>
                <tr>
                  <td style="width: 250px; font-weight: bold;">Diagnosis</td>
                  <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                  <td>{{ $information['cppt_diagnosis'] ?? '~' }}</td>
                </tr>
                <tr>
                  <td style="width: 250px; font-weight: bold;">Intervensi</td>
                  <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                  <td>{{ $information['cppt_intervensi'] ?? '~' }}</td>
                </tr>
                <tr>
                  <td style="width: 250px; font-weight: bold;">Intruksi PPA Termasuk Pasca Tindakan</td>
                  <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                  <td>{{ $information['cppt_intruksi_ppa'] ?? '~' }}</td>
                </tr>
                <tr>
                  <td style="width: 250px; font-weight: bold;">Ditulis oleh</td>
                  <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
                  <td>{{ $cppt->user->name }}</td>
                </tr>
              </table>
              <hr>
              <div class="col-12 d-flex justify-content-between mb-4 p-0">
                <button type="button" id="cppt_dsc" data-name="cppt_dsc" data-id="18366" data-pendaftaran="70089" class="btn btn-default btn-border"
                  onclick="window.open(`/logRekamMedisCppt/print/{{ $cppt->id }}`, '_blank')">
                  Cetak CPPT
                </button>
                @if(!$cppt->is_verified)
                  <button type="button" id="cppt_dsc" data-name="cppt_dsc" data-id="18366" data-pendaftaran="70089" class="btn btn-info"
                    onclick="setVerification(`{{ $cppt->id }}`, `CPPT`);">
                    Verifikasi DPJP
                  </button>
                @endif
              </div>
            </div>
          @default
          <!-- Default case if needed -->
        @endswitch
        <div class="d-flex justify-content-end">
          <button class="btn btn-link p-0" type="button" data-bs-toggle="collapse" data-bs-target="#detailCollapse{{ $cppt->id }}" aria-expanded="false" aria-controls="detailCollapse{{ $cppt->id }}">
          <span class="toggle-text">
            Detail <i class="fas fa-arrow-down ml-2"></i>
          </span>
          <script>
            document.addEventListener('DOMContentLoaded', function () {
              document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(function(btn) {
                var target = document.querySelector(btn.getAttribute('data-bs-target'));
                var icon = btn.querySelector('i');
                btn.addEventListener('click', function() {
                  setTimeout(function() {
                    if (target.classList.contains('show')) {
                      icon.classList.remove('fa-arrow-down');
                      icon.classList.add('fa-arrow-up');
                    } else {
                      icon.classList.remove('fa-arrow-up');
                      icon.classList.add('fa-arrow-down');
                    }
                  }, 350);
                });
              });
            });
          </script>
        </button>
        </div>
      </div>
    </div>
  </div>
@endforeach

<!-- Button trigger modal -->
<div class="col-12 mb-4">
  <div class="col-12">

        <div class="chart-container">
          <canvas id="multipleLineChart"></canvas>
        </div>
        <hr>
        <table class="table table-bordered table-striped">
          <thead class="text-center">
            <th style="width: 25px">Jam</th>
            <th>Sistole</th>
            <th>Diastole</th>
            <th>Nadi</th>
            <th>Nafas</th>
            <th>SpO2</th>
            <th>O2</th>
            <th>N2O</th>
            <th>Air</th>
            <th>Inhalasi</th>
            <th>Obat dan Cairan</th>
            <th style="width: 50px">
              <i class="icon-grid"></i>
            </th>
          </thead>
          <tbody id="">
            @for ($i = 0; $i < 10; $i++)
              @php
                $time = \Carbon\Carbon::parse('10:00')->addMinutes(15 * $i)->format('H:i');
                $sistole = 110 + ($i % 6) * 2;
                $diastole = 70 + ($i % 5) * 2;
                $nadi = 72 + ($i % 7) * 2;
                $nafas = 16 + ($i % 4);
                $spo2 = 97 + ($i % 3);
                $o2 = ($i % 2) ? '1 L' : '-';
                $n2o = '-';
                $air = ($i % 3) == 0 ? '50 ml' : '-';
                $inhalasi = ($i % 4) == 0 ? 'Yes' : '-';
                $obat = ($i % 2) == 0 ? 'Fentanil 50mcg' : 'Propofol 20mg';
              @endphp
              <tr>
                <td class="text-center">{{ $time }}</td>
                <td class="text-center">{{ $sistole }}</td>
                <td class="text-center">{{ $diastole }}</td>
                <td class="text-center">{{ $nadi }}</td>
                <td class="text-center">{{ $nafas }}</td>
                <td class="text-center">{{ $spo2 }}</td>
                <td class="text-center">{{ $o2 }}</td>
                <td class="text-center">{{ $n2o }}</td>
                <td class="text-center">{{ $air }}</td>
                <td class="text-center">{{ $inhalasi }}</td>
                <td class="text-left">{{ $obat }}</td>
                <td class="text-center">
                  <button class="btn btn-xs btn-primary" title="Edit"><i class="fas fa-edit"></i></button>
                </td>
              </tr>
            @endfor
          </tbody>
        </table>

  </div>
  <hr>
  <button type="button" class="btn btn-primary btn-border" onclick="$('#IntraAnestesiModal').modal('show');">
    Tambah Intra Anestesi
  </button>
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
          <form id="form_intra_anestesi">
            <div class="row">
              <div class="col-md-6 col-12">
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">Tanggal</label>
                  <div class="col-md-8 col-12">
                    <input type="text" id="td" name="td" class="form-control tanggal" placeholder="Tanggal" value="{{ date('d-m-Y') }}" required="" data-parsley-errors-messages-disabled="">
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-12">
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">Jam</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="text" id="td" name="td" class="form-control" placeholder="Jam" value="" required="" data-parsley-errors-messages-disabled="">
                      <div class="input-group-append">
                        <span class="input-group-text">WIB</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <hr>
              <div class="col-md-6 col-12">
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">Sistole</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="text" id="td" name="td" class="form-control" placeholder="Sistole" value="" required="" data-parsley-errors-messages-disabled="">
                      <div class="input-group-append">
                        <span class="input-group-text">mmHG</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">Diastole</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="text" id="td" name="td" class="form-control" placeholder="Diastole" value="" required="" data-parsley-errors-messages-disabled="">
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
                      <input type="text" id="td" name="td" class="form-control" placeholder="Nadi" value="" required="" data-parsley-errors-messages-disabled="">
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
                      <input type="text" id="td" name="td" class="form-control" placeholder="Nafas" value="" required="" data-parsley-errors-messages-disabled="">
                      <div class="input-group-append">
                        <span class="input-group-text">%</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">SpO2</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="text" id="td" name="td" class="form-control" placeholder="SpO2" value="" required="" data-parsley-errors-messages-disabled="">
                      <div class="input-group-append">
                        <span class="input-group-text">/menit</span>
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
                      <input type="text" id="td" name="td" class="form-control" placeholder="Suhu" value="" required="" data-parsley-errors-messages-disabled="">
                      <div class="input-group-append">
                        <span class="input-group-text">C</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">O2</label>
                  <div class="col-md-8 col-12">
                    <div class="input-group">
                      <input type="text" id="td" name="td" class="form-control" placeholder="O2" value="" required="" data-parsley-errors-messages-disabled="">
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
                      <input type="text" id="td" name="td" class="form-control" placeholder="NO2" value="" required="" data-parsley-errors-messages-disabled="">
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
                      <input type="text" id="td" name="td" class="form-control" placeholder="Air" value="" required="" data-parsley-errors-messages-disabled="">
                      <div class="input-group-append">
                        <span class="input-group-text">L/menit</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <hr>
              <div class="col-md-12 col-12">
                <div class="form-group form-inline">
                  <label class="col-md-2 col-12 col-form-label" style="text-align: left;">Inhalasi</label>
                  <div class="col-md-10 col-12">
                    <input type="text" id="td" name="td" class="form-control input-full tanggal" placeholder="Tanggal" value="{{ date('d-m-Y') }}" required="" data-parsley-errors-messages-disabled="">
                  </div>
                </div>
              </div>
              <div class="col-md-12 col-12">
                <div class="form-group form-inline">
                  <label class="col-md-4 col-12 col-form-label" style="text-align: left;">Obat dan Cairan</label>
                  <div class="col-md-8 col-12">
                    <input type="text" id="td" name="td" class="form-control input-full tanggal" placeholder="Tanggal" value="{{ date('d-m-Y') }}" required="" data-parsley-errors-messages-disabled="">
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>

        <!-- Footer -->
        <div class="modal-footer px-4">
          <button type="button" class="btn btn-warning" data-dismiss="modal" onclick="$('#IntraAnestesiModal').modal('hide');">Batal</button>
          <button type="button" id="btn-simpan-intra-anestesi" form="formCppt" class="btn btn-secondary" data-form="form_cppt_dpjp">Simpan Intra Anestesi</button>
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
    var multipleLineChart = document.getElementById('multipleLineChart').getContext('2d');

    var myMultipleLineChart = new Chart(multipleLineChart, {
			type: 'line',
			data: {
				labels: ["10:00", "10:15", "10:30", "10:45", "11:00", "11:15", "11:30", "11:45", "12:00", "12:15", "12:30", "12:45"],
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
            fill: true,
            borderWidth: 3,
            data: [110, 115, 120, 122, 125, 130, 128, 126, 124, 120, 118, 116]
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
            fill: true,
            borderWidth: 3,
            data: [70, 72, 75, 77, 80, 82, 80, 78, 76, 74, 72, 70]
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
            fill: true,
            borderWidth: 3,
            data: [72, 74, 76, 80, 83, 85, 84, 82, 80, 78, 76, 74]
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
            fill: true,
            borderWidth: 3,
            data: [16, 17, 18, 19, 20, 19, 18, 18, 17, 17, 18, 17]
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
            fill: true,
            borderWidth: 3,
            data: [97, 98, 98, 97, 99, 98, 98, 97, 99, 98, 97, 98]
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
            fill: true,
            borderWidth: 3,
            data: [36.5, 36.6, 36.7, 36.8, 36.9, 37.0, 36.8, 36.7, 36.6, 36.5, 36.7, 36.6]
          }
        ]
			},
			options : {
				responsive: true,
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
				}
			}
		});

    $('#btn-simpan-cppt').on('click', function () {
      swal({
        title: "Simpan data CPPT?",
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
            text: 'Simpan CPPT',
            className: 'btn btn-success'
          }
        }
      }).then((Confirm) => {
        if (Confirm) {
          const formName = $(this).data('form');
            $('#overlay').show();
            $('#' + formName).ajaxForm({
              success: function (response) {
                if (response.status == true) {
                  swal({
                    title: response.message,
                    type: 'success',
                    icon: 'success'
                  });
                  $('#' + formName)[0].reset();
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
    });

    function showFormCppt(thisForm) {
      $('#overlay').show();
      $.ajax({
        method: 'GET',
        url: '{{ url("logRekamMedisCppt") }}/' + $(thisForm).data('cppt_id'),
        async: true,
        dataType: 'json',
        success: function (response) {
          $('#overlay').hide();
          if (response.status == true) {
            switch (response.data.tipe) {
              case 'CPPT DPJP':
                $('#form_cppt_dpjp input[name="cppt_id"]').val(response.data.id);
                $('#form_cppt_dpjp input[name="log_rekam_medis_id"]').val(response.data.log_rekam_medis_id);
                $('#form_cppt_dpjp input[name="log_pendaftaran_id"]').val(response.data.log_pendaftaran_id);
                $('#form_cppt_dpjp input[name="dokter_id"]').val(response.data.dokter_id);
                $('#form_cppt_dpjp input[name="tipe"]').val(response.data.tipe);
                $('#form_cppt_dpjp textarea[name="cppt_subjective"]').val(response.data.info.cppt_subjective);
                $('#form_cppt_dpjp textarea[name="cppt_objective"]').val(response.data.info.cppt_objective);
                $('#form_cppt_dpjp input[name="cppt_diagnosa_primer"]').val(response.data.info.cppt_diagnosa_primer);
                $('#form_cppt_dpjp input[name="cppt_diagnosa_sekunder"]').val(response.data.info.cppt_diagnosa_sekunder);
                $('#form_cppt_dpjp textarea[name="cppt_anjuran"]').val(response.data.info.cppt_anjuran);
                $('#form_cppt_dpjp textarea[name="cppt_intruksi_ppa"]').val(response.data.info.cppt_intruksi_ppa);

                // looping ICD9
                $('#cppt_table_planning').html('');
                for (let index = 0; index < response.data.log_icd9.length; index++) {
                  let background = $('#cppt_table_planning').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
                  let element = `<tr id="${response.data.log_icd9[index].id}" style='background: ${background}'>
                      <td>
                        <input type='hidden' name='icd9id[]' value='${response.data.log_icd9[index].icd9_id}'>
                        <input type='hidden' name='icd9kode[]' value='${response.data.log_icd9[index].kode_icd9}'>
                        ${response.data.log_icd9[index].kode_icd9}
                      </td>
                      <td>
                        <input type='hidden' name='icd9nama[]' value='${response.data.log_icd9[index].nama_icd9}'>
                        ${response.data.log_icd9[index].nama_icd9}
                      </td>
                      <td width="20px" style="vertical-align: middle !important; text-align: center;">
                        <button class="btn btn-danger btn-xs" onclick="removeIcd10(this)">
                          <i class="fas fa-trash"></i>
                        </button>
                      </td>
                    </tr>`
                  $('#cppt_table_planning').append(element);
                }

                // looping ICD10
                $('#cppt_table_assessment').html('');
                for (let index = 0; index < response.data.log_icd10.length; index++) {
                  let background = $('#cppt_table_assessment').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
                  let element = `<tr id="${response.data.log_icd10[index].id}" style='background: ${background}'>
                      <td>
                        <input type='hidden' name='icd10id[]' value='${response.data.log_icd10[index].icd10_id}'>
                        <input type='hidden' name='icd10kode[]' value='${response.data.log_icd10[index].kode_icd10}'>
                        ${response.data.log_icd10[index].kode_icd10}
                      </td>
                      <td>
                        <input type='hidden' name='icd10nama[]' value='${response.data.log_icd10[index].nama_icd10}'>
                        ${response.data.log_icd10[index].nama_icd10}
                      </td>
                      <td width="20px" style="vertical-align: middle !important; text-align: center;">
                        <button class="btn btn-danger btn-xs" onclick="removeIcd10(this)">
                          <i class="fas fa-trash"></i>
                        </button>
                      </td>
                    </tr>`
                  $('#cppt_table_assessment').append(element);
                }
                $('#cppt-dpjp-tab').trigger('click');
                $('#cpptModal').modal('show');
                break;

              case 'CPPT Perawat':
                $('#form_cppt_perawat input[name="cppt_id"]').val(response.data.id);
                $('#form_cppt_perawat input[name="log_rekam_medis_id"]').val(response.data.log_rekam_medis_id);
                $('#form_cppt_perawat input[name="log_pendaftaran_id"]').val(response.data.log_pendaftaran_id);
                $('#form_cppt_perawat input[name="dokter_id"]').val(response.data.dokter_id);
                $('#form_cppt_perawat input[name="tipe"]').val(response.data.tipe);
                $('#form_cppt_perawat textarea[name="cppt_subjective"]').val(response.data.info.cppt_subjective);
                $('#form_cppt_perawat textarea[name="cppt_objective"]').val(response.data.info.cppt_objective);
                $('#form_cppt_perawat input[name="cppt_diagnosa"]').val(response.data.info.cppt_diagnosa);
                $('#form_cppt_perawat input[name="cppt_planning"]').val(response.data.info.cppt_planning);
                $('#form_cppt_perawat textarea[name="cppt_intruksi_ppa"]').val(response.data.info.cppt_intruksi_ppa);

                $('#cppt-perawat-tab').trigger('click');
                $('#cpptModal').modal('show');
                break;

              case 'CPPT ADIME Nutrisionis':
                $('#form_cppt_nutrisionis input[name="cppt_id"]').val(response.data.id);
                $('#form_cppt_nutrisionis input[name="log_rekam_medis_id"]').val(response.data.log_rekam_medis_id);
                $('#form_cppt_nutrisionis input[name="log_pendaftaran_id"]').val(response.data.log_pendaftaran_id);
                $('#form_cppt_nutrisionis input[name="dokter_id"]').val(response.data.dokter_id);
                $('#form_cppt_nutrisionis input[name="tipe"]').val(response.data.tipe);
                $('#form_cppt_nutrisionis input[name="cppt_assessment"]').val(response.data.info.cppt_assessment);
                $('#form_cppt_nutrisionis input[name="cppt_diagnosis"]').val(response.data.info.cppt_diagnosis);
                $('#form_cppt_nutrisionis input[name="cppt_intervensi"]').val(response.data.info.cppt_intervensi);
                $('#form_cppt_nutrisionis input[name="cppt_monitoring_evaluasi"]').val(response.data.info.cppt_monitoring_evaluasi);
                $('#form_cppt_nutrisionis textarea[name="cppt_intruksi_ppa"]').val(response.data.info.cppt_intruksi_ppa);

                $('#cppt-nutrisionis-tab').trigger('click');
                $('#cpptModal').modal('show');
                break;

              default:
                break;
            }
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
    };

    function deleteFormCppt(thisForm) {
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
            text: 'Hapus CPPT',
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
