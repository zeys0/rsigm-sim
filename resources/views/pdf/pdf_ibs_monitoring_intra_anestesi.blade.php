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
        MONITORING INTRA ANESTESI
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
        <td style="vertical-align: top; width: 75mm;">Tanggal</td>
        <td style="vertical-align: top; width: 06mm; text-align: center;">:</td>
        <td style="vertical-align: top; width: 95mm;">
          {{ isset($data->info['lp_tanggal_operasi']) ?  \Carbon\Carbon::parse($data->info['lp_tanggal_operasi'])->locale('id')->translatedFormat('d F Y') : '' }}
        </td>
      </tr>
    </table>

    <table>
      <tr>
        <td style="vertical-align: top;font-weight: bold; border-bottom: solid 1px black; padding: 2mm 0mm; width: 180mm;">
          Grafik Monitoring Anestesi
        </td>
      </tr>
    </table>
    @if (!empty($data->grafikImage))
      <img src="{{ $data->grafikImage }}" alt="Odontogram Image" style="display: block; width: 170mm; margin: 2mm 0mm;">
    @endif
    <table cellpadding="0" cellspacing="0" style="border-collapse:collapse; font-size: 12px;">
      <tr>
        <td style="text-align: center; padding: 1mm 1mm; border: solid;"><b>Jam</b></td>
        <td style="text-align: center; padding: 1mm 1mm; border: solid;"><b>Tekanan<br>Darah</b><br>(mmHg)</td>
        <td style="text-align: center; padding: 1mm 1mm; border: solid;"><b>Nadi</b><br>(/menit)</td>
        <td style="text-align: center; padding: 1mm 1mm; border: solid;"><b>Nafas</b><br>(/menit)</td>
        <td style="text-align: center; padding: 1mm 1mm; border: solid;"><b>SpO2</b><br>(%)</td>
        <td style="text-align: center; padding: 1mm 1mm; border: solid;"><b>Suhu</b><br>(<sup>o</sup>C)</td>
        <td style="text-align: center; padding: 1mm 1mm; border: solid;"><b>O2</b><br>(L/menit)</td>
        <td style="text-align: center; padding: 1mm 1mm; border: solid;"><b>N2O</b><br>(L/menit)</td>
        <td style="text-align: center; padding: 1mm 1mm; border: solid;"><b>Air</b><br>(L/menit)</td>
        <td style="text-align: center; padding: 1mm 1mm; border: solid;"><b>Inhalasi</b></td>
        <td style="text-align: center; padding: 1mm 1mm; border: solid;">
          <b>Obat dan Cairan</b><br>
          (Obat, Dosis, TeknikInjeksi)
        </td>
      </tr>
      @foreach($data->logRekamMedisCppt->where('tipe', 'Intra Anestesi') as $cppt)
        @php
          $information = json_decode($cppt->information, true);
          if (is_array($information) && !empty($information['jam_intra_anestesi'])) {
            $rawTime = $information['jam_intra_anestesi'];
            try {
              $labels[] = \Carbon\Carbon::parse($rawTime)->format('H:i');
            } catch (\Exception $e) {
              $labels[] = $rawTime;
            }
          }
        @endphp
        <tr>
          <td style="text-align: center; padding: 1mm 1mm; border: solid;">{{ $rawTime }}</td>
          <td style="text-align: center; padding: 1mm 1mm; border: solid;">{{ isset($information['sistole']) ? (float)$information['sistole'] : '' }} / {{ isset($information['diastole']) ? (float)$information['diastole'] : '' }}</td>
          <td style="text-align: center; padding: 1mm 1mm; border: solid;">{{ isset($information['nadi']) ? (float)$information['nadi'] : '' }}</td>
          <td style="text-align: center; padding: 1mm 1mm; border: solid;">{{ isset($information['nafas']) ? (float)$information['nafas'] : '' }}</td>
          <td style="text-align: center; padding: 1mm 1mm; border: solid;">{{ isset($information['spo2']) ? (float)$information['spo2'] : '' }}</td>
          <td style="text-align: center; padding: 1mm 1mm; border: solid;">{{ isset($information['suhu']) ? (float)$information['suhu'] : '' }}</td>
          <td style="text-align: center; padding: 1mm 1mm; border: solid;">{{ isset($information['o2']) ? (float)$information['o2'] : '' }}</td>
          <td style="text-align: center; padding: 1mm 1mm; border: solid;">{{ isset($information['no2']) ? (float)$information['no2'] : '' }}</td>
          <td style="text-align: center; padding: 1mm 1mm; border: solid;">{{ isset($information['air']) ? (float)$information['air'] : '' }}</td>
          <td style="text-align: center; padding: 1mm 1mm; border: solid;">
            @if(isset($information['inhalasi']) && is_array($information['inhalasi']))
                @foreach($information['inhalasi'] as $inhalasi)
                  {{ $inhalasi }}<br>
                @endforeach
            @endif
          </td>
          <td style="text-align: center; padding: 1mm 1mm; border: solid;">
            @if(isset($information['obat']) && is_array($information['obat']) && isset($information['dosis']) && is_array($information['dosis']) && isset($information['teknik_injeksi']) && is_array($information['teknik_injeksi']))
              @for($i = 0; $i < count($information['obat']); $i++)
                {{ $information['obat'][$i] ?? '' }} -
                {{ $information['dosis'][$i] ?? '' }} -
                {{ $information['teknik_injeksi'][$i] ?? '' }}<br>
              @endfor
            @endif
          </td>
        </tr>
      @endforeach
    </table>

    <table cellpadding="1" cellspacing="2" style="margin-top: 5mm;">
      <tr>
        <td style="vertical-align: bottom; width: 88mm; text-align: center; vertical-align: bottom;">
          Dokter Spesialis Anestesi<br><br><br><br><br>
          @if(isset($data->dokter_anestesi_name))
            <u><b>{{ $data->dokter_anestesi_name ?? '' }}</b></u><br>
            @if(isset($data->dokter_anestesi_sip))
              <span><b>SIP. {{ $data->dokter_anestesi_sip }}</b></span>
            @endif
          @else
            <i style="color: red;">Dokter belum diisi</i>
          @endif
        </td>
        <td style="vertical-align: bottom; width: 88mm; text-align: center; vertical-align: bottom;">
          Semarang, {{ \Carbon\Carbon::parse($data->created_at)->locale('id')->translatedFormat('d F Y') }}<br>
          Penata Anestesi<br><br><br><br><br>
          @if(isset($data->penata_anestesi_name))
            <u><b>{{ $data->penata_anestesi_name ?? '' }}</b></u><br>
            @if(isset($data->penata_anestesi_sip))
              <span><b>SIP. {{ $data->penata_anestesi_sip }}</b></span>
            @endif
          @else
            <i style="color: red;">Dokter belum diisi</i>
          @endif
        </td>
      </tr>
    </table>
  <!-- end content page  -->

</page>
