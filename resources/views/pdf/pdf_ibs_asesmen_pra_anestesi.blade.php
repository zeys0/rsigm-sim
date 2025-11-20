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
          {{ isset($data->info['dokter_id']) ? $data->info['dokter_id'] : '' }}
        </td>
        <td style="vertical-align: top; width: 55mm;">Obat Kontra Indikasi Anestesi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['lp_dokter_anestesi']) ? $data->info['lp_dokter_anestesi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Kelompok Usia</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['lp_asisten_operator_1']) ? $data->info['lp_asisten_operator_1'] : '' }}
        </td>
        <td style="vertical-align: top; width: 55mm;">Riwayat Penyelahagunaan Obat</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['lp_penata_anestesi']) ? $data->info['lp_penata_anestesi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Riwayat Alergi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['lp_asisten_operator_2']) ? $data->info['lp_asisten_operator_2'] : '' }}
        </td>
        <td style="vertical-align: top; width: 55mm;">Riwayat Anestesi / Sedasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Riwayat Penyakit Penyerta</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['lp_asisten_operator_2']) ? $data->info['lp_asisten_operator_2'] : '' }}
        </td>
        <td style="vertical-align: top; width: 55mm;">Komplikasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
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
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['dokter_id']) ? $data->info['dokter_id'] : '' }}
        </td>
        <td style="vertical-align: top; width: 55mm;">Berat Badan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['lp_dokter_anestesi']) ? $data->info['lp_dokter_anestesi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">CGS</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['lp_asisten_operator_1']) ? $data->info['lp_asisten_operator_1'] : '' }}
        </td>
        <td style="vertical-align: top; width: 55mm;">Berat Badan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['lp_penata_anestesi']) ? $data->info['lp_penata_anestesi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Tekanan Darah</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['lp_asisten_operator_2']) ? $data->info['lp_asisten_operator_2'] : '' }}
        </td>
        <td style="vertical-align: top; width: 55mm;">Tekanan Darah</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Nadi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['lp_asisten_operator_2']) ? $data->info['lp_asisten_operator_2'] : '' }}
        </td>
        <td style="vertical-align: top; width: 55mm;">Suhu</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Skala Nyeri</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;" colspan="4">
          {{ isset($data->info['lp_asisten_operator_2']) ? $data->info['lp_asisten_operator_2'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; text-align: center;" colspan="6">
          <img src="images/assessment_nyeri.jpeg" alt="Skala Nyeri" style="margin-bottom: 5mm; width: 120mm;">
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
          {{ isset($data->info['lp_asisten_operator_1']) ? $data->info['lp_asisten_operator_1'] : '' }}
        </td>
        <td style="vertical-align: top; width: 55mm;">Vesikuler</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['lp_penata_anestesi']) ? $data->info['lp_penata_anestesi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Gallop</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 39mm;">
          {{ isset($data->info['lp_asisten_operator_2']) ? $data->info['lp_asisten_operator_2'] : '' }}
        </td>
        <td style="vertical-align: top; width: 55mm;">Ronki</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;"></td>
        <td style="vertical-align: top; width: 02mm; text-align: center;"></td>
        <td style="vertical-align: top; width: 39mm;"></td>
        <td style="vertical-align: top; width: 55mm;">Wheezing</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 27mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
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
          {{ isset($data->info['lp_asisten_operator_1']) ? $data->info['lp_asisten_operator_1'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Mallampati</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          <img src="images/mallampati_design_class_1.png" alt="Skala Nyeri" style="margin-bottom: 5mm; width: 20mm;">
          <img src="images/mallampati_design_class_2.png" alt="Skala Nyeri" style="margin-bottom: 5mm; width: 20mm;">
          <img src="images/mallampati_design_class_3.png" alt="Skala Nyeri" style="margin-bottom: 5mm; width: 20mm;">
          <img src="images/mallampati_design_class_4.png" alt="Skala Nyeri" style="margin-bottom: 5mm; width: 20mm;">
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Udem</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['lp_asisten_operator_2']) ? $data->info['lp_asisten_operator_2'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Akar Dingin</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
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
          {{ isset($data->info['lp_asisten_operator_1']) ? $data->info['lp_asisten_operator_1'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Ompong</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['lp_penata_anestesi']) ? $data->info['lp_penata_anestesi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Lain-lain</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['lp_asisten_operator_2']) ? $data->info['lp_asisten_operator_2'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">ASA</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Ditulis Oleh</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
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
          {{ isset($data->info['lp_asisten_operator_1']) ? $data->info['lp_asisten_operator_1'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Puasa</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['lp_penata_anestesi']) ? $data->info['lp_penata_anestesi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Kebutuhan Darah</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['lp_asisten_operator_2']) ? $data->info['lp_asisten_operator_2'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 45mm;">Rencana Perawatan Pasca Tindakan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 127mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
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
            <b>{{ $data->dokter->name ?? '' }}</b>
          @else
            <i style="color: red;">Dokter belum diisi</i>
          @endif
        </td>
      </tr>
    </table>
  <!-- end content page  -->

</page>
