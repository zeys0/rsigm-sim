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
          <h3 style="color: #28a745;">
            @if($cppt->is_default)
              <span class="badge badge-success" style="font-size: 14px; margin-right: 5px;"><i class="fa fa-certificate" aria-hidden="true"></i> Default</span>
            @endif
            {{ $cppt->tipe }}
          </h3>
          <div>
            @if(!$cppt->is_verified && $detail->status != 'Done')
              <button type="button" class="btn btn-xs btn-warning mr-1" title="Edit" data-cppt_id="{{ $cppt->id }}" onclick="showFormCppt(this);">
                <i class="fas fa-edit"></i>
              </button>
              <button type="button" class="btn btn-xs btn-danger" title="Delete" data-cppt_id="{{ $cppt->id }}" onclick="deleteFormCppt(this);">
                <i class="fas fa-trash-alt"></i>
              </button>
            @endif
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
                    @if(isset($cppt->info['icd10id']))
                      @for ($i = 0; $i < count($cppt->info['icd10id']); $i++)
                        {{ $cppt->info['icd10kode'][$i] }} - {{ $cppt->info['icd10nama'][$i] }}<br>
                      @endfor
                    @endif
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
                    @if(isset($cppt->info['icd9id']))
                      @for ($i = 0; $i < count($cppt->info['icd9id']); $i++)
                        {{ $cppt->info['icd9kode'][$i] }} - {{ $cppt->info['icd9nama'][$i] }}<br>
                      @endfor
                    @endif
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
                <div>
                  <button type="button" class="btn btn-default btn-border"
                    onclick="window.open(`/logRekamMedisCppt/print/{{ $cppt->id }}`, '_blank')">
                    Cetak CPPT
                  </button>
                  @if($detail->status != 'Done')
                    <button type="button" class="btn btn-default btn-border"
                      onclick="setDefaultCppt(`{{ $cppt->log_rekam_medis_id }}`, `{{ $cppt->id }}`);">
                      Set Default CPPT
                    </button>
                  @endif
                </div>
                @if(!$cppt->is_verified && $detail->status != 'Done')
                  <button type="button" class="btn btn-info"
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
                <div>
                  <button type="button" class="btn btn-default btn-border"
                    onclick="window.open(`/logRekamMedisCppt/print/{{ $cppt->id }}`, '_blank')">
                    Cetak CPPT
                  </button>
                  @if($detail->status != 'Done')
                    <button type="button" class="btn btn-default btn-border"
                      onclick="setDefaultCppt(`{{ $cppt->log_rekam_medis_id }}`, `{{ $cppt->id }}`);">
                      Set Default CPPT
                    </button>
                  @endif
                </div>
                @if(!$cppt->is_verified && $detail->status != 'Done')
                  <button type="button" class="btn btn-info"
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
                <div>
                  <button type="button" class="btn btn-default btn-border"
                    onclick="window.open(`/logRekamMedisCppt/print/{{ $cppt->id }}`, '_blank')">
                    Cetak CPPT
                  </button>
                  @if($detail->status != 'Done')
                    <button type="button" class="btn btn-default btn-border"
                      onclick="setDefaultCppt(`{{ $cppt->log_rekam_medis_id }}`, `{{ $cppt->id }}`);">
                      Set Default CPPT
                    </button>
                  @endif
                </div>
                @if(!$cppt->is_verified && $detail->status != 'Done')
                  <button type="button" class="btn btn-info"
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
@if($detail->status != 'Done')
<div class="col-12 mb-4">
  <button type="button" class="btn btn-primary btn-border" onclick="setDokter();">
    Tambah CPPT
  </button>
</div>
@endif

