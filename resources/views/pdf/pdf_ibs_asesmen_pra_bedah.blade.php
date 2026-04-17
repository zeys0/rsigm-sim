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
        ASESMEN PRA BEDAH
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
        <td style="vertical-align: top; width: 75mm;">Tanggal dan Jam Asesmen</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['apb_tanggal_asesmen']) ?  \Carbon\Carbon::parse($data->info['apb_tanggal_asesmen'])->locale('id')->translatedFormat('d F Y') : '' }},
          {{ isset($data->info['apb_jam_asesmen']) ? $data->info['apb_jam_asesmen'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Data Subjektif</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['apb_data_subjektif']) ? $data->info['apb_data_subjektif'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Data Objektif</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['apb_data_objektif']) ? $data->info['apb_data_objektif'] : '' }}
        </td>
      </tr>
    </table>
    <table cellpadding="1" cellspacing="2">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm; width: 180mm;">
          PENANDAAN LOKASI OPERASI (SITE MARKETING)
        </td>
      </tr>
    </table>

    <table>
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm; width: 180mm;">
          ODONTOGRAM
        </td>
      </tr>
    </table>
    @if (!empty($data->odontogramImage))
      <img src="{{ $data->odontogramImage }}" alt="Odontogram Image" style="display: block; width: 150mm; margin: 5mm 0mm -35mm 30mm;">
    @else
      <img src="images/odontogram_pdf.png" alt="Odontogram Image" style="display: block; width: 130mm; margin: 5mm 0mm 0mm 20mm;">
    @endif

    <!-- Jika ada data ondontogram -->
    @if($data->odontogram != null)
      <table cellpadding="1" cellspacing="2">
        <tr>
          <th>Posisi Gigi</th>
          <th>Diagnosa</th>
          <th>Terapi</th>
        </tr>
          @foreach($data->odontogram->odontogram_detail as $dataOdontogram1)
            <tr>
              <td style="width: 45mm; vertical-align: top;">
                {{ $dataOdontogram1->posisi_gigi }}
              </td>
              <td style="width: 64mm; vertical-align: top;">
                {{ $dataOdontogram1->diagnosa }}
              </td>
              <td style="width: 64mm; vertical-align: top;">
                @if ($dataOdontogram1->tindakan != null)
                  {{ $dataOdontogram1->tindakan }}
                @else
                  ~
                @endif
              </td>
            </tr>
          @endforeach
      </table>
    @endif

    <table cellpadding="1" cellspacing="2">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm; width: 180mm;">
          PETA MUKOSA
        </td>
      </tr>
    </table>
    @if (!empty($data->mukosaImage))
      <img src="{{ $data->mukosaImage }}" alt="Mukosa Image" style="display: block; width: 100mm; margin: 5mm 0mm 0mm 30mm;">
    @else
      <img src="images/mukosa_pdf.png" alt="Mukosa Image" style="display: block; width: 100mm; margin: 5mm 0mm 0mm 30mm;">
    @endif

    <!-- Jika ada data mukosa -->
    @if($data->mukosa != null)
      <table cellpadding="1" cellspacing="2">
        <tr>
          <th>Nomor</th>
          <th>Keterangan</th>
        </tr>
        @foreach($data->mukosa->odontogram_detail as $dataOdontogram1)
          <tr>
            <td style="width: 30mm; vertical-align: top;">
              {{ $dataOdontogram1->posisi_gigi }}
            </td>
            <td style="width: 145mm; vertical-align: top;">
              @if ($dataOdontogram1->keterangan_odontogram_detail != null)
                {{ $dataOdontogram1->keterangan_odontogram_detail }}
              @else
                ~
              @endif
            </td>
          </tr>
        @endforeach
      </table>
    @endif

    <table cellpadding="1" cellspacing="2">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="3">
          MAXILLOFACIAL
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; text-align: center;" colspan="3">
          @if (!empty($data->maxillofacialImage))
            <img src="{{ $data->maxillofacialImage }}" alt="Maxillofacial Image" style="margin-bottom: 5mm; width: 150mm;">
          @else
            <img src="images/maxillofacial.png" alt="Maxillofacial Image" style="margin-bottom: 5mm; width: 125mm;">
          @endif
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;" colspan="3">
          HEAD AND NECK
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; text-align: center;" colspan="3">
          @if (!empty($data->headNeckImage))
            <img src="{{ $data->headNeckImage }}" alt="Maxillofacial Image" style="margin-bottom: 5mm; width: 150mm;">
          @else
            <img src="images/head-and-neck.png" alt="Maxillofacial Image" style="margin-bottom: 5mm; width: 125mm;">
          @endif
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Catatan</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['apb_catatan']) ? $data->info['apb_catatan'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Diagnosa Pre Operasi</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['apb_diagnosa_pre_operasi']) ? $data->info['apb_diagnosa_pre_operasi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Rencanan Tindakan Operasi</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['apb_rencana_tindakan_operasi']) ? $data->info['apb_rencana_tindakan_operasi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm; height: 3mm;">Tanggal Rencana Operasi</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['apb_tanggal_rencana_operasi']) ? \Carbon\Carbon::parse($data->info['apb_tanggal_rencana_operasi'])->locale('id')->translatedFormat('d F Y') : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Estimasi Lama Operasi</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;"></td>
        <td style="vertical-align: top; width: 95mm;"></td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Mulai</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['apb_jam_mulai']) ? $data->info['apb_jam_mulai'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Selesai</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['apb_jam_selesai']) ? $data->info['apb_jam_selesai'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Lama</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['apb_lama']) ? $data->info['apb_lama'] . ' menit' : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 75mm;">Ruang Operasi</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          @if(isset($data->info['apb_ruang_operasi']))
            {{ $data->info['apb_ruang_operasi'] }}
            @if($data->info['apb_ruang_operasi'] == 'Lainnya')
              , {{ isset($data->info['apb_ruang_operasi_lainnya']) ? $data->info['apb_ruang_operasi_lainnya'] : '' }}
            @endif
          @endif
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-top: 5mm;">
      <tr>
        <td style="vertical-align: top; width: 88mm; text-align: center; vertical-align: bottom;">
        </td>
        <td style="vertical-align: top; width: 88mm; text-align: center; vertical-align: bottom;">
          Semarang, {{ \Carbon\Carbon::parse($data->created_at)->locale('id')->translatedFormat('d F Y') }}<br>
          Dokter<br><br><br><br><br>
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
