<style>
  td {
    padding-bottom: 10px;
  }
  .subtable td {
    padding-bottom: 0;
  }
</style>
<page backbottom="7mm" backtop="40mm" backleft="15mm">
  <page_header>
    <table cellpadding="0" cellspacing="0" style="margin-left: 15mm; margin-top: 5mm;">
      <tr>
        <td style="width: 200px; ">
          <img src="assets/img/logo_rsi.png" style="width: 200px; margin-bottom: 10px;">
        </td>
        <td>
          <table>
            <tr>
              <td style="text-align: center; width: 530px; font-weight: bold; font-size: 20px;">Surat Elegibilitas Peserta</td>
            </tr>
            <tr>
              <td style="text-align: center; width: 530px; font-weight: bold; font-size: 16px; ">RSIGM Sultan Agung Semarang</td>
            </tr>
          </table>
        </td>
        <td style="width: 200px; ">
          <img src="assets/img/bpjsk-logo.png" style="width: 200px; margin-bottom: 10px;">
        </td>
      </tr>
    </table>
    <hr>
  </page_header>
  <page_footer>
    <table>
      <tr>
        <td>
          <p>Dicetak tanggal: {{ date('d-m-Y') }}, Oleh: {{ Auth()->user()->name }} </p>
        </td>
        <td>
          <p>Halaman [[page_cu]] Dari [[page_nb]]</p>
        </td>
      </tr>
    </table>
  </page_footer>
  <table cellpadding="0" style="margin-top: 3em; font-size: 14px;">
    <tr>
      <td style="width: 525px;">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="width: 120px;">No. SEP</td>
            <td style="width: 10px;">:</td>
            <td style="width: 250px;">{{ $noSep }}</td>
          </tr>
          <tr>
            <td style="width: 120px;">Tgl. SEP</td>
            <td style="width: 10px;">:</td>
            <td style="width: 250px;">{{ $tglSep }}</td>
          </tr>
          <tr>
            <td class="subtable" colspan="3">
              <table cellpadding="0" cellspacing="0">
                <tr>
                  <td style="width: 123px;">No. Kartu</td>
                  <td style="width: 10px;">:</td>
                  <td style="width: 150px;">{{ $peserta['noKartu'] }}</td>
                  <td style="width: 50px;">No. RM</td>
                  <td style="width: 10px;">:</td>
                  <td style="width: 130px;">{{ $peserta['noMr'] }}</td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="width: 120px;">Nama Peserta</td>
            <td style="width: 10px;">:</td>
            <td style="width: 250px;">{{ $peserta['nama'] }}</td>
          </tr>
          <tr>
            <td style="width: 120px;">Tgl. Lahir</td>
            <td style="width: 10px;">:</td>
            <td style="width: 250px;">{{ $peserta['tglLahir'] }}</td>
          </tr>
          <tr>
            <td style="width: 120px;">Jns. Kelamin</td>
            <td style="width: 10px;">:</td>
            <td style="width: 250px;">{{ $peserta['kelamin'] }}</td>
          </tr>
          <tr>
            <td style="width: 120px;">Poli Tujuan</td>
            <td style="width: 10px;">:</td>
            <td style="width: 370px;">{{ $poli }}</td>
          </tr>
          <tr>
            <td style="width: 120px;">Asal Faskes Tk. I</td>
            <td style="width: 10px;">:</td>
            <td style="width: 250px;">{{ $nmProvider }}</td>
          </tr>
          <tr>
            <td style="width: 120px;">Diagnosa Awal</td>
            <td style="width: 10px;">:</td>
            <td style="width: 250px;">{{ $diagnosa }}</td>
          </tr>
          <tr>
            <td style="width: 120px;">Catatan</td>
            <td style="width: 10px;">:</td>
            <td style="width: 250px;">{{ $catatan }}</td>
          </tr>
          <tr>
            <td colspan="3" style="width: 525px; font-size: 11px; padding-bottom: 0;">*Saya Menyetujui BPJS Kesehatan menggunakan informasi Media Pasien jika diperlukan</td>
          </tr>
          <tr>
            <td colspan="3" style="width: 525px; font-size: 11px;">*SEP bukan sebagai bukti penjaminan peserta</td>
          </tr>
        </table>
      </td>
      <td style="padding-left: 50px;">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="width: 120px;">Jns. Peserta</td>
            <td style="width: 10px;">:</td>
            <td style="width: 150px;">{{ $peserta['jnsPeserta'] }}</td>
          </tr>
          <tr>
            <td colspan="3">&nbsp;</td>
          </tr>
          <tr>
            <td style="width: 120px;">COB</td>
            <td style="width: 10px;">:</td>
            <td style="width: 150px;">{{ $cob == '0' ? 'Tidak' : 'Ya'}}</td>
          </tr>
          <tr>
            <td style="width: 120px;">Jns. Rawat</td>
            <td style="width: 10px;">:</td>
            <td style="width: 150px;">{{ $jnsPelayanan }}</td>
          </tr>
          <tr>
            <td style="width: 120px;">Kelas Rawat</td>
            <td style="width: 10px;">:</td>
            <td style="width: 150px;">{{ $kelasRawat }}</td>
          </tr>
        </table>
      </td>
    </tr>
    <tr>
      <td style="padding-top: 10mm; text-align: center;">
        Pasien/Keluarga Pasien
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <b>_______________________</b>
      </td>
      <td style="padding-top: 10mm; text-align: center;">
        Petugas BPJS Kesehatan
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <b>_______________________</b>
      </td>
    </tr>
  </table>
</page>
