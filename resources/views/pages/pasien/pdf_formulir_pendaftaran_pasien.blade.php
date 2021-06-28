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
    <table cellpadding="0" cellspacing="0" style="padding-left: 30px;">
      <tr>
        <td style="width: 100px;">
            <img src="assets/img/logo.png" style="width: 90px; margin: 10px;">
        </td>
        <td style="width: 550px;"> 
            <table>
                <tr>
                    <td style="text-align: center; width: 550px; color:#af5088; font-weight: bold; font-size:18px;">RUMAH SAKIT ISLAM GIGI DAN MULUT SULTAN AGUNG
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 550px; font-weight: bold; color:#059555; font-size: 16px; ">UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 550px; font-size: 14px;">JL. Raya Kaligawe Km.4 50112 Telp. (024) 6581803</td>
                </tr>
                <tr>
                    <td style="text-align: center; width: 550px; font-size: 12px;"> <u style="color: blue;">email : rsigm@unissula.ac.id </u>  web : rsigm.unissula.ac.id</td>
                </tr>
            </table>
        </td>
      </tr>
      <tr>
        <td colspan="2">
          <table style="margin-bottom: 10px; width: 700px;">
            <tr> 
                <td colspan="2" style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; width:660px; margin: 5px;"> <b style="margin-left: 10px;">a leading islamic dental education and service</b> </td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td colspan="2" style="padding: 5px; color:black; font-size: 16px; font-weight: bold; text-align: center;">
          FORMULIR PENDAFTARAN PASIEN
        </td>
      </tr>
      <tr> 
        <td colspan="2"> 
          <table>
                <tr>
                  <td style="width: 165px; text-align: center; height: 40px;">
                        @if($data->instalasi_id == '2')
                          <img src="images/check.png" style="width: 15px; margin-right: 5px;"> Rawat Jalan
                        @else 
                        <img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"> Rawat Jalan
                        @endif
                  </td>
                  <td style="width: 165px; text-align: center;">
                       @if($data->instalasi_id == '3')
                          <img src="images/check.png" style="width: 15px; margin-right: 5px;"> Rawat Inap
                       @else 
                         <img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"> Rawat Inap
                       @endif
                  </td>
                  <td style="width: 165px; text-align: center;">
                    @if($data->instalasi_id == '1')
                        <img src="images/check.png" style="width: 15px; margin-right: 5px;"> IGD
                    @else 
                       <img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"> IGD
                    @endif
                  </td>
                  <td style="width: 165px; text-align: center;">
                    @if($data->instalasi_id == '4')
                        <img src="images/check.png" style="width: 15px; margin-right: 5px;"> Klinik Integrasi
                    @else 
                       <img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"> Klinik Integrasi
                    @endif
                  </td>
                </tr>
          </table>
        </td>
      </tr>
      <tr>
          <td colspan="2" style="padding-left: 10px; font-weight: bold; font-size: 14px;"> I. DATA WAJIB </td>
      </tr>
      <tr>
        <td colspan="2" style="padding-left: 20px;">
          <table>
            <tr>
              <td style="width: 200px;">NAMA</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ strtoupper($data->pasien->nama) }}</td>
            </tr>
            <tr>
              <td style="width: 200px;">NOMOR REKAM MEDIS</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ $data->pasien->nomor_rm ?? '-' }}</td>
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
                  {{ $data->pasien->ktp ?? '-' }}
                @elseif (!empty($data->pasien->sim))
                  {{ $data->pasien->sim ?? '-' }}
                @else
                  {{ $data->pasien->passport ?? '-' }}
                @endif
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">TANGGAL LAHIR</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ Carbon\Carbon::create(date('Y-m-d', strtotime($data->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }} </td>
            </tr>
            <tr>
              <td style="width: 200px;">UMUR</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ Carbon\Carbon::parse($data->pasien->tanggal_lahir)->age }} </td>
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
                    {{ ($data->pasien->pasien_pendidikan) ? strtoupper($data->pasien->pasien_pendidikan->pendidikan) : '-' }}
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">PEKERJAAN </td> 
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">
                @if($data->pasien->pasien_pekerjaan === null)
                    Belum Terinput
                @else
                    {{ ($data->pasien->pasien_pekerjaan) ? strtoupper($data->pasien->pasien_pekerjaan->pekerjaan) : '-' }}
                @endif
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">AGAMA </td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">
                    {{ ($data->pasien->agama) ? strtoupper($data->pasien->agama) : '-' }}
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">STATUS PERNIKAHAN </td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">
                    {{ ($data->pasien->status_pernikahan) ? strtoupper($data->pasien->status_pernikahan) : '-' }}
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">GOLONGAN DARAH</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">
                    {{ ($data->pasien->golongan_darah) ? strtoupper($data->pasien->golongan_darah) : '-' }}
              </td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
          <td colspan="2"><hr></td>
      </tr>
      <tr>
        <td colspan="2" style="padding-left: 10px; font-weight: bold; font-size: 14px;"> II. ALAMAT </td>
      </tr>
      <tr>
        <td colspan="2" style="padding-left: 20px;">
          <table>
            <tr>
              <td style="width: 200px;">ALAMAT LENGKAP</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ strtoupper($data->pasien->alamat) }}</td>
            </tr>
            <tr>
              <td style="width: 200px;">KOTA</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ ($data->pasien->wilayah_kelurahan) ? strtoupper($data->pasien->wilayah_kelurahan->wilayah_kecamatan->wilayah_kota->nama) : '-' }}</td>
            </tr>
            <tr>
              <td style="width: 200px;">PROVINSI</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ ($data->pasien->wilayah_kelurahan) ? strtoupper($data->pasien->wilayah_kelurahan->wilayah_kecamatan->wilayah_kota->wilayah_provinsi->nama) : '-' }}</td>
            </tr>
            <tr>
              <td style="width: 200px;">NEGARA</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">INDONESIA</td>
            </tr>
            <tr>
              <td style="width: 200px;">NO. TELEPON </td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ ($data->pasien->telp) ? strtoupper($data->pasien->telp) : $data->pasien->telepon }}</td>
            </tr>
          </table>
        </td>        
      </tr>
      <tr>
        <td colspan="2"><hr></td>
      </tr>
      <tr>
        <td colspan="2" style="padding-left: 10px; font-weight: bold; font-size: 14px;"> II. DATA PENDUKUNG </td>
      </tr>
      <tr>
        <td colspan="2" style="padding-left: 20px;">
          <table>
            <tr>
              <td style="width: 200px;">PENANGGUNG JAWAB</td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">
                @if(!empty($dataDetail))
                  {{ $dataDetail->penangung_jawab_hubungan ?? '-' }}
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
                  {{ strtoupper($dataDetail->penanggung_jawab_nama ?? '-') }}
                @else
                  {{ strtoupper($data->pasien->nama )}}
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
                {{ strtoupper($dataDetail->penanggung_jawab_alamat ?? '-') }}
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
                {{ strtoupper($dataDetail->penanggung_jawab_pekerjaan ?? '-') }}
              @else
                -
              @endif
              </td>
            </tr>
            <tr>
              <td style="width: 200px;">ALERGI OBAT/MAKANAN </td>
              <td style="width: 010px;">:</td>
              <td style="width: 400px;">{{ ($data->pasien->alergi) ? strtoupper($data->pasien->alergi) : '-' }}</td>
            </tr>
          </table>
        </td> 
      </tr>
      <tr>
        <td colspan="2">
          <table>
            <tr>
              <td style="width: 225px; text-align: center;"></td>
              <td style="width: 225px; text-align: center;"></td>
              <td style="width: 225px; text-align: center;">SEMARANG, {{ Carbon\Carbon::create(date('Y-m-d', strtotime($data->created_at)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
            </tr>
            <tr>
              <td style="width: 225px; text-align: center;"></td>
              <td style="width: 225px; text-align: center;"></td>
              <td style="width: 225px; text-align: center;">TTD</td>
            </tr>
            <tr>
              <td style="height: 70px;"></td>
              <td style="height: 70px;"></td>
              <td style="height: 70px;"></td>
            </tr>
            <tr>
              <td style="width: 225px; text-align: center;"></td>
              <td style="width: 225px; text-align: center;"></td>
              <td><hr></td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  <page_footer>
    <table>
      <tr>
        <td style="width: 370px;">
          Dicetak tanggal: {{ $data->printDate }}, Oleh:  {{ $data->printedBy }}
        </td>
        <td style="text-align: right; width: 370px;">
          Halaman [[page_cu]] Dari [[page_nb]]
        </td>
      </tr>
    </table>
  </page_footer>

</body>
</html>
