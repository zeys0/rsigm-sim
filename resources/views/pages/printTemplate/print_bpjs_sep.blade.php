<style>
  .col-head {
    padding-bottom: 5px;
    font-size: 14px;
    text-align: center;
  }
  .col-body {
    padding-bottom: 60px;
    padding-left: 5px;
  }
</style>
<page backbottom="5mm" backtop="20mm" backleft="5mm">
  <page_header>
    <table cellpadding="0" cellspacing="0" style="margin-left: 5mm; margin-top: 5mm;">
      <tr>
        <td style="width: 150px; ">
          <img src="assets/img/logo_rsi.png" style="width: 150px; margin-bottom: 10px;">
        </td>
        <td>
          <table>
            <tr>
              <td style="text-align: center; width: 350px; font-size: 16px;">Surat Elegibilitas Peserta</td>
            </tr>
            <tr>
              <td style="text-align: center; width: 350px; font-size: 16px; ">RSIGM Sultan Agung Semarang</td>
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
      <td style="width: 425px;">
        <table cellpadding="0" cellspacing="3px">
          <tr>
            <td style="width: 100px;">No. SEP</td>
            <td style="width: 5px;">:</td>
            <td style="width: 250px;">{{ $noSep }}</td>
          </tr>
          <tr>
            <td style="width: 100px;">Tgl. SEP</td>
            <td style="width: 5px;">:</td>
            <td style="width: 250px;">{{ Carbon\Carbon::create(date('Y-m-d', strtotime($tglSep)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
          </tr>
          <tr>
            <td colspan="3">
              <table cellpadding="0" cellspacing="0" style="margin-left: -1px;">
                <tr>
                  <td style="width: 103px;">No. Kartu</td>
                  <td style="width: 8px;">:</td>
                  <td>{{ $peserta['noKartu'] }} ( MR. {{ $peserta['noMr'] }} )</td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="width: 100px;">Nama Peserta</td>
            <td style="width: 5px;">:</td>
            <td style="width: 250px;">{{ $peserta['nama'] }}</td>
          </tr>
          <tr>
            <td colspan="3">
              <table cellpadding="0" cellspacing="0" style="margin-left: -1px;">
                <tr>
                  <td style="width: 103px;">Tgl. Lahir</td>
                  <td style="width: 8px;">:</td>
                  <td style="width: 100px;">{{ Carbon\Carbon::create(date('Y-m-d',
                    strtotime($peserta['tglLahir'])))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
                  <td style="width: 50px;">Kelamin</td>
                  <td style="width: 5px;">:</td>
                  <td style="width: 50px;">{{ $peserta['kelamin'] == 'L' ? 'Laki-Laki' : 'Perempuan' }}</td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="width: 100px;">Sub/Spesialis</td>
            <td style="width: 5px;">:</td>
            <td style="width: 250px;">{{ $poli }}</td>
          </tr>
          <tr>
            <td style="width: 100px;">Dokter</td>
            <td style="width: 5px;">:</td>
            <td style="width: 250px;">{{ $dpjp['nmDPJP'] != null ? $dpjp['nmDPJP'] : $kontrol['nmDokter'] }}</td>
          </tr>
          <tr>
            <td style="width: 100px;">Faskes Perujuk</td>
            <td style="width: 5px;">:</td>
            <td style="width: 250px;">{{ $rujukan['provPerujuk'] ? $rujukan['provPerujuk'] : '-' }}</td>
          </tr>
          <tr>
            <td style="width: 100px;">Diagnosa Awal</td>
            <td style="width: 5px;">:</td>
            <td style="width: 250px;">{{ $diagnosa }}</td>
          </tr>
          <tr>
            <td style="width: 100px;">Catatan</td>
            <td style="width: 5px;">:</td>
            <td style="width: 250px;">{{ $catatan }}</td>
          </tr>
        </table>
      </td>
      <td style="vertical-align: top;">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td colspan="3">&nbsp;</td>
          </tr>
          <tr>
            <td style="width: 100px;">Jns. Peserta</td>
            <td style="width: 5px;">:</td>
            <td style="width: 150px;">{{ $peserta['jnsPeserta'] }}</td>
          </tr>
          <tr>
            <td colspan="3">&nbsp;</td>
          </tr>
          <tr>
            <td style="width: 100px;">Jns. Rawat</td>
            <td style="width: 5px;">:</td>
            <td style="width: 150px;">{{ $jnsPelayanan }}</td>
          </tr>
          <tr>
            <td colspan="3">&nbsp;</td>
          </tr>
          <tr>
            <td style="width: 100;">Poli Perujuk</td>
            <td style="width: 5px;">:</td>
            <td style="width: 150px;">{{ $rujukan['poli'] ? $rujukan['poli'] : '-' }}</td>
          </tr>
          <tr>
            <td style="width: 100;">Kls. Hak</td>
            <td style="width: 5px;">:</td>
            <td style="width: 150px;">{{ $peserta['hakKelas'] }}</td>
          </tr>
          <tr>
            <td style="width: 100px;">Kls. Rawat</td>
            <td style="width: 5px;">:</td>
            <td style="width: 150px;">{{ $kelasRawat }}</td>
          </tr>
          <tr>
            <td colspan="3">Penjamin</td>
          </tr>
        </table>
      </td>
    </tr>
    <tr>
      <td style="width: auto; font-size: 9px; padding-top: 10px; vertical-align: top;">
        *Saya Menyetujui BPJS Kesehatan menggunakan informasi Media Pasien jika diperlukan<br>
        *SEP bukan sebagai bukti penjaminan peserta
      </td>
      <td style="padding-top: 10px; text-align: center; vertical-align: top;">
        Pasien/Keluarga Pasien<br><br>
        <qrcode value="{{ $peserta['noKartu'] }}" style="border: none; width: 10mm; margin: 5px;"></qrcode><br><br>
        <b>{{ $peserta['nama'] }}</b>
      </td>
    </tr>
  </table>
  <div style="font-size: 9px; margin-top: 5px;">
    Cetakan ke 1 {{ Carbon\Carbon::now('Asia/Jakarta')->format('d-m-Y H:i:s') }} wib
  </div>

  @include(
    'pdf.resume_pemeriksaan',
    [
      'data' => $pendaftaran ?? [],
      'tanggal' => $tglSep ?? $pendaftaran->datetime,
      'dpjp' => $dpjp['nmDPJP'] ?? ($pendaftaran->log_spesialis->first()->dokter != null ?  $pendaftaran->log_spesialis->first()->dokter->name : '~')
    ]
  )
</page>
