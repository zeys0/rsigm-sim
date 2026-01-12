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
        LAPORAN TINDAKAN ANESTESI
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

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top; width: 45mm;">Tanggal</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_tanggal']) ?  \Carbon\Carbon::parse($data->info['ibs7_tanggal'])->locale('id')->translatedFormat('d F Y') : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Jenis Operasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_jenis_operasi']) ? $data->info['ibs7_jenis_operasi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Alergi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ getLainnyaText($data, 'ibs7_alergi', 'ibs7_alergi_lainnya', 'ada') }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="6">
          Tindakan Anestesi
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Jam Mulai</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_jam_mulai']) ? $data->info['ibs7_jam_mulai'] : '' }}
        </td>

        <td style="vertical-align: top; width: 45mm;">Diagnosa</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_diagnosa']) ? $data->info['ibs7_diagnosa'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Selesai</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_jam_selesai']) ? $data->info['ibs7_jam_selesai'] : '' }}
        </td>

        <td style="vertical-align: top; width: 45mm;">Tindakan Operasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_tindakan_operasi']) ? $data->info['ibs7_tindakan_operasi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Lama</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_lama']) ? $data->info['ibs7_lama'] . ' Menit' : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="3">
          Premedikasi
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Tanggal dan Jam</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          {{ (isset($data->info['ibs7_tanggal_premedikasi']) ? \Carbon\Carbon::parse($data->info['ibs7_tanggal_premedikasi'])->locale('id')->translatedFormat('d F Y') : '') . ', ' . (isset($data->info['ibs7_jam_premedikasi']) ? $data->info['ibs7_jam_premedikasi'] . ' WIB' : '') }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Obat Premedikasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          {{ isset($data->info['ibs7_obat_premedikasi']) ? $data->info['ibs7_obat_premedikasi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Oksigenasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          {{ isset($data->info['ibs7_oksigenasi']) ? $data->info['ibs7_oksigenasi'] . ' L/menit' : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="6">
          Data Dasar
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Kondisi Umum</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_kondisi_umum']) ? $data->info['ibs7_kondisi_umum'] : '' }}
        </td>

        <td style="vertical-align: top; width: 45mm;">Suhu</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_suhu']) ? $data->info['ibs7_suhu'] : '' }}
          @if(isset($data->info['ibs7_suhu']))
            <b>C</b>
          @endif
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">HB</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_hb']) ? $data->info['ibs7_hb'] : '' }}
          mg/dL
        </td>

        <td style="vertical-align: top; width: 45mm;">RR</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_rr']) ? $data->info['ibs7_rr'] : '' }}
          X/menit
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">HT</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_ht']) ? $data->info['ibs7_ht'] : '' }}
        </td>

        <td style="vertical-align: top; width: 45mm;">Golongan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_golongan_darah']) ? $data->info['ibs7_golongan_darah'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Tekanan Darah</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ (isset($data->info['ibs7_sistole']) ? $data->info['ibs7_sistole'] : '') . ' / ' . (isset($data->info['ibs7_diastole']) ? $data->info['ibs7_diastole'] : '') }}
          mmHg
        </td>

        <td style="vertical-align: top; width: 45mm;">Resus</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_rhesus']) ? $data->info['ibs7_rhesus'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Nadi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_nadi']) ? $data->info['ibs7_nadi'] : '' }}
          X/menit
        </td>

        <td style="vertical-align: top; width: 45mm;">ASA</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_asa']) ? $data->info['ibs7_asa'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Mallampati</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
        </td>
      </tr>
      <tr>
        <td colspan="4">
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
                @if(($data->info['ibs7_mallampati'] ?? '') == 'mallampati_1')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 1
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 1
                @endif
              </td>
              <td style="text-align: center;">
                @if(($data->info['ibs7_mallampati'] ?? '') == 'mallampati_2')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 2
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 2
                @endif
              </td>
              <td style="text-align: center;">
                @if(($data->info['ibs7_mallampati'] ?? '') == 'mallampati_3')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 3
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 3
                @endif
              </td>
              <td style="text-align: center;">
                @if(($data->info['ibs7_mallampati'] ?? '') == 'mallampati_4')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 4
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 4
                @endif
              </td>
              <td>
                @if(($data->info['ibs7_mallampati'] ?? '') == 'mallampati_5')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;"> Tidak dapat dinilai
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;"> Tidak dapat dinilai
                @endif
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="3">
          Teknik Anestesi
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Intravena</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          {{ isset($data->info['ibs7_intravena']) ? $data->info['ibs7_intravena'] : '' }}
        </td>
      </tr>

      @php
        function getUmumInhalasiText($inhalasi, $data) {
            switch(true) {
                case strpos(strtolower($inhalasi), 'lma') !== false:
                    return $inhalasi . ($data->info['ibs7_umum_inhalasi_lma_no'] ?? '');
                case strpos(strtolower($inhalasi), 'npa') !== false:
                    return $inhalasi . ($data->info['ibs7_umum_inhalasi_npa_no'] ?? '');
            }
        }
      @endphp

      <tr>
        <td style="vertical-align: top; width: 45mm;">Umum Inhalasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          Kendali dengan 
          {{ (isset($data->info['ibs7_umum_inhalasi']) ? getUmumInhalasiText($data->info['ibs7_umum_inhalasi'], $data) : '')  }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Posisi Pasien</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          {{ isset($data->info['ibs7_posisi_pasien']) ? $data->info['ibs7_posisi_pasien'] : '' }}
        </td>
      </tr>

      @php
        function getObatInhalasiText($obat, $data) {
            switch(strtolower($obat)) {
          case 'sevoflurane':
              return $obat . ' ' . ($data->info['ibs7_obat_inhalasi_maintenance_sevoflurane'] ?? '') . (isset($data->info['ibs7_obat_inhalasi_maintenance_sevoflurane']) ? '% V/V' : '');
          case 'o2':
              return $obat . ' ' . ($data->info['ibs7_obat_inhalasi_maintenance_o2'] ?? '') . (isset($data->info['ibs7_obat_inhalasi_maintenance_o2']) ? ' L' : '');
          case 'n2o':
             return $obat . ' ' . ($data->info['ibs7_obat_inhalasi_maintenance_n2o'] ?? '') . (isset($data->info['ibs7_obat_inhalasi_maintenance_n2o']) ? ' L' : '');
          case 'air':
              return $obat . ' ' . ($data->info['ibs7_obat_inhalasi_maintenance_air'] ?? '') . (isset($data->info['ibs7_obat_inhalasi_maintenance_air']) ? ' L' : '');
          default:
              return $obat;
            }
        }
      @endphp

      <tr>
        <td style="vertical-align: top; width: 45mm;">Obat Inhalasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          {{ isset($data->info['ibs7_obat_inhalasi_maintenance']) ? getObatInhalasiText($data->info['ibs7_obat_inhalasi_maintenance'], $data) : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Kompilasi Akut Anestesi dan Penanganan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          {{ isset($data->info['ibs7_komplikasi_akut_anestesi_dan_penanganan']) ? $data->info['ibs7_komplikasi_akut_anestesi_dan_penanganan'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="6">
          Infus
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Tangan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_tangan']) ? $data->info['ibs7_tangan'] : '' }}
        </td>

        <td style="vertical-align: top; width: 45mm;">Kaki</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_kaki']) ? $data->info['ibs7_kaki'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Lokasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_lokasi_tangan']) ? $data->info['ibs7_lokasi_tangan'] : '' }}
        </td>

        <td style="vertical-align: top; width: 45mm;">Lokasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_lokasi_kaki']) ? $data->info['ibs7_lokasi_kaki'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">CVC</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_cvc']) ? $data->info['ibs7_cvc'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="6">
          Cairan Masuk
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">RL</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_rl']) ? $data->info['ibs7_rl'] : '' }}
          ml
        </td>

        <td style="vertical-align: top; width: 45mm;">Urine</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_urine']) ? $data->info['ibs7_urine'] : '' }}
          ml
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">NaCl</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_nacl']) ? $data->info['ibs7_nacl'] : '' }}
          ml
        </td>

        <td style="vertical-align: top; width: 45mm;">Pendarahan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_pendarahan']) ? $data->info['ibs7_pendarahan'] : '' }}
          ml
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Koloid</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_koloid']) ? $data->info['ibs7_koloid'] : '' }}
          ml
        </td>

        @if(isset($data->info['ibs7_lainnya_keluar_text']))
          <td style="vertical-align: top; width: 45mm;">{{ isset($data->info['ibs7_lainnya_keluar_text']) ? $data->info['ibs7_lainnya_keluar_text'] : '' }}</td>
          <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
          <td style="vertical-align: top; width: 39mm;">
            {{ isset($data->info['ibs7_lainnya_keluar']) ? $data->info['ibs7_lainnya_keluar'] : '' }}
            ml
          </td>
        @endif
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Komponen Darah</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_komponen_darah']) ? $data->info['ibs7_komponen_darah'] : '' }}
          ml
        </td>

        <td style="vertical-align: top; width: 45mm;">Total</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_total']) ? $data->info['ibs7_total'] : '' }}
          ml
        </td>
      </tr>
      <tr>
        @if(isset($data->info['ibs7_lainnya_masuk_text']))
          <td style="vertical-align: top; width: 45mm;">{{ isset($data->info['ibs7_lainnya_masuk_text']) ? $data->info['ibs7_lainnya_masuk_text'] : '' }}</td>
          <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
          <td style="vertical-align: top; width: 39mm;">
            {{ isset($data->info['ibs7_lainnya_masuk']) ? $data->info['ibs7_lainnya_masuk'] : '' }}
            ml
          </td>
        @endif

        <td style="vertical-align: top; width: 45mm;">Balance Cairan +/- </td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs7_balance_cairan']) ? $data->info['ibs7_balance_cairan'] : '' }}
          ml
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-top: 5mm;">
      <tr>
        <td style="vertical-align: top; width: 88mm; text-align: center; vertical-align: bottom;">
          Dokter Spesialis Anestesi
          <br><br><br><br><br>
           @if(isset($dataDetail->dokter_anestesi) && $dataDetail->dokter_anestesi != null)
            <u><b>{{ $dataDetail->dokter_anestesi->name ?? '' }}</b></u><br>
            @if(isset($dataDetail->dokter_anestesi->sip_nomor))
              <span><b>SIP. {{ $dataDetail->dokter_anestesi->sip_nomor }}</b></span>
            @endif
          @else
            <i style="color: red;">Dokter belum diisi</i>
          @endif
        </td>

        <td style="vertical-align: top; width: 88mm; text-align: center; vertical-align: bottom;">
          Semarang, {{ \Carbon\Carbon::parse($data->created_at)->locale('id')->translatedFormat('d F Y') }}<br>
          Penata Anestesi
          <br><br><br><br><br>
          @if(isset($dataDetail->penata_anestesi) && $dataDetail->penata_anestesi != null)
            <u><b>{{ $dataDetail->penata_anestesi->name ?? '' }}</b></u><br>
            @if(isset($dataDetail->penata_anestesi->sip_nomor))
              <span><b>SIP. {{ $dataDetail->penata_anestesi->sip_nomor }}</b></span>
            @endif
          @else
            <i style="color: red;">Penata Anestesi belum diisi</i>
          @endif
        </td>
      </tr>
    </table>
  <!-- end content page  -->

</page>
