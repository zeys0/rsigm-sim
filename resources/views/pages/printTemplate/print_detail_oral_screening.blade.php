<style>
    table{
        page-break-after: always!important;
        page-break-before: always!important;
        page-break-inside: auto!important;
    }

    table tr td {
        font-size: 12px;
    }

    .mukosa-number {
      position: absolute;
      color: blue;
      font-weight: bold;
      font-size: 8px;
      width: 15px;
      text-align: center;
    }

    .page-break {
      page-break-before: always;
    }
</style>

<page backbottom="7mm" backtop="33mm" backleft="10mm" backright="10mm">
    <page_header >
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
                <td style="text-align: center; width: 150mm; font-size: 14px;">JL. Raya Kaligawe Km.4 50112 Telp. (024) 6581803</td>
              </tr>
              <tr>
                <td style="text-align: center; width: 150mm; font-size: 12px;"> <u style="color: blue;">email : rsigm@unissula.ac.id </u>  web : rsigm.unissula.ac.id</td>
              </tr>
            </table>
          </td>
        </tr>
        <tr>
          <td colspan="2" style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; margin: 10px;"> <b style="margin-left: 10px;">a leading islamic dental education and service</b> </td>
        </tr>
      </table>
    </page_header>

    <page_footer>
      <table cellpadding="0" cellspacing="0" style="margin-left: 10mm;">
        <tr>
          <td style="width: 100mm;">
            <p>Dicetak tanggal: {{ $data->printDate }}, Halaman [[page_cu]] Dari [[page_nb]]</p>
          </td>
          <td style="width: 76mm; text-align: right;">
            <p>No. RM : {{ $data->pasien->nomor_rm }}</p>
          </td>
        </tr>
      </table>
    </page_footer>

    <table cellpadding="0" cellspacing="0" style="margin-top: 10px;">
      <tr>
        <td style="padding: 0; font-size: 16px; font-weight: bold; text-align: center; width: 176mm;">ASESMEN AWAL GIGI DAN MULUT ({{ strtoupper($data->tipe_pasien) }})</td>
      </tr>
    </table>
    <hr style="width: 176mm;">
    <table cellspacing="0">
      <tr>
        <td style="width: 58mm;"><b>Tanggal Kunjungan : </b> {{ \Carbon\Carbon::parse($data->datetime)->format('d-m-Y') }}</td>
        <td style="width: 58mm; text-align: center;"><b>Pukul : </b> {{ \Carbon\Carbon::parse($data->datetime)->format('H:i:s') }}</td>
        <td style="width: 55mm; text-align: right;">
          <b>Instalasi/ Unit : </b>________________
        </td>
      </tr>
    </table>
    <hr>
    <table cellpadding="1" cellspacing="2" style=" margin-top: 5px;">
      <tr>
        <td style="vertical-align: top; font-size: 14px; width: 25mm;">No. RM</td>
        <td style="vertical-align: top; font-size: 14px; width: 05mm; text-align: center;">:</td>
        <td style="vertical-align: top; font-size: 14px; width: 55mm;">{{ $data->pasien->nomor_rm }}</td>
        <td style="vertical-align: top; font-size: 14px; width: 25mm;">Tanggal Lahir</td>
        <td style="vertical-align: top; font-size: 14px; width: 05mm; text-align: center;">:</td>
        <td style="vertical-align: top; font-size: 14px; width: 55mm;">{{ \Carbon\Carbon::parse($data->pasien->tanggal_lahir)->format('d-m-Y') }}</td>
      </tr>
      <tr>
        <td style="vertical-align: top; font-size: 14px; width: 25mm;">Nama Pasien</td>
        <td style="vertical-align: top; font-size: 14px; width: 05mm; text-align: center;">:</td>
        <td style="vertical-align: top; font-size: 14px; width: 55mm;">{{ $data->pasien->nama }}</td>
        <td style="vertical-align: top; font-size: 14px; width: 25mm;">Tipe Pasien</td>
        <td style="vertical-align: top; font-size: 14px; width: 05mm; text-align: center;">:</td>
        <td style="vertical-align: top; font-size: 14px; width: 55mm;">{{ $data->tipe_pasien }}</td>
      </tr>
      <tr>
        <td style="vertical-align: top; font-size: 14px; width: 25mm;">Jenis Kelamin</td>
        <td style="vertical-align: top; font-size: 14px; width: 05mm; text-align: center;">:</td>
        <td style="vertical-align: top; font-size: 14px; width: 55mm;">{{ $data->pasien->kelamin }}</td>
        <td style="vertical-align: top; font-size: 14px; width: 25mm;" valign="top">Alamat</td>
        <td style="vertical-align: top; font-size: 14px; width: 05mm; text-align: center;" valign="top">:</td>
        <td style="vertical-align: top; font-size: 14px; width: 55mm;" valign="top" rowspan="2">{{ $data->pasien->alamat }}</td>
      </tr>
    </table>

    <div style="background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; padding: 6px; width: 177mm; margin-top: 10px;">
      <b style="margin-left: 10px;">A. DOKTER</b>
    </div>

    @foreach ($format as $title => $contents)
      @switch($contents['type'])
        @case('break')
          <div class="page-break"></div>
          @break

        @case('mukosa')
          @include(
            'pages.printTemplate.components.header',
            [
              'title' => $title ?? ''
            ]
          )
          @include(
            'pages.printTemplate.mukosa_mulut',
            [
              'data' => $data->mukosa->odontogram_detail
            ]
          )
          @break
        @case('odontogram')
          @include(
            'pages.printTemplate.components.header',
            [
              'title' => $title ?? ''
            ]
          )
          @include(
            'pages.printTemplate.odontogram',
            [
              'data' => $data->odontogram->odontogram_detail
            ]
          )
          @break
        @case('table_inline')
          @include(
            'pages.printTemplate.components.table_inline',
            [
              'contents' => $contents['content'] ?? [],
              'data' => $information
            ]
          )
          @break

        @default
          @if($contents['type'] == 'normal')
            @include(
              'pages.printTemplate.components.header',
              [
                'title' => $title ?? ''
              ]
            )
          @endif
          @foreach ($contents['content'] as $content)
            @include(
              'pages.printTemplate.components.' . $content['type'],
              [
                'content' => $content ?? [],
                'data' => $information,
                'width' => $contents['width'] ?? 50
              ]
            )
          @endforeach
      @endswitch
    @endforeach

    <table style="margin-top: 20px;" cellspacing="0" cellpadding="0">
      <tr>
        <td style="width: 72mm; border: solid 1px; text-align: center; padding: 16px;">
          {{ \Carbon\Carbon::parse($data->datetime)->locale('id')->isoFormat('Do MMMM YYYY') }} {{ \Carbon\Carbon::parse($data->datetime)->format('H:i') }}
          <br>
          Perawat<br><br><br><br><br>
          (.......................................)<br>
          Nama & Tanda Tangan
        </td>
        <td style="width: 72mm; border: solid 1px; text-align: center; padding: 16px;">
          {{ \Carbon\Carbon::parse($data->datetime)->locale('id')->isoFormat('Do MMMM YYYY') }} {{ \Carbon\Carbon::parse($data->datetime)->format('H:i') }}
          <br>
          DPJP<br><br><br><br><br>
          (.......................................)<br>
          Nama & Tanda Tangan
        </td>
      </tr>
    </table>
</page>

