<!doctype html>
<html>
<head>
  <!-- <meta charset="utf-8"> -->
  <meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
  <title>Resep Dokter</title>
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

<body style="font-size: 12px;">
    <table cellpadding="0" cellspacing="0">
      <!-- <table cellpadding="0" cellspacing="0" style="border: solid 1px black; padding: 4px;"> -->
      <tr>
        <td style="width: 80px;">
            <img src="assets/img/logo.png" style="width: 70px; margin: 10px;">
        </td>
        <td style="width: 480px;">
            <table>
                <tr>
                    <td style="text-align: center; width: 480px; color:#af5088; font-weight: bold; font-size:14px;">RUMAH SAKIT ISLAM GIGI DAN MULUT SULTAN AGUNG
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 480px; font-weight: bold; color:#059555; font-size: 12px; ">UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 480px; font-size: 10px;">JL. Raya Kaligawe Km.4 50112 Telp. (024) 6581803</td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 480px; font-size: 10px;"> <u style="color: blue;">email : rsigm@unissula.ac.id </u>  web : rsigm.unissula.ac.id</td>
                </tr>
            </table>
        </td>
      </tr>
      <tr>
        <td colspan="2" style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 12px; font-weight: bold; text-align: left; width:410px; margin: 5px;">
          <b style="margin-left: 10px;">
            a leading islamic dental education and service
          </b>
        </td>
      </tr>
      <tr>
        <td colspan="2" style="padding: 5px; font-size: 16px; font-weight: bold; text-align: center;">
          RESEP
        </td>
      </tr>
      <tr>
        <td colspan="2">
          <table>
            <tr>
              <td style="width: 075px; vertical-align: top;">Nama Dokter</td>
              <td style="width: 005px; vertical-align: top;">:</td>
              <td style="width: 195px; vertical-align: top;">{{ $data->dokter->name }}</td>
              <td style="width: 085px; vertical-align: top;">Jenis Kelamin</td>
              <td style="width: 005px; vertical-align: top;">:</td>
              <td style="width: 180px; vertical-align: top;">{{ $data->pendaftaran->pasien->kelamin }}</td>
            </tr>
            <tr>
              <td style="width: 075px; vertical-align: top;">SIP</td>
              <td style="width: 005px; vertical-align: top;">:</td>
              <td style="width: 195px; vertical-align: top;"></td>
              <td style="width: 085px; vertical-align: top;">Berat Badan</td>
              <td style="width: 005px; vertical-align: top;">:</td>
              <td style="width: 180px; vertical-align: top;"></td>
            </tr>
            <tr>
              <td style="width: 075px; vertical-align: top;">No. RM</td>
              <td style="width: 005px; vertical-align: top;">:</td>
              <td style="width: 195px; vertical-align: top;">{{ $data->pendaftaran->pasien->nomor_rm }}</td>
              <td style="width: 085px; vertical-align: top;">Tanggal Resep</td>
              <td style="width: 005px; vertical-align: top;">:</td>
              <td style="width: 180px; vertical-align: top;">{{ $data->created_at }}</td>
            </tr>
            <tr>
              <td style="width: 075px; vertical-align: top;">Nama Pasien</td>
              <td style="width: 005px; vertical-align: top;">:</td>
              <td style="width: 195px; vertical-align: top;">{{ $data->pendaftaran->pasien->nama }}</td>
              <td style="width: 085px; vertical-align: top;">Sumber Resep</td>
              <td style="width: 005px; vertical-align: top;">:</td>
              <td style="width: 180px; vertical-align: top;"></td>
            </tr>
            <tr>
              <td style="width: 075px; vertical-align: top;">Tanggal Lahir</td>
              <td style="width: 005px; vertical-align: top;">:</td>
              <td style="width: 195px; vertical-align: top;">{{ $data->pendaftaran->pasien->tanggal_lahir }}</td>
              <td style="width: 085px; vertical-align: top;">Riwayat Alergi</td>
              <td style="width: 005px; vertical-align: top;">:</td>
              <td style="width: 180px; vertical-align: top;">{{ $data->pendaftaran->pasien->alergi }}</td>
            </tr>
        </table>
        </td>
      </tr>
      <tr>
        <td colspan="2" style="vertical-align: top;">
          <table>
            <tr>
              <td style="width: 340px;">
                <table style="font-size: 10px;">
                  <tr>
                    <td style="width: 20px; border-bottom: solid 1px grey; padding: 5px 0px; font-weight: bold;">
                      R/
                    </td>
                    <td style="width: 130px; border-bottom: solid 1px grey; padding: 5px 0px; font-weight: bold;">
                      Nama Obat<br>
                      ETiket
                    </td>
                    <td style="width: 100px; border-bottom: solid 1px grey; padding: 5px 0px; font-weight: bold;">
                      Dosis<br>
                      Keterangan
                    </td>
                    <td style="width: 040px; border-bottom: solid 1px grey; padding: 5px 0px; font-weight: bold;">
                      Jumlah
                    </td>
                    <td style="width: 040px; border-bottom: solid 1px grey; padding: 5px 0px; font-weight: bold;">
                      Satuan
                    </td>
                  </tr>
                  @foreach($data->resep_detail as $detail)
                    <tr>
                      <td style="width: 20px; border-bottom: solid 1px grey; padding: 5px 0px;">
                        R/
                      </td>
                      <td style="width: 130px; border-bottom: solid 1px grey; padding: 5px 0px;">
                        {{ $detail->nama_obat }}<br>
                        {{ $detail->etiket }}
                      </td>
                      <td style="width: 100px; border-bottom: solid 1px grey; padding: 5px 0px;">
                        {{ $detail->dosis }}<br>
                        {{ $detail->keterangan }}
                      </td>
                      <td style="width: 040px; border-bottom: solid 1px grey; padding: 5px 0px;">
                        {{ $detail->jumlah }}
                      </td>
                      <td style="width: 040px; border-bottom: solid 1px grey; padding: 5px 0px;">
                        {{ $detail->nama_satuan }}
                      </td>
                    </tr>
                  @endforeach
                </table>
              </td>
              <td style="width: 230px; border: solid 1px black;">
                <!-- table validation -->
                <table style="font-size: 9px;">
                  <tr>
                    <td colspan="2" style="width: 230px;">Resep Masuk Jam :</td>
                  </tr>
                  <tr>
                    <td style="width: 040px; vertical-align: bottom;">
                      <div style="font-size: 6px; text-align: center; color: grey; border: solid 1px grey; height: 40px; padding: 4px; vertical-align: bottom;">Paraf Petugas</div>
                    </td>
                    <td style="width: 180px;">
                      <b>VALIDASI FARMASI</b><br>
                      <b><u>Telaah Resep</u></b><br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Kejelasan Penulisan<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Tepat Obat<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Tepat Dosis<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Tepat Cara Pemberian<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Tepat Waktu Pemberian<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Efek Samping Potensial<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Duplikasi<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Kontraindikasi<br>
                    </td>
                  </tr>
                  <tr>
                    <td style="width: 040px; vertical-align: bottom;">
                      <div style="font-size: 6px; text-align: center; color: grey; border: solid 1px grey; height: 40px; padding: 4px; vertical-align: bottom;">Paraf Petugas</div>
                    </td>
                    <td style="width: 180px;">
                      <b><u>Telaah Obat</u></b><br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Tepat Pasien<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Tepat Indikasi<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Tepat Obat<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Tepat Dosis<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Tepat Cara Pemberian<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Tepat Dokumentasi<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Waspada Efek Samping<br>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="2" style="width: 230px;">Waktu :</td>
                  </tr>
                  <tr>
                    <td style="width: 040px; vertical-align: bottom;">
                      <div style="font-size: 6px; text-align: center; color: grey; border: solid 1px grey; height: 40px; padding: 4px; vertical-align: bottom;">Paraf Petugas</div>
                    </td>
                    <td style="width: 180px;">
                      <b><u>Penyiapan Obat</u></b><br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Tepat Jumlah<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Tepat Etiket<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Tepat Obat<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Cek Ulang<br>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="2" style="width: 230px;">
                      <table>
                        <tr>
                          <td style="width: 110px;">Waktu :</td>
                          <td style="width: 110px;">Total Waktu Tunggu :</td>
                        </tr>
                        <tr>
                          <td style="width: 110px; height: 20px; vertical-align: bottom;">Non Racikan / Racikan</td>
                          <td style="width: 110px; height: 20px; vertical-align: bottom;"></td>
                        </tr>
                      </table>
                    </td>
                  </tr>
                  <tr>
                    <td style="width: 040px; vertical-align: bottom;">
                      <div style="font-size: 6px; text-align: center; color: grey; border: solid 1px grey; height: 40px; padding: 4px; vertical-align: bottom;">Paraf Petugas</div><br>
                      <div style="font-size: 6px; text-align: center; color: grey; border: solid 1px grey; height: 40px; padding: 4px; vertical-align: bottom;">Paraf Pasien</div>
                    </td>
                    <td style="width: 180px;">
                      <b><u>Penyerahan Obat</u></b><br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Tepat Pasien<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Verifikasi Obat<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Apoteker Menjelaskan Cara Penggunaan Obat<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Pasien Mengulang Penjelasan<br>
                      <img src="images/uncheck.png" style="width: 9px; margin-right: 4px;"> Obat Sudah Diserahkan<br><br>
                      Catatan :<br><br><br>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="2" style="width: 230px; text-align: center;">
                      <b>Klarifikasi / Konfirmasi</b><br>
                      <table>
                        <tr>
                          <td style="text-align: center; width: 110px;">Tanggal</td>
                          <td style="text-align: center; width: 110px;">Jam</td>
                        </tr>
                        <tr>
                          <td style="text-align: center; width: 110px; height: 16px;"></td>
                          <td style="text-align: center; width: 110px; height: 16px;"></td>
                        </tr>
                        <tr>
                          <td style="text-align: center; width: 110px;">( ............... )</td>
                          <td style="text-align: center; width: 110px;">( ............... )</td>
                        </tr>
                      </table>
                      <div style="width: 100%; text-align: center;">*) paraf dan nama jelas</div>
                    </td>
                  </tr>
                </table>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
    <div style="position: absolute; bottom: 20px; left: 20px; width: 300px; text-align: center;">"Setiap penyakit ada obatnya. Apabila ditemukan obat yang tepat untuk penyakit, akan sembuhlah penyakit itu dengan izin Allah 'azza wajalla." (HR Muslim)</div>
</body>
</html>
