<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Formulir Pendaftaran Pasien</title>
  <style>
    .icon-uncheck {
      height: 16px;
      width: auto;
      background-image: url(images/uncheck.png);
      background-size: 16px 16px;
      background-repeat: no-repeat;
      padding-left: 20px;
      display: inline;
      margin-left: 10px;
    }

    .icon-check {
      height: 16px;
      width: auto;
      background-image: url(images/check.png);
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
        <td style="width: 90px; border: 1px solid black;">
          <img src="assets/img/logo-lengkap.png" style="width: 80px; margin: 5px;">
        </td>
        <td style="width: 320px; border: 1px solid black;">
          <table>
            <tr>
              <td style="text-align: center; width: 300px;">KEMENTRIAN RISET, TEKNOLOGI DAN PENDIDIKAN TINGGI</td>
            </tr>
            <tr>
              <td style="text-align: center; width: 300px; font-weight: bold;">UNIVERSITAS ISLAM SULTAN AGUNG</td>
            </tr>
            <tr>
              <td style="text-align: center; width: 300px; font-weight: bold;">RUMAH SAKIT ISLAM GIGI DAN MULUT</td>
            </tr>
            <tr>
              <td style="text-align: center; width: 300px;">JL. RAYA KALIGAWE KM.4 SEMARANG</td>
            </tr>
            <tr>
              <td style="text-align: center; width: 300px;">TELP (024) 6581803</td>
            </tr>
            <tr>
              <td style="text-align: center; width: 300px;">EMAIL : RSIGM@GMAIL.COM</td>
            </tr>
          </table>
        </td>
        <td style="width: 300px; border: 1px solid black; padding: 5px;">
          <table>
            <tr>
              <strong>
                <td style="width: 090px;">No. RM</td>
                <td style="width: 010px;">:</td>
                <td style="width: 190px;">{{ $data->pasien->nomor_rm }}</td>
                <!-- <img src="images/check.png" style="width: 14px; margin-right: 5px;"> -->
              </strong>
            </tr>
            <tr>
              <strong>
                <td style="width: 090px;">Nama</td>
                <td style="width: 010px;">:</td>
                <td style="width: 190px;">{{ $data->pasien->nama }}</td>
              </strong>
            </tr>
            <tr>
              <td style="width: 090px; vertical-align: top;">Alamat</td>
              <td style="width: 010px; vertical-align: top;">:</td>
              <td style="width: 190px; ">{{ $data->pasien->alamat }}</td>
            </tr>
            <tr>
              <td style="width: 090px;">Tanggal Lahir</td>
              <td style="width: 010px;">:</td>
              <td style="width: 190px;">{{ Carbon\Carbon::create(date('Y-m-d', strtotime($data->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
            </tr>
            <tr>
              <td style="width: 090px;">Jenis Kelamin</td>
              <td style="width: 010px;">:</td>
              <td style="width: 190px;">{{ $data->pasien->kelamin }}</td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td colspan="3"><hr></td>
      </tr>
      <tr>
        <td colspan="3" style="border: 0px solid black; padding: 5px; color:black; font-size: 16px; font-weight: bold; text-align: center;">
          FORMULIR PENDAFTARAN PASIEN
        </td>
      </tr>
      <tr>
        
      </tr>

    </table>
</body>
</html>