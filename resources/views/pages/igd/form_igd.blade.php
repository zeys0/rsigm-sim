@component('components.base_form_kunjungan', ['title' => 'IGD - ' . $data['igd_type'], 'riwayatPasien' => $riwayatPasien])
  <form id="form-{{$riwayatPasien->id}}" method="POST" action="{{ url('igd/update') }}">
    {{ csrf_field() }} {{ method_field('POST') }}
    <input type="hidden" id="igd_id" name="igd_id" value="{{ $data['id'] }}">
    @include('components.forms.tab', ['form' => $form, 'data' => $data, 'dataTindakan' => $dataTindakan])
    @if($data['status'] !== 'Done')
      @include('components.forms.action', [
        'riwayatId' => $riwayatPasien->id,
        'unit' => 'IGD',
        'pasienName' => $data['pasien']['nama']
      ])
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
            <td>Dokter yang merujuk</td>
            <td>:</td>
            <td>{{ $riwayatPasien->rujukan_ke->dokter_asal->nama }}</td>
          </tr>
          <tr>
            <td>Poli/Unit</td>
            <td>:</td>
            <td>{{ $riwayatPasien->rujukan_ke->riwayat_pasien_asal->log_type }}</td>
          </tr>
          <tr>
            <td>Dokter yang dirujuk</td>
            <td>:</td>
            <td>{{ $riwayatPasien->rujukan_ke->dokter->nama }}</td>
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
            <td>Dokter yang merujuk</td>
            <td>:</td>
            <td>{{ $riwayatPasien->rujukan_dari->dokter_asal->nama }}</td>
          </tr>
          <tr>
            <td>Poli/Unit</td>
            <td>:</td>
            <td>{{ $riwayatPasien->rujukan_dari->riwayat_pasien_rujukan->log_type }}</td>
          </tr>
          <tr>
            <td>Dokter yang dirujuk</td>
            <td>:</td>
            <td>{{ $riwayatPasien->rujukan_dari->dokter->nama }}</td>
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
