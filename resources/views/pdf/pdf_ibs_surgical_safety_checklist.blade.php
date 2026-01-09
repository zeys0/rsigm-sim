<page backbottom="7mm" backtop="34mm" backleft="10mm" backright="10mm" style="font-size: 14px;">
  <page_header>
    <table cellpadding="0" cellspacing="0" style="margin-left: 10mm;">
      <tr>
        <td style="width: 26mm; ">
          <img src="assets/img/logo.png" style="width: 90px;">
        </td>
        <td style="width: 150mm;">
          <table>
            <tr>
              <td style="text-align: center; width: 150mm; color:#af5088; font-weight: bold; font-size: 20px;">RUMAH SAKIT ISLAM GIGI DAN MULUT SULTAN AGUNG</td>
            </tr>
            <tr>
              <td style="text-align: center; width: 150mm; font-weight: bold; color:#059555; font-size: 16px; ">UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)</td>
            </tr>
            <tr>
              <td style="text-align: center; width: 150mm;">JL. Raya Kaligawe Km.4 50112 Telp. (024) 6581803</td>
            </tr>
            <tr>
              <td style="text-align: center; width: 150mm; font-size: 12px;"> <u style="color: blue;">email : rsigm@unissula.ac.id </u>  web : rsigm.unissula.ac.id</td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td colspan="2" style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-weight: bold; text-align: left; margin: 10px;"> <b style="margin-left: 10px;">a leading islamic dental education and service</b> </td>
      </tr>
    </table>
  </page_header>

  <page_footer>
    <table cellpadding="0" cellspacing="0" style="margin-left: 10mm;">
      <tr>
        <td style="width: 100mm; font-size: 10px;">
          Dicetak tanggal : {{ \Carbon\Carbon::now()->format('d F Y') }}, Halaman [[page_cu]] Dari [[page_nb]]
        </td>
        <td style="width: 76mm; font-size: 10px; text-align: right;">
          No. RM : {{ $data->pendaftaran->pasien->nomor_rm }}
        </td>
      </tr>
    </table>
  </page_footer>

  <!-- content page  -->
    <div style="width: 176mm; font-weight: bold;">
      <div style="width: 100%; text-align: center; padding: 3mm; font-size: 16px;">
        SURGICAL SAFETY CHECKLIST
      </div>
      <hr>
        <table cellpadding="1" cellspacing="2">
          <tr>
            <td style="vertical-align: top; width: 25mm;">No. RM</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;">:</td>
            <td style="vertical-align: top; width: 55mm;">{{ $data->pendaftaran->pasien->nomor_rm }}</td>
            <td style="vertical-align: top; width: 25mm;">Tanggal Lahir</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;">:</td>
            <td style="vertical-align: top; width: 55mm;">
              {{ \Carbon\Carbon::parse($data->pendaftaran->pasien->tanggal_lahir)->locale('id')->translatedFormat('d F Y') }}
            </td>
          </tr>
          <tr>
            <td style="vertical-align: top; width: 25mm;">Nama Pasien</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;">:</td>
            <td style="vertical-align: top; width: 55mm;">{{ $data->pendaftaran->pasien->nama }}</td>
            <td style="vertical-align: top; width: 25mm;">Umur</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;">:</td>
            <td style="vertical-align: top; width: 55mm;">
              {{ \Carbon\Carbon::createFromDate($data->pendaftaran->pasien->tanggal_lahir)->diff($data->created_at)->format('%y Tahun') }}
            </td>
          </tr>
          <tr>
            <td style="vertical-align: top; width: 25mm;" valign="top">Alamat</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;" valign="top">:</td>
            <td style="vertical-align: top; width: 55mm;" valign="top" rowspan="2">{{ $data->pendaftaran->pasien->alamat }}</td>
            <td style="vertical-align: top; width: 25mm;">Jenis Kelamin</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;">:</td>
            <td style="vertical-align: top; width: 55mm;">{{ $data->pendaftaran->pasien->kelamin }}</td>
          </tr>
        </table>
      <hr>
    </div>

    <table cellpadding="1" cellspacing="2">
      <tr>
        <td style="vertical-align: top; width: 25mm;">Diagnosa</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 135mm;">
          {{ isset($data->info['ibs8_diagnosa']) ? $data->info['ibs8_diagnosa'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 25mm;">Pembedahan</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 135mm;">
          {{ isset($data->info['ibs8_pembedahan']) ? $data->info['ibs8_pembedahan'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 25mm;">Tanggal</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 135mm;">
          {{ isset($data->info['ibs8_tanggal']) ? \Carbon\Carbon::parse($data->info['ibs8_tanggal'])->locale('id')->translatedFormat('d F Y') : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm; text-align: center;" colspan="3">
          SIGN IN
          <br>
          <span style="font-weight: normal;">
            (Sebelum Induksi Anestesi)
          </span>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Jam</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_jam_sign_in']) ? $data->info['ibs8_jam_sign_in'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: middle; width: 75mm;">
          Apakah pasien sudah di Konfirmasi / Verifikasi dengan lengkap
        </td>
        <td style="vertical-align: top; width: 06mm; text-align: center;"> </td>
        <td style="vertical-align: top; width: 95mm;">
          <div>
            @php
              $ibs8_patient_confirmations = [
                'ibs8_identitas' => 'Identitas (Nama, No. RM, Tanggal Lahir)',
                'ibs8_nama_tindakan' => 'Nama Tindakan',
                'ibs8_lokasi_tindakan' => 'Lokasi Tindakan / Operasi',
                'ibs8_tim_anestesi' => 'Tim Anestesi / Bedah',
                'ibs8_informed_consent' => 'Informed Consent',
              ];
            @endphp

            @foreach($ibs8_patient_confirmations as $key => $label)
              <table style="width: 100%; border-collapse: collapse;">
                <tr>
                  <td style="vertical-align: top;">
                      @if(!empty($data->info[$key]))
                        <div><img src="images/check.png" style="width: 15px; margin-right: 5px;">{{ $label }}</div>
                      @else
                        <div><img src="images/uncheck.png" style="width: 15px; margin-right: 5px;">{{ $label }}</div>
                      @endif
                  </td>
                </tr>
              </table>
            @endforeach

          </div>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Apakah Lokasi gigi sudah ditandai (Site Marking)</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_site_marking_in']) ? $data->info['ibs8_site_marking_in'] : '' }}{{ isset($data->info['ibs8_site_marking_in_lainnya']) && !empty($data->info['ibs8_site_marking_in_lainnya']) && isset($data->info['ibs8_site_marking_in']) && str_contains(strtolower($data->info['ibs8_site_marking_in']), 'ya') ? ', ' . $data->info['ibs8_site_marking_in_lainnya'] : '' }}
        </td>
      </tr>
       <tr>
        <td style="vertical-align: top; width: 75mm;">Apakah alat dan obat-obatan sudah lengkap</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_obat_lengkap_in']) ? $data->info['ibs8_obat_lengkap_in'] : '' }}{{ isset($data->info['ibs8_obat_lengkap_in_lainnya']) && !empty($data->info['ibs8_obat_lengkap_in_lainnya']) && isset($data->info['ibs8_obat_lengkap_in']) && str_contains(strtolower($data->info['ibs8_obat_lengkap_in']), 'ya') ? ', ' . $data->info['ibs8_obat_lengkap_in_lainnya'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Apakah pasien memiliki riwayat alergi?</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_riwayat_alergi_in']) ? $data->info['ibs8_riwayat_alergi_in'] : '' }}{{ isset($data->info['ibs8_riwayat_alergi_in_lainnya']) && !empty($data->info['ibs8_riwayat_alergi_in_lainnya']) && isset($data->info['ibs8_riwayat_alergi_in']) && str_contains(strtolower($data->info['ibs8_riwayat_alergi_in']), 'ya') ? ' ' . $data->info['ibs8_riwayat_alergi_in_lainnya'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Apakah pasien memiliki riwayat asma?</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_riwayat_asma_in']) ? $data->info['ibs8_riwayat_asma_in'] : '' }}{{ isset($data->info['ibs8_riwayat_asma_in_lainnya']) && !empty($data->info['ibs8_riwayat_asma_in_lainnya']) && isset($data->info['ibs8_riwayat_asma_in']) && str_contains(strtolower($data->info['ibs8_riwayat_asma_in']), 'ya') ? ', ' . $data->info['ibs8_riwayat_asma_in_lainnya'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Apakah pasien memiliki resiko kesulitan jalan nafas?</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_kesulitan_jalan_nafas_in']) ? $data->info['ibs8_kesulitan_jalan_nafas_in'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Dokumen pemeriksaan penunjan yang diperlukan (Hasil radiologi, dll)</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_dokumen_pemeriksaan_in']) ? $data->info['ibs8_dokumen_pemeriksaan_in'] : '' }}{{ isset($data->info['ibs8_dokumen_pemeriksaan_in_lainnya']) && !empty($data->info['ibs8_dokumen_pemeriksaan_in_lainnya']) && isset($data->info['ibs8_dokumen_pemeriksaan_in']) && str_contains(strtolower($data->info['ibs8_dokumen_pemeriksaan_in']), 'ya') ? ', ' . $data->info['ibs8_dokumen_pemeriksaan_in_lainnya'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Resiko kehilangan darah > 500ml (7ml/kg pada anak-anak)</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_hilang_darah_in']) ? $data->info['ibs8_hilang_darah_in'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Apakah ada rencana pemasangan implant?</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_rencana_pemasangan_implant_in']) ? $data->info['ibs8_rencana_pemasangan_implant_in'] : '' }}{{ isset($data->info['ibs8_rencana_pemasangan_implant_in_lainnya']) && !empty($data->info['ibs8_rencana_pemasangan_implant_in_lainnya']) && isset($data->info['ibs8_rencana_pemasangan_implant_in']) && str_contains(strtolower($data->info['ibs8_rencana_pemasangan_implant_in']), 'ya') ? ', ' . $data->info['ibs8_rencana_pemasangan_implant_in_lainnya'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-top: 5mm;">
      <tr>
        <td style="vertical-align: bottom; width: 176mm; text-align: center;">
          Dokter Spesialis Anestesi
          <br><br><br><br><br>
          @if(isset($dataDetail->dokter_anestesi) && $dataDetail->dokter_anestesi != null)
            <u><b>{{ $dataDetail->dokter_anestesi->name ?? '' }}</b></u><br>
            @if(isset($dataDetail->dokter_anestesi->sip_nomor) && !empty($dataDetail->dokter_anestesi->sip_nomor))
              <span><b>SIP. {{ $dataDetail->dokter_anestesi->sip_nomor }}</b></span>
            @endif
          @else
            <i style="color: red;">Dokter belum diisi</i>
          @endif
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="padding-top: 10mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm; text-align: center;" colspan="3">
          TIMEOUT
          <br>
          <span style="font-weight: normal;">
            (Sebelum Insisi)
          </span>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Jam</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_jam_time_out']) ? $data->info['ibs8_jam_time_out'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: middle; width: 75mm;">
          Apakah tim sudah lengkap
        </td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">: </td>
        <td style="vertical-align: top; width: 95mm;">
          <div>
            <table style="width: 100%; border-collapse: collapse;">
              <tr>
                <td style="width: 4mm; vertical-align: top;">
                  @if(!empty($data->info['ibs8_baca_verbal_time_out']))
                    <div><img src="images/check.png" style="width: 15px; margin-right: 5px;"></div>
                  @else
                    <div><img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"></div>
                  @endif
                </td>
                <td style="padding-left: 2mm;">
                  {{ isset($data->info['ibs8_tim_lengkap_time_out']) ? $data->info['ibs8_tim_lengkap_time_out'] : '' }}
                </td>
              </tr>
            </table>
          </div>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Sebutkan nama dan peran tim pembedahan</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          @if(!empty($data->info['ibs8_sebut_nama_peran_time_out']))
            <div><img src="images/check.png" style="width: 15px; margin-right: 5px;"></div>
          @else
            <div><img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"></div>
          @endif
          Membacakan secara verbal Tanggal pembedahan, Nama, TTL Pasien, Prosedur Tindakan, Posisi Pasien, Lokasi Insisi Dilakukan
        </td>
      </tr>
       <tr>
        <td style="vertical-align: top; width: 75mm; font-weight: bold;">Sudah diantisipasi peristiwa kritis</td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm; font-weight: bold; padding-top: 2mm;">Dokter Bedah :</td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Apakah tindakan beresiko tinggi?</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_tindakan_risiko_tinggi_time_out']) ? $data->info['ibs8_tindakan_risiko_tinggi_time_out'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Profilaksi antibiotic sudah diberikan 1 jam sebelumnya?</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_prolifaksi_antibiotik_time_out']) ? $data->info['ibs8_prolifaksi_antibiotik_time_out'] : '' }}{{ isset($data->info['ibs8_prolifaksi_antibiotik_time_out_lainnya']) && !empty($data->info['ibs8_prolifaksi_antibiotik_time_out_lainnya']) && isset($data->info['ibs8_prolifaksi_antibiotik_time_out']) && str_contains(strtolower($data->info['ibs8_prolifaksi_antibiotik_time_out']), 'ya') ? ', ' . $data->info['ibs8_prolifaksi_antibiotik_time_out_lainnya'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Berapa lama tindakan ini akan dikerjakan?</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_lama_tindakan']) ? $data->info['ibs8_lama_tindakan'] . ' jam' : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Sudah diantisipasi pendarahan</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_antisipasi_perdarahan_time_out']) ? $data->info['ibs8_antisipasi_perdarahan_time_out'] : '' }}{{ isset($data->info['ibs8_antisipasi_perdarahan_time_out_lainnya']) && !empty($data->info['ibs8_antisipasi_perdarahan_time_out_lainnya']) && isset($data->info['ibs8_antisipasi_perdarahan_time_out']) && str_contains(strtolower($data->info['ibs8_antisipasi_perdarahan_time_out']), 'ya') ? ', ' . $data->info['ibs8_antisipasi_perdarahan_time_out_lainnya'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Ada perhatian atau kekhawatiran untuk pasien ini</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_perhatian_terhadap_pasien_time_out']) ? $data->info['ibs8_perhatian_terhadap_pasien_time_out'] : '' }}{{ isset($data->info['ibs8_perhatian_terhadap_pasien_time_out_lainnya']) && !empty($data->info['ibs8_perhatian_terhadap_pasien_time_out_lainnya']) && isset($data->info['ibs8_perhatian_terhadap_pasien_time_out']) && str_contains(strtolower($data->info['ibs8_perhatian_terhadap_pasien_time_out']), 'ya') ? ', ' . $data->info['ibs8_perhatian_terhadap_pasien_time_out_lainnya'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Transfusi Darah</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_transfusi_darah']) ? $data->info['ibs8_transfusi_darah'] : '' }}{{ isset($data->info['ibs8_transfusi_darah_lainnya']) && !empty($data->info['ibs8_transfusi_darah_lainnya']) && isset($data->info['ibs8_transfusi_darah']) && str_contains(strtolower($data->info['ibs8_transfusi_darah']), 'ya') ? ', ' . $data->info['ibs8_transfusi_darah_lainnya'] : '' }}
        </td>
      </tr>

      <tr>
        <td style="vertical-align: top; width: 75mm; font-weight: bold; padding-top: 2mm;">Dokter Anestesi :</td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Ada khal khusus untuk diperhatikan pada pasien</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_hal_khusus_anestesi_time_out']) ? $data->info['ibs8_hal_khusus_anestesi_time_out'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">ASA berapa</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_asa']) ? $data->info['ibs8_asa'] : '' }}
        </td>
      </tr>

      <tr>
        <td style="vertical-align: top; width: 75mm; font-weight: bold; padding-top: 2mm;">Perawat :</td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Sterilisasi alat? Indikator</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_sterilisasi_alat_perawat_time_out']) ? $data->info['ibs8_sterilisasi_alat_perawat_time_out'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">jumlah kelengkapan alat Instrumen</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_instrumen_perawat_time_out']) ? $data->info['ibs8_instrumen_perawat_time_out'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Kasa</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_kasa_perawat_time_out']) ? $data->info['ibs8_kasa_perawat_time_out'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Jarum</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_jarum_perawat_time_out']) ? $data->info['ibs8_jarum_perawat_time_out'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Ada kesiapan / kondisi peralatan yang harus diperhatikan</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_kondisi_yang_diperhatikan_perawat_time_out']) ? $data->info['ibs8_kondisi_yang_diperhatikan_perawat_time_out'] : '' }}{{ isset($data->info['ibs8_kondisi_yang_diperhatikan_perawat_time_out_lainnya']) && !empty($data->info['ibs8_kondisi_yang_diperhatikan_perawat_time_out_lainnya']) && isset($data->info['ibs8_kondisi_yang_diperhatikan_perawat_time_out']) && str_contains(strtolower($data->info['ibs8_kondisi_yang_diperhatikan_perawat_time_out']), 'ya') ? ', ' . $data->info['ibs8_kondisi_yang_diperhatikan_perawat_time_out_lainnya'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Foto radiologi yang diperlukan sudah dipasang</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_foto_radiologi_perlu_perawat_time_out']) ? $data->info['ibs8_foto_radiologi_perlu_perawat_time_out'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-top: 5mm;">
      <tr>
        <td style="vertical-align: bottom; width: 176mm; text-align: center;">
          Sircular
          <br><br><br><br><br>
          @if(isset($dataDetail->sirculer) && $dataDetail->sirculer != null)
            <u><b>{{ $dataDetail->sirculer->name ?? '' }}</b></u><br>
            @if(isset($dataDetail->sirculer->sip_nomor) && !empty($dataDetail->sirculer->sip_nomor))
              <span><b>SIP. {{ $dataDetail->sirculer->sip_nomor }}</b></span>
            @endif
          @else
            <i style="color: red;">Perawat belum diisi</i>
          @endif
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="padding-top: 10mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm; text-align: center;" colspan="3">
          SIGN OUT
          <br>
          <span style="font-weight: normal;">
            (Sebelum Meninggalkan Operating Theater Mayor)
          </span>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Jam</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_jam_sign_out']) ? $data->info['ibs8_jam_sign_out'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: middle; width: 75mm;">
          Sirkular melakukan konfirmasi secara verbal, bersama dengan tim
        </td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">: </td>
        <td style="vertical-align: top; width: 95mm;">
          <div>
            <table style="width: 100%; border-collapse: collapse;">
              <tr>
                <td style="width: 4mm; vertical-align: top;">
                  @if(!empty($data->info['ibs8_sebut_nama_peran_sign_out']))
                    <div><img src="images/check.png" style="width: 15px; margin-right: 5px;"></div>
                  @else
                    <div><img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"></div>
                  @endif
                </td>
                <td style="padding-left: 2mm;">
                  Konfirmasi Verbal
                </td>
              </tr>
            </table>
          </div>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Jumlah kelengkapan alat Instrumen</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_instrumen_sign_out']) ? $data->info['ibs8_instrumen_sign_out'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Kasa</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_kasa_sign_out']) ? $data->info['ibs8_kasa_sign_out'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Jarum</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_jarum_sign_out']) ? $data->info['ibs8_jarum_sign_out'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Spesimen telah diberi label dengan PID tepat</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_label_pid_sign_out']) ? $data->info['ibs8_label_pid_sign_out'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Apakah ada masalah dengan peralatan yang harus ditangani?</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_masalah_peralatan_sign_out']) ? $data->info['ibs8_masalah_peralatan_sign_out'] : '' }}{{ isset($data->info['ibs8_masalah_peralatan_sign_out_lainnya']) && !empty($data->info['ibs8_masalah_peralatan_sign_out_lainnya']) && isset($data->info['ibs8_masalah_peralatan_sign_out']) && str_contains(strtolower($data->info['ibs8_masalah_peralatan_sign_out']), 'ya') ? ', ' . $data->info['ibs8_masalah_peralatan_sign_out_lainnya'] : '' }}
        </td>
      </tr>

      <tr>
        <td style="vertical-align: top; width: 75mm; font-weight: bold; padding-top: 2mm;">Untuk Dokter Bedah, Dokter Anestesi, dan Perawat</td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Apakah ada catatan khusus untuk proses recovery dan penanganan perawatan pasien ini</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_kondisi_yang_diperhatikan_dokter_perawat_time_out']) ? $data->info['ibs8_kondisi_yang_diperhatikan_dokter_perawat_time_out'] : '' }}{{ isset($data->info['ibs8_kondisi_yang_diperhatikan_dokter_perawat_time_out_lainnya']) && !empty($data->info['ibs8_kondisi_yang_diperhatikan_dokter_perawat_time_out_lainnya']) && isset($data->info['ibs8_kondisi_yang_diperhatikan_dokter_perawat_time_out']) && str_contains(strtolower($data->info['ibs8_kondisi_yang_diperhatikan_dokter_perawat_time_out']), 'ya') ? ', ' . $data->info['ibs8_kondisi_yang_diperhatikan_dokter_perawat_time_out_lainnya'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Throat Pack</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['ibs8_throat_pack_sign_out']) ? $data->info['ibs8_throat_pack_sign_out'] : '' }}{{ isset($data->info['ibs8_throat_pack_sign_out_lainnya']) && !empty($data->info['ibs8_throat_pack_sign_out_lainnya']) && isset($data->info['ibs8_throat_pack_sign_out']) && str_contains(strtolower($data->info['ibs8_throat_pack_sign_out']), 'ya') ? ', ' . $data->info['ibs8_throat_pack_sign_out_lainnya'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-top: 5mm;">
      <tr>
        <td style="vertical-align: bottom; width: 176mm; text-align: center;">
          Sircular
          <br><br><br><br><br>
          @if(isset($dataDetail->sirculer) && $dataDetail->sirculer != null)
            <u><b>{{ $dataDetail->sirculer->name ?? '' }}</b></u><br>
            @if(isset($dataDetail->sirculer->sip_nomor) && !empty($dataDetail->sirculer->sip_nomor))
              <span><b>SIP. {{ $dataDetail->sirculer->sip_nomor }}</b></span>
            @endif
          @else
            <i style="color: red;">Perawat belum diisi</i>
          @endif
        </td>
      </tr>
    </table>
  <!-- end content page  -->

</page>
