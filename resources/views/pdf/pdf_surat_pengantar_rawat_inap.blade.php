<style>
  .content {
    width: 100%;
    margin-top: 10px;
    margin-bottom: 10px;
  }

  .content-title {
    width: 100%;
    border-bottom: solid 2px #009b4d;
    font-weight: bold;
    padding-bottom: 8px;
  }

  .content-value {
    width: 100%;
    padding: 10px 0px 10px 20px;
    line-height: 1.5;
  }

  .box-ttd {
    width: 100px;
    height: 100px;
    border: solid 1px black;
  }

  .box-title {
    width: 100px;
    font-size: 16px;
    font-weight: bold;
    text-align: center;
    margin-top: 5px;
  }

  .box-content {
    width: 100px;
    height: 70px;
    text-align: center;
    vertical-align: bottom;
  }

  hr {
    border: none;
    border-top: 1px solid #000;
  }
</style>

<page backbottom="5mm" backtop="40mm" style="font-size: 14px">
  <page_header>
    <table cellpadding="0" cellspacing="0">
      <tr>
        <td style="width: 90px; ">
          <img src="assets/img/logo.png" style="width: 90px; margin: 10px;">
        </td>
        <td style="width: 630px; ">
          <table>
            <tr>
              <td style="text-align: center; width: 630px; color:#af5088; font-weight: bold; font-size: 18px;">
                RUMAH SAKIT ISLAM GIGI DAN MULUT SULTAN AGUNG
              </td>
            </tr>
            <tr>
              <td style="text-align: center; width: 630px; font-weight: bold; color:#059555; font-size: 18px; ">
                UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)
              </td>
            </tr>
            <tr>
              <td style="text-align: center; width: 630px; font-size: 16px;">
                JL. Raya Kaligawe Km.4 50112 Telp. (024) 6581803
              </td>
            </tr>
            <tr>
              <td style="text-align: center; width: 630px; font-size: 14px;">
                email : <u style="color: blue;">rsigm@unissula.ac.id</u> web : rsigm.unissula.ac.id
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
    <table style="margin-bottom: 10px;">
      <tr>
        <td colspan="2"
          style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; width: 690px;">
          <b style="margin-left: 10px;">a leading islamic dental education and service</b>
        </td>
      </tr>
    </table>
  </page_header>
  <h1 style="font-size: x-small; margin: 0; text-align: center;">SURAT PENGANTAR RAWAT INAP</h1>
  <hr>
  <table style="margin-bottom: 10px; font-weight: bold">
    <tr>
      <td style="width: 350px; vertical-align: top;">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="width: 110px; vertical-align: top;">No. RM</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ $data->pasien->nomor_rm }}</td>
          </tr>
          <tr>
            <td style="width: 110px; vertical-align: top;">Nama Pasien</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ $data->pasien->nama }}</td>
          </tr>
          <tr>
            <td style="width: 110px; vertical-align: top;">Alamat</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ $data->pasien->alamat }}</td>
          </tr>
        </table>
      </td>
      <td style="width: 350px; vertical-align: top;">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="width: 110px; vertical-align: top;">Tanggal Lahir</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">
              {{ Carbon\Carbon::create(date('Y-m-d', strtotime($data->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }}
            </td>
          </tr>
          <tr>
            <td style="width: 110px; vertical-align: top;">Umur</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">
              {{ \Carbon\Carbon::parse($data->pasien->tanggal_lahir)->age }} tahun</td>
          </tr>
          <tr>
            <td style="width: 110px; vertical-align: top;">Jenis Kelamin</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ $data->pasien->kelamin }}</td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
  <hr>

  <table
    style="margin-top: 10px; border-collapse: collapse; border-spacing: 0; width: 100%; table-layout: fixed; margin-bottom: 100px;">
    <tr>
      <td style="width: 150px; padding: 5px; vertical-align: top;">Dari Bagian</td>
      <td style="width: 400px; padding: 5px; vertical-align: top;">: DSC - Bedah Mulut</td>
    </tr>
    <tr>
      <td style="width: 150px; padding: 5px; vertical-align: top;">Ke Bagian</td>
      <td style="width: 400px; padding: 5px; vertical-align: top;">: Rawat Inap</td>
    </tr>
    <tr>
      <td style="width: 150px; padding: 5px; vertical-align: top;">Akan mengurus</td>
      <td style="width: 400px; padding: 5px; vertical-align: top;">: Ruang untuk rawat inap ke Utsman 1</td>
    </tr>
    <tr>
      <td style="width: 150px; padding: 5px; vertical-align: top;">Ruangan</td>
      <td style="width: 400px; padding: 5px; vertical-align: top;">: Non infeksi</td>
    </tr>
    <tr>
      <td style="width: 150px; padding: 5px; vertical-align: top;">Indikasi Medis</td>
      <td style="width: 400px; padding: 5px; vertical-align: top;">: Perikoronitis</td>
    </tr>
    <tr>
      <td style="width: 150px; padding: 5px; vertical-align: top;">Diagnosa</td>
      <td style="width: 400px; padding: 5px; vertical-align: top;">: Impaksi</td>
    </tr>
    <tr>
      <td style="width: 150px; padding: 5px; vertical-align: top;">Tindakan</td>
      <td style="width: 400px; padding: 5px; vertical-align: top;">: Odontektomi</td>
    </tr>
  </table>


  <table>
    <tr>
      <td style="width: 450px;"></td>
      <td style="width: 200px; padding: 4px; text-align: center;">
        Semarang,
        {{ Carbon\Carbon::create(date('Y-m-d', strtotime($data->datetime)))->locale('id')->isoFormat('Do MMMM YYYY') }}
        <br>
        <p style="font-weight: bold">DPJP</p>
        <br>
        <br>
        <br>
        <br>
        Nama DPJP
      </td>
    </tr>
  </table>

  <page_footer>
    <table style="width: 100%;">
      <tr>
        <td style="width: 50%;">
          Dicetak tanggal : {{ date('d-m-Y') }}, Oleh : {{ Auth()->user()->name }}
        </td>
        <td style="width: 50%; text-align: right;">
          Halaman [[page_cu]] Dari [[page_nb]]
        </td>
      </tr>
    </table>
  </page_footer>
</page>
