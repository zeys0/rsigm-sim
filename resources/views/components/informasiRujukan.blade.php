<div class="col-md-12 col-12">
  <div class="dropdown-divider"></div>
  <div class="row">
    <div class="col-md-6 col-12">
      <b>Rujukan Dari</b>
      <table>
        @if ($riwayatPasien->rujukan_ke<>null)
          <tr>
            <td>Poli/Unit</td>
            <td style="width: 20px; text-align: center;">:</td>
            <td>
              @if(isset($riwayatPasien->rujukan_ke->riwayat_pasien_asal['log_type']))
              {{ $riwayatPasien->rujukan_ke->riwayat_pasien_asal['log_type'] }}
              @endif
            </td>
          </tr>
          <tr>
            <td>Keterangan</td>
            <td style="width: 20px; text-align: center;">:</td>
            <td>{{ $riwayatPasien->rujukan_ke->description }}</td>
          </tr>
        @endif
      </table>
      @if ($riwayatPasien->logRujukanInternalAsal != null)
        <button type="button" data-riwayat_pasien_dari="{{$riwayatPasien->id}}"
          data-log-pendaftaran-id="{{$riwayatPasien->log_pendaftaran_id}}"
          class="btn btn-outline-secondary" onclick="preview_modal_rujukan_internal(this);">
          Lihat Rujukan
        </button>
      @endif
    </div>
    <div class="col-md-6 col-12">
      <b>Rujukan Ke</b>
      <table>
        @if ($riwayatPasien->rujukan_dari<>null)
          <tr>
            <td>Poli/Unit</td>
            <td style="width: 20px; text-align: center;">:</td>
            <td>
              @if(isset($riwayatPasien->rujukan_dari->riwayat_pasien_rujukan['log_type']))
              {{ $riwayatPasien->rujukan_dari->riwayat_pasien_rujukan['log_type'] }}
              @endif
            </td>
          </tr>
          <tr>
            <td>Keterangan</td>
            <td style="width: 20px; text-align: center;">:</td>
            <td>{{ $riwayatPasien->rujukan_dari->description }}</td>
          </tr>
          @endif
      </table>
      @if ($riwayatPasien->logRujukanInternalTujuan != null)
        <button type="button" data-riwayat_pasien_dari="{{$riwayatPasien->id}}"
          data-log-pendaftaran-id="{{$riwayatPasien->log_pendaftaran_id}}"
          class="btn btn-outline-secondary" onclick="preview_modal_rujukan_internal(this);">
          Lihat Rujukan
        </button>
      @endif
    </div>
  </div>
</div>
