@component(
  'components.base_form_kunjungan',
  [
    'title' => 'Oral Screening - ' . $data['tipe_pasien'] ,
    'riwayatPasien' => $riwayatPasien,
    'data' => $data
  ]
)
    <form id="form-{{$riwayatPasien->id}}" method="POST" action="{{ url('oralScreening/update') }}" enctype="multipart/form-data" data-parsley-validate>
        {{ csrf_field() }} {{ method_field('POST') }}
        <input type="hidden" id="oral_screening_id" name="oral_screening_id" value="{{ $data['id'] }}" />
        <input type="hidden" id="pasien_id" name="pasien_id" value="{{ $data['pasien']['id'] }}" />
        <input type="hidden" id="log_pendaftaran_id" name="log_pendaftaran_id" value="{{ $data['log_pendaftaran_id'] }}" />
        @include('components.forms.tab', ['form' => $form, 'data' => $data])
        @if($riwayatPasien->log_pendaftaran_id==$data['log_pendaftaran_id'] && $data['status'] !== 'Done')
            @if(!is_object($finalisasi->dokter) || $finalisasi->dokter == null)
                @include('components.forms.action',
                    [
                        'riwayatId' => $riwayatPasien->id,
                        'unit' => 'Oral Screening',
                        'logtype' => 'oral screening',
                        'pasienName' => $data['pasien']['nama'],
                        'dokterName' => $finalisasi['data'],
                    ]
                )
            @else
                @include('components.forms.action',
                [
                        'riwayatId' => $riwayatPasien->id,
                        'unit' => 'Oral Screening',
                        'logtype' => 'oral screening',
                        'pasienName' => $data['pasien']['nama'],
                        'dokterName' => $finalisasi->dokter->nama,
                    ]
                )
            @endif
        @else
        <div class="row">
            <div class="col-md-12">
                <div class="form-group" style="margin: 20px 0;">
                    <button type="button" class="btn btn-lg btn-success float-right"
                        onclick="cetak_oral_screening({{ $data['id'] }});">Cetak</button>
                </div>
            </div>
        </div>
        @endif

        <div class="row">
          <div class="col-md-12">
              <div class="form-group" style="margin: 20px 0;">
                  <button type="button" class="btn btn-lg btn-success float-right"
                      onclick="cetak_oral_screening({{ $data['id'] }});">Cetak</button>
              </div>
          </div>
      </div>
    </form>
    <div class="col-md-12 col-12">
        <div class="dropdown-divider"></div>
        <div class="row">
            <div class="col-md-6 col-12">
                <b>Rujukan Dari</b>
                <table>
                    @if ($riwayatPasien->rujukan_ke<>null)
                        <tr>
                            <td>Poli/Unit</td>
                            <td>:</td>
                            <!--  $riwayatPasien->rujukan_ke->riwayat_pasien_asal->log_type -->
                            <td>
                                @if(isset($riwayatPasien->rujukan_ke->riwayat_pasien_asal['log_type']))
                                    {{ $riwayatPasien->rujukan_ke->riwayat_pasien_asal['log_type'] }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Keterangan</td>
                            <td>:</td>
                            <td>{{ $riwayatPasien->rujukan_ke->description }}</td>
                        </tr>
                        @endif
                </table>
            </div>
            <div class="col-md-6 col-12">
                <b>Rujukan Ke</b>
                <table>
                    @if ($riwayatPasien->rujukan_dari<>null)
                        <tr>
                            <td>Poli/Unit</td>
                            <td>:</td>
                            <!--  $riwayatPasien->rujukan_dari->riwayat_pasien_asal->log_type -->
                            <td>
                                @if(isset($riwayatPasien->rujukan_dari->riwayat_pasien_rujukan['log_type']))
                                    {{ $riwayatPasien->rujukan_dari->riwayat_pasien_rujukan['log_type'] }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Keterangan</td>
                            <td>:</td>
                            <td>{{ $riwayatPasien->rujukan_dari->description }}</td>
                        </tr>
                        @endif
                </table>
            </div>
        </div>
    </div>
@endcomponent
