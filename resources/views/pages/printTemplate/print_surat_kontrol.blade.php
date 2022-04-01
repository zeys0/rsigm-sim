<page backbottom="7mm" backtop="20mm" backleft="15mm">
  <page_header>
    <table cellpadding="0" cellspacing="0" style="margin-left: 15mm; margin-top: 5mm;">
      <tr>
        <td style="width: 150px; ">
          <img src="assets/img/logo_rsi.png" style="width: 150px; margin-bottom: 10px;">
        </td>
        <td>
          <table>
            <tr>
              <td style="text-align: center; width: 340px; font-size: 16px;">{{ $jnsKontrol == '1' ? 'Surat Perintah Rawat Inap' : 'Surat Rencana Kontrol'}}</td>
            </tr>
            <tr>
              <td style="text-align: center; width: 340px; font-size: 16px; ">RSIGM Sultan Agung Semarang</td>
            </tr>
          </table>
        </td>
        <td style="width: 150px; ">
          <img src="assets/img/bpjsk-logo.png" style="width: 150px; margin-bottom: 10px;">
        </td>
      </tr>
    </table>
  </page_header>
  <table cellpadding="0" style="margin-top: 3em; font-size: 12px;">
    <tr>
      <td style="width: 200px;">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="width: 125px;">No. Surat Kontrol</td>
            <td style="width: 5px;">:</td>
            <td style="width: 175px;">{{ $noSuratKontrol }}</td>
          </tr>
          <tr>
            <td style="width: 125px;">Tgl. Rencana Kontrol</td>
            <td style="width: 5px;">:</td>
            <td style="width: 175px;">{{ Carbon\Carbon::create(date('Y-m-d', strtotime($tglRencanaKontrol)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
          </tr>
          <tr>
            <td style="width: 125px;">Tgl. Terbit</td>
            <td style="width: 5px;">:</td>
            <td style="width: 175px;">{{ Carbon\Carbon::create(date('Y-m-d', strtotime($tglTerbit)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
          </tr>
          <tr>
            <td style="width: 125px;">Jenis Kontrol</td>
            <td style="width: 5px;">:</td>
            <td style="width: 175px;">{{ $jnsKontrol == '1' ? 'SPRI' : 'Surat Kontrol' }}</td>
          </tr>
          <tr>
            <td style="width: 125px;">Poli Tujuan</td>
            <td style="width: 5px;">:</td>
            <td style="width: 175px;">{{ $namaPoliTujuan }}</td>
          </tr>
          <tr>
            <td style="width: 125px;">Dokter</td>
            <td style="width: 5px;">:</td>
            <td style="width: 175px;">{{ $namaDokter }}</td>
          </tr>
        </table>
      </td>
      <td style="vertical-align: top; padding-left: 50px;">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td colspan="3">&nbsp;</td>
          </tr>
          <tr>
            <td style="width: 100;">Dokter Pembuat</td>
            <td style="width: 5px;">:</td>
            <td style="width: 150px;">{{ $namaDokterPembuat != null ? $namaDokterPembuat : '-' }}</td>
          </tr>
          <tr>
            <td style="width: 100;">No. SEP</td>
            <td style="width: 5px;">:</td>
            <td style="width: 150px;">{{ $sep['noSep'] != null ? $sep['noSep'] : '-' }}</td>
          </tr>
        </table>
      </td>
    </tr>
    <tr>
      <td style="width: auto; font-size: 10px; padding-top: 10px; vertical-align: top;">
        &nbsp;
      </td>
      <td style="padding-top: 10px; text-align: center; vertical-align: top;">
        Pasien/Keluarga Pasien
        <br>
        <br>
        <b>_______________________</b>
      </td>
    </tr>
  </table>
</page>
