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
        <td style="width: 90px; border: 1px solid black;">
          <img src="assets/img/logo-lengkap.png" style="width: 80px; margin: 5px;">
        </td>
        <td style="width: 300px; border: 1px solid black;">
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
        <td style="width: 320px; border: 1px solid black; padding: 5px;">
          <table>
            <tr>
              <td style="width: 090px;">No. RM</td>
              <td style="width: 010px;">:</td>
              <td style="width: 190px;">{{ $data->pasien->nomor_rm }}</td>
              <!-- <img src="images/check.png" style="width: 14px; margin-right: 5px;"> -->
            </tr>
            <tr>
              <td style="width: 090px;">Nama</td>
              <td style="width: 010px;">:</td>
              <td style="width: 190px;">{{ $data->pasien->nama }}</td>
            </tr>
            <tr>
              <td style="width: 090px; vertical-align: top;">Alamat</td>
              <td style="width: 010px; vertical-align: top;">:</td>
              <td style="width: 190px; height: 40px;">{{ $data->pasien->alamat }}</td>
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
        <td colspan="3" style="border: 1px solid black; padding: 5px;">
          Perhatian : <br>
          ~ Harap semua penulisan dilakukan dengan keterbacaan yang jelas, benar dan lengkap.<br>
          ~ Berilah tanda centang pada kotak yang disediakan.<br>
        </td>
      </tr>
      <tr>
        <td colspan="3" style="border: 1px solid black; padding: 5px; background-color: black; color: white; font-size: 16px; font-weight: bold; text-align: center;">
          RUJUKAN PASIEN KELUAR RUMAH SAKIT
        </td>
      </tr>
      <tr>
        <td colspan="3" style="border: 1px solid black; padding: 5px;">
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
        <td colspan="3" style="border: 1px solid black; padding: 5px; background-color: black; color: white; font-size: 16px; font-weight: bold; text-align: center;">
          RINGKASAN KONDISI PASIEN
        </td>
      </tr>
      <tr>
        <td colspan="3" style="border: 1px solid black; padding: 5px;">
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
        <td colspan="3" style="border: 1px solid black; padding: 5px; background-color: black; color: white; font-size: 16px; font-weight: bold; text-align: center;">
          MONITORING PASIEN
        </td>
      </tr>
      <tr>
        <td colspan="3" style="border: 1px solid black; padding: 5px;">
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
              <td colspan="8" style="border: 1px solid black; padding: 5px; background-color:#A5A5A5; color: black; font-size: 14px; font-weight: bold; text-align: center;"> Sebelum Transfer</td>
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
              <td colspan="8" style="border: 1px solid black; padding: 5px; background-color:#A5A5A5; color: black; font-size: 14px; font-weight: bold; text-align: center;"> Selama Transfer</td>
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
              <td colspan="8" style="border: 1px solid black; padding: 5px; background-color:#A5A5A5; color: black; font-size: 14px; font-weight: bold; text-align: center;"> Sampai RS Tujuan</td>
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
        <td colspan="3" style="border: 1px solid black; padding: 5px;">
          <table>
            <tr>
              <td style="width: 180px; font-weight: bold;">Catatan Tambahan :</td>
              <td style="width: 400px;"></td>
            </tr>
            <tr>
              <td style="height: 50px;"></td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td colspan="3" style="border: 1px solid black; padding: 5px; background-color: black; color: white; font-size: 16px; font-weight: bold; text-align: center;">
          SERAH TERIMA PASIEN
        </td>
      </tr>
      <tr>
        <td colspan="3" style="border: 1px solid black; padding: 5px;">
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
        <td colspan="3" style="border: 1px solid black; padding: 5px;">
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