<style>
  .content {
    width: 100%;
    margin-top: 10px;
    margin-bottom: 10px;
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
    font-size: 16px;
    font-weight: bold;
    text-align: center;
    margin-top: 5px;
  }

  .box-content {
    width: 100px;
    height: 70px;
    text-align: center;
    vertical-align: bottom;
  }
</style>
<page backbottom="5mm" backtop="25mm" style="font-size: 14px;">
  <page_header>
    <table cellpadding="0" cellspacing="0">
      <tr>
        <td style="width: 200px; ">
          <img src="assets/img/logo_rsi.png" style="width: 200px; margin: 10px;">
        </td>
        <td style="width: 480px; ">
          <table>
            <tr>
              <td style="text-align: center; width: 480px; font-weight: bold; font-size: 18px;">
                Catatan Perkembangan Pasien Terintegrasi
              </td>
            </tr>
            <tr>
              <td style="text-align: center; width: 480px; font-weight: bold; font-size: 18px;">
                RSIGM Sultan Agung Semarang
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </page_header>
  <table style="margin-bottom: 10px;">
    <tr>
      <td style="width: 350px; vertical-align: top;">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="width: 110px; font-weight: bold; vertical-align: top;">No. Pendaftaran</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ $data->nomor_pendaftaran }}</td>
          </tr>
          <tr>
            <td style="width: 110px; font-weight: bold; vertical-align: top;">No. RM</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ $data->pasien->nomor_rm }}</td>
          </tr>
          <tr>
            <td style="width: 110px; font-weight: bold; vertical-align: top;">Nama Pasien</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ $data->pasien->nama }}</td>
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
            <td style="width: 110px; vertical-align: top; font-weight: bold;">Kelamin</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ $data->pasien->kelamin }}</td>
          </tr>
        </table>
      </td>
      <td style="width: 350px; vertical-align: top;">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="width: 110px; font-weight: bold; vertical-align: top;">Poli</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ $data->log_spesialis->first()->unit->unit }}</td>
          </tr>
          <tr>
            <td style="width: 110px; font-weight: bold; vertical-align: top;">Dokter</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">{{ ($data->log_spesialis->first()->dokter != null ?  $data->log_spesialis->first()->dokter->name : '~')}}</td>
          </tr>
          <tr>
            <td style="width: 110px; font-weight: bold; vertical-align: top;">Jns. Pasien</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">UMUM / BPJS</td>
          </tr>
          <tr>
            <td style="width: 110px; font-weight: bold; vertical-align: top;">Jns. Rawat</td>
            <td style="width: 10px; vertical-align: top;">:</td>
            <td style="width: 250px; vertical-align: top;">Rawat Jalan</td>
          </tr>
        </table>
      </td>
    </tr>
  </table>

  <table cellpadding="0" cellspacing="0" border="1" style="margin-top: 10px;">
    <tr>
      <td colspan="2" style="width: 300px; text-align: center; font-weight: bold; padding: 4px 10px;">RESUME PEMERIKSAAN</td>
      <td style="width: 200px;text-align: center; font-weight: bold; padding: 4px 10px;">ICD CODE</td>
    </tr>
    <tr>
      <td colspan="2" style="width: 300px; padding: 4px 10px;">
        Anamnesa :<br>
        <div style="text-align: justify; padding-left: 10px;">
          {{ $data->informationDsc->subjective ?? '' }}
        </div>
      </td>
      <td style="width: 200px; padding: 4px;">
        <img src="images/radio-uncheck.png" style="width: 15px; margin-right: 5px;"> Kasus Baru<br>
        <img src="images/radio-uncheck.png" style="width: 15px; margin-right: 5px;"> Kasus Lama
      </td>
    </tr>
    <tr>
      <td colspan="2" style="width: 300px; padding: 4px 10px;">
        Pemeriksaan Fisik & Penunjang serta Rangkuman : <br>
        <div style="text-align: justify; padding-left: 10px;">
          {{ $data->pemeriksaanFisik ?? '' }}
        </div>
        Hasilnya :<br>
        <div style="text-align: justify; padding-left: 10px;">
          {{ $data->informationDsc->objective ?? '' }}
        </div>
      </td>
      <td style="width: 200px; padding: 4px;"></td>
    </tr>
    <tr>
      <td colspan="2" style="width: 300px; padding: 4px 10px;">
        Diagnosa Primer :
        @foreach($data->icd10 as $icd10)
          @if($icd10->tipe_icd10 == 'primer')
            <div style="text-align: justify; padding-left: 10px;">
              {{ $icd10->nama_icd10 }}<br>
            </div>
          @endif
        @endforeach
        <div style="text-align: justify; padding-left: 10px;">
          {{ $data->informationDsc->assesment_freetext ?? '' }}
        </div>
      </td>
      <td style="width: 200px; padding: 4px;">
        @foreach($data->icd10 as $icd10)
          @if($icd10->tipe_icd10 == 'primer')
            {{ $icd10->kode_icd10 }}<br>
          @endif
        @endforeach
      </td>
    </tr>
    <tr>
      <td colspan="2" style="width: 300px; padding: 4px 10px;">
        Diagnosa Sekunder :
        @foreach($data->icd10 as $icd10)
          @if($icd10->tipe_icd10 == 'sekunder')
            <div style="text-align: justify; padding-left: 10px;">
              {{ $icd10->nama_icd10 }}<br>
            </div>
          @endif
        @endforeach
        <div style="text-align: justify; padding-left: 10px;">
          {{ $data->informationDsc->assesment_freetext_2 ?? '' }}
        </div>
      </td>
      <td style="width: 200px; padding: 4px;">
        @foreach($data->icd10 as $icd10)
          @if($icd10->tipe_icd10 == 'sekunder')
            {{ $icd10->kode_icd10 }}<br>
          @endif
        @endforeach
      </td>
    </tr>
    <tr>
      <td colspan="2" style="width: 300px; padding: 4px 10px;">
        Terapi/Tindakan :
        @foreach($data->icd9 as $icd9)
          <div style="text-align: justify; padding-left: 10px;">
            {{ $icd9->nama_icd9 }}<br>
          </div>
        @endforeach
        <div style="text-align: justify; padding-left: 10px;">
          {{ $data->informationDsc->planning_freetext ?? '' }}
        </div>
      </td>
      <td style="width: 200px; padding: 4px;">
        @foreach($data->icd9 as $icd9)
          {{ $icd9->kode_icd9 }}<br>
        @endforeach
      </td>
    </tr>
    <tr>
      <td style="width: 220px; padding: 4px 10px; vertical-align: top;">
        Anjuran
      </td>
      <td style="width: 190px; padding: 4px; text-align: center;">

        <br>
        Pasien/Keluarga Pasien
        <br>
        <br>
        <br>
        ( .................................... )
      </td>
      <td style="width: 200px; padding: 4px; text-align: center;">
        Semarang, {{ Carbon\Carbon::create(date('Y-m-d', strtotime($data->datetime)))->locale('id')->isoFormat('Do MMMM YYYY') }}
        <br>
        DPJP
        <br>
        <br>
        <br>
        {{ ($data->log_spesialis->first()->dokter != null ?  $data->log_spesialis->first()->dokter->name : '~')}}
      </td>
    </tr>
  </table>
  <div style="margin-top: 10px;">
    Catatan: Mohon Kolom Diagnosa dan Anamnesa diisi lengkap dan terperinci
  </div>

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
