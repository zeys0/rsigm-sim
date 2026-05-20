<div class="row">
  <div class="col-md-12">
    <div class="card mt-5">
      <div class="card-header-custom">
        {{ $logRekamMedis->tipe}}
        @if($logRekamMedis->status !== 'Done' && $logRekamMedis->tipe !== 'Radiologi' && $logRekamMedis->tipe !== 'Assessment Ulang' && $logRekamMedis->tipe !== 'Pemeriksaan Fisik')
          <a href="{{ url('rujukanEksternal/add/' . $logRekamMedis->log_pendaftaran_id) }}" data-riwayat_pasien_id="{{$logRekamMedis->id}}" data-log-pendaftaran-id="{{$logRekamMedis->log_pendaftaran_id}}" class="btn btn-white btn-border btn-round btn-sm float-right mr-1">
            <i class="fas fa-paper-plane"> Rujukan Eksternal</i>
          </a>
          <button type="button" data-riwayat_pasien_id="{{$logRekamMedis->id}}" data-log_type="{{$logRekamMedis->tipe}}"  data-log-pendaftaran-id="{{$logRekamMedis->log_pendaftaran_id}}" class="btn btn-white btn-border btn-round btn-sm float-right mr-1" onclick="open_modal_rujukan_internal(this);">
            <i class="fas fa-paper-plane"> Rujukan Internal</i>
          </button>
          <button type="button" data-riwayat_pasien_id="{{$logRekamMedis->id}}" data-log_type="{{$logRekamMedis->tipe}}" data-rujukan_dari_unit_id="{{ $logRekamMedis->unit_id }}" data-log-pendaftaran-id="{{$logRekamMedis->log_pendaftaran_id}}" class="btn btn-white btn-border btn-round btn-sm float-right mr-1" onclick="open_modal(this);">
            <i class="fas fa-share"> Pemeriksaan Penunjang</i>
          </button>
          @if($logRekamMedis->tipe == 'Rawat Inap')
            <button type="button" data-riwayat_pasien_id="{{$logRekamMedis->id}}" data-log_type="{{$logRekamMedis->log_type}}" data-log-pendaftaran-id="{{$logRekamMedis->log_pendaftaran_id}}" class="btn btn-white btn-border btn-round btn-sm float-right mr-1" onclick="$('.log_rekam_medis_id').val('{{$logRekamMedis->id}}'); $('#modal-tindakan-operasi').modal('show');">
              <i class="fas fa-share"> Tambah Tindakan Operasi</i>
            </button>
          @endif
        @endif
      </div>
      <div class="card-body">
        <form id="{{ $formID }}" data-parsley-validate method="POST" action="{{ action('LogRekamMedisController@update') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <input type="hidden" name="rekam_medis_id" value="{{ $logRekamMedis->id }}">
          <input type="hidden" name="pasien_id" value="{{ $logRekamMedis->pasien_id }}">
          <input type="hidden" name="dokter_id" value="{{ $logRekamMedis->dokter_id }}">
          <input type="hidden" name="unit_id" value="{{ $logRekamMedis->unit_id }}">
          <input type="hidden" name="log_pendaftaran_id" value="{{ $logRekamMedis->log_pendaftaran_id }}">

          <div class="row">
            <!-- tab-nav-side -->
              <div class="col-md-2 col-12">
                <ul class="nav flex-column nav-pills nav-secondary" id="pills-tab" role="tablist" aria-orientation="vertical">
                  @foreach ($formRekamMedis as $tabName => $tab)
                    <li class="nav-item" style="background-color: white;">
                      <a
                        class="nav-link {{ $loop->first ? 'active' : '' }}"
                        id="btn-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}"
                        data-toggle="pill"
                        href="#area-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}"
                        role="tab"
                        style="text-align: left; padding-left: 5px;"
                        onclick="setButtonActive(this);"
                      >{{ $tabName }}
                      </a>
                    </li>
                  @endforeach
                </ul>
              </div>
            <!-- tab-nav-side -->

            <!-- tab-content -->
            <div class="col-md-10 col-12">
              <div class="tab-content" id="pills-tabContent" style="border: 1px solid #ebedf2; margin-top: 0px !important; padding-top: 10px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                  @foreach ($formRekamMedis as $tabName => $tab)
                    @if ($tab['type'] == 'normal')
                      <div class="tab-pane fade {{ $loop->index == 0 ? 'show active' : '' }}" id="area-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}" role="tabpanel" style="min-height: 300px;">
                        @foreach ($tab['content'] as $column)
                          @include('components.forms.tabs.section_content_v2', [
                            'tab' => $tab,
                            'column' => $column,
                            'data' => $information,
                            'detail' => $logRekamMedis
                          ])
                        @endforeach
                      </div>
                    @elseif ($tab['type'] == 'section')
                      <div class="tab-pane fade {{ $loop->index == 0 ? 'show active' : '' }}" id="area-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}" role="tabpanel" style="min-height: 300px;">
                        @foreach ($tab['content'] as $column)
                          <div class="card-header">
                            <div class="card-title">{{ $column['section'] }}</div>
                          </div>
                          <div class="card-body">
                            <div class="row">
                              @foreach ($column['content'] as $sectionedColumn)
                                @include('components.forms.tabs.section_content_v2', [
                                  'tab' => $column['content'],
                                  'column' => $sectionedColumn,
                                  'data' => $information,
                                  'detail' => $logRekamMedis,
                                ])
                              @endforeach
                            </div>
                          </div>
                        @endforeach
                      </div>
                    @elseif ($tab['type'] == 'tindakan_dental')
                      <div class="tab-pane fade {{ $loop->index == 0 ? 'show active' : '' }}" id="area-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}" role="tabpanel" style="min-height: 300px;">
                        <div class="row">
                          @include('pages.tindakan.form_tindakan_lab_dental_rujukan',
                            [
                              'log_type'        => $logRekamMedis->tipe,
                              'riwayatId'       => $logRekamMedis->id,
                              'master_tarif_id' => $logRekamMedis->master_unit->tarif_jenis_id,
                              'status'          => $logRekamMedis->status,
                              'data'            => $logRekamMedis->tindakan,
                            ]
                          )
                        </div>
                      </div>
                    @elseif ($tab['type'] == 'table')
                      @include(
                        'components.forms.tabs.tab_content_table',
                        [
                          'tab'           => $tab['content'],
                          'tabIndex'      => $loop->index,
                          'data'          => $logRekamMedis->pendaftaran,
                          'dataTindakan'  => $logRekamMedis->tindakan,
                          'status'        => $logRekamMedis->status,
                          'formID'        => isset($formID) ? $formID : null,
                        ]
                      )
                    @elseif ($tab['type'] == 'table2')
                      <div class="tab-pane fade {{ $loop->index == 0 ? 'show active' : '' }}" id="area-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}" role="tabpanel" style="min-height: 300px;">
                        <div class="row">
                          @include('pages.tindakan.form_tindakan_v2',
                            [
                              'log_type'        => $logRekamMedis->tipe,
                              'riwayatId'       => $logRekamMedis->id,
                              'master_tarif_id' => $logRekamMedis->master_unit->tarif_jenis_id,
                              'status'          => $logRekamMedis->status,
                              'data'            => $logRekamMedis->tindakan,
                            ]
                          )
                        </div>
                      </div>
                    @elseif ($tab['type'] == 'odontogram')
                      <div class="tab-pane fade {{ $loop->index == 0 ? 'show active' : '' }}" id="area-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}" role="tabpanel" style="min-height: 300px;">
                        <div class="row">
                          @include('pages.odontogram.form_odontogram_v2', ['log_type' => $logRekamMedis->tipe, 'dataOdontogram' => $logRekamMedis->odontogram, 'name' => $logRekamMedis->id])
                        </div>
                      </div>
                    @elseif ($tab['type'] == 'mukosa')
                      <div class="tab-pane fade {{ $loop->index == 0 ? 'show active' : '' }}" id="area-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}" role="tabpanel" style="min-height: 300px;">
                        <div class="row">
                          @include('pages.odontogram.form_mukosa_v2', ['log_type' => $logRekamMedis->tipe, 'dataMukosa' => $logRekamMedis->mukosa, 'name' => $logRekamMedis->id])
                        </div>
                      </div>
                    @elseif ($tab['type'] == 'bahan')
                      @include('components.forms.tabs.tab_content_bahan', [
                        'tab' => $tab['content'],
                        'tabIndex' => $loop->index,
                        'data' => $logRekamMedis->bahan
                      ])
                    @elseif ($tab['type'] == 'resep')
                      @include('components.forms.tabs.tab_content_resep', [
                        'tab'      => $tab['content'],
                        'tabIndex' => $loop->index,
                        'data'     => $logRekamMedis->resep,
                        'dataForm' => $logRekamMedis,
                      ])
                    @elseif ($tab['type'] == 'tindakanradiologi')
                      @include('components.forms.tabs.tab_content_tindakan_radiologi', [
                        'tab' => $tab['content'],
                        'tabIndex' => $loop->index,
                        'data' => array_merge(
                            $logRekamMedis->toArray(),
                            is_array($information) ? $information : [],
                            ['tarif_jenis_id' => optional($logRekamMedis->master_unit)->tarif_jenis_id]
                        )
                      ])
                    @endif

                  @endforeach
                </div>
            </div>
            <!-- tab-content -->
          </div>
          @if($logRekamMedis->status !== 'Done')
            <div class="row">
              <div class="col-md-12">
                <div class="form-group form-inline" style="margin-top: 20px; justify-content: space-between;">
                  <div>
                    <button type="button" class="btn btn-lg btn-warning" onclick="">Reset</button>
                    <button type="button" class="btn btn-lg btn-secondary" onclick="submit_form('{{ $formID }}');">Simpan</button>
                  </div>
                  @if(Auth::user()->tipe!="Mahasiswa")
                    <button type="button" class="btn btn-lg btn-success" onclick="open_finalize_modal('{{ $formID }}');">
                      Finalisasi
                    </button>
                  @endif
                </div>
              </div>
            </div>
          @else
            <div class="row">
              <div class="col-md-12">
                <div class="form-group form-inline" style="margin-top: 20px; justify-content: space-between;">
                  <div>

                  </div>
                  @if(Auth::user()->tipe!="Mahasiswa")
                    <button type="button" class="btn btn-lg btn-success" onclick="open_reactive_modal('{{ $formID }}');">
                      Aktifkan
                    </button>
                  @endif
                </div>
              </div>
            </div>
          @endif

          <!-- Kunjungan Finalize Modal -->
            <div class="modal fade" id="kunjungan-finalize-modal-{{ $formID }}">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header card-success text-center" style="font-size: 20px;">
                    <div class="modal-title" style="font-size: 20px;">
                      Finalisasi Data {{ $logRekamMedis->unit->unit }}
                    </div>
                  </div>
                  <div class="modal-body">
                    <div class="text-center">
                      <div class="alert alert-warning" role="alert" style="font-size: 20px;">
                        Setelah finalisasi, data tidak dapat diubah lagi
                        <br>
                        Apakah anda yakin untuk melakukan finalisasi?
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal" onclick="$('#kunjungan-finalize-modal-{{ $formID }}').modal('hide')">Batal</button>
                    <button type="button" class="btn btn-success" data-dismiss="modal"
                      onclick="finalize('{{ $formID }}')">Finalisasi</button>
                  </div>
                </div>
              </div>
            </div>
          <!-- Kunjungan Finalize Modal -->

          <!-- Kunjungan Finalize Modal -->
            <div class="modal fade" id="kunjungan-reactive-modal-{{ $formID }}">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header card-success text-center" style="font-size: 20px;">
                    <div class="modal-title" style="font-size: 20px;">
                      Aktifkan kembali Data {{ $logRekamMedis->unit->unit }}
                    </div>
                  </div>
                  <div class="modal-body">
                    <div class="text-center">
                      <div class="alert alert-warning" role="alert" style="font-size: 20px;">
                        Setelah diaktifkan lagi, data dapat diubah lagi
                        <br>
                        Apakah anda yakin?
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal" onclick="$('#kunjungan-reactive-modal-{{ $formID }}').modal('hide')">Batal</button>
                    <button type="button" class="btn btn-success" data-dismiss="modal" onclick="reactive('{{ $formID }}')">
                      Aktifkan
                    </button>
                  </div>
                </div>
              </div>
            </div>
          <!-- Kunjungan Finalize Modal -->
        </form>
        <div class="col-md-12 col-12">
          <div class="dropdown-divider"></div>
          <div class="row">
            <div class="col-md-6 col-12">
              <b>Rujukan Dari</b>
              <table>
                @if ($logRekamMedis->rujukan_ke !== null)
                  <tr>
                    <td>Poli/Unit</td>
                    <td>:</td>
                    <td>{{ $logRekamMedis->rujukan_ke->riwayat_pasien_asal->master_unit->unit }}</td>
                  </tr>
                  <tr>
                    <td>Keterangan</td>
                    <td>:</td>
                    <td>{{ $logRekamMedis->rujukan_ke->description }}</td>
                  </tr>
                @endif
              </table>
            </div>
            <div class="col-md-6 col-12">
              <b>Rujukan Ke</b>
              <table>
                @if ($logRekamMedis->rujukan_dari !== null)
                  <tr>
                    <td>Poli/Unit</td>
                    <td>:</td>
                    <td>{{ $logRekamMedis->rujukan_dari->riwayat_pasien_rujukan->master_unit->unit }}</td>
                  </tr>
                  <tr>
                    <td>Keterangan</td>
                    <td>:</td>
                    <td>{{ $logRekamMedis->rujukan_dari->description }}</td>
                  </tr>
                @endif
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('js')
<script>
  $('.rupiah').on('keyup',function(){
    var awal 	  = numeral($(this).val()).value();
    $(this).val(numeral(awal).format());
    $('#' + $(this).attr('id') + '_asli').val(awal);
  });

  $('.tanggal').datepicker({
    format: "dd-mm-yyyy",
    autoclose: true
  });

  var options = {
    now: "12:35", //hh:mm 24 hour format only, defaults to current time
    twentyFour: true, //Display 24 hour format, defaults to false
    upArrow: 'wickedpicker__controls__control-up', //The up arrow class selector to use, for custom CSS
    downArrow: 'wickedpicker__controls__control-down', //The down arrow class selector to use, for custom CSS
    close: 'wickedpicker__close', //The close class selector to use, for custom CSS
    hoverState: 'hover-state', //The hover state class to use, for custom CSS
    title: 'Setting Jam', //The Wickedpicker's title,
    showSeconds: false, //Whether or not to show seconds,
    secondsInterval: 1, //Change interval for seconds, defaults to 1 ,
    minutesInterval: 1, //Change interval for minutes, defaults to 1
    beforeShow: null, //A function to be called before the Wickedpicker is shown
    show: null, //A function to be called when the Wickedpicker is shown
    clearable: false, //Make the picker's input clearable (has clickable "x")
  };

  $('.jam').wickedpicker(options);

  function create_tanggal_indo(tanggal) {
    const tgl = new Date(tanggal);
    return tgl.getDate().toString().padStart(2, '0') + '-' + tgl.getMonth() + 1 + '-' + tgl.getFullYear();
  };

  $('.readonly').attr('readonly', 'readonly');
</script>
@endpush
