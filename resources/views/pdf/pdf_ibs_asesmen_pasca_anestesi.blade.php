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
        ASESSMEN PASCA ANESTESI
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
        <td style="vertical-align: top; width: 45mm;">Ruang Tindakan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['ibs6_ruang_tindakan']) ? $data->info['ibs6_ruang_tindakan'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="3">
          Ruang Pemulihan
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 100mm;">Tanggal dan Jam Masuk</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 70mm;">
          {{ isset($data->info['ibs6_tanggal_masuk']) ? \Carbon\Carbon::parse($data->info['ibs6_tanggal_masuk'])->translatedFormat('d/m/Y') : '' }}
          ,
          {{ isset($data->info['ibs6_jam_masuk']) ? $data->info['ibs6_jam_masuk'] : '' }} WIB
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 100mm;">Tanggal dan Jam Keluar</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
       <td style="vertical-align: top; width: 70mm;">
          {{ isset($data->info['ibs6_tanggal_keluar']) ? \Carbon\Carbon::parse($data->info['ibs6_tanggal_keluar'])->translatedFormat('d/m/Y') : '' }}
          ,
          {{ isset($data->info['ibs6_jam_keluar']) ? $data->info['ibs6_jam_keluar'] : '' }} WIB
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 100mm;">Tindak Lanjut Perawatan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 70mm;">
          {{ isset($data->info['ibs6_tindak_lanjut_perawatan']) ? $data->info['ibs6_tindak_lanjut_perawatan'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 100mm;">Komplikasi dan Penanganan yang terjadi diruang pemulihan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 70mm;">
          {{ isset($data->info['ibs6_komplikasi_dan_penanganan']) ? $data->info['ibs6_komplikasi_dan_penanganan'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; width: 178mm; border-bottom: solid 1px black; padding: 2mm 0mm;">
          Log Pemantauan Status Fisiologi dan Skoring Pemulihan (Tiap 15 Menit)
        </td>
      </tr>
    </table>

    <table cellpadding="0" cellspacing="0" style="margin-bottom: 2mm; border-collapse:collapse;">
      <tr>
        <td style="vertical-align: top; text-align: center; font-weight: bold; width: 15mm; border: solid;">
          Jam
        </td>
        <td style="vertical-align: top; text-align: center; font-weight: bold; width: 15mm; border: solid;">
          Tekanan<br>
          Darah<br>
          (mmhg)
        </td>
        <td style="vertical-align: top; text-align: center; font-weight: bold; width: 15mm; border: solid;">
          Nadi<br>
          (X/menit)
        </td>
        <td style="vertical-align: top; text-align: center; font-weight: bold; width: 15mm; border: solid;">
          Frekuensi<br>
          Nafas<br>
          (X/menit)
        </td>
        <td style="vertical-align: top; text-align: center; font-weight: bold; width: 15mm; border: solid;">
          Saturasi<br>
          Oksigen<br>
          (%)
        </td>
        <td style="vertical-align: top; text-align: center; font-weight: bold; width: 15mm; border: solid;">
          Skala<br>
          Nyeri<br>
          (1-10)
        </td>
        <td style="vertical-align: top; text-align: center; font-weight: bold; width: 15mm; border: solid;">
          Skoring
        </td>
        <td style="vertical-align: top; text-align: center; font-weight: bold; width: 15mm; border: solid;">
          Skor
        </td>
        <td style="vertical-align: top; text-align: center; font-weight: bold; width: 40mm; border: solid;">
          Keterangan Obat Masuk (Nama, Dosis, Rute)
        </td>
      </tr>
      @foreach($data->logRekamMedisCppt->where('tipe', 'Fisiologi dan Skoring') as $cppt)
        @php
          $information = json_decode($cppt->information, true);
          if (is_array($information) && !empty($information['jam_fisiologi_skoring'])) {
            $rawTime = $information['jam_fisiologi_skoring'];
            try {
              $labels[] = \Carbon\Carbon::parse($rawTime)->format('H:i');
            } catch (\Exception $e) {
              $labels[] = $rawTime;
            }
          }
        @endphp
        <tr>
          <td style="vertical-align: top; text-align: center; width: 15mm; border: solid;">
            {{ $rawTime }}
          </td>
          <td style="vertical-align: top; text-align: center; width: 15mm; border: solid;">
            {{ isset($information['sistole']) ? (float)$information['sistole'] : '' }} /
            {{ isset($information['diastole']) ? (float)$information['diastole'] : '' }}
          </td>
          <td style="vertical-align: top; text-align: center; width: 15mm; border: solid;">
            {{ isset($information['nadi']) ? (float)$information['nadi'] : '' }}
          </td>
          <td style="vertical-align: top; text-align: center; width: 15mm; border: solid;">
            {{ isset($information['nafas']) ? (float)$information['nafas'] : '' }}
          </td>
          <td style="vertical-align: top; text-align: center; width: 15mm; border: solid;">
            {{ isset($information['oksigen']) ? (float)$information['oksigen'] : '' }}
          </td>
          <td style="vertical-align: top; text-align: center; width: 15mm; border: solid;">
            {{ isset($information['skala_nyeri']) ? (float)$information['skala_nyeri'] : '' }}
          </td>
          <td style="vertical-align: top; text-align: center; width: 15mm; border: solid;">
            {{ isset($information['skoring']) ? $information['skoring'] : '' }}
          </td>
          <td style="vertical-align: top; text-align: center; width: 15mm; border: solid;">
            {{ isset($information['nilai_skor']) ? (float)$information['nilai_skor'] : '' }}
          </td>
          <td style="vertical-align: top; width: 40mm; border: solid;">
            @if(isset($information['obat']) && is_array($information['obat']) && isset($information['dosis']) && is_array($information['dosis']) && isset($information['rute']) && is_array($information['rute']))
            <table cellpadding="0" cellspacing="0">
              @for($i = 0; $i < count($information['obat']); $i++)
                <tr>
                  <td style="vertical-align: top; width: 5mm;"> - </td>
                  <td style="vertical-align: top; width: 30mm;">
                    {{ $information['obat'][$i] ?? '' }},
                    {{ $information['dosis'][$i] ?? '' }},
                    {{ $information['rute'][$i] ?? '' }}<br>
                  </td>
                </tr>
              @endfor
            </table>
            @endif
          </td>
        </tr>
      @endforeach
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="3">
          Ruang Perawatan
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 60mm;">Perintah</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 110mm;">
          @if(isset($data->info['ibs6_perintah_makan_minum']) || isset($data->info['ibs6_tirah_baring']))
          <table cellpadding="1" cellspacing="0">
            @isset($data->info['ibs6_perintah_makan_minum'])  
              <tr>
                <td style="vertical-align: top; width: 5mm;"> - </td>
                <td style="vertical-align: top; width: 105mm;">Jika sadar penuh, Mual(-), Muntah(-), Boleh makan minum sedikit - sedikit.</td>
              </tr>
            @endisset

            @isset($data->info['ibs6_tirah_baring'])
              <tr>
                <td style="vertical-align: top; width: 5mm;"> - </td>
                <td style="vertical-align: top; width: 105mm;">Tirah baring dengan posisi kepala Head up 30-45 atau bantal tinggi selama 24 jam pasca anestesi</td>
              </tr>
            @endisset

            @isset($data->info['ibs6_oksigenasi'])
              <tr>
                <td style="vertical-align: top; width: 5mm;"> - </td>
                <td style="vertical-align: top; width: 105mm;">Oksigenasi {{ $data->info['ibs6_oksigenasi_value'] ?? '' }} L/Menit dengan nasal kanul / Face mask selama {{ $data->info['ibs6_oksigenasi_jam'] ?? '' }} Jam Pasca Operasi</td>
              </tr>
            @endisset
          </table>
          @endif
        </td>
      </tr>

      @php
        $mual_muntah_items = [];

        if (!empty($data->info)) {
          foreach ($data->info as $key => $value) {
            if (preg_match('/ibs6_mual_muntah_(\d+)_lainnya_1$/', $key, $matches)) {
              $index = (int) $matches[1];

              if (!isset($mual_muntah_items[$index])) {
                $mual_muntah_items[$index] = [];
              }
              $mual_muntah_items[$index]['lainnya'] = $value;
            }

            if (preg_match('/ibs6_mual_muntah_(\d+)_lainnya_1_value$/', $key, $matches)) {
              $index = (int) $matches[1];

              if (!isset($mual_muntah_items[$index])) {
                $mual_muntah_items[$index] = [];
              }
              $mual_muntah_items[$index]['value'] = $value;
            }
          }
        }
      @endphp

      <tr>
        <td style="vertical-align: top; width: 60mm;">Jika terdapat Mual / Muntah</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 110mm;">
          @if(isset($data->info['ibs6_mual_muntah_odansetron']))
            <table cellpadding="1" cellspacing="0">
              <tr>
                <td style="vertical-align: top; width: 5mm;"> - </td>
                <td style="vertical-align: top; width: 105mm;">
                  Odansetron :
                  {{ $data->info['ibs6_mual_muntah_odansetron_value'] . ' mg' ?? '' }}
                </td>
              </tr>
            </table>
          @endif
          @foreach ($mual_muntah_items as $item)
            <table cellpadding="1" cellspacing="0">
              <tr>
                <td style="vertical-align: top; width: 5mm;"> - </td>
                <td style="vertical-align: top; width: 105mm;">
                  {{ isset($item['lainnya']) ? $item['lainnya'] : '' }} : 
                  {{ (isset($item['value']) ? $item['value'] . ' mg' : '') }}
                </td>
              </tr>
            </table>
          @endforeach
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 60mm;">Cara Pemberian</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 110mm;">
          {{ isset($data->info['ibs6_cara_pemberian']) ? $data->info['ibs6_cara_pemberian'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 60mm;">Perintah lainnya</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 110mm;">
          {{ isset($data->info['ibs6_perintah_lainnya']) ? $data->info['ibs6_perintah_lainnya'] : 'Tidak ada' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 60mm; padding-top: 2mm;">Program Cairan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center; padding-top: 2mm;">:</td>
        <td style="vertical-align: top; width: 110mm; padding-top: 2mm;">
          {{ isset($data->info['ibs6_program_cairan']) ? $data->info['ibs6_program_cairan'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 60mm;">Program Analgetik</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 110mm;">
          {{ isset($data->info['ibs6_program_analgetik_select']) ? $data->info['ibs6_program_analgetik_select'] : '' }}
          {{ isset($data->info['ibs6_program_analgetik_text']) ? $data->info['ibs6_program_analgetik_text'] : '' }}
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
