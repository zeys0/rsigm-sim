<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>Rujukan Internal</title>
</head>

<body style="font-size: 14px;padding: 20px;">
  <table cellpadding="0" cellspacing="0">
    <tr>
      <td style="width: 90px; ">
        <img src="assets/img/logo.png" style="width: 90px;">
      </td>
      <td style="width: 650px;">
        <table>
          <tr>
            <td style="text-align: center; width: 630px; color:#af5088; font-weight: bold; font-size: 20px;">
              RUMAH SAKIT ISLAM GIGI DAN MULUT SULTAN AGUNG</td>
          </tr>
          <tr>
            <td style="text-align: center; width: 630px; font-weight: bold; color:#059555; font-size: 16px; ">
              UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)</td>
          </tr>
          <tr>
            <td style="text-align: center; width: 630px; font-size: 14px;">JL. Raya Kaligawe Km.4 50112
              Telp. (024) 6581803</td>
          </tr>
          <tr>
            <td style="text-align: center; width: 630px; font-size: 12px;"> <u style="color: blue;">email :
                rsigm@unissula.ac.id </u> web : rsigm.unissula.ac.id</td>
          </tr>
        </table>
      </td>
    </tr>
    <tr>
      <td colspan="2"
        style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; margin: 10px;">
        <b style="margin-left: 10px;">a leading islamic dental education and service</b>
      </td>
    </tr>
  </table>
  <table cellpadding="0" cellspacing="0">
    <tr>
      <td
        style="width: 720px;padding: 5px; color: black; font-size: 16px; font-weight: bold; text-align: center; height: 40px;">
        FORM RUJUKAN INTERNAL
      </td>
    </tr>
  </table>
  <table cellpadding="1" cellspacing="2" style=" margin-top: 5px;" width="100%; ">
    <tr>
      <td style="font-size: 14px; width: 100px;">No. RM</td>
      <td style="font-size: 14px; text-align: center; width: 10px;">:</td>
      <td style="font-size: 14px; width: 300px;">{{ $data->pasien->nomor_rm }}</td>
      <td style="font-size: 14px; width: 100px;">Tanggal Lahir</td>
      <td style="font-size: 14px; text-align: center; width: 10px;">:</td>
      <td style="font-size: 14px;">{{ \Carbon\Carbon::parse($data->pasien->tanggal_lahir)->format('d-m-Y') }}</td>
    </tr>
    <tr>
      <td style="font-size: 14px; width: 100px;">Nama Pasien</td>
      <td style="font-size: 14px; text-align: center; width: 10px;">:</td>
      <td style="font-size: 14px;">{{ $data->pasien->nama }}</td>
      <td style="font-size: 14px; width: 100px;">Tipe Pasien</td>
      <td style="font-size: 14px; text-align: center; width: 10px;">:</td>
      <td style="font-size: 14px;">{{ $oral->tipe_pasien }}</td>
    </tr>
    <tr>
      <td style="font-size: 14px; width: 100px;">Jenis Kelamin</td>
      <td style="font-size: 14px; text-align: center; width: 10px;">:</td>
      <td style="font-size: 14px;">{{ $data->pasien->kelamin }}</td>
      <td style="font-size: 14px; width: 100px;" valign="top">Alamat</td>
      <td style="font-size: 14px; text-align: center; width: 10px;" valign="top">:</td>
      <td style="font-size: 14px;" valign="top" rowspan="2">{{ $data->pasien->alamat }}</td>
    </tr>
  </table>
  <table style="margin-top: 10px;border: 1px solid black;" cellpadding="2" cellspacing="0" width="100%;">
    <tr>
      <td style="width: 100px;padding: 5px;border-bottom: 1px solid black;">Bagian</td>
      <td style="width: 010px;padding: 5px;border-bottom: 1px solid black;">:</td>
      <td style="width: 590px;padding: 5px;border-bottom: 1px solid black;">{{
        $data->rujukanKe->riwayat_pasien_asal->master_unit->unit }}</td>
    </tr>
    <tr>
      <td style="width: 100px;padding: 5px;vertical-align: top;border-bottom: 1px solid black;">Status</td>
      <td style="width: 010px;padding: 5px;vertical-align: top;border-bottom: 1px solid black;">:</td>
      <td style="width: 590px;padding: 5px;border-bottom: 1px solid black;">
        <img src="images/{{ ($data->status_rujukan == 'Asuransi Lain') ? 'check' : 'uncheck'}}.png"
          style="width: 15px; margin-right: 5px;"> Asuransi Lain
        <div style="display: inline;width: 30px;"></div>
        <img src="images/{{ ($data->status_rujukan == 'BPJS') ? 'check' : 'uncheck'}}.png"
          style="width: 15px; margin-right: 5px;"> BPJS
        <div style="display: inline;width: 30px;"></div>
        <img src="images/{{ ($data->status_rujukan == 'Umum') ? 'check' : 'uncheck'}}.png"
          style="width: 15px; margin-right: 5px;"> Umum
      </td>
    </tr>
    <tr>
      <td colspan="3" style="padding: 5px;border-bottom: 1px solid black;">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="width: 240px;">Diagnosa</td>
            <td style="width: 240px;"></td>
            <td style="width: 240px;"></td>
          </tr>
          <tr>
            <th style="text-align: center; border: solid 1px black; padding: 3px;">Kode ICD10</th>
            <th style="text-align: center; border: solid 1px black; padding: 3px;">Nama ICD10</th>
            <th style="text-align: center; border: solid 1px black; padding: 3px;">Tipe ICD10</th>
          </tr>
          @if ($icd10list->isNotEmpty())
          @foreach ($icd10list as $icd10)
          <tr>
            <td style="text-align: center; border: solid 1px black; padding: 3px;">{{ $icd10->kode_icd10 }}</td>
            <td style="text-align: center; border: solid 1px black; padding: 3px;">{{ $icd10->nama_icd10 }}</td>
            <td style="text-align: center; border: solid 1px black; padding: 3px;">{{ $icd10->tipe_icd10 }}</td>
          </tr>
          @endforeach
          @else
          <tr>
            <td colspan="3"  style="text-align:center;margin: auto;">Belum ada data ICD10 yang tersimpan</td>
          </tr>
          @endif
        </table>
      </td>
    </tr>
    <tr>
      <td style="width: 100px;padding: 5px;border-bottom: 1px solid black;">Anamnesa</td>
      <td style="width: 010px;padding: 5px;border-bottom: 1px solid black;">:</td>
      <td style="width: 590px;padding: 5px;border-bottom: 1px solid black;">{{ $data->anamnesa_rujukan }}</td>
    </tr>
    <tr>
      <td style="width: 100px;padding: 5px;border-bottom: 1px solid black;">Keperluan</td>
      <td style="width: 010px;padding: 5px;border-bottom: 1px solid black;">:</td>
      <td style="width: 590px;padding: 10px 0;border-bottom: 1px solid black;">
        <img src="images/{{ ($data->keperluan_rujukan == 'Konsultasi') ? 'check' : 'uncheck'}}.png"
          style="width: 15px; margin-right: 5px;"> Konsultasi
        <div style="display: inline;width: 30px;"></div>
        <img src="images/{{ ($data->keperluan_rujukan == 'Rawat Bersama') ? 'check' : 'uncheck'}}.png"
          style="width: 15px; margin-right: 5px;"> Rawat Bersama
        <div style="display: inline;width: 30px;"></div>
        <img src="images/{{ ($data->keperluan_rujukan == 'Alih Rawat') ? 'check' : 'uncheck'}}.png"
          style="width: 15px; margin-right: 5px;"> Alih Rawat
      </td>
    </tr>
    <tr>
      <td colspan="3" style=" padding: 5px; border-bottom: 1px solid black;">
        <table>
          <tr>
            <td colspan="3" style="text-align: start;">Intruksi</td>
          </tr>
          <tr>
            <td colspan="3" style="height: 100px;vertical-align: top;padding-top: 10px;">{{
              $data->intruksi_rujukan }}</td>
          </tr>
          <tr>
            <td colspan="3" style=" padding: 5px;">
              <table>
                <tr>
                  <td style="width: 233px; text-align: center;"></td>
                  <td style="width: 233px; text-align: center;"></td>
                  <td style="width: 233px; text-align: center;">{{
                    \Carbon\Carbon::parse($data->created_at)->format('d/m/Y / H:i:s') }}<br>DPJP Utama</td>
                </tr>
                <tr>
                  <td style="height: 50px;"></td>
                  <td style="height: 50px;"></td>
                  <td style="height: 50px;"></td>
                </tr>
                <tr>
                  <td style="width: 233px; text-align: center;"></td>
                  <td style="width: 233px; text-align: center;"></td>
                  <td style="width: 233px; text-align: center;">{{ $data->dokterPerujuk->name }}</td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </td>
    </tr>
    <tr>
      <td colspan="3" style=" padding: 5px;">
        <table>
          <tr>
            <td colspan="3" style="width: 180px;text-align: start;">Jawaban Konsultasi (Bila ada)</td>
          </tr>
          <tr>
            <td colspan="3" style="width: 180px;height: 100px;vertical-align: top;padding-top: 10px;">{{
              $data->jawaban_konsultasi }}</td>
          </tr>
          <tr>
            <td colspan="3" style=" padding: 5px;">
              <table>
                <tr>
                  <td style="width: 233px; text-align: center;"></td>
                  <td style="width: 233px; text-align: center;"></td>
                  <td style="width: 233px; text-align: center;">{{
                    \Carbon\Carbon::parse($data->created_at)->format('d/m/Y / H:i:s') }}<br>DPJP Konsultan</td>
                </tr>
                <tr>
                  <td style="height: 50px;"></td>
                  <td style="height: 50px;"></td>
                  <td style="height: 50px;"></td>
                </tr>
                <tr>
                  <td style="width: 233px; text-align: center;"></td>
                  <td style="width: 233px; text-align: center;"></td>
                  <td style="width: 233px; text-align: center;">{{ $data->dokterKondultan->name }}
                  </td>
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
