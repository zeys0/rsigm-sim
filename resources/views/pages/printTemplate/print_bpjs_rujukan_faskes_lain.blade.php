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
              <td style="text-align: center; width: 340px; font-size: 16px;">SURAT RUJUKAN KE FASKES LAIN</td>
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
      <td style="vertical-align: top;">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="width: 135px;">No. Rujukan</td>
            <td style="width: 5px;">:</td>
            <td style="width: 160px;">{{ $noRujukan }}</td>
          </tr>
          <tr>
            <td style="width: 135px;">Tgl. Rujukan</td>
            <td style="width: 5px;">:</td>
            <td>{{ $tglRujukan }}</td>
          </tr>
          <tr>
            <td style="width: 135px;">Tgl. Rencana Kunjungan</td>
            <td style="width: 5px;">:</td>
            <td>{{ $tglRencanaKunjungan }}</td>
          </tr>
          <tr>
            <td style="width: 135px;">No. SEP</td>
            <td style="width: 5px;">:</td>
            <td>{{ $noSep }}</td>
          </tr>
          <tr>
            <td style="width: 135px;">Tgl. SEP</td>
            <td style="width: 5px;">:</td>
            <td>{{ Carbon\Carbon::create(date('Y-m-d', strtotime($tglSep)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
          </tr>
          <tr>
            <td style="width: 135px;">No. Kartu</td>
            <td style="width: 5px;">:</td>
            <td>{{ $noKartu }}</td>
          </tr>
          <tr>
            <td style="width: 135px;">Nama Peserta</td>
            <td style="width: 5px;">:</td>
            <td>{{ $nama }}</td>
          </tr>
          <tr>
            <td style="width: 135px;">Tgl. Lahir</td>
            <td style="width: 5px;">:</td>
            <td>{{ Carbon\Carbon::create(date('Y-m-d', strtotime($tglLahir)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
          </tr>
          <tr>
            <td style="width: 135px;">Kelamin</td>
            <td style="width: 5px;">:</td>
            <td>{{ $kelamin == 'L' ? 'Laki-Laki' : 'Perempuan' }}</td>
          </tr>
        </table>
      </td>
      <td style="vertical-align: top;">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="width: 100px;">Jns. Rawat</td>
            <td style="width: 5px;">:</td>
            <td style="width: 180px;">{{ $jnsPelayanan }}</td>
          </tr>
          <tr>
            <td style="width: 100px;">Kls. Rawat</td>
            <td style="width: 5px;">:</td>
            <td style="width: 180px;">{{ $kelasRawat }}</td>
          </tr>
          <tr>
            <td style="width: 100px;">Faskes Tujuan</td>
            <td style="width: 5px;">:</td>
            <td style="width: 180px;">{{ $namaPpkDirujuk }}</td>
          </tr>
          <tr>
            <td style="width: 100;">Poli Rujukan</td>
            <td style="width: 5px;">:</td>
            <td style="width: 180px;">{{ $namaPoliRujukan }}</td>
          </tr>
          <tr>
            <td style="width: 100px;">Diagnosa Awal</td>
            <td style="width: 5px;">:</td>
            <td style="width: 180px;">{{ $namaDiagRujukan }}</td>
          </tr>
          <tr>
            <td style="width: 100px;">Catatan</td>
            <td style="width: 5px;">:</td>
            <td style="width: 180px;">{{ $catatan }}</td>
          </tr>
        </table>
      </td>
    </tr>
    <tr>
      <td style="width: 300px; font-size: 10px; padding-top: 10px; vertical-align: top;">
        *Saya Menyetujui BPJS Kesehatan menggunakan informasi Media Pasien jika diperlukan<br>
        *SEP bukan sebagai bukti penjaminan peserta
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
