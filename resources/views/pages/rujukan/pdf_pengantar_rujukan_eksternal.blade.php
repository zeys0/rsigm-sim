<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Rujukan Eksternal</title>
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
        <td colspan="2" style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; width: 720px; margin: 10px;"> <b style="margin-left: 10px;">a leading islamic dental education and service</b> </td>
      </tr>
      <tr>
        <td colspan="2" style=" padding: 5px;">
          Perhatian : <br>
          ~ Harap semua penulisan dilakukan dengan keterbacaan yang jelas, benar dan lengkap.<br>
          ~ Berilah tanda centang pada kotak yang disediakan.<br>
        </td>
      </tr>
      <tr>
        <td colspan="2" style="background-color: #009b4d; color: white; font-size: 16px; font-weight: bold; text-align: center;">
          DATA PASIEN
        </td>
      </tr>
      <tr>
        <td style="padding: 5px;" colspan="2">
          <table>
            <tr>
              <td style="width: 180px;">No. RM</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $data->pasien->nomor_rm }}</td>
            </tr>
            <tr>
              <td style="width: 180px;">Nama</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $data->pasien->nama }}</td>
            </tr>
            <tr>
              <td style="width: 180px; vertical-align: top;">Alamat</td>
              <td style="width: 010px; vertical-align: top;">:</td>
              <td style="width: 400px;">{{ $data->pasien->alamat }}</td>
            </tr>
            <tr>
              <td style="width: 180px;">Tanggal Lahir</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ Carbon\Carbon::create(date('Y-m-d', strtotime($data->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
            </tr>
            <tr>
              <td style="width: 180px;">Jenis Kelamin</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $data->pasien->kelamin }}</td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td colspan="2" style=" padding: 5px; background-color: #009b4d; color: white; font-size: 16px; font-weight: bold; text-align: center;">
          RUJUKAN PASIEN KELUAR RUMAH SAKIT
        </td>
      </tr>
      <tr>
        <td colspan="2" style="padding: 5px;">
          <table>
            <tr>
              <td style="width: 180px;">RS Tujuan</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $data->faskes_tujuan }}</td>
            </tr>
            <tr>
              <td style="width: 180px;">Dokter Pengirim</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $data->dokter->nama }}</td>
            </tr>
            <tr>
              <td style="width: 180px;">Waktu Transfer</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $data->datetime }}</td>
            </tr>
            <tr>
              <td style="width: 180px; vertical-align: top;">Alasan Rujukan</td>
              <td style="width: 010px; vertical-align: top;">:</td>
              <td style="width: 400px;">{{ $dataDetail->alasan_rujukan }}</td>
            </tr>
            <tr>
              <td style="width: 180px;">Atas Rekomendasi</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $dataDetail->atas_rekomendasi_rujukan }}</td>
            </tr>
            <tr>
              <td style="width: 180px;">Kategori Transfer</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $dataDetail->kategori_rujukan }}</td>
            </tr>
            <tr>
              <td style="width: 180px;">Pendamping Selama Rujuk</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $dataDetail->pendamping_rujukan }}</td>
            </tr>
            <tr>
              <td style="width: 180px;">Kompetensi Pendamping</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $dataDetail->kompetensi_pendamping_rujukan }}</td>
            </tr>
            <tr>
              <td style="width: 180px;">Indikasi Medis</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $dataDetail->indikasi_medis }}</td>
            </tr>
            <tr>
              <td style="width: 180px;">Riwayat Penyakit</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $dataDetail->riwayat_penyakit }}</td>
            </tr>
            <tr>
              <td style="width: 180px;">Riwayat Alergi</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $dataDetail->riwayat_alergi }}</td>
            </tr>
            <tr>
              <td style="width: 180px;">Diagnosa</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $dataDetail->diagnosa }}</td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td colspan="2" style="padding: 5px; background-color: #009b4d; color: white; font-size: 16px; font-weight: bold; text-align: center;">
          RINGKASAN KONDISI PASIEN
        </td>
      </tr>
      <tr>
        <td colspan="2" style="padding: 5px;">
          <table>
            <tr>
              <td style="width: 180px;">Tindakan</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $dataDetail->tindakan }}</td>
            </tr>
            <tr>
              <td style="width: 180px;">Obat</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $dataDetail->obat }}</td>
            </tr>
            <tr>
              <td style="width: 180px;">Cairan</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $dataDetail->cairan }}</td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td colspan="2" style="padding: 5px; background-color: #009b4d; color: white; font-size: 16px; font-weight: bold; text-align: center;">
          MONITORING PASIEN
        </td>
      </tr>
      <tr>
        <td colspan="2" style=" padding: 5px;">
          <table cellpadding="0" cellspacing="0">
            <tr>
              <td style="width: 110px; text-align: center; border: solid 1px black; padding: 3px;">Keadaan Umum</td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px;">Td</td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px;">Nadi</td>
              <td style="width: 100px; text-align: center; border: solid 1px black; padding: 3px;">Pernapasan</td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px;">Suhu</td>
              <td style="width: 75px; text-align: center; border: solid 1px black; padding: 3px;">Nyeri</td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px;">SpO2</td>
              <td style="width: 150px; text-align: center; border: solid 1px black; padding: 3px;">Keterangan</td>
            </tr>
            <tr>
              <td colspan="8" style="padding: 5px; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: center;"> Sebelum Transfer</td>
            </tr>
          </table>
          <table cellpadding="0" cellspacing="0">
            <tr>
              <td style="width: 110px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 100px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 75px; text-align: center; border: solid 1px black;  padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 150px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
            </tr>
            <tr>
              <td colspan="8" style=" padding: 5px; background-color:#009b4d;; color: white; font-size: 14px; font-weight: bold; text-align: center;"> Selama Transfer</td>
            </tr>
          </table>
          <table cellpadding="0" cellspacing="0">
            <tr>
              <td style="width: 110px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 100px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 75px; text-align: center; border: solid 1px black;  padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 150px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
            </tr>
            <tr>
              <td style="width: 110px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 100px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 75px; text-align: center; border: solid 1px black;  padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 150px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
            </tr>
            <tr>
              <td style="width: 110px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 100px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 75px; text-align: center; border: solid 1px black;  padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 150px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
            </tr>
            <tr>
              <td style="width: 110px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 100px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 75px; text-align: center; border: solid 1px black;  padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 150px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
            </tr>
            <tr>
              <td style="width: 110px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 100px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 75px; text-align: center; border: solid 1px black;  padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 150px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
            </tr>
            <tr>
              <td colspan="8" style=" padding: 5px; background-color:#009b4d;; color: white; font-size: 14px; font-weight: bold; text-align: center;"> Sampai RS Tujuan</td>
            </tr>
          </table>
          <table cellpadding="0" cellspacing="0">
            <tr>
              <td style="width: 110px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 100px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 75px; text-align: center; border: solid 1px black;  padding: 3px; height: 10px;"></td>
              <td style="width: 045px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
              <td style="width: 150px; text-align: center; border: solid 1px black; padding: 3px; height: 10px;"></td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td colspan="2" style=" padding: 5px; background-color: #009b4d; color: white; font-size: 16px; font-weight: bold; text-align: center;">
          SERAH TERIMA PASIEN
        </td>
      </tr>
      <tr>
        <td colspan="2" style=" padding: 5px;">
          <table>
            <tr>
              <td style="width: 180px;">Waktu Serah Terima</td>
            </tr>
            <tr>
                <td style="width: 50px;">Tanggal:</td>
                <td style="width: 75px;">Jam:</td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td colspan="2" style="padding: 5px;">
          <table>
            <tr>
              <td style="width: 240px; text-align: center;">Petugas Yang Menyerahkan</td>
              <td style="width: 240px; text-align: center;">Menegetahui</td>
              <td style="width: 240px; text-align: center;">Petugas Penerima</td>
            </tr>
            <tr>
              <td style="height: 50px;"></td>
              <td style="height: 50px;"></td>
              <td style="height: 50px;"></td>
            </tr>
            <tr>
              <td style="width: 240px; text-align: center;">Nama & Tanda Tangan</td>
              <td style="width: 240px; text-align: center;">Nama & Tanda Tangan</td>
              <td style="width: 240px; text-align: center;">Nama & Tanda Tangan</td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
</body>
</html>