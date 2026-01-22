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
        ASESMEN PRA ANESTESI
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

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top; width: 45mm;">Tanggal dan Jam</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs3_tanggal']) ?  \Carbon\Carbon::parse($data->info['ibs3_tanggal'])->locale('id')->translatedFormat('d F Y') : '' }},
          {{ isset($data->info['ibs3_jam']) ? $data->info['ibs3_jam'] : '' }}
        </td>
        <td style="vertical-align: top; width: 55mm;">Obat Kontra Indikasi Anestesi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          @if(isset($data->info['ibs3_obat_kontra_indikasi_anestasi_lainnya']) && $data->info['ibs3_obat_kontra_indikasi_anestasi'] == 'Ada')
            {{ $data->info['ibs3_obat_kontra_indikasi_anestasi_lainnya'] }}
          @else
            {{ isset($data->info['ibs3_obat_kontra_indikasi_anestasi']) ? $data->info['ibs3_obat_kontra_indikasi_anestasi'] : '' }}
          @endif
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Kelompok Usia</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs3_kelompok_usia']) ? $data->info['ibs3_kelompok_usia'] : '' }}
        </td>
        <td style="vertical-align: top; width: 55mm;">Riwayat Penyelahagunaan Obat</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          @if(isset($data->info['ibs3_riwayat_penyalahgunaan_obat_lainnya']) && $data->info['ibs3_riwayat_penyalahgunaan_obat'] == 'Ada')
            {{ $data->info['ibs3_riwayat_penyalahgunaan_obat_lainnya'] }}
          @else
            {{ isset($data->info['ibs3_riwayat_penyalahgunaan_obat']) ? $data->info['ibs3_riwayat_penyalahgunaan_obat'] : '' }}
          @endif
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Riwayat Alergi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          @if(isset($data->info['ibs3_riwayat_alergi_lainnya']) && $data->info['ibs3_riwayat_alergi'] == 'Ada')
            {{ $data->info['ibs3_riwayat_alergi_lainnya'] }}
          @else
            {{ isset($data->info['ibs3_riwayat_alergi']) ? $data->info['ibs3_riwayat_alergi'] : '' }}
          @endif
        </td>
        <td style="vertical-align: top; width: 55mm;">Riwayat Anestesi / Sedasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          @if(isset($data->info['ibs3_riwayat_anestasi_sedasi_lainnya']) && $data->info['ibs3_riwayat_anestasi_sedasi'] == 'Ada')
            {{ $data->info['ibs3_riwayat_anestasi_sedasi_lainnya'] }}
          @else
            {{ isset($data->info['ibs3_riwayat_anestasi_sedasi']) ? $data->info['ibs3_riwayat_anestasi_sedasi'] : '' }}
          @endif
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Riwayat Penyakit Penyerta</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          @if(($data->info['ibs3_riwayat_penyakit_penyerta_asma'] ?? '') == 'on')
            <div><img src="images/check.png" style="width: 15px; margin-right: 5px;">Asma</div>
          @else
            <div><img src="images/uncheck.png" style="width: 15px; margin-right: 5px;">Asma</div>
          @endif

          @if(($data->info['ibs3_riwayat_penyakit_penyerta_hipertensi'] ?? '') == 'on')
            <div><img src="images/check.png" style="width: 15px; margin-right: 5px;">Hipertensi</div>
          @else
            <div><img src="images/uncheck.png" style="width: 15px; margin-right: 5px;">Hipertensi</div>
          @endif

          @if(($data->info['ibs3_riwayat_penyakit_penyerta_dm'] ?? '') == 'on')
            <div><img src="images/check.png" style="width: 15px; margin-right: 5px;">DM</div>
          @else
            <div><img src="images/uncheck.png" style="width: 15px; margin-right: 5px;">DM</div>
          @endif

          @if(($data->info['ibs3_riwayat_penyakit_penyerta_ginjal'] ?? '') == 'on')
            <div><img src="images/check.png" style="width: 15px; margin-right: 5px;">Ginjal</div>
          @else
            <div><img src="images/uncheck.png" style="width: 15px; margin-right: 5px;">Ginjal</div>
          @endif

          @if(($data->info['ibs3_riwayat_penyakit_penyerta_jantung'] ?? '') == 'on')
            <div><img src="images/check.png" style="width: 15px; margin-right: 5px;">Jantung</div>
          @else
            <div><img src="images/uncheck.png" style="width: 15px; margin-right: 5px;">Jantung</div>
          @endif

          @if(($data->info['ibs3_riwayat_penyakit_penyerta_paru'] ?? '') == 'on')
            <div><img src="images/check.png" style="width: 15px; margin-right: 5px;">Paru</div>
          @else
            <div><img src="images/uncheck.png" style="width: 15px; margin-right: 5px;">Paru</div>
          @endif

          @if(($data->info['ibs3_riwayat_penyakit_penyerta_strock'] ?? '') == 'on')
            <div><img src="images/check.png" style="width: 15px; margin-right: 5px;">Strock</div>
          @else
            <div><img src="images/uncheck.png" style="width: 15px; margin-right: 5px;">Strock</div>
          @endif

          @if(!empty($data->info['ibs3_riwayat_penyakit_penyerta_lainnya_text']))
            @if(($data->info['ibs3_riwayat_penyakit_penyerta_lainnya'] ?? '') == 'on')
              <div><img src="images/check.png" style="width: 15px; margin-right: 5px;">Lainnya, {{ $data->info['ibs3_riwayat_penyakit_penyerta_lainnya_text'] ?? '' }}</div>
            @else
              <div><img src="images/uncheck.png" style="width: 15px; margin-right: 5px;">Lainnya, {{ $data->info['ibs3_riwayat_penyakit_penyerta_lainnya_text'] ?? '' }}</div>
            @endif
          @endif
        </td>
        <td style="vertical-align: top; width: 55mm;">Komplikasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          @if(isset($data->info['ibs3_komplikasi_lainnya']) && $data->info['ibs3_komplikasi'] == 'Ada')
            {{ $data->info['ibs3_komplikasi_lainnya'] }}
          @else
            {{ isset($data->info['ibs3_komplikasi']) ? $data->info['ibs3_komplikasi'] : '' }}
          @endif
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="6">
          Pemeriksaan Tanda Vital
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Kesadaran</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;" colspan="4">
          {{ isset($data->info['ibs3_kesadaran']) ? $data->info['ibs3_kesadaran'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">CGS</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          E: {{ isset($data->info['ibs3_gcs_e']) ? $data->info['ibs3_gcs_e'] : '' }},
          M: {{ isset($data->info['ibs3_gcs_m']) ? $data->info['ibs3_gcs_m'] : '' }},
          V: {{ isset($data->info['ibs3_gcs_v']) ? $data->info['ibs3_gcs_v'] : '' }}
        </td>
        <td style="vertical-align: top; width: 55mm;">Berat Badan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['ibs3_berat_badan']) ? $data->info['ibs3_berat_badan'] : '' }} kg
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Tekanan Darah</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs3_sistole']) ? $data->info['ibs3_sistole'] : '' }} / {{ isset($data->info['ibs3_diastole']) ? $data->info['ibs3_diastole'] : '' }} mmHg
        </td>
        <td style="vertical-align: top; width: 55mm;">Pernapasan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['ibs3_pernapasan']) ? $data->info['ibs3_pernapasan'] : '' }} /menit
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Nadi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs3_nadi']) ? $data->info['ibs3_nadi'] : '' }} /menit
        </td>
        <td style="vertical-align: top; width: 55mm;">Suhu</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['ibs3_suhu']) ? $data->info['ibs3_suhu'] : '' }} C
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Skala Nyeri</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;" colspan="4">
          {{ isset($data->info['ibs3_assessment_nyeri']) ? $data->info['ibs3_assessment_nyeri'] : '' }}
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
                @if(($data->info['ibs3_assessment_nyeri'] ?? '') == 'Tidak Sakit')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @endif
              </td>
              <td style="text-align: center;">
                @if(($data->info['ibs3_assessment_nyeri'] ?? '') == 'Nyeri Ringan')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @endif
              </td>
              <td style="text-align: center;">
                @if(($data->info['ibs3_assessment_nyeri'] ?? '') == 'Nyeri Sedang')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @endif
              </td>
              <td style="text-align: center;">
                @if(($data->info['ibs3_assessment_nyeri'] ?? '') == 'Nyeri Berat')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;">
                @endif
              </td>
              <td>
                @if(($data->info['ibs3_assessment_nyeri'] ?? '') == 'Tak Tertahankan')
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

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="6">
          Pemeriksaan Fisik
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top;" colspan="3"><b>Jantung</b></td>
        <td style="vertical-align: top;" colspan="3"><b>Paru</b></td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Bising</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs3_jantung_bising']) ? $data->info['ibs3_jantung_bising'] : '' }}
          ,
          @if(isset($data->info['ibs3_jantung_bising_lainnya']) && $data->info['ibs3_jantung_bising'] == 'Ada')
            {{ $data->info['ibs3_jantung_bising_lainnya'] }}
          @endif
        </td>
        <td style="vertical-align: top; width: 55mm;">Vesikuler</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['ibs3_paru_vesikuler']) ? $data->info['ibs3_paru_vesikuler'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Gallop</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs3_jantung_gallop']) ? $data->info['ibs3_jantung_gallop'] : '' }}
          ,
          @if(isset($data->info['ibs3_jantung_gallop_lainnya']) && $data->info['ibs3_jantung_gallop'] == 'Ada')
            {{ $data->info['ibs3_jantung_gallop_lainnya'] }}
          @endif
        </td>
        <td style="vertical-align: top; width: 55mm;">Ronki</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['ibs3_paru_ronki']) ? $data->info['ibs3_paru_ronki'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;"></td>
        <td style="vertical-align: top; width: 02mm; text-align: center;"></td>
        <td style="vertical-align: top; width: 39mm;"></td>
        <td style="vertical-align: top; width: 55mm;">Wheezing</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['ibs3_paru_wheezing']) ? $data->info['ibs3_paru_wheezing'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="3">
          Jalan Nafas
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Jalan Napas</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['ibs3_jalan_napas']) ? $data->info['ibs3_jalan_napas'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Mallampati</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
        </td>
      </tr>
      <tr>
        <td colspan="3">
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
                @if(($data->info['ibs3_mallampati'] ?? '') == 'mallampati_1')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 1
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 1
                @endif
              </td>
              <td style="text-align: center;">
                @if(($data->info['ibs3_mallampati'] ?? '') == 'mallampati_2')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 2
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 2
                @endif
              </td>
              <td style="text-align: center;">
                @if(($data->info['ibs3_mallampati'] ?? '') == 'mallampati_3')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 3
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 3
                @endif
              </td>
              <td style="text-align: center;">
                @if(($data->info['ibs3_mallampati'] ?? '') == 'mallampati_4')
                  <img src="images/radio-check.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 4
                @else
                  <img src="images/radio-uncheck.png" style="width: 15px; margin: 2px 5px 0px 0px;"> 4
                @endif
              </td>
              <td>
                @if(($data->info['ibs3_mallampati'] ?? '') == 'mallampati_5')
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
        <td style="vertical-align: top; width: 45mm;">Udem</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['ibs3_udem']) ? $data->info['ibs3_udem'] : '' }}
          ,
          @if(isset($data->info['ibs3_catatan_udem']) && $data->info['ibs3_udem'] == 'Ada')
            {{ $data->info['ibs3_catatan_udem'] }}
          @endif
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Akar Dingin</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['ibs3_akral_dingin']) ? $data->info['ibs3_akral_dingin'] : '' }}
          ,
          @if(isset($data->info['ibs3_catatan_akral_dingin']) && $data->info['ibs3_akral_dingin'] == 'Ada')
            {{ $data->info['ibs3_catatan_akral_dingin'] }}
          @endif
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="3">
          Gigi
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Gigi Palsu</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['ibs3_gigi_palsu']) ? $data->info['ibs3_gigi_palsu'] : '' }}
          ,
          @if(isset($data->info['ibs3_catatan_gigi_palsu']) && $data->info['ibs3_gigi_palsu'] == 'Ada')
            {{ $data->info['ibs3_catatan_gigi_palsu'] }}
          @endif
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Ompong</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['ibs3_ompong']) ? $data->info['ibs3_ompong'] : '' }}
          ,
          @if(isset($data->info['ibs3_catatan_ompong']) && $data->info['ibs3_ompong'] == 'Ada')
            {{ $data->info['ibs3_catatan_ompong'] }}
          @endif
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Lain-lain</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['ibs3_lain_lain']) ? $data->info['ibs3_lain_lain'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">ASA</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['ibs3_asa']) ? $data->info['ibs3_asa'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Ditulis Oleh</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ '~' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="3">
          Rencana Tindakan Anestesi
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Umum</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          @if(($data->info['ibs3_umum_intubasi'] ?? '') == 'on')
            <div><img src="images/check.png" style="width: 15px; margin-right: 5px;">Intubasi</div>
          @else
            <div><img src="images/uncheck.png" style="width: 15px; margin-right: 5px;">Intubasi</div>
          @endif

          @if(($data->info['ibs3_umum_lma'] ?? '') == 'on')
            <div><img src="images/check.png" style="width: 15px; margin-right: 5px;">LMA</div>
          @else
            <div><img src="images/uncheck.png" style="width: 15px; margin-right: 5px;">LMA</div>
          @endif

          @if(($data->info['ibs3_umum_tiva'] ?? '') == 'on')
            <div><img src="images/check.png" style="width: 15px; margin-right: 5px;">TIVA</div>
          @else
            <div><img src="images/uncheck.png" style="width: 15px; margin-right: 5px;">TIVA</div>
          @endif
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Puasa</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['ibs3_mulai_puasa']) ? $data->info['ibs3_mulai_puasa'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Kebutuhan Darah</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['ibs3_kebutuhan_darah']) ? $data->info['ibs3_kebutuhan_darah'] : '' }}
          ,
          @if(isset($data->info['ibs3_kebutuhan_darah']) && $data->info['ibs3_kebutuhan_darah'] == 'Ada')
            {{ $data->info['ibs3_catatan_kebutuhan_darah'] }}
          @endif
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Rencana Perawatan Pasca Tindakan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['ibs3_rencana_perawatan_pasca_tindakan']) ? $data->info['ibs3_rencana_perawatan_pasca_tindakan'] : '' }}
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