<!-- Modal -->
@push('modal')
  <div class="modal fade" id="cpptModal" tabindex="-1" role="dialog" aria-labelledby="cpptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">

        <!-- Header -->
        <div class="modal-header card-success">
          <h3 class="modal-title" id="cpptModalLabel">Tambah CPPT</h3>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup" onclick="$('#cpptModal').modal('hide');">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <!-- Body -->
        <div class="modal-body p-4">
          <!-- Tabs -->
          <ul class="nav nav-tabs" id="cpptTab" role="tablist" style="border-bottom: none;">
            <li class="nav-item">
              <a class="nav-link active" id="cppt-dpjp-tab" data-toggle="tab" href="#cppt-dpjp" role="tab" onclick="setForm('form_cppt_dpjp');">SOAP Dokter</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="cppt-perawat-tab" data-toggle="tab" href="#cppt-perawat" role="tab" onclick="setForm('form_cppt_perawat');">SOAP Nakes</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="cppt-nutrisionis-tab" data-toggle="tab" href="#cppt-nutrisionis" role="tab" onclick="setForm('form_cppt_nutrisionis');">ADIME Nutrisionis</a>
            </li>
          </ul>

          <!-- Tab Content -->
          <div class="tab-content py-4" id="cpptTabContent" style="border: 1px solid #dee2e6;">
            <div class="tab-pane fade show active" id="cppt-dpjp" role="tabpanel" aria-labelledby="cppt-dpjp-tab">
              @include('components.forms.form_cppt_dpjp', ['detail' => $detail ?? null])
            </div>
            <div class="tab-pane fade" id="cppt-perawat" role="tabpanel" aria-labelledby="cppt-perawat-tab">
              @include('components.forms.form_cppt_perawat', ['detail' => $detail ?? null])
            </div>
            <div class="tab-pane fade" id="cppt-nutrisionis" role="tabpanel" aria-labelledby="cppt-nutrisionis-tab">
              @include('components.forms.form_cppt_nutrisionis', ['detail' => $detail ?? null])
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="modal-footer px-4">
          <button type="button" class="btn btn-warning" data-dismiss="modal" onclick="$('#cpptModal').modal('hide');">Batal</button>
          <button type="button" id="btn-simpan-cppt" form="formCppt" class="btn btn-secondary" data-form="form_cppt_dpjp">Simpan CPPT</button>
        </div>
      </div>
    </div>
  </div>
@endpush

@push('javascript')
  <!-- Pastikan Bootstrap JS sudah dimuat -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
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
                  }).then((Confirm) => {
                    location.reload();
                  })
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

                // looping ICD10
                $('#cppt_table_planning').html('');
                for (let index = 0; index < response.data.log_icd9.length; index++) {
                  let background = $('#cppt_table_assessment').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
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
                  $('#cppt_table_assessment').append(element);
                }

                // looping ICD9
                $('#cppt_table_assessment').html('');
                for (let index = 0; index < response.data.log_icd10.length; index++) {
                  let background = $('#cppt_table_planning').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
                  let element = `<tr id="${response.data.log_icd10[index].id}" style='background: ${background}'>
                      <td>
                        <input type='hidden' name='icd9id[]' value='${response.data.log_icd10[index].icd9_id}'>
                        <input type='hidden' name='icd9kode[]' value='${response.data.log_icd10[index].kode_icd10}'>
                        ${response.data.log_icd10[index].kode_icd10}
                      </td>
                      <td>
                        <input type='hidden' name='icd9nama[]' value='${response.data.log_icd10[index].nama_icd10}'>
                        ${response.data.log_icd10[index].nama_icd10}
                      </td>
                      <td width="20px" style="vertical-align: middle !important; text-align: center;">
                        <button class="btn btn-danger btn-xs" onclick="removeIcd9(this)">
                          <i class="fas fa-trash"></i>
                        </button>
                      </td>
                    </tr>`
                  $('#cppt_table_planning').append(element);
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

    function setForm(formName) {
      $('#btn-simpan-cppt').attr('data-form', formName);
    };

    function setVerification(cpptId, tipe) {
      $('#verification_id').val(cpptId);
      $('#verification_type').val(tipe);
      $('#modal-verification').modal('show');
    };

    function setDokter() {
      const dokterId = $('.rawat_inap_cppt_pemberi_asuhan').val();
      if (!dokterId) {
        swal({
          title: 'Pilih Dokter Terlebih Dahulu',
          type: 'warning',
          icon: 'warning'
        });
        return;
      }
      $('#form_cppt_dpjp')[0].reset();
      $('#form_cppt_perawat')[0].reset();
      $('#form_cppt_nutrisionis')[0].reset();
      $('#form_cppt_dpjp input[name="dokter_id"]').val(dokterId);
      $('#form_cppt_perawat input[name="dokter_id"]').val(dokterId);
      $('#form_cppt_nutrisionis input[name="dokter_id"]').val(dokterId);
      $('#cpptModal').modal('show');
    }

    function setDefaultCppt(rekamMedisId, cpptId) {
      swal({
        title: 'Set Default CPPT',
        text: "Apakah anda menjadikan CPPT ini sebagai Default ?",
        type: 'info',
        icon: "info",
        showLoaderOnConfirm: true,
        buttons: {
          cancel: {
            visible: true,
            text: 'Batal',
            className: 'btn btn-warning'
          },
          confirm: {
            text: 'Set Default CPPT',
            className: 'btn btn-info'
          }
        }
      }).then((Delete) => {
        if (Delete) {
          $('#overlay').show();
          $.ajax({
            type: 'POST',
            url: '{{ url("logRekamMedisCppt/setDefaultCppt") }}',
            data: {
              "_token": "{{ csrf_token() }}",
              "cppt_id": cpptId,
              "rekam_medis_id": rekamMedisId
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
