<page backbottom="7mm" backtop="33mm" backleft="5mm" >
    <page_header >
        <table cellpadding="0" cellspacing="0">
            <tr>
                <td style="width: 90px; ">
                    <img src="assets/img/logo.png" style="width: 90px;">
                </td>
                <td style="width: 650px;"> 
                    <table>
                        <tr>
                            <td style="text-align: center; width: 630px; color:#af5088; font-weight: bold; font-size: 20px;">RUMAH SAKIT ISLAM GIGI DAN MULUT SULTAN AGUNG</td>
                        </tr>
                        <tr>
                            <td style="text-align: center; width: 630px; font-weight: bold; color:#059555; font-size: 16px; ">UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)</td>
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
                <td colspan="2" style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; margin: 10px;"> <b style="margin-left: 10px;">a leading islamic dental education and service</b> </td>
            </tr>
        </table>
    </page_header>
    <table>
        <tr>
            <td>Perhatian:<br>
            ~ Harap semua penulisan dilakukan dengan keterbacaan yang jelas, benar dan lengkap.<br>
            ~ Berilah tanda centang pada kotak yang disediakan.<br>
            ~ Berilah tanda lingkar pada pilihan yang disediakan.</td>
        </tr>
    </table>
    <hr>
    <table cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td style="padding: 0; font-size: 16px; font-weight: bold; text-align: center; width: 690px;">ASESMEN AWAL GIGI DAN MULUT<br>({{ strtoupper($data->tipe_pasien) }})</td>
        </tr>
        <tr><td style="text-align: center;"><p>(Dilengkapi dalam waktu 2 jam pertama pasien datang)</p></td></tr>
    </table>
    <hr>
    <table cellspacing="0">
        <tr>
            <td style="width: 250px;"><b>Tanggal Kunjungan:</b> {{ \Carbon\Carbon::parse($data->datetime)->format('d-m-Y') }}</td>
            <td style="width: 200px;"><b>Pukul:</b> {{ \Carbon\Carbon::parse($data->datetime)->format('H:i:s') }}</td>
            <td><b>Instalasi/ Unit:</b> ____________</td>
        </tr>
    </table>
    <hr>
    <table cellpadding="1" cellspacing="2" style=" margin-top: 5px;" width="100%">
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
            <td style="font-size: 14px;">{{ $data->tipe_pasien }}</td>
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
    <table style="margin-top: 10px;">
        <tr> 
            <td colspan="2" style="border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; margin: 10px;width: 700px;"> <b style="margin-left: 10px;">A. DOKTER</b></td>
        </tr>
        <tr>
            <td  style="padding: 10px 0;">
                <img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"> Auto Anamnesa
                <img src="images/uncheck.png" style="width: 15px; margin-right: 5px; margin-left: 40px;"> Allo Anamnesa
            </td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">KELUHAN UTAMA:</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 10px 0;">{{ $information['keluhan_utama'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">KEBUTUHAN KHUSUS:</td>
        </tr>
        <tr>
            <td style="padding: 10px 0;">
                <img src="images/{{ (isset($information['kebutuhan_khusus_normal']) && $information['kebutuhan_khusus_normal'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Normal <br>
                <img src="images/{{ (isset($information['kebutuhan_khusus_tuna_netra']) && $information['kebutuhan_khusus_tuna_netra'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tuna Netra <br>
                <img src="images/{{ (isset($information['kebutuhan_khusus_tuna_rungu']) && $information['kebutuhan_khusus_tuna_rungu'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tuna Rungu <br>
                <img src="images/{{ (isset($information['kebutuhan_khusus_tuna_laras']) && $information['kebutuhan_khusus_tuna_laras'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tuna Laras <br>
                <img src="images/{{ (isset($information['kebutuhan_khusus_tuna_daksa']) && $information['kebutuhan_khusus_tuna_daksa'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tuna Daksa <br>
                <img src="images/{{ (isset($information['kebutuhan_khusus_tuna_grahita']) && $information['kebutuhan_khusus_tuna_grahita'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tuna Grahita <br>
            </td>
            <td style="padding: 10px 0;">
                <img src="images/{{ (isset($information['kebutuhan_khusus_cerebral_palsy']) && $information['kebutuhan_khusus_cerebral_palsy'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Cerebral Palsy <br>
                <img src="images/{{ (isset($information['kebutuhan_khusus_anak_tidak_kooperatif']) && $information['kebutuhan_khusus_anak_tidak_kooperatif'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Anak Tidak Kooperatif <br>
                <img src="images/{{ (isset($information['kebutuhan_khusus_autisme']) && $information['kebutuhan_khusus_autisme'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Autisme <br>
                <img src="images/{{ (isset($information['kebutuhan_khusus_adhd']) && $information['kebutuhan_khusus_adhd'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> ADHD <br>
                <img src="images/{{ (isset($information['kebutuhan_khusus_down_syndrome']) && $information['kebutuhan_khusus_down_syndrome'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Down Syndrome <br>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">RIWAYAT PENYAKIT SISTEMIK</td>
        </tr>
        <tr>
            <td colspan="2" style="padding:10px 0">
                <table cellspacing="0" border="0.5">
                    <tr>
                        <td style="padding: 2px 5px; text-align: center;">Penyakit/ Kelainan</td>
                        <td style="padding: 2px 5px; text-align: center;">Disangkal</td>
                        <td style="padding: 2px 5px; text-align: center;">Tidak<br>Disangkal</td>
                        <td style="padding: 2px 5px; text-align: center;">Keterangan<br>(Obat, Alat, Dll)</td>
                        <td style="padding: 2px 5px; text-align: center;">Penyakit/ Kelainan</td>
                        <td style="padding: 2px 5px; text-align: center;">Disangkal</td>
                        <td style="padding: 2px 5px; text-align: center;">Tidak<br>Disangkal</td>
                        <td style="padding: 2px 5px; text-align: center;">Keterangan<br>(Obat, Alat, Dll)</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 5px">Penyakit Jantung</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="padding: 2px 5px">HIV, AIDS</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 5px">Hipertensi</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="padding: 2px 5px">Kelainan<br>Pencernaan</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 5px">Diabetes<br>Militus</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="padding: 2px 5px">Epilepsi</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 5px">Eksim, Alergi,<br>Penyakit Kulit, Dll</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="padding: 2px 5px">Kelainan<br>Kelenjar Ludah</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 5px">Kelainan<br>Pernapasan<br>(Asma, PPOK,<br>TB, Pneumoni)</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="padding: 2px 5px">Hepatitis<br>A/B/C/E</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 5px">Penyakit Ginjal</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="padding: 2px 5px">Kontrasepsi</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 5px">Kelainan Darah</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td style="padding: 2px 5px">Hamil</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="4" style="padding: 2px 5px"></td>
                        <td style="padding: 2px 5px">Lain-lain</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2">~ Tandai centang pada kolom Disangkal atau Tidak Disangkal</td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">ALLOANAMNESA:</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 10px 0;">{{ $information['anamnesa'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">RIWAYAT KESEHATAN:</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 10px 0;">{{ $information['riwayat_kesehatan'] ?? '-' }}</td>
        </tr>
    </table>
    <table style="margin-top: 10px;">
        <tr> 
            <td colspan="3" style="border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; margin: 10px;width: 700px;"> <b style="margin-left: 10px;">PEMERIKSAAN FISIK</b></td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">EKSTRA ORAL (EO):</td>
        </tr>
        <tr>
            <td style="width: 130px; padding: 10px 0;">Wajah</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td style="width: 555px;">{{ $information['wajah_simetris'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="width: 10px; padding: 10px 0;">Pipi</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td>{{ $information['pipi_simetris'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="width: 10px; padding: 10px 0;">Bibir</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td>{{ $information['bibir_simetris'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="width: 10px; padding: 10px 0;">Limfenodu</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td>{{ $information['limfenodi_teraba'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">INTRA ORAL (IO):</td>
        </tr>
        <tr>
            <td style="padding: 10px 0;">Mukosa Pipi</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td>{{ $information['mukosa_pipi_sehat'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding: 10px 0;">Lidah</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td>{{ $information['lidah'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding: 10px 0;">Mukosa Dasar Mulut</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td>{{ $information['mukosa_dasar_mulut'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">MUKOSA MULUT:</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">ODONTOGRAM:</td>
        </tr>
        <tr>
            <td style="width: 130px; padding: 10px 0;">Oklusi</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td style="width: 555px;">{{ $information['oklusi'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="width: 130px; padding: 10px 0;">Torus Palatinus</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td style="width: 555px;">{{ $information['torus_palatinus'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="width: 130px; padding: 10px 0;">Torus Mandibularis</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td style="width: 555px;">{{ $information['torus_mandibularis'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="width: 130px; padding: 10px 0;">Palatum</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td style="width: 555px;">{{ $information['palatum'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="width: 130px; padding: 10px 0;">Diasterma</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td style="width: 555px;">{{ $information['diastema'] ?? '-' }} : {{ $information['catatan_diastema'] ?? '-'}}</td>
        </tr>
        <tr>
            <td style="width: 130px; padding: 10px 0;">Gigi Anomali</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td style="width: 555px;">{{ $information['gigi_anomali'] ?? '-' }} : {{ $information['catatan_gigi_anomali'] ?? '-'}}</td>
        </tr>
        <tr>
            <td style="width: 130px; padding: 10px 0;">Lain-lain</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td style="width: 555px;">{{ $information['mukosa_mulut_catatan_lain_lain'] ?? '-' }}</td>
        </tr>
    </table>
    <table>
        <tr>
            <td style="padding: 10px 0;">D: {{ $information['d'] ?? '-' }}</td>
            <td style="padding: 10px 0;">M: {{ $information['m'] ?? '-' }}</td>
            <td style="padding: 10px 0;">F: {{ $information['f'] ?? '-' }}</td>
            <td style="padding: 10px 0;">d:</td>
            <td style="padding: 10px 0;">e:</td>
            <td style="padding: 10px 0;">f:</td>
        </tr>
    </table>
    <table style="margin-top: 10px;">
        <tr> 
            <td colspan="3" style="border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; margin: 10px;width: 700px;"> <b style="margin-left: 10px;">PEMERIKSAAN PENUNJANG</b></td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">RADIOLOGI:</td>
        </tr>
        <tr>
            <td style="padding: 10px 0;">
                <img src="images/{{ (isset($information['radiologi_cbct']) && $information['radiologi_cbct'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> CBCT <br>
                <img src="images/{{ (isset($information['radiologi_panoramik']) && $information['radiologi_panoramik'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Panoramik <br>
                <img src="images/{{ (isset($information['radiologi_sefalometri_lateral']) && $information['radiologi_sefalometri_lateral'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Sefalometri Lateral <br>
                <img src="images/{{ (isset($information['radiologi_sefalometri_pa']) && $information['radiologi_sefalometri_pa'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Sefalometri PA <br>
            </td>
            <td style="padding: 10px 0;">
                <img src="images/{{ (isset($information['radiologi_sendi_temporomandibula']) && $information['radiologi_sendi_temporomandibula'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Sendi Temporomandibula <br>
                <img src="images/{{ (isset($information['radiologi_bitewing']) && $information['radiologi_bitewing'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Bitewing <br>
                <img src="images/{{ (isset($information['radiologi_periapikal_regio']) && $information['radiologi_periapikal_regio'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Periapikal, regio <br>
                <img src="images/{{ (isset($information['radiologi_lainnya']) && $information['radiologi_lainnya'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Lainnya: {{ $information['radiologi_catatan_lainnya_khusus'] ?? '-' }} <br>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">CATATAN LAINNYA KHUSUS RADIOLOGI:</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 10px 0;">{{ $information['radiologi_catatan_lainnya_khusus'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">HASIL INTERPRETASI FOTO:</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 10px 0;">{{ $information['hasil_interpretasi_foto'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">LABORATORIUM:</td>
        </tr>
        <tr>
            <td style="padding: 10px 0;">
                <img src="images/{{ (isset($information['laboratorium_darah_rutin']) && $information['laboratorium_darah_rutin'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Darah Rutin
            </td>
            <td style="padding: 10px 0;">
                <img src="images/{{ (isset($information['laboratorium_lainnya']) && $information['laboratorium_lainnya'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Lainnya
            </td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">CATATAN LAINNYA LABORATORIUM:</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 10px 0;">{{ $information['laboratorium_catatan_lainnya_khusus'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">HASIL LABORATORIUM:</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 10px 0;">{{ $information['hasil_laboratorium'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">DIAGNOSIS UTAMA:</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 10px 0;">{{ $information['diagnosis_utama'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">DIAGNOSIS TAMBAHAN:</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 10px 0;">{{ $information['diagnosis_tambahan'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">MASALAH MEDIS:</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 10px 0;">{{ $information['masalah_medis'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">MASALAH KESEHATAN:</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 10px 0;">{{ $information['masalah_kesehatan'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">RENCANA ASUHAN (SASARAN TERKURUR):</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 10px 0;">{{ $information['rencana_asuhan'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">INSTRUKSI:</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 10px 0;">{{ $information['instruksi'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">PERENCANAAN PEMULANGAN PASIEN:</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 10px 0;">{{ $information['perencanaan_pemulangan_pasien'] ?? '-' }}</td>
        </tr>
    </table>
    <table style="margin-top: 20px;">
        <tr> 
            <td colspan="3" style="border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; margin: 10px;width: 700px;"> <b style="margin-left: 10px;">B. PERAWAT</b></td>
        </tr>
    </table>
    
    <!-- <page_footer>
        <table>
            <tr>
                <td>
                    <p>Dicetak tanggal: {{ $data->printDate }}, Oleh:  {{ $data->printedBy }}</p>
                </td>
                <td style="width: 300px;"></td>
                <td>
                    <p>Halaman [[page_cu]] Dari [[page_nb]]</p>
                </td>
            </tr>
        </table>
    </page_footer> -->
</page>

