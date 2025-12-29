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
        RINGKASAN PULANG PASIEN (DISCHARGE SUMMARY)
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
        <td style="vertical-align: top; width: 70mm;">Nama Dokter</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_asisten_operator_1']) ? $data->info['lp_asisten_operator_1'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Tanggal Masuk</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_asisten_operator_2']) ? $data->info['lp_asisten_operator_2'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Tanggal keluar</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Ruang</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Riwayat Kesehatan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; padding: 2mm 0mm;" colspan="6">
          <u><b>Kondisi Umum Pasien Pulang</b></u>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 40mm;">Tekanan Darah</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($data->info['dokter_id']) ? $data->info['dokter_id'] : '' }}
        </td>
        <td style="vertical-align: top; width: 30mm;">Suhu</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($data->info['lp_dokter_anestesi']) ? $data->info['lp_dokter_anestesi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 40mm;">Denyut Jantung</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($data->info['lp_asisten_operator_1']) ? $data->info['lp_asisten_operator_1'] : '' }}
        </td>
        <td style="vertical-align: top; width: 30mm;">BB</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($data->info['lp_penata_anestesi']) ? $data->info['lp_penata_anestesi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 40mm;">Pernapasan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($data->info['lp_asisten_operator_2']) ? $data->info['lp_asisten_operator_2'] : '' }}
        </td>
        <td style="vertical-align: top; width: 30mm;">TB</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top; width: 70mm;">Pemeriksaan Diagnostik</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_asisten_operator_1']) ? $data->info['lp_asisten_operator_1'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Indikasi Dirawat</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_penata_anestesi']) ? $data->info['lp_penata_anestesi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Diagnosa Masuk</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_asisten_operator_2']) ? $data->info['lp_asisten_operator_2'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Komorbiditas Lain</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Prosedur Terapi dan Tindakan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Obat Yang Diberikan Selama Perawatan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_sirculer']) ? $data->info['lp_sirculer'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top; width: 70mm;">Keadaan Keluar</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_asisten_operator_1']) ? $data->info['lp_asisten_operator_1'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Cara Pulang</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_penata_anestesi']) ? $data->info['lp_penata_anestesi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Dirujuk Ke</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_asisten_operator_2']) ? $data->info['lp_asisten_operator_2'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;" colspan="3"><b>Instruksi Tindak Lanjut</b></td>
      </tr>
      <tr>
        <td style="vertical-align: top;" colspan="3"><b>Jadwal Kontrol</b></td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Nama Dokter</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_penata_anestesi']) ? $data->info['lp_penata_anestesi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Tanggal Masuk</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_asisten_operator_2']) ? $data->info['lp_asisten_operator_2'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Jam</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_penata_anestesi']) ? $data->info['lp_penata_anestesi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Poli Tujuan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_asisten_operator_2']) ? $data->info['lp_asisten_operator_2'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top; width: 70mm;">Edukasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          <table class="opt">
            <tr class="line">
              <td width="25%"><img class="ck" src="images/uncheck.png"> Diet</td>
              <td width="25%"><img class="ck" src="images/uncheck.png"> Ibadah</td>
              <td width="50%"><img class="ck" src="images/uncheck.png"> Perawatan Luka</td>
              <td width="50%"><img class="ck" src="images/check.png"> Penggunaan Alat</td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Rehabilitasi Medik Lainnya</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          {{ isset($data->info['lp_asisten_operator_2']) ? $data->info['lp_asisten_operator_2'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 70mm;">Disertakan Waktu Pulang</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 100mm;">
          <table class="opt">
            <tr class="line">
              <td width="25%"><img class="ck" src="images/uncheck.png"> Lab</td>
              <td width="25%"><img class="ck" src="images/uncheck.png"> Rontgen</td>
              <td width="50%"><img class="ck" src="images/uncheck.png"> jika diisi lainnya</td>
            </tr>
          </table>
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-top: 5mm;">
      <tr>
        <td style="vertical-align: top; width: 88mm; text-align: center; vertical-align: bottom;">
          <br><br>
          Pasien / Keluarga<br><br><br><br><br>
          <b>(................................................)</b><br>
          <span style="font-size: 9px;"><b>NAMA TERANG DAN TANDA TANGAN</b></span>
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
