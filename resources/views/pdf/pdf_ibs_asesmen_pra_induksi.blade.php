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
        ASESSMEN PRA INDUKSI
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

    @php
      function getLainnyaText($data, $mainKey, $lainnyaKey, $triggerWord = 'ya', $separator = ', ') {
          $mainValue = $data->info[$mainKey] ?? '';
          $lainnyaValue = $data->info[$lainnyaKey] ?? '';

          if (!empty($lainnyaValue) && strpos(strtolower($mainValue), strtolower($triggerWord)) !== false) {
            return $mainValue . $separator . $lainnyaValue;
          }

          return $mainValue;
      }
    @endphp

    <table cellpadding="1" cellspacing="2">
      <tr>
        <td style="vertical-align: top; width: 42mm;">Tanggal dan Jam</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 42mm;">
          {{ isset($data->info['ibs4_tanggal']) ?  \Carbon\Carbon::parse($data->info['ibs4_tanggal'])->locale('id')->translatedFormat('d/m/Y') : '' }} -
          {{ isset($data->info['ibs4_jam']) ? $data->info['ibs4_jam'] : '' }} WIB
        </td>

        <td style="vertical-align: top; width: 42mm;">Alergi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 42mm;">
          @if(isset($data->info['ibs4_alergi']) && $data->info['ibs4_alergi'] == 'Ada')
            {{ $data->info['ibs4_catatan_alergi'] ?? '' }}
          @else
            $data->info['ibs4_alergi']
          @endif
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 42mm;">Diagnosa</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 42mm;">
          {{ isset($data->info['ibs4_diagnosa']) ? $data->info['ibs4_diagnosa'] : '' }}
        </td>

        <td style="vertical-align: top; width: 42mm;">Mulai Puasa</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 42mm;">
          {{ isset($data->info['ibs4_jam_puasa']) ? $data->info['ibs4_jam_puasa'] : '' }} WIB
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 42mm;">Tindakan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 42mm;">
          {{ isset($data->info['ibs4_tindakan']) ? $data->info['ibs4_tindakan'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-top: 5mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="6">
          Pemeriksaan Tanda Vital
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Kesadaran</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_kesadaran']) ? $data->info['ibs4_kesadaran'] : '' }}
        </td>

        <td style="vertical-align: top; width: 45mm;">Spo2</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_spo2']) ? $data->info['ibs4_spo2'] : '' }} %
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">GCS</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          E : {{ isset($data->info['ibs4_gcs_e']) ? $data->info['ibs4_gcs_e'] : '' }}
          V : {{ isset($data->info['ibs4_gcs_v']) ? $data->info['ibs4_gcs_v'] : '' }}
          M : {{ isset($data->info['ibs4_gcs_m']) ? $data->info['ibs4_gcs_m'] : '' }}
        </td>

        <td style="vertical-align: top; width: 45mm;">Pernapasan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_pernapasan']) ? $data->info['ibs4_pernapasan'] : '' }} /Menit
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Tekanan Darah</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_sistole']) ? $data->info['ibs4_sistole'] : '' }} /
          {{ isset($data->info['ibs4_diastole']) ? $data->info['ibs4_diastole'] : '' }} mmHg
        </td>

        <td style="vertical-align: top; width: 45mm;">Suhu</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_suhu']) ? $data->info['ibs4_suhu'] : '' }}
          <b>C</b>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Nadi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_nadi']) ? $data->info['ibs4_nadi'] : '' }} /Menit
        </td>

        <td style="vertical-align: top; width: 45mm;">Berat Badan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_berat_badan']) ? $data->info['ibs4_berat_badan'] : '' }} Kg
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Skala Nyeri</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_assessment_nyeri']) ? $data->info['ibs4_assessment_nyeri'] : '' }}
        </td>

        <td style="vertical-align: top; width: 45mm;">Tinggi Badan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_tinggi_badan']) ? $data->info['ibs4_tinggi_badan'] : '' }}
          cm
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; text-align: center;" colspan="6">
          <img src="images/assesment_nyeri_5.png" alt="Skala Nyeri" style="width: 120mm;">
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; text-align: center;" colspan="6">
          <table>
            <tr>
              <td style="text-align: center; width: 30mm; font-size: 10px;">
              </td>
              <td style="text-align: center; width: 15mm; font-size: 10px;">
                Tidak Sakit
              </td>
              <td style="text-align: center; width: 20mm; font-size: 10px;">
                Nyeri Ringan
              </td>
              <td style="text-align: center; width: 30mm; font-size: 10px;">
                Nyeri Sedang
              </td>
              <td style="text-align: center; width: 25mm; font-size: 10px;">
                Nyeri Berat
              </td>
              <td style="text-align: center; width: 20mm; font-size: 10px;">
                Tak Tertahankan
              </td>
            </tr>
            <tr>
              <td style="text-align: center; width: 30mm;">
              </td>
              <td style="text-align: center; width: 15mm;">
                @if(($data->info['ibs4_assessment_nyeri'] ?? '') == 'Tidak Sakit')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @endif
              </td>
              <td style="text-align: center;">
                @if(($data->info['ibs4_assessment_nyeri'] ?? '') == 'Nyeri Ringan')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @endif
              </td>
              <td style="text-align: center;">
                @if(($data->info['ibs4_assessment_nyeri'] ?? '') == 'Nyeri Sedang')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @endif
              </td>
              <td style="text-align: center;">
                @if(($data->info['ibs4_assessment_nyeri'] ?? '') == 'Nyeri Berat')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @endif
              </td>
              <td>
                @if(($data->info['ibs4_assessment_nyeri'] ?? '') == 'Tak Tertahankan')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @endif
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-top: 5mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="6">
          Pemeriksaan Fisik
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm; padding-top: 2mm;"><u><b>Jantung</b></u></td>
        <td style="vertical-align: top; width: 02mm; text-align: center;"></td>
        <td style="vertical-align: top; width: 39mm;">

        </td>

        <td style="vertical-align: top; width: 45mm; padding-top: 2mm;"><u><b>Paru</b></u></td>
        <td style="vertical-align: top; width: 02mm; text-align: center;"></td>
        <td style="vertical-align: top; width: 39mm;">

        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Bising</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_jantung_bising']) ? getLainnyaText($data, 'ibs4_jantung_bising', 'ibs4_jantung_bising_lainnya', 'ada') : '' }}
        </td>

        <td style="vertical-align: top; width: 45mm;">Vesikuler</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_paru_vesikuler']) ? getLainnyaText($data, 'ibs4_paru_vesikuler', 'ibs4_paru_vesikuler_lainnya', 'ada') : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Gallop</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_jantung_gallop']) ? getLainnyaText($data, 'ibs4_jantung_gallop', 'ibs4_jantung_gallop_lainnya', 'ada') : '' }}
        </td>

        <td style="vertical-align: top; width: 45mm;">Wheezing</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_paru_wheezing']) ? getLainnyaText($data, 'ibs4_paru_wheezing', 'ibs4_paru_wheezing_lainnya', 'ada') : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm; padding-top: 2mm;"><u><b>Jalan Nafas</b></u></td>
        <td style="vertical-align: top; width: 02mm; text-align: center;"></td>
        <td style="vertical-align: top; width: 39mm;">

        </td>

        <td style="vertical-align: top; width: 45mm; padding-top: 2mm;"><u><b>Gigi</b></u></td>
        <td style="vertical-align: top; width: 02mm; text-align: center;"></td>
        <td style="vertical-align: top; width: 39mm;">

        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Jalan Napas</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_jalan_napas']) ? $data->info['ibs4_jalan_napas'] : '' }}
        </td>

        <td style="vertical-align: top; width: 45mm;">Gigi Palsu</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_gigi_palsu']) ? getLainnyaText($data, 'ibs4_gigi_palsu', 'ibs4_gigi_palsu_catatan', 'ada') : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Mallampati</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">

        </td>

        <td style="vertical-align: top; width: 45mm;">Ompong</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_ompong']) ? getLainnyaText($data, 'ibs4_ompong', 'ibs4_ompong_catatan', 'ada') : '' }}
        </td>
      </tr>
      <tr>
        <td colspan="6">
          <table>
            <tr>
              <td style="text-align: center; width: 30mm; font-size: 10px;">
              </td>
              <td style="text-align: center; width: 20mm; font-size: 10px;">
                <img src="images/mallampati_1.png" alt="Skala Nyeri" style="margin-bottom: 5mm; width: 20mm;">
              </td>
              <td style="text-align: center; width: 20mm; font-size: 10px;">
                <img src="images/mallampati_2.png" alt="Skala Nyeri" style="margin-bottom: 5mm; width: 20mm;">
              </td>
              <td style="text-align: center; width: 20mm; font-size: 10px;">
                <img src="images/mallampati_3.png" alt="Skala Nyeri" style="margin-bottom: 5mm; width: 20mm;">
              </td>
              <td style="text-align: center; width: 20mm; font-size: 10px;">
                <img src="images/mallampati_4.png" alt="Skala Nyeri" style="margin-bottom: 5mm; width: 20mm;">
              </td>
              <td style="text-align: center; width: 20mm; font-size: 10px;">
              </td>
            </tr>
            <tr>
              <td style="text-align: center; width: 30mm;">
              </td>
              <td style="text-align: center;">
                @if(($data->info['ibs4_mallampati'] ?? '') == 'mallampati_1')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 1
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 1
                @endif
              </td>
              <td style="text-align: center;">
                @if(($data->info['ibs4_mallampati'] ?? '') == 'mallampati_2')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 2
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 2
                @endif
              </td>
              <td style="text-align: center;">
                @if(($data->info['ibs4_mallampati'] ?? '') == 'mallampati_3')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 3
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 3
                @endif
              </td>
              <td style="text-align: center;">
                @if(($data->info['ibs4_mallampati'] ?? '') == 'mallampati_4')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 4
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 4
                @endif
              </td>
              <td>
                @if(($data->info['ibs4_mallampati'] ?? '') == 'mallampati_5')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;"> Tidak dapat dinilai
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;"> Tidak dapat dinilai
                @endif
              </td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm; padding-top: 2mm;"><u><b>Ekstremitas</b></u></td>
        <td style="vertical-align: top; width: 02mm; text-align: center;"></td>
        <td style="vertical-align: top; width: 39mm;">

        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Udem</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_udem']) ? getLainnyaText($data, 'ibs4_udem', 'ibs4_udem_catatan', 'ada') : '' }}
        </td>
      </tr>
       <tr>
        <td style="vertical-align: top; width: 45mm;">Akral Dingin</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_akral']) ? getLainnyaText($data, 'ibs4_akral', 'ibs4_akral_catatan', 'ada') : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-top: 5mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="6">
          Hasil Pemeriksaan Penunjang
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Laboratorium</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          Hb : {{ isset($data->info['ibs4_laboratorium_hb']) ? $data->info['ibs4_laboratorium_hb'] : '' }}
          <b>g/dL</b>
        </td>

        <td style="vertical-align: top; width: 45mm;">CT Scan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_ct_scan']) ? $data->info['ibs4_ct_scan'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;"></td>
        <td style="vertical-align: top; width: 02mm; text-align: center;"></td>
        <td style="vertical-align: top; width: 39mm;">
          Ht : {{ isset($data->info['ibs4_laboratorium_ht']) ? $data->info['ibs4_laboratorium_ht'] : '' }} %
        </td>

        <td style="vertical-align: top; width: 45mm;">Panoramic</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_panoramic']) ? $data->info['ibs4_panoramic'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;"></td>
        <td style="vertical-align: top; width: 02mm; text-align: center;"></td>
        <td style="vertical-align: top; width: 39mm;">
          Ur/Cr : {{ isset($data->info['ibs4_laboratorium_ur/cr']) ? $data->info['ibs4_laboratorium_ur/cr'] : '' }}
          <b>mg/dL</b>
        </td>

        <td style="vertical-align: top; width: 45mm;">Lain - lain</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_lain_lain']) ? $data->info['ibs4_lain_lain'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">EKG</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_ekg']) ? $data->info['ibs4_ekg'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Foto Rontgen</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_foto_rontgen']) ? $data->info['ibs4_foto_rontgen'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Keterangan Tambahan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_keterengan_tambahan']) ? $data->info['ibs4_keterengan_tambahan'] : '' }}
        </td>
      </tr>
       <tr>
        <td style="vertical-align: top; width: 45mm;">Status Fisik ASA</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs4_status_fisik_asa']) ? $data->info['ibs4_status_fisik_asa'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-top: 5mm;">
      <tr>
        <td style="vertical-align: top; width: 88mm; text-align: center; vertical-align: bottom;">
        </td>
        <td style="vertical-align: top; width: 88mm; text-align: center; vertical-align: bottom;">
          Semarang, {{ \Carbon\Carbon::parse($data->created_at)->locale('id')->translatedFormat('d F Y') }}<br>
          Dokter Spesialis Anestesi<br><br><br><br><br>
          @if(isset($data->dokter))
            <u><b>{{ $data->dokter->name ?? '' }}</b></u><br>
            @if(isset($data->dokter->sip_nomor))
              <span><b>SIP. {{ $data->dokter->sip_nomor }}</b></span>
            @endif
          @else
            <i style="color: red;">Dokter belum diisi</i>
          @endif
        </td>
      </tr>
    </table>
  <!-- end content page  -->

</page>
