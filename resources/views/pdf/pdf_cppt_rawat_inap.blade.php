<page backbottom="7mm" backtop="74mm" backleft="10mm" backright="10mm" style="font-size: 14px;">
  <page_header>
    <table cellpadding="0" cellspacing="0" style="margin-left: 10mm;">
      <tr>
        <td style="width: 26mm; ">
          <img src="assets/img/logo.png" style="width: 90px;">
        </td>
        <td style="width: 150mm;">
          <table>
            <tr>
              <td style="text-align: center; width: 150mm; color:#af5088; font-weight: bold; font-size: 20px;">RUMAH SAKIT ISLAM GIGI DAN MULUT SULTAN AGUNG</td>
            </tr>
            <tr>
              <td style="text-align: center; width: 150mm; font-weight: bold; color:#059555; font-size: 16px; ">UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)</td>
            </tr>
            <tr>
              <td style="text-align: center; width: 150mm;">JL. Raya Kaligawe Km.4 50112 Telp. (024) 6581803</td>
            </tr>
            <tr>
              <td style="text-align: center; width: 150mm; font-size: 12px;"> <u style="color: blue;">email : rsigm@unissula.ac.id </u>  web : rsigm.unissula.ac.id</td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td colspan="2" style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-weight: bold; text-align: left; margin: 10px;"> <b style="margin-left: 10px;">a leading islamic dental education and service</b> </td>
      </tr>
    </table>
    <div style="width: 176mm; margin-left: 10mm; font-weight: bold;">
      <div style="width: 100%; text-align: center; padding: 3mm; font-size: 16px;">
        CATATAN PERKEMBANGAN PASIEN TERINTEGRASI<br>
        <span style="font-weight: normal; font-size: 14px;">(Dokter / Dokter Gigi, Perawat / Perawat Gigi, dan Apoteker)</span>
      </div>
      <hr>
        <table cellpadding="1" cellspacing="2">
          <tr>
            <td style="vertical-align: top; width: 25mm;">No. RM</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;">:</td>
            <td style="vertical-align: top; width: 55mm;">{{ $data->pendaftaran->pasien->nomor_rm }}</td>
            <td style="vertical-align: top; width: 25mm;">Tanggal Lahir</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;">:</td>
            <td style="vertical-align: top; width: 55mm;">{{ \Carbon\Carbon::parse($data->pendaftaran->pasien->tanggal_lahir)->format('d-m-Y') }}</td>
          </tr>
          <tr>
            <td style="vertical-align: top; width: 25mm;">Nama Pasien</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;">:</td>
            <td style="vertical-align: top; width: 55mm;">{{ $data->pendaftaran->pasien->nama }}</td>
            <td style="vertical-align: top; width: 25mm;">Umur</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;">:</td>
            <td style="vertical-align: top; width: 55mm;">{{ \Carbon\Carbon::createFromDate($data->pendaftaran->pasien->tanggal_lahir)->diff($data->created_at)->format('%y Tahun') }}</td>
          </tr>
          <tr>
            <td style="vertical-align: top; width: 25mm;" valign="top">Alamat</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;" valign="top">:</td>
            <td style="vertical-align: top; width: 55mm;" valign="top" rowspan="2">{{ $data->pendaftaran->pasien->alamat }}</td>
            <td style="vertical-align: top; width: 25mm;">Jenis Kelamin</td>
            <td style="vertical-align: top; width: 05mm; text-align: center;">:</td>
            <td style="vertical-align: top; width: 55mm;">{{ $data->pendaftaran->pasien->kelamin }}</td>
          </tr>
        </table>
      <hr>
    </div>
  </page_header>
  <!-- content page  -->
    <div style="width: 176mm;">
      @switch($data->tipe)
        @case('CPPT DPJP')
          <table cellpadding="1" cellspacing="2">
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;"><u>INSTALASI / UNIT</u></td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm; font-weight: bold;"><u>RAWAT INAP</u></td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold; height: 3mm;"></td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;"></td>
              <td style="vertical-align: top; width: 95mm;"></td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Tanggal / Jam</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ \Carbon\Carbon::parse($data->created_at)->format('d F Y, H.i') }}</td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">PPA</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ $data->dokter->name }}</td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold; height: 3mm;"></td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;"></td>
              <td style="vertical-align: top; width: 95mm;"></td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Subjective</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ $data->info['cppt_subjective'] }}</td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Objective</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ $data->info['cppt_objective'] }}</td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Diagnosa Primer</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">
                @foreach($data->logIcd10 as $icd10)
                  <b>{{ $icd10->kode_icd10 }}</b> - {{ $icd10->nama_icd10 }} <br>
                @endforeach
                {{ isset($data->info['cppt_diagnosa_primer']) ? $data->info['cppt_diagnosa_primer'] : '' }}
              </td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Diagnosa Sekunder</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ isset($data->info['cppt_diagnosa_sekunder']) ? $data->info['cppt_diagnosa_sekunder'] : '' }}</td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Planning</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">
                @foreach($data->logIcd9 as $icd9)
                  <b>{{ $icd9->kode_icd9 }}</b> - {{ $icd9->nama_icd9 }} <br>
                @endforeach
                {{ isset($data->info['cppt_planning']) ? $data->info['cppt_planning'] : '' }}
              </td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Anjuran</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ $data->info['cppt_anjuran'] }}</td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Instruksi PPA Termasuk Pasca Tindakan</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ $data->info['cppt_intruksi_ppa'] }}</td>
            </tr>
          </table>
          @break

        @case('CPPT Perawat')
          <table cellpadding="1" cellspacing="2">
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;"><u>INSTALASI / UNIT</u></td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm; font-weight: bold;"><u>RAWAT INAP</u></td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold; height: 3mm;"></td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;"></td>
              <td style="vertical-align: top; width: 95mm;"></td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Tanggal / Jam</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ \Carbon\Carbon::parse($data->created_at)->format('d F Y, H.i') }}</td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">PPA</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ $data->dokter->name }}</td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold; height: 3mm;"></td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;"></td>
              <td style="vertical-align: top; width: 95mm;"></td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Subjective</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ $data->info['cppt_subjective'] }}</td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Objective</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ $data->info['cppt_objective'] }}</td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Diagnosa</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">
                {{ isset($data->info['cppt_diagnosa']) ? $data->info['cppt_diagnosa'] : '' }}
              </td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Planning</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">
                {{ isset($data->info['cppt_planning']) ? $data->info['cppt_planning'] : '' }}
              </td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Instruksi PPA Termasuk Pasca Tindakan</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ $data->info['cppt_intruksi_ppa'] }}</td>
            </tr>
          </table>
          @break

        @case('CPPT ADIME Nutrisionis')
          <table cellpadding="1" cellspacing="2">
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;"><u>INSTALASI / UNIT</u></td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm; font-weight: bold;"><u>RAWAT INAP</u></td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold; height: 3mm;"></td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;"></td>
              <td style="vertical-align: top; width: 95mm;"></td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Tanggal / Jam</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ \Carbon\Carbon::parse($data->created_at)->format('d F Y, H.i') }}</td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">PPA</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ $data->dokter->name }}</td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold; height: 3mm;"></td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;"></td>
              <td style="vertical-align: top; width: 95mm;"></td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Assessment</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ $data->info['cppt_assessment'] }}</td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Diagnosis</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ $data->info['cppt_diagnosis'] }}</td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Intervensi</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">
                {{ isset($data->info['cppt_intervensi']) ? $data->info['cppt_intervensi'] : '' }}
              </td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Monitoring dan Evaluasi</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">
                {{ isset($data->info['cppt_monitoring_evaluasi']) ? $data->info['cppt_monitoring_evaluasi'] : '' }}
              </td>
            </tr>
            <tr>
              <td style="vertical-align: top; width: 75mm; font-weight: bold;">Instruksi PPA Termasuk Pasca Tindakan</td>
              <td style="vertical-align: top; width: 06mm; text-align: center; font-weight: bold;">:</td>
              <td style="vertical-align: top; width: 95mm;">{{ $data->info['cppt_intruksi_ppa'] }}</td>
            </tr>
          </table>
          @break

        @default
      @endswitch

      <table cellpadding="1" cellspacing="2" style="margin-top: 5mm;">
        <tr>
          <td style="vertical-align: top; width: 88mm; text-align: center; vertical-align: bottom;">
          </td>
          <td style="vertical-align: top; width: 88mm; text-align: center; vertical-align: bottom;">
            Semarang, {{ \Carbon\Carbon::parse($data->created_at)->format('d F Y') }} <br>
            <b>
              @switch($data->tipe)
                @case('CPPT DPJP')
                  Dokter
                  @break

                @case('CPPT Perawat')
                  Nakes
                  @break

                @case('CPPT ADIME Nutrisionis')
                  Ahli Gizi
                  @break

                @default
                  Dokter
              @endswitch
            </b><br><br><br><br><br>
            <u><b>{{ $data->dokter->name }}</b></u><br>
            <b>SIP. {{ $data->dokter->sip_nomor }}</b>
          </td>
        </tr>
      </table>
    </div>
  <!-- end content page  -->
  <page_footer>
    <table cellpadding="0" cellspacing="0" style="margin-left: 10mm;">
      <tr>
        <td style="width: 100mm; font-size: 10px;">
          Dicetak tanggal : {{ \Carbon\Carbon::now()->format('d F Y') }}, Halaman [[page_cu]] Dari [[page_nb]]
        </td>
        <td style="width: 76mm; font-size: 10px; text-align: right;">
          No. RM : {{ $data->pendaftaran->pasien->nomor_rm }}
        </td>
      </tr>
    </table>
  </page_footer>
</page>
