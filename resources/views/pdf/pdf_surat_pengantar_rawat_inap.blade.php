<page backbottom="7mm" backtop="70mm" backleft="10mm" backright="10mm" style="font-size: 14px;">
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
    <div style="width: 176mm; margin-left: 10mm; font-weight: bold;">
      <div style="width: 100%; text-align: center; padding: 3mm; font-size: 16px;">
        SURAT PENGANTAR RAWAT INAP
      </div>
      <hr>
        <table cellpadding="1" cellspacing="2">
          <tr>
            <td style="vertical-align: top; width: 25mm;">No. RM</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;">:</td>
            <td style="vertical-align: top; width: 55mm;">{{ $data->pasien->nomor_rm }}</td>
            <td style="vertical-align: top; width: 25mm;">Tanggal Lahir</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;">:</td>
            <td style="vertical-align: top; width: 55mm;">{{ \Carbon\Carbon::parse($data->pasien->tanggal_lahir)->format('d-m-Y') }}</td>
          </tr>
          <tr>
            <td style="vertical-align: top; width: 25mm;">Nama Pasien</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;">:</td>
            <td style="vertical-align: top; width: 55mm;">{{ $data->pasien->nama }}</td>
            <td style="vertical-align: top; width: 25mm;">Umur</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;">:</td>
            <td style="vertical-align: top; width: 55mm;">{{ \Carbon\Carbon::createFromDate($data->pasien->tanggal_lahir)->diff($data->created_at)->format('%y Tahun') }}</td>
          </tr>
          <tr>
            <td style="vertical-align: top; width: 25mm;" valign="top">Alamat</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;" valign="top">:</td>
            <td style="vertical-align: top; width: 55mm;" valign="top" rowspan="2">{{ $data->pasien->alamat }}</td>
            <td style="vertical-align: top; width: 25mm;">Jenis Kelamin</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;">:</td>
            <td style="vertical-align: top; width: 55mm;">{{ $data->pasien->kelamin }}</td>
          </tr>
        </table>
      <hr>
    </div>
  </page_header>
  <!-- content page  -->
    <div style="width: 176mm;">
      <table cellpadding="1" cellspacing="2">
        <tr>
          <td style="vertical-align: top; width: 35mm; font-weight: bold;">Dari Bagian</td>
          <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
          <td style="vertical-align: top; width: 95mm;">{{ $data->masterUnit->unit }}</td>
        </tr>
        <tr>
          <td style="vertical-align: top; width: 35mm; font-weight: bold;">Ke Bagian</td>
          <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
          <td style="vertical-align: top; width: 95mm;">
            {{ isset($data->informationDsc['ke_bagian']) ? $data->informationDsc['ke_bagian'] : '~' }}
          </td>
        </tr>
        <tr>
          <td style="vertical-align: top; width: 35mm; font-weight: bold; height: 3mm;"></td>
          <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;"></td>
          <td style="vertical-align: top; width: 95mm;"></td>
        </tr>
        <tr>
          <td style="vertical-align: top; width: 35mm; font-weight: bold;">Akan mengurus</td>
          <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
          <td style="vertical-align: top; width: 95mm;">
            {{ isset($data->informationDsc['akan_mengurus']) ? $data->informationDsc['akan_mengurus'] : '~' }}
            @if (isset($data->informationDsc['akan_mengurus']) && $data->informationDsc['akan_mengurus'] == 'Ruang Untuk Rawat Inap Ke')
              {{ isset($data->informationDsc['ruang_rawat_inap_keterangan']) ? $data->informationDsc['ruang_rawat_inap_keterangan'] : '~' }}
            @else
              {{ isset($data->informationDsc['perpindahan_kelas_keterangan']) ? $data->informationDsc['perpindahan_kelas_keterangan'] : '~' }}
            @endif
          </td>
        </tr>
        <tr>
          <td style="vertical-align: top; width: 35mm; font-weight: bold;">Ruangan</td>
          <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
          <td style="vertical-align: top; width: 95mm;">
            {{ isset($data->informationDsc['ruangan_pengantar_rawat_inap']) ? $data->informationDsc['ruangan_pengantar_rawat_inap'] : '~' }}
          </td>
        </tr>
        <tr>
          <td style="vertical-align: top; width: 35mm; font-weight: bold;">Indikasi Medis</td>
          <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
          <td style="vertical-align: top; width: 95mm;">
            {{ isset($data->informationDsc['indikasi_medis']) ? $data->informationDsc['indikasi_medis'] : '' }}
          </td>
        </tr>
        <tr>
          <td style="vertical-align: top; width: 35mm; font-weight: bold;">Diagnosa</td>
          <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
          <td style="vertical-align: top; width: 95mm;">
            {{ isset($data->informationDsc['diagnosa']) ? $data->informationDsc['diagnosa'] : '' }}
          </td>
        </tr>
        <tr>
          <td style="vertical-align: top; width: 35mm; font-weight: bold;">Tindakan</td>
          <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
          <td style="vertical-align: top; width: 95mm;">
            {{ isset($data->informationDsc['tindakan_pengantar_rawat_inap']) ? $data->informationDsc['tindakan_pengantar_rawat_inap'] : '' }}
          </td>
        </tr>
      </table>

      <table cellpadding="1" cellspacing="2" style="margin-top: 5mm;">
        <tr>
          <td style="vertical-align: top; width: 88mm; text-align: center; vertical-align: bottom;">
          </td>
          <td style="vertical-align: top; width: 88mm; text-align: center; vertical-align: bottom;">
            <span style="font-weight: normal;">Semarang, {{ \Carbon\Carbon::parse($data->created_at)->format('d F Y') }}</span><br>
            <b>DPJP</b><br><br><br><br><br>
            <b>{{ $data->logDetail->dokter->name }}</b>
          </td>
        </tr>
      </table>
    </div>
  <!-- end content page  -->
  <page_footer>
    <table cellpadding="0" cellspacing="0" style="margin-left: 10mm;">
      <tr>
        <td style="width: 100mm; font-size: 10px;">
          Dicetak tanggal : {{ \Carbon\Carbon::now()->format('d F Y') }}, Halaman [[page_cu]] Dari [[page_nb]]
        </td>
        <td style="width: 76mm; font-size: 10px; text-align: right;">
          No. RM : {{ $data->pasien->nomor_rm }}
        </td>
      </tr>
    </table>
  </page_footer>
</page>
