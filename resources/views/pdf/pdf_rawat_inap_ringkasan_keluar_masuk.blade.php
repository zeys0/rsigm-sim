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
        RINGKASAN RIWAYAT MASUK DAN KELUAR RS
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
        <td style="vertical-align: top; width: 80mm;">Nama Keluarga Terdekat / Penanggung Biaya</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 90mm;">
          {{ isset($data->info['rw2_nama_keluarga_penanggung']) ? $data->info['rw2_nama_keluarga_penanggung'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 80mm;">Hubungan dengan pasien</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 90mm;">
          {{ isset($data->info['rw2_hubungan_dengan_pasien']) ? $data->info['rw2_hubungan_dengan_pasien'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 80mm;">KTP</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 90mm;">
          {{ isset($data->info['rw2_nomor_ktp']) ? $data->info['rw2_nomor_ktp'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 80mm;">No. Telp. Hp/ Email</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 90mm;">
          {{ isset($data->info['rw2_no_telp_atau_email']) ? $data->info['rw2_no_telp_atau_email'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; padding: 2mm 0mm;" colspan="6">
          <u><b>Informasi Masuk dan Keluar Pasien Rawat Inap</b></u>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 35mm;">Tanggal Masuk</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($data->info['rw2_tanggal_masuk']) ? \Carbon\Carbon::parse($data->info['rw2_tanggal_masuk'])->locale('id')->translatedFormat('d F Y') : '-'}}
        </td>
        <td style="vertical-align: top; width: 35mm;">Tanggal Keluar</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($data->info['rw2_tanggal_keluar']) ? \Carbon\Carbon::parse($data->info['rw2_tanggal_keluar'])->locale('id')->translatedFormat('d F Y') : '-'}}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 35mm;">Jam Masuk</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 35mm;">
          {{ isset($data->info['rw2_jam_masuk']) ? $data->info['rw2_jam_masuk'] : '' }}
        </td>
        <td style="vertical-align: top; width: 35mm;">Jam Keluar</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 35mm;">
          {{ isset($data->info['rw2_jam_keluar']) ? $data->info['rw2_jam_keluar'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top; width: 50mm;">Cara Masuk RS / Dikirim Oleh</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 30mm;" colspan="4">
          {{ isset($data->info['rw2_cara_masuk_rs']) ? $data->info['rw2_cara_masuk_rs'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 30mm;">Ditanggung Oleh</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 30mm;">
          {{ isset($data->info['rw2_ditanggung_oleh']) ? $data->info['rw2_ditanggung_oleh'] : '' }}
          @if(isset($data->info['rw2_ditanggung_oleh_asuransi']) && $data->info['rw2_ditanggung_oleh'] == 'Asuransi')
            , {{ $data->info['rw2_ditanggung_oleh_asuransi'] }}
          @endif
        </td>
        <td style="vertical-align: top; width: 50mm;">Ruang Dirawat</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 30mm;">
          {{ isset($dataDetail->nama_kamar) ? $dataDetail->nama_kamar : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 50mm;">Lama Dirawat (Hari)</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 30mm;">
          {{ isset($data->info['rw2_lama_dirawat']) ? $data->info['rw2_lama_dirawat'] : '' }} Hari
        </td>
        <td style="vertical-align: top; width: 50mm;">Kelas</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 30mm;">
          {{ isset($dataDetail->nama_kelas) ? $dataDetail->nama_kelas : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 50mm;">Diagnosa Masuk</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 30mm;">
          {{ isset($data->info['rw2_riwayat_diagnosa_masuk']) ? $data->info['rw2_riwayat_diagnosa_masuk'] : '' }}
        </td>
        <td style="vertical-align: top; width: 50mm;">Keadaan Keluar Rumah Sakit</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 30mm;">
          {{ isset($data->info['rw2_riwayat_keadaan_keluar']) ? $data->info['rw2_riwayat_keadaan_keluar'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 50mm;">Cara Penerimaan Melalui</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 30mm;">
          {{ isset($data->info['rw2_cara_penerimaan']) ? $data->info['rw2_cara_penerimaan'] : '' }}
        </td>
        <td style="vertical-align: top; width: 50mm;">Cara Keluar Rumah Sakit</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 30mm;">
          {{ isset($data->info['rw2_cara_pulang']) ? $data->info['rw2_cara_pulang'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-top: 5mm;">
      <tr>
        <td style="vertical-align: top; width: 58mm; text-align: center; vertical-align: bottom;">
          Dokter yang menerima <br>/ memeriksa<br><br><br>
          @if(isset($dataDetail->rw2_dokter_penerima_name) || $dataDetail->rw2_dokter_penerima_name != '')
            <u><b>{{ $dataDetail->rw2_dokter_penerima_name ?? '' }}</b></u><br>
            <span><b>SIP. {{ $dataDetail->rw2_dokter_penerima_sip ?? '' }}</b></span>
          @else
            <i style="color: red;">Dokter belum diisi</i>
          @endif
        </td>
        <td style="vertical-align: top; width: 58mm; text-align: center; vertical-align: bottom;">
          Setuju untuk dirawat<br>
          (nama & tanda tangan pasien / wakilnya)<br><br><br>
          <b>(................................................)</b>
        </td>
        <td style="vertical-align: top; width: 58mm; text-align: center; vertical-align: bottom;">
          Petugas IGD / Poli<br><br><br>
          @if(isset($dataDetail->rw2_petugas_igd_name) || $dataDetail->rw2_petugas_igd_name != '')
            <u><b>{{ $dataDetail->rw2_petugas_igd_name ?? '' }}</b></u><br>
            <span><b>SIP. {{ $dataDetail->rw2_petugas_igd_sip ?? '' }}</b></span>
          @else
            <i style="color: red;">Dokter belum diisi</i>
          @endif
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm; margin-top: 5mm;">
      <tr>
        <td style="vertical-align: top; width: 50mm;">Diagnosa Utama</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          {{ isset($data->info['rw2_diagnosa_utama']) ? $data->info['rw2_diagnosa_utama'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 50mm;">Diagnosa Komplikasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          {{ isset($data->info['rw2_diagnosa_komplikasi']) ? $data->info['rw2_diagnosa_komplikasi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 50mm;">Diagnosa Sekunder</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          {{ isset($data->info['rw2_diagnosa_sekunder']) ? $data->info['rw2_diagnosa_sekunder'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 50mm;">Penyebab Luar Cidera</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          {{ isset($data->info['rw2_penyebab_luar_cedera']) ? $data->info['rw2_penyebab_luar_cedera'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 50mm;">Sebab Kematian</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          {{ isset($data->info['rw2_sebab_kematian']) ? $data->info['rw2_sebab_kematian'] : '' }}
        </td>
      </tr>
    </table>
    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; padding: 2mm 0mm;" colspan="6">
          <u><b>Operasi</b></u>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 50mm;">Operasi / Tindakan I</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 30mm;">
          {{ isset($data->info['rw2_operasi_1']) ? $data->info['rw2_operasi_1'] : '' }}
        </td>
        <td style="vertical-align: top; width: 50mm;">Operasi / Tindakan II</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 30mm;">
          {{ isset($data->info['rw2_operasi_2']) ? $data->info['rw2_operasi_2'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 50mm;">Tanggal Operasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 30mm;">
          {{ isset($data->info['rw2_tanggal_operasi_1']) ? \Carbon\Carbon::parse($data->info['rw2_tanggal_operasi_1'])->locale('id')->translatedFormat('d F Y') : '-'}}
        </td>
        <td style="vertical-align: top; width: 50mm;">Tanggal Operasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 30mm;">
          {{ isset($data->info['rw2_tanggal_operasi_2']) ? \Carbon\Carbon::parse($data->info['rw2_tanggal_operasi_2'])->locale('id')->translatedFormat('d F Y') : '-'}}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top; width: 50mm;">Infeksi Nosokomial</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          {{ isset($data->info['rw2_infeksi_nosokomial']) ? $data->info['rw2_infeksi_nosokomial'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 50mm;">Schizopherenia</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          {{ isset($data->info['rw2_schizophrenia']) ? $data->info['rw2_schizophrenia'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 50mm;">Penyakit Menular</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          {{ isset($data->info['rw2_penyakit_menular']) ? $data->info['rw2_penyakit_menular'] : '' }}
          @if(isset($data->info['rw2_penyakit_menular']) && $data->info['rw2_penyakit_menular'] == 'Ada')
            , {{ isset($data->info['rw2_penyakit_menular_ada']) ? $data->info['rw2_penyakit_menular_ada'] : '' }}
          @endif
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 50mm;">Alergi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 125mm;">
          {{ isset($data->info['rw2_alergi']) ? $data->info['rw2_alergi'] : '' }}
          @if(isset($data->info['rw2_alergi']) && $data->info['rw2_alergi'] == 'Ada')
            , {{ isset($data->info['rw2_alergi_ada']) ? $data->info['rw2_alergi_ada'] : '' }}
          @endif
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-top: 5mm;">
      <tr>
        <td style="vertical-align: top; width: 88mm; text-align: center; vertical-align: bottom;">
          Perawat ruangan yang menerima<br><br><br>
          @if(isset($dataDetail->rw2_perawat_name) || $dataDetail->rw2_perawat_name != '')
            <u><b>{{ $dataDetail->rw2_perawat_name ?? '' }}</b></u><br>
            <span><b>SIP. {{ $dataDetail->rw2_perawat_sip }}</b></span>
          @else
            <i style="color: red;">Dokter belum diisi</i>
          @endif
        </td>
        <td style="vertical-align: top; width: 88mm; text-align: center; vertical-align: bottom;">
          Dokter yang merawat<br><br><br>
          @if(isset($dataDetail->rw2_dokter_perawat_name) || $dataDetail->rw2_dokter_perawat_name != '')
            <u><b>{{ $dataDetail->rw2_dokter_perawat_name ?? '' }}</b></u><br>
            <span><b>SIP. {{ $dataDetail->rw2_dokter_perawat_sip }}</b></span>
          @else
            <i style="color: red;">Dokter belum diisi</i>
          @endif
        </td>
      </tr>
    </table>
  <!-- end content page  -->

</page>
