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
        <td colspan="3" style="padding: 10px;"> 
          <table>
                <tr>
                  <td style="width: 225px; text-align: center;">
                        @if($data->instalasi_id == '1')
                          <img src="images/check.png" style="width: 15px; margin-right: 5px;"> Rawat Jalan
                        @else 
                        <img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"> Rawat Jalan
                        @endif
                  </td>
                  <td style="width: 225px; text-align: center;">
                       @if($data->instalasi_id == '2')
                          <img src="images/check.png" style="width: 15px; margin-right: 5px;"> Rawat Inap
                       @else 
                         <img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"> Rawat Inap
                       @endif
                  </td>
                  <td style="width: 225px; text-align: center;">
                    @if($data->instalasi_id == '3')
                        <img src="images/check.png" style="width: 15px; margin-right: 5px;"> IGD
                    @else 
                       <img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"> IGD
                    @endif
                  </td>
                </tr>
          </table>
        </td>
      </tr>
      <tr>
          <td colspan="3" style="padding-left: 10px; font-weight: bold; font-size: 14px;"> I. DATA WAJIB </td>
      </tr>
      <tr>
        <td colspan="3" style="padding-left: 20px;">
          <table>
            <tr>
              <td style="width: 200px;">NAMA</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ strtoupper($data->pasien->nama) }}</td>
            </tr>
            <tr>
              <td style="width: 200px;">JENIS KARTU IDENTITAS</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">@if(!empty($data->pasien->ktp))
                                            KTP
                                        @elseif (!empty($data->pasien->sim))
                                            SIM
                                        @else
                                            PASSPORT
                                        @endif
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">NO. IDENTITAS</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">
                @if(!empty($data->pasien->ktp))
                  {{ $data->pasien->ktp }}
                @elseif (!empty($data->pasien->sim))
                  {{ $data->pasien->sim }}
                @else
                  {{ $data->pasien->passport }}
                @endif
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">JENIS KELAMIN</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">
                @if($data->pasien->kelamin == 'Laki-laki')
                    LAKI-LAKI
                @else
                    PEREMPUAN
                @endif
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">PENDIDIKAN TERAKHIR </td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">
                    {{ strtoupper($data->pasien->pasien_pendidikan->pendidikan) }}
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">PEKERJAAN </td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">
                    {{ strtoupper($data->pasien->pasien_pekerjaan->pekerjaan) }}
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">AGAMA </td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">
                    {{ strtoupper($data->pasien->agama) }}
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">STATUS PERNIKAHAN </td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">
                    {{ strtoupper($data->pasien->status_pernikahan) }}
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">GOLONGAN DARAH</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">
                    {{ strtoupper($data->pasien->golongan_darah) }}
              </td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
          <td colspan="3"><hr></td>
      </tr>
      <tr>
        <td colspan="3" style="padding-left: 10px; font-weight: bold; font-size: 14px;"> II. ALAMAT </td>
      </tr>
      <tr>
        <td colspan="3" style="padding-left: 20px;">
          <table>
            <tr>
              <td style="width: 200px;">ALAMAT LENGKAP</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ strtoupper($data->pasien->alamat) }}</td>
            </tr>
            <tr>
              <td style="width: 200px;">KOTA</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ strtoupper($data->pasien->wilayah_kelurahan->wilayah_kecamatan->wilayah_kota->nama) }}</td>
            </tr>
            <tr>
              <td style="width: 200px;">PROVINSI</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ strtoupper($data->pasien->wilayah_kelurahan->wilayah_kecamatan->wilayah_kota->wilayah_provinsi->nama) }}</td>
            </tr>
            <tr>
              <td style="width: 200px;">NEGARA</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">INDONESIA</td>
            </tr>
            <tr>
              <td style="width: 200px;">NO. TELEPON </td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ strtoupper($data->pasien->telp) }}</td>
            </tr>
          </table>
        </td>        
      </tr>
      <tr>
        <td colspan="3"><hr></td>
      </tr>
      <tr>
        <td colspan="3" style="padding-left: 10px; font-weight: bold; font-size: 14px;"> II. DATA PENDUKUNG </td>
      </tr>
      <tr>
        <td colspan="3" style="padding: 20px;">
          <table>
            <tr>
              <td style="width: 200px;">PENANGGUNG JAWAB</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">
                @if(!empty($dataDetail))
                  ORANG LAIN
                @else 
                  DIRI SENDIRI
                @endif
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">NAMA</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">
                @if(!empty($dataDetail->penanggung_jawab_nama))
                  {{ strtoupper($dataDetail->penanggung_jawab_nama) }}
                @else
                  -
                @endif
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">OPERATOR</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;"></td>
            </tr>
            <tr>
              <td style="width: 200px;">ALAMAT</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">
              @if(!empty($dataDetail->penanggung_jawab_alamat))
                {{ strtoupper($dataDetail->penanggung_jawab_alamat) }}
              @else
                -
              @endif
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">PEKERJAAN </td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">
              @if(!empty($dataDetail->penanggung_jawab_pekerjaan))
                {{ strtoupper($dataDetail->penanggung_jawab_pekerjaan) }}
              @else
                -
              @endif
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">ALERGI OBAT/MAKANAN </td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ strtoupper($data->pasien->alergi) }}</td>
            </tr>
          </table>
        </td> 
      </tr>
      <tr>
        <td colspan="3">
          <table>
            <tr>
              <td style="width: 240px; text-align: center;"></td>
              <td style="width: 240px; text-align: center;"></td>
              <td style="width: 240px; text-align: center;">SEMARANG, {{ Carbon\Carbon::create(date('Y-m-d', strtotime($data->created_at)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
            </tr>
            <tr>
              <td style="width: 240px; text-align: center;"></td>
              <td style="width: 240px; text-align: center;"></td>
              <td style="width: 240px; text-align: center;">TTD</td>
            </tr>
            <tr>
              <td style="height: 70px;"></td>
              <td style="height: 70px;"></td>
              <td style="height: 70px;"></td>
            </tr>
            <tr>
              <td style="width: 240px; text-align: center;"></td>
              <td style="width: 240px; text-align: center;"></td>
              <td><hr></td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  <page_footer>
    <table>
      <tr>
        <td>
          <p>Dicetak tanggal: {{ $data->printDate }}, Oleh:  {{ $data->printedBy }}</p>
        </td>
        <td style="width: 300px;"></td>
        <td>
          <p>Halaman [[page_cu]]/ Dari [[page_nb]]</p>
        </td>
      </tr>
    </table>
  </page_footer>

</body>
</html>