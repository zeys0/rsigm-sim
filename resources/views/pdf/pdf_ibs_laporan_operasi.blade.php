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
        LAPORAN OPERASI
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

    <table cellpadding="0" cellspacing="0" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top; width: 38mm;">Dokter Operator</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($dataDetail->dokter_operator_name) ? $dataDetail->dokter_operator_name : '' }}
        </td>
        <td style="vertical-align: top; width: 38mm;">Dokter Anestesi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($dataDetail->dokter_anestesi_name) ? $dataDetail->dokter_anestesi_name : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 38mm;">Asisten Operator</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($dataDetail->asisten_operator_1_name) ? $dataDetail->asisten_operator_1_name : '' }}
        </td>
        <td style="vertical-align: top; width: 38mm;">Penata Anestesi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($dataDetail->penata_anestesi_name) ? $dataDetail->penata_anestesi_name : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 38mm;">Asisten Operator</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($dataDetail->asisten_operator_2_name) ? $dataDetail->asisten_operator_2_name : '' }}
        </td>
        <td style="vertical-align: top; width: 38mm;">Sirculer</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($dataDetail->sirculer_name) ? $dataDetail->sirculer_name : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 38mm;">Perawat Scrub</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;" colspan="4">
          {{ isset($dataDetail->perawat_scrub_name) ? $dataDetail->perawat_scrub_name : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="0" cellspacing="0" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top; width: 46mm;">Rencana Tindakan Operasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 50mm;">
          {{ isset($data->info['lp_rencana_tindakan_operasi']) ? $data->info['lp_rencana_tindakan_operasi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 46mm;">Diagnosa Pre Operasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 50mm;">
          {{ isset($data->info['lp_diagnosa_pre_operasi']) ? $data->info['lp_diagnosa_pre_operasi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 46mm;">Tindakan Operasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 50mm;">
          {{ isset($data->info['lp_tindakan_operasi']) ? $data->info['lp_tindakan_operasi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 46mm;">Diagnosa Post Operasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 50mm;">
          {{ isset($data->info['lp_diagnosa_post_operasi']) ? $data->info['lp_diagnosa_post_operasi'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top; width: 38mm;">Jenis Operasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($data->info['lp_jenis_operasi']) ? $data->info['lp_jenis_operasi'] : '' }}
        </td>
        <td style="vertical-align: top; width: 38mm;">Ruang Tindakan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($data->info['lp_ruang_tindakan']) ? $data->info['lp_ruang_tindakan'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 38mm;">Jenis Anestesi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;" colspan="4">
          {{ isset($data->info['lp_jenis_anestesi']) ? $data->info['lp_jenis_anestesi'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top; width: 38mm;">Tanggal Operasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($data->info['lp_tanggal_operasi']) ?  \Carbon\Carbon::parse($data->info['lp_tanggal_operasi'])->locale('id')->translatedFormat('d F Y') : '' }}
        </td>
        <td style="vertical-align: top; width: 38mm;">Jam Operasi Selesai</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($data->info['lp_jam_selesai']) ? $data->info['lp_jam_selesai'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 38mm;">Jam Operasi Dimulai</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($data->info['lp_jam_mulai']) ? $data->info['lp_jam_mulai'] : '' }}
        </td>
        <td style="vertical-align: top; width: 38mm;">Lama Tindakan (Menit)</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 45mm;">
          {{ isset($data->info['lp_lama']) ? $data->info['lp_lama'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="0" cellspacing="0" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top; width: 46mm;">Spesimen yang diambil</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 50mm;">
          {{ isset($data->info['lp_spesimen_yang_diambil']) ? $data->info['lp_spesimen_yang_diambil'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 46mm;">Spesimen dikirim ke</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 50mm;">
          {{ isset($data->info['lp_spesimen_dikirim_ke']) ? $data->info['lp_spesimen_dikirim_ke'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 46mm;">No. Reg / Stiker Impan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 50mm;">
          {{ isset($data->info['lp_no_reg']) ? $data->info['lp_no_reg'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm; width: 176mm;">
          PENANDAAN LOKASI OPERASI (SITE MARKETING)
        </td>
      </tr>
    </table>

    <!-- Jika ada data ondontogram -->
    @if($data->odontogram != null)
      <table>
        <tr>
          <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm; width: 176mm;">
            ODONTOGRAM
          </td>
        </tr>
      </table>
      @if (!empty($data->odontogramImage))
        <img src="{{ $data->odontogramImage }}" alt="Odontogram Image" style="display: block; width: 150mm; margin: 5mm 0mm -35mm 30mm;">
      @endif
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

    <!-- Jika ada data mukosa -->
    @if($data->mukosa != null)
      <table cellpadding="1" cellspacing="2">
        <tr>
          <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm; width: 176mm;">
            PETA MUKOSA
          </td>
        </tr>
      </table>
      @if (!empty($data->mukosaImage))
        <img src="{{ $data->mukosaImage }}" alt="Mukosa Image" style="display: block; width: 100mm; margin: 5mm 0mm 0mm 30mm;">
      @endif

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

    <table>
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm; width: 176mm;">
          MAXILLOFACIAL
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; text-align: center;">
          @if (!empty($data->maxillofacialImage))
            <img src="{{ $data->maxillofacialImage }}" alt="Maxillofacial Image" style="margin-bottom: 5mm; width: 150mm;">
          @endif
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm;">
          HEAD AND NECK
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; text-align: center;">
          @if (!empty($data->headNeckImage))
            <img src="{{ $data->headNeckImage }}" alt="Maxillofacial Image" style="margin-bottom: 5mm; width: 150mm;">
          @endif
        </td>
      </tr>
    </table>

    <table cellpadding="0" cellspacing="0" style="margin-bottom: 2mm;">
      <tr>
        <td style="vertical-align: top; width: 46mm;">Prosedur Operasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 50mm;">
          {{ isset($data->info['lp_prosedur_operasi']) ? $data->info['lp_prosedur_operasi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 46mm;">Kompilasi Selama Operasi</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 50mm;">
          {{ isset($data->info['lp_komplikasi_selama_operasi']) ? $data->info['lp_komplikasi_selama_operasi'] : '' }}
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top; width: 46mm;">Jumlah Pendarahan</td>
        <td style="vertical-align: top; width: 02mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 50mm;">
          {{ isset($data->info['lp_jumlah_pendarahan']) ? $data->info['lp_jumlah_pendarahan'] : '' }}
        </td>
      </tr>
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-top: 5mm;">
      <tr>
        <td style="vertical-align: top; width: 88mm; text-align: center; vertical-align: bottom;">
        </td>
        <td style="vertical-align: top; width: 88mm; text-align: center; vertical-align: bottom;">
          Semarang, {{ \Carbon\Carbon::parse($data->created_at)->locale('id')->translatedFormat('d F Y') }}<br>
          DPJP<br><br><br><br><br>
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
