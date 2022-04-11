<page backbottom="7mm" backtop="20mm" backleft="15mm">
  <page_header>
    <table cellpadding="0" cellspacing="0" style="margin-left: 15mm; margin-top: 5mm;">
      <tr>
        <td style="width: 150px; ">
          <img src="assets/img/bpjsk-logo.png" style="width: 200px; margin-bottom: 10px;">
        </td>
        <td style="width: 250px; font-size: 16px; vertical-align: top; padding-left: 10px;">
          {{ $jnsKontrol == '1' ? 'SURAT RENCANA INAP' : 'SURAT RENCANA KONTROL'}} <br>
          RSIGM SULTAN AGUNG
        </td>
        <td style="width: 175px; vertical-align: top;">
          No. {{ $noSuratKontrol }}
        </td>
      </tr>
    </table>
  </page_header>
  <table cellpadding="0" style="margin-top: 3em;">
    <tr>
      <td style="width: 450px;">
        <table cellpadding="0" cellspacing="0">
          @if ($jnsKontrol == '2')
          <tr>
            <td style="width: 125px;">Kepada Yth</td>
            <td colspan="2">{{ $namaDokter }}</td>
          </tr>
          <tr>
            <td style="width: 125px;">&nbsp;</td>
            <td colspan="2">Sp./Sub. {{ ucwords(strtolower($namaPoliTujuan)) }}</td>
          </tr>
          @endif
          <tr>
            <td colspan="3">
              Mohon Pemeriksaan dan Penanganan Lebih Lanjut :
            </td>
          </tr>
          <tr>
            <td style="width: 125px;">No. Kartu</td>
            <td style="width: 5px;">:</td>
            <td style="width: 175px;">{{ $sep['peserta']['noKartu'] }}</td>
          </tr>
          <tr>
            <td style="width: 125px;">Nama Peserta</td>
            <td style="width: 5px;">:</td>
            <td style="width: 175px;">{{ $sep['peserta']['nama'] }} ({{ $sep['peserta']['kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' }})</td>
          </tr>
          <tr>
            <td style="width: 125px;">Tgl. Lahir</td>
            <td style="width: 5px;">:</td>
            <td style="width: 175px;">{{ Carbon\Carbon::create(date('Y-m-d', strtotime($sep['peserta']['tglLahir'])))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
          </tr>
          <tr>
            <td style="width: 125px;">Diagnosa</td>
            <td style="width: 5px;">:</td>
            <td style="width: 175px;">{{ $sep['diagnosa'] != null ? $sep['diagnosa'] : '-' }}</td>
          </tr>
          <tr>
            <td style="width: 125px;">{{ $jnsKontrol == '1' ? 'Rencana Inap' : 'Rencana Kontrol'}}</td>
            <td style="width: 5px;">:</td>
            <td style="width: 175px;">{{ Carbon\Carbon::create(date('Y-m-d', strtotime($tglRencanaKontrol)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
          </tr>
        </table>
      </td>
      <td style="vertical-align: top; padding-left: 50px;">
        &nbsp;
      </td>
    </tr>
    <tr>
      <td style="width: auto; padding-top: 10px; vertical-align: top;">
        Demikian atas bantuannya diucapkan banyak terima kasih.
      </td>
      <td style="padding-top: 10px; text-align: center; vertical-align: top;">
        &nbsp;
      </td>
    </tr>
    <tr>
      <td style="width: auto; font-size: 10px; padding-top: 10px; vertical-align: bottom;">
        Tgl.Entri: {{ Carbon\Carbon::create(date('Y-m-d', strtotime($tglTerbit)))->format('d-m-Y') }} | Tgl.Cetak: {{ Carbon\Carbon::now()->format('d-m-Y H:i A') }}
      </td>
      <td style="padding-top: 10px; text-align: center; vertical-align: top;">
        Mengetahui DPJP,
        <br>
        <br>
        <br>
        <br>
        {{ $namaDokter }}
      </td>
    </tr>
  </table>
</page>
