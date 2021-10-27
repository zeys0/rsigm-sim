<div class="row">
  <div class="col-md-12">
    <div class="card mt-5">
      <div class="card-header-custom">
        {{ $logRekamMedis->tipe}}
        @if($logRekamMedis->status !== 'Done')
          <a href="{{ url('rujukanEksternal/add/' . $logRekamMedis->log_pendaftaran_id) }}" data-riwayat_pasien_id="{{$logRekamMedis->id}}" data-log-pendaftaran-id="{{$logRekamMedis->log_pendaftaran_id}}" class="btn btn-white btn-border btn-round btn-sm float-right mr-1">
            <i class="fas fa-paper-plane"> Rujukan Eksternal</i>
          </a>
          <button type="button" data-riwayat_pasien_id="{{$logRekamMedis->id}}" data-log_type="{{$logRekamMedis->log_type}}" data-rujukan_dari_unit_id="#" class="btn btn-white btn-border btn-round btn-sm float-right mr-1" onclick="open_modal(this);">
            <i class="fas fa-share"> Pemeriksaan Penunjang</i>
          </button>
        @endif
      </div>
      <div class="card-body">
                <form id="form-{{$logRekamMedis->id}}" method="POST" action="{{ url('igd/update') }}">
                  {{ csrf_field() }} {{ method_field('POST') }}
                  <input type="hidden" name="igd_id" value="{{ $logRekamMedis->id }}">
                  <input type="hidden" name="pasien_id" value="{{ $logRekamMedis->pasien_id }}">
                  <input type="hidden" name="log_pendaftaran_id" value="{{ $logRekamMedis->log_pendaftaran_id }}">
                  @include(
                    'components.forms.tab',
                    [
                      'form' => $formRekamMedis,
                      'data' => $logRekamMedis,
                      'dataTindakan' => $logRekamMedis->tindakan,
                      'riwayatPasien' => $logRekamMedis,
                      'finalisasi' => $logRekamMedis,
                      'dataTindakan' => [],
                      'dataMukosa' => [],
                      'dataResep' => [],
                      'dataOdontogram' => []
                    ]
                  )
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
                                        <td>{{ $logRekamMedis->rujukan_ke->riwayat_pasien_asal->log_type }}</td>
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
                                        <td>{{ $logRekamMedis->rujukan_dari->riwayat_pasien_rujukan->log_type }}</td>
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
