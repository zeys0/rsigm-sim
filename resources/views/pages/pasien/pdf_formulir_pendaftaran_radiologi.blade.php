<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Formulir Pendaftaran Pasien</title>
  <style>
    .icon-uncheck {
      height: 16px;
      width: auto;
      background-image: url('public/images/uncheck.png');
      background-size: 16px 16px;
      background-repeat: no-repeat;
      padding-left: 20px;
      display: inline;
      margin-left: 10px;
    }

    .icon-check {
      height: 16px;
      width: auto;
      background-image: url('images/check.png');
      background-size: 16px 16px;
      background-repeat: no-repeat;
      padding-left: 20px;
      display: inline;
      margin-left: 10px;
    }

  </style>
</head>

<body style="font-size: 14px;">
    <table cellpadding="0" cellspacing="0">
      <tr>
        <td style="width: 90px; ">
            <img src="assets/img/logo.png" style="width: 90px; margin: 10px;">
        </td>
        <td style="width: 630px; "> 
            <table>
                <tr>
                    <td style="text-align: center; width: 630px; color:#af5088; font-weight: bold; font-size: 20px;">RUMAH SAKIT ISLAM GIGI DAN MULUT SULTAN AGUNG
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 630px; font-weight: bold; color:#059555; font-size: 16px; ">UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 630px; font-size: 14px;">JL. Raya Kaligawe Km.4 50112 Telp. (024) 6581803</td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 630px; font-size: 12px;"> <u style="color: blue;">email : rsigm@unissula.ac.id </u>  web : rsigm.unissula.ac.id</td>
                </tr>
            </table>
        </td>
      </tr>
      <tr>
        <td colspan="2">
          <table style="margin-bottom: 10px;">
            <tr> 
                <td colspan="2" style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; width: 720px; margin: 5px;"> <b style="margin-left: 10px;">a leading islamic dental education and service</b> </td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td colspan="2" style="border: 0px solid black; padding: 5px; color:black; font-size: 16px; font-weight: bold; text-align: center;">
          FORMULIR PENDAFTARAN PASIEN RADIOLOGI
        </td>
      </tr>
    </table>

    <table style="width: 100%;margin-top: 14px;margin-left: 30px; font-size: 12px;">
        <tr>
            <td style="width: 100px;">KD PASIEN</td>
            <td style="width: 10px;">:</td>
            <td style="width: 250px;">{{ strtoupper($data->nomor_pendaftaran) }}</td>
            <td style="width: 130px;">TANGGAL</td>
            <td style="width: 10px;">:</td>
            <td>{{ strtoupper(\Carbon\Carbon::parse(now())->locale('id')->isoFormat('Do MMMM YYYY H:m:s')) }}</td>
        </tr>
        <tr>
            <td>NAMA</td>
            <td style="width: 10px;">:</td>
            <td>{{ strtoupper($data->pasien->nama) }}</td>
            <td style="width: 130px;">UMUR</td>
            <td style="width: 10px;">:</td>
            <td>{{ \Carbon\Carbon::createFromDate($data->pasien->tanggal_lahir)->diff(now())->format('%y TAHUN %m BULAN %d HARI') }}</td>
        </tr>
        <tr>
            <td>NO. TELP</td>
            <td style="width: 10px;">:</td>
            <td>{{ ($data->pasien->telepon) ? strtoupper($data->pasien->telepon) : '-' }}</td>
            <td style="width: 130px;">JENIS KELAMIN</td>
            <td style="width: 10px;">:</td>
            <td>{{ strtoupper($data->pasien->kelamin) }}</td>
        </tr>
        <tr>
            <td valign='top'>ALAMAT</td>
            <td valign='top' style="width: 10px;">:</td>
            <td valign='top' style="width: 250px;">{{ strtoupper($data->pasien->alamat) }}</td>
        </tr>
    </table>

    <hr>

    <table style="width: 100%; margin-left: 30px;font-size: 12px;">
        <tr>
            <td><b>Keterangan Klinis (Wajib Isi)</b></td>
        </tr>
        <tr>
            <td style="height: 40px;"></td>
        </tr>
    </table>

    <table style="width: 100%; margin-left: 30px;font-size: 12px;">
        <tr>
            <td><b>Pemeriksaan Obyektif (Foto Intraoral)</b></td>
        </tr>
        <tr>
            <td style="height: 40px;"></td>
        </tr>
    </table>

    <table style="width: 100%; margin-top: 15px; margin-left: 30px;font-size: 12px;" cellpadding="0" cellspacing="0" border="1">
        <tr>
            <td rowspan="2" style="width: 85px; text-align: center;">Keterangan Tes Gigi</td>
            <td style="text-align: center; width: 80px;">Elemen Gigi</td>
            <td style="text-align: center; width: 80px;">Dingin</td>
            <td style="text-align: center; width: 80px;">Sondasi</td>
            <td style="text-align: center; width: 80px;">Perkusi</td>
            <td style="text-align: center; width: 80px;">Tekan</td>
            <td style="text-align: center; width: 80px;">Mobility</td>
            <td style="text-align: center; width: 80px;">Jaringan Sekitar</td>
        </tr>
        <tr>
            <td style="height: 50px;"></td>
            <td style="height: 50px;"></td>
            <td style="height: 50px;"></td>
            <td style="height: 50px;"></td>
            <td style="height: 50px;"></td>
            <td style="height: 50px;"></td>
            <td style="height: 50px;"></td>
        </tr>
    </table>

    <table style="width: 100%; margin-top: 15px; margin-left: 30px;font-size: 12px;">
        <tr>
            <td>Yth. Teman Sejawat, mohon dilakukan pembuatan/ pemeriksaan radiografis</td>
        </tr>
    </table>

    <table style="width: 100%; margin-top: 10px; margin-left: 30px;font-size: 12px;" cellpadding="0" cellspacing="0" border="1">
        <tr>
            <td style="width: 15px; padding: 5px; text-align: center;"><b>No</b></td>
            <td style="width: 325px; padding: 5px;"><b>Jenis Teknis Radiografis</b></td>
            <td style="width: 300px; padding: 5px;"><b>Keterangan</b></td>
        </tr>
        @foreach($listRadiologi as $list)
        <tr>
            <td style="text-align: center;">{{ $loop->iteration }}</td>
            <td>{{ $list->tindakan }}</td>
            <td></td>
        </tr>
        @endforeach
    </table>

    <table style="width: 100%; margin-top: 15px; margin-left: 30px;font-size: 12px;">
        <tr>
            <td style="width: 55%;"></td>
            <td style="width: 50%; text-align: center;">
                SEMARANG, {{ strtoupper(\Carbon\Carbon::parse(now())->locale('id')->isoFormat('Do MMMM YYYY')) }}
                <br>
                Dokter Gigi Pengirim
            </td>
        </tr>
        <tr>
            <td></td>
            <td style="text-align: center; height: 50px;"  valign="bottom">
              {{ ($dokter != null) ? $dokter->nama : 'Belum disetting' }}
            </td>
        </tr>
    </table>

  <page_footer>
    <table>
      <tr style="font-size: 12px;">
        <td>
          <p>Dicetak tanggal: {{ $data->printDate }}, Oleh:  {{ $data->printedBy }}</p>
        </td>
        <td style="width: 300px;"></td>
        <td>
          <p>Halaman [[page_cu]] Dari [[page_nb]]</p>
        </td>
      </tr>
    </table>
  </page_footer>
</body>
</html>
