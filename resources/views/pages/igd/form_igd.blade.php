@component('components.base_form_kunjungan', ['title' => 'IGD - ' . $data['igd_type'], 'riwayatPasien' =>
$riwayatPasien, 'data'=>$data])
<form id="form-{{$riwayatPasien->id}}" method="POST" action="{{ url('igd/update') }}" data-parsley-validate>
    {{ csrf_field() }} {{ method_field('POST') }}
    <input type="hidden" name="igd_id" value="{{ $data['id'] }}">
    <input type="hidden" name="pasien_id" value="{{ $data['pasien_id'] }}">
    <input type="hidden" name="log_pendaftaran_id" value="{{ $data['log_pendaftaran_id'] }}">
    @include(
      'components.forms.tab',
      [
        'form' => $form,
        'data' => $data,
        'dataTindakan' => $dataTindakan
      ]
    )

    @if($data['status'] !== 'Done')
      @if(!is_object($finalisasi->dokter) || $finalisasi->dokter == null)
        @include('components.forms.action',
          [
            'riwayatId' => $riwayatPasien->id,
            'unit' => 'IGD',
            'pasienName' => $data['pasien']['nama'],
            'dokterName' => $finalisasi['data'],
          ]
        )
      @else
        @include('components.forms.action',
          [
            'riwayatId' => $riwayatPasien->id,
            'unit' => 'IGD',
            'pasienName' => $data['pasien']['nama'],
            'dokterName' => $finalisasi->dokter->nama,
          ]
        )
      @endif
    @else
      @if(Auth::user()->users_groups_id == 1)
        @include('components.forms.reactive',
          [
            'riwayatId' => $riwayatPasien->id,
            'unit' => 'IGD',
            'pasienName' => $data['pasien']['nama'],
            'dokterName' => $finalisasi->dokter->nama,
          ]
        )
      @endif
    @endif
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
                        <td>{{ $riwayatPasien->rujukan_ke->riwayat_pasien_asal->log_type }}</td>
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
                        <td>{{ $riwayatPasien->rujukan_dari->riwayat_pasien_rujukan->log_type }}</td>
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
