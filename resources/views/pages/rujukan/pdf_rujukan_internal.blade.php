<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>Rujukan Internal</title>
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
            <td style="text-align: center; width: 630px; color:#af5088; font-weight: bold; font-size: 20px;">RUMAH SAKIT
              ISLAM GIGI DAN MULUT SULTAN AGUNG
            </td>
          </tr>
          <tr>
            <td style="text-align: center; width: 630px; font-weight: bold; color:#059555; font-size: 16px; ">
              UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)
            </td>
          </tr>
          <tr>
            <td style="text-align: center; width: 630px; font-size: 14px;">JL. Raya Kaligawe Km.4 50112 Telp. (024)
              6581803</td>
          </tr>
          <tr>
            <td style="text-align: center; width: 630px; font-size: 12px;"> <u style="color: blue;">email :
                rsigm@unissula.ac.id </u> web : rsigm.unissula.ac.id</td>
          </tr>
        </table>
      </td>
    </tr>
    <tr>
      <td colspan="2" style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; width: 720px; margin: 10px;"> <b style="margin-left: 10px;">a leading islamic dental education and service</b> </td>
    </tr>
    <tr>
      <td colspan="2"
        style=" padding: 5px; color: black; font-size: 16px; font-weight: bold; text-align: center; height: 40px">
        FORM RUJUKAN INTERNAL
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
            <td style="width: 180px;">Jenis Kelamin</td>
            <td style="width: 010px;">:</td>
            <td style="width: 400px;">{{ $data->pasien->kelamin }}</td>
          </tr>
          <tr>
            <td style="width: 180px;">Tanggal Lahir</td>
            <td style="width: 010px;">:</td>
            <td style="width: 400px;">{{ Carbon\Carbon::create(date('Y-m-d',
              strtotime($data->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
          </tr>
          <tr>
            <td style="width: 180px; vertical-align: top;">Alamat</td>
            <td style="width: 010px; vertical-align: top;">:</td>
            <td style="width: 400px;">{{ $data->pasien->alamat }}</td>
          </tr>
        </table>
      </td>
    </tr>
    <hr>
    <tr>
      <td colspan="2" style=" padding: 5px;">
        <table>
          <tr>
            <td style="width: 180px;">Rujukan Ke</td>
            <td style="width: 010px;">:</td>
            <td style="width: 400px;">{{ $data->rujukanKe->riwayat_pasien_asal->master_unit->unit }}</td>
          </tr>
          <tr>
            <td style="width: 180px; vertical-align: top;">Status</td>
            <td style="width: 010px; vertical-align: top;">:</td>
            <td style="width: 400px;">{{ $data->status_rujukan }}</td>
          </tr>
          <tr>
            <td style="width: 180px;">Anamnesa</td>
            <td style="width: 010px;">:</td>
            <td style="width: 400px;">{{ $data->anamnesa_rujukan }}</td>
          </tr>
          <tr>
            <td style="width: 180px;">Keperluan</td>
            <td style="width: 010px;">:</td>
            <td style="width: 400px;">{{ $data->keperluan_rujukan }}</td>
          </tr>
          <tr>
            <td style="width: 180px;">Keterangan</td>
            <td style="width: 010px;">:</td>
            <td style="width: 400px;">{{ $data->rujukanKe->description }}</td>
          </tr>
        </table>
      </td>
    </tr>

    <hr>
      <tr>
        <td colspan="2" style=" padding: 5px;">
          <table cellpadding="0" cellspacing="0" style="width: 100%;">
            <tr>
              <td style="width: 180px;">Diagnosa</td>
              <td style="width: 010px;"></td>
              <td></td>
            </tr>
            <tr>
              <th style="text-align: center; border: solid 1px black; padding: 3px;">Kode ICD10</th>
              <th style="text-align: center; border: solid 1px black; padding: 3px;">Nama ICD10</th>
              <th style="text-align: center; border: solid 1px black; padding: 3px;">Tipe ICD10</th>
            </tr>
            @foreach ($icd10list as $icd10list)
            <tr>
              <td style="text-align: center; border: solid 1px black; padding: 3px;">{{ $icd10list->kode_icd10 }}</td>
              <td style="text-align: center; border: solid 1px black; padding: 3px;">{{ $icd10list->nama_icd10 }}</td>
              <td style="text-align: center; border: solid 1px black; padding: 3px;">{{ $icd10list->tipe_icd10 }}</td>
            </tr>
            @endforeach
          </table>
        </td>
      </tr>
    <hr>
    <tr>
      <td colspan="2" style=" padding: 5px;">
          <table>
                <tr>
                  <td style="width: 180px;text-align: start;">Intruksi</td>
                  <td></td>
                  <td></td>
                </tr>
                <tr>
                  <td style="width: 180px;height: 100px;vertical-align: top;padding-top: 10px;">{{ $data->intruksi_rujukan }}</td>
                  <td></td>
                  <td></td>
                </tr>
                <tr>
                    <td colspan="2" style=" padding: 5px;">
                      <table>
                        <tr>
                          <td style="width: 240px; text-align: center;"></td>
                          <td style="width: 240px; text-align: center;"></td>
                          <td style="width: 240px; text-align: center;">Tgl/Jam<br>DPJP Utama</td>
                        </tr>
                        <tr>
                          <td style="height: 50px;"></td>
                          <td style="height: 50px;"></td>
                          <td style="height: 50px;"></td>
                        </tr>
                        <tr>
                          <td style="width: 240px; text-align: center;"></td>
                          <td style="width: 240px; text-align: center;"></td>
                          <td style="width: 240px; text-align: center;">{{ $data->dokterPerujuk->name }}</td>
                        </tr>
                      </table>
                    </td>
                  </tr>
          </table>
      </td>
    </tr>
    <hr>
    <tr>
        <td colspan="2" style=" padding: 5px;">
            <table>
                  <tr>
                    <td style="width: 180px;text-align: start;">Jawaban Konsultasi (Bila ada)</td>
                    <td></td>
                    <td></td>
                  </tr>
                  <tr>
                    <td style="width: 180px;height: 100px;vertical-align: top;padding-top: 10px;">{{ $data->jawaban_konsultasi }}</td>
                    <td></td>
                    <td></td>
                  </tr>
                  <tr>
                      <td colspan="2" style=" padding: 5px;">
                        <table>
                          <tr>
                            <td style="width: 240px; text-align: center;"></td>
                            <td style="width: 240px; text-align: center;"></td>
                            <td style="width: 240px; text-align: center;">Tgl/Jam<br>DPJP Konsultan</td>
                          </tr>
                          <tr>
                            <td style="height: 50px;"></td>
                            <td style="height: 50px;"></td>
                            <td style="height: 50px;"></td>
                          </tr>
                          <tr>
                            <td style="width: 240px; text-align: center;"></td>
                            <td style="width: 240px; text-align: center;"></td>
                            <td style="width: 240px; text-align: center;">{{ $data->dokterKondultan->name }}</td>
                          </tr>
                        </table>
                      </td>
                    </tr>
            </table>
        </td>
    </tr>
  </table>
</body>

</html>
