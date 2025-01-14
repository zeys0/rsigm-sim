<style>
  .content {
    width: 100%;
    margin-top: 8px;
    margin-bottom: 8px;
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
    font-size: 14px;
    font-weight: bold;
    text-align: center;
    margin-top: 5px;
  }

  .box-content {
    width: 100px;
    height: 60px;
    text-align: center;
    vertical-align: bottom;
  }
</style>
<page backbottom="5mm" backtop="40mm" style="font-size: 14px;">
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
                email : <u style="color: blue;">rsigm@unissula.ac.id</u>  web : rsigm.unissula.ac.id
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
    <table style="margin-bottom: 10px;">
      <tr>
        <td colspan="2" style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; width: 690px;"> <b style="margin-left: 10px;">a leading islamic dental education and service</b> </td>
      </tr>
    </table>
  </page_header>
  <table style="margin-left: 20px;">
    <tr>
      <td>Perhatian:</td>
    </tr>
    <tr>
      <td>~ Harap semua penulisan dilakukan dengan benar dan lengkap.</td>
    </tr>
    <tr>
      <td>~ Berilah tanda centang pada kotak yang disediakan.</td>
    </tr>
    <tr>
      <td>~ Berilah tanda lingkar pada pilihan yang disediakan.</td>
    </tr>
  </table>
  <div style="width: 100%; text-align: center; font-size: 16px; font-weight: bold; border-top: solid 2px black; border-bottom: solid 2px black; margin: 15px 0px; padding: 10px;">
    CATATAN PERKEMBANGAN PASIEN TERINTEGRASI
  </div>
  <table style="margin-bottom: 10px;">
    <tr>
      <td style="width: 350px; vertical-align: top;">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="width: 110px; font-weight: bold; vertical-align: top;">No. RM</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ $data->pasien->nomor_rm }}</td>
          </tr>
          <tr>
            <td style="width: 110px; font-weight: bold; vertical-align: top;">Nama Pasien</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ $data->inisialPasien }}</td>
          </tr>
          <tr>
            <td style="width: 110px; font-weight: bold; vertical-align: top;">NIK</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ $data->pasien->ktp }}</td>
          </tr>
          <tr>
            <td style="width: 110px; font-weight: bold; vertical-align: top;">Tanggal Lahir</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ Carbon\Carbon::create(date('Y-m-d', strtotime($data->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
          </tr>
          <tr>
            <td style="width: 110px; vertical-align: top; font-weight: bold;">Alamat</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ $data->pasien->alamat }}</td>
          </tr>
        </table>
      </td>
      <td style="width: 350px; vertical-align: top;">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="width: 110px; font-weight: bold; vertical-align: top;">Tgl. Kunjungan</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ Carbon\Carbon::create(date('Y-m-d', strtotime($data->datetime)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
          </tr>
          <tr>
            <td style="width: 110px; font-weight: bold; vertical-align: top;">Mahasiswa</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ $data->log_klinik_integrasi->mahasiswa->name }}</td>
          </tr>
          <tr>
            <td style="width: 110px; font-weight: bold; vertical-align: top;">Nama Dokter</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ ($data->log_klinik_integrasi->getDokter != null ?  $data->log_klinik_integrasi->getDokter->name : '~')}}</td>
          </tr>
          <tr>
            <td style="width: 110px; font-weight: bold; vertical-align: top;">Tujuan Poli</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">Klinik Integrasi</td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
  <div style="width: 100%; background-color:#009b4d; color: white; font-size: 16px; font-weight: bold; margin: 10px 0px; padding: 10px;">
    A. SOAP
  </div>
  <div class="content">
    <div class="content-title">SUBJECTIVE</div>
    <div class="content-value">
      {{ $data->informationKlinikIntegrasi->subjective ?? '' }}
    </div>
  </div>
  <div class="content">
    <div class="content-title">OBJECTIVE</div>
    <div class="content-value">
      {{ $data->informationKlinikIntegrasi->objective ?? '' }}
    </div>
  </div>
  <div class="content">
    <div class="content-title">DIAGNOSA PRIMER</div>
    <div class="content-value">
      @foreach($data->icd10 as $icd10)
        @if($icd10->tipe_icd10 == 'primer')
          <b>{{ $icd10->kode_icd10 }}</b> - {{ $icd10->nama_icd10 }}<br>
        @endif
      @endforeach
      {{ $data->informationKlinikIntegrasi->assesment_freetext ?? '' }}
    </div>
  </div>
  <div class="content">
    <div class="content-title">DIAGNOSA SEKUNDER</div>
    <div class="content-value">
      @foreach($data->icd10 as $icd10)
        @if($icd10->tipe_icd10 == 'sekunder')
          <b>{{ $icd10->kode_icd10 }}</b> - {{ $icd10->nama_icd10 }}<br>
        @endif
      @endforeach
      {{ $data->informationKlinikIntegrasi->assesment_freetext_2 ?? '' }}
    </div>
  </div>
  <div class="content">
    <div class="content-title">PLANNING</div>
    <div class="content-value">
      @foreach($data->icd9 as $icd9)
        <b>{{ $icd9->kode_icd9 }}</b> - {{ $icd9->nama_icd9 }}<br>
      @endforeach
      {{ $data->informationKlinikIntegrasi->planning_freetext ?? '' }}
    </div>
  </div>

  <table style="margin-top: 10px;">
    <tr>
      @if(($data->informationKlinikIntegrasi->persetujuan_klinik_integrasi_ok1 ?? '') == 'on')
        <td class="box-ttd">
          <div class="box-title">
            <img src="images/check.png" style="width: 15px; margin-right: 5px;">OK 1
          </div>
          <div class="box-content">Paraf DPJP</div>
        </td>
      @else
        <td class="box-ttd">
          <div class="box-title">
            <img src="images/uncheck.png" style="width: 15px; margin-right: 5px;">OK 1
          </div>
          <div class="box-content">Paraf DPJP</div>
        </td>
      @endif

      @if(($data->informationKlinikIntegrasi->persetujuan_klinik_integrasi_ok2 ?? '') == 'on')
        <td class="box-ttd">
          <div class="box-title">
            <img src="images/check.png" style="width: 15px; margin-right: 5px;">OK 2
          </div>
          <div class="box-content">Paraf DPJP</div>
        </td>
      @else
        <td class="box-ttd">
          <div class="box-title">
            <img src="images/uncheck.png" style="width: 15px; margin-right: 5px;">OK 2
          </div>
          <div class="box-content">Paraf DPJP</div>
        </td>
      @endif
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
