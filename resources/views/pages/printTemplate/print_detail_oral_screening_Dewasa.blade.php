<style>
    table{
        page-break-after: always!important;
        page-break-before: always!important;
        page-break-inside: auto!important;
    }

    table tr td {
        font-size: 12px;
    }

    .mukosa-number {
      position: absolute;
      color: blue;
      font-weight: bold;
      font-size: 10px;
      width: 15px;
      text-align: center;
    }
</style>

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
            <td style="padding: 0; font-size: 16px; font-weight: bold; text-align: center; width: 690px;">ASESMEN AWAL GIGI DAN MULUT ({{ strtoupper($data->tipe_pasien) }})</td>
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

    <table>
      <tr>
        <td colspan="2">MUKOSA MULUT</td>
      </tr>
      <tr>
        <td colspan="2">
          <div style="width: 720px; height: 400px; text-align: center; position: relative;">
            <img src="images/mukosa.jpg" style="width: 550px;">
            <div class="mukosa-number" style="left: 120px; top: 145px;">1</div>
            <div class="mukosa-number" style="left: 170px; top: 145px;">2</div>
            <div class="mukosa-number" style="left: 350px; top: 145px;">3</div>
            <div class="mukosa-number" style="left: 400px; top: 145px;">4</div>
            <div class="mukosa-number" style="left: 260px; top: 032px;">5</div>
            <div class="mukosa-number" style="left: 508px; top: 295px;">6</div>
            <div class="mukosa-number" style="left: 217px; top: 070px;">7</div>
            <div class="mukosa-number" style="left: 260px; top: 047px;">8</div>
            <div class="mukosa-number" style="left: 302px; top: 072px;">9</div>
            <div class="mukosa-number" style="left: 459px; top: 260px;">10</div>
            <div class="mukosa-number" style="left: 508px; top: 281px;">11</div>
            <div class="mukosa-number" style="left: 558px; top: 265px;">12</div>
            <div class="mukosa-number" style="left: 219px; top: 094px;">13</div>
            <div class="mukosa-number" style="left: 245px; top: 058px;">14</div>
            <div class="mukosa-number" style="left: 304px; top: 100px;">15</div>
            <div class="mukosa-number" style="left: 456px; top: 235px;">16</div>
            <div class="mukosa-number" style="left: 495px; top: 265px;">17</div>
            <div class="mukosa-number" style="left: 558px; top: 235px;">18</div>
            <div class="mukosa-number" style="left: 230px; top: 122px;">19</div>
            <div class="mukosa-number" style="left: 260px; top: 072px;">20</div>
            <div class="mukosa-number" style="left: 290px; top: 122px;">21</div>
            <div class="mukosa-number" style="left: 466px; top: 213px;">22</div>
            <div class="mukosa-number" style="left: 522px; top: 250px;">23</div>
            <div class="mukosa-number" style="left: 551px; top: 213px;">24</div>
            <div class="mukosa-number" style="left: 485px; top: 225px;">25</div>
            <div class="mukosa-number" style="left: 508px; top: 235px;">26</div>
            <div class="mukosa-number" style="left: 530px; top: 225px;">27</div>
            <div class="mukosa-number" style="left: 495px; top: 160px;">28</div>
            <div class="mukosa-number" style="left: 520px; top: 160px;">29</div>
            <div class="mukosa-number" style="left: 475px; top: 137px;">30</div>
            <div class="mukosa-number" style="left: 225px; top: 267px;">30</div>
            <div class="mukosa-number" style="left: 295px; top: 267px;">31</div>
            <div class="mukosa-number" style="left: 541px; top: 137px;">31</div>
            <div class="mukosa-number" style="left: 260px; top: 303px;">32</div>
            <div class="mukosa-number" style="left: 508px; top: 100px;">32</div>
            <div class="mukosa-number" style="left: 250px; top: 240px;">33</div>
            <div class="mukosa-number" style="left: 270px; top: 240px;">34</div>
            <div class="mukosa-number" style="left: 260px; top: 192px;">35</div>
            <div class="mukosa-number" style="left: 250px; top: 094px;">36</div>
            <div class="mukosa-number" style="left: 270px; top: 094px;">37</div>
            <div class="mukosa-number" style="left: 250px; top: 140px;">38</div>
            <div class="mukosa-number" style="left: 270px; top: 140px;">39</div>
            <div class="mukosa-number" style="left: 217px; top: 168px;">40</div>
            <div class="mukosa-number" style="left: 304px; top: 168px;">41</div>
            <div class="mukosa-number" style="left: 260px; top: 014px;">42</div>
            <div class="mukosa-number" style="left: 508px; top: 315px;">43</div>
          </div>
        </td>
      </tr>
      <tr>
        <td>Nomor</td>
        <td>Keterangan</td>
      </tr>
      @foreach($data->mukosa->odontogram_detail as $mukosa)
        <tr>
          <td>{{ $mukosa->posisi_gigi }}</td>
          <td>{{ $mukosa->keterangan_odontogram_detail }}</td>
        </tr>
      @endforeach
    </table>
    <div style="width: 500px; height: 210px; padding: 0px 100px; margin-top: 10px;">
      <table style="border-collapse: collapse; border-spacing: 0px;">
        <tr>
          <td style="border-bottom: solid 1px grey; border-right: solid 1px grey;">
            <table>
              <tr>
                <td>
                  @include('pages.printTemplate.gigi_geraham_atas',['number' => 18, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 17, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 16, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 15, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 14, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 13, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 12, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 11, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
              </tr>
              <tr>
                <td>
                  <!-- kosong -->
                </td>
                <td>
                  <!-- kosong -->
                </td>
                <td>
                  <!-- kosong -->
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 55, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 54, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 53, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 52, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 51, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
              </tr>
            </table>
          </td>
          <td style="border-bottom: solid 1px grey; border-left: solid 1px grey;">
            <table>
              <tr>
                <td>
                  @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 21, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 22, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 23, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 24, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 25, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 26, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 27, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 28, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
              </tr>
              <tr>
                <td>
                  @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 61, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 62, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_atas', [ 'number' => 63, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 64, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_atas', [ 'number' => 65, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  <!-- kosong  -->
                </td>
                <td>
                  <!-- kosong  -->
                </td>
                <td>
                  <!-- kosong  -->
                </td>
              </tr>
            </table>
          </td>
        </tr>
        <tr>
          <td style="border-top: solid 1px grey; border-right: solid 1px grey;">
            <table>
              <tr>
                <td>
                  <!-- kosong -->
                </td>
                <td>
                  <!-- kosong -->
                </td>
                <td>
                  <!-- kosong -->
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 85, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 84, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 83, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 82, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 81, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
              </tr>
              <tr>
                <td>
                  @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 48, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 47, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 46, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 45, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 44, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 43, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 42, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 41, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
              </tr>
            </table>
          </td>
          <td style="border-top: solid 1px grey; border-left: solid 1px grey;">
            <table>
              <tr>
                <td>
                  @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 71, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 72, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 73, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 74, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 75, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  <!-- kosong  -->
                </td>
                <td>
                  <!-- kosong  -->
                </td>
                <td>
                  <!-- kosong  -->
                </td>
              </tr>
              <tr>
                <td>
                  @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 31, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 42, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_taring_bawah', [ 'number' => 33, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 34, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 35, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 36, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 37, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
                <td>
                  @include('pages.printTemplate.gigi_geraham_bawah', [ 'number' => 38, 'data' => $data->odontogram->odontogram_detail->pluck('posisi_gigi')->toArray()])
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </div>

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
                        <td style="padding: 2px 5px; text-align: center; font-weight: bold;">Penyakit/ Kelainan</td>
                        <td style="padding: 2px 5px; text-align: center; font-weight: bold;">Disangkal</td>
                        <td style="padding: 2px 5px; text-align: center; font-weight: bold;">Tidak<br>Disangkal</td>
                        <td style="padding: 2px 5px; text-align: center; font-weight: bold;">Keterangan<br>(Obat, Alat, Dll)</td>
                        <td style="padding: 2px 5px; text-align: center; font-weight: bold;">Penyakit/ Kelainan</td>
                        <td style="padding: 2px 5px; text-align: center; font-weight: bold;">Disangkal</td>
                        <td style="padding: 2px 5px; text-align: center; font-weight: bold;">Tidak<br>Disangkal</td>
                        <td style="padding: 2px 5px; text-align: center; font-weight: bold;">Keterangan<br>(Obat, Alat, Dll)</td>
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
            <td style="width: 130px;">Wajah</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td style="width: 555px;">{{ $information['wajah_simetris'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="width: 10px;">Pipi</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td>{{ $information['pipi_simetris'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="width: 10px;">Bibir</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td>{{ $information['bibir_simetris'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="width: 10px;">Limfenodu</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td>{{ $information['limfenodi_teraba'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">INTRA ORAL (IO):</td>
        </tr>
        <tr>
            <td>Mukosa Pipi</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td>{{ $information['mukosa_pipi_sehat'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Lidah</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td>{{ $information['lidah'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Mukosa Dasar Mulut</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td>{{ $information['mukosa_dasar_mulut'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">MUKOSA MULUT</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;">ODONTOGRAM:</td>
        </tr>
        <tr>
            <td style="width: 130px;">Oklusi</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td style="width: 555px;">{{ $information['oklusi'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="width: 130px;">Torus Palatinus</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td style="width: 555px;">{{ $information['torus_palatinus'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="width: 130px;">Torus Mandibularis</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td style="width: 555px;">{{ $information['torus_mandibularis'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="width: 130px;">Palatum</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td style="width: 555px;">{{ $information['palatum'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="width: 130px;">Diasterma</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td style="width: 555px;">{{ $information['diastema'] ?? '-' }} : {{ $information['catatan_diastema'] ?? '-'}}</td>
        </tr>
        <tr>
            <td style="width: 130px;">Gigi Anomali</td>
            <td style="width: 5px; text-align: center;">:</td>
            <td style="width: 555px;">{{ $information['gigi_anomali'] ?? '-' }} : {{ $information['catatan_gigi_anomali'] ?? '-'}}</td>
        </tr>
        <tr>
            <td style="width: 130px;">Lain-lain</td>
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
            <td colspan="2" style="border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; margin: 10px;width: 700px;"> <b style="margin-left: 10px;">B. PERAWAT</b></td>
        </tr>
        <tr>
            <td style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;width: 350px;">SKRINING NYERI:</td>
            <td style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;width: 350px;">ASESMEN NYERI:</td>
        </tr>
        <tr>
            <td style="padding: 10px 5px;">
                <img src="images/{{ (isset($information['perawat_skrining_nyeri']) && $information['perawat_skrining_nyeri'] == 'Tidak Nyeri') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak Nyeri <br>
                <img src="images/{{ (isset($information['perawat_skrining_nyeri']) && $information['perawat_skrining_nyeri'] == 'Nyeri Kronis') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Nyeri Kronis <br>
                <img src="images/{{ (isset($information['perawat_skrining_nyeri']) && $information['perawat_skrining_nyeri'] == 'Nyeri Akut') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Nyeri Akut <br>
            </td>
        </tr>
        <tr>
            <td style="padding-bottom: 10px;">
                <table>
                    <tr>
                        <td style="width:100px">Skala Nyeri</td>
                        <td style="width:10px">:</td>
                        <td>{{ $information['skala_nyeri'] ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td>Durasi</td>
                        <td>:</td>
                        <td>{{ $information['durasi'] ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td>Lokasi</td>
                        <td>:</td>
                        <td>{{ $information['lokasi'] ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td>Frekuensi</td>
                        <td>:</td>
                        <td>{{ $information['frekuensi'] ?? '-'}}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td><b>Nyeri Hilang Bila</b></td>
        </tr>
        <tr>
            <td style="padding: 10px 5px;">
                <img src="images/{{ (isset($information['nyeri_hilang_bila_minum_obat']) && $information['nyeri_hilang_bila_minum_obat'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Minum Obat <br>
                <img src="images/{{ (isset($information['nyeri_hilang_bila_mendengar_musik']) && $information['nyeri_hilang_bila_mendengar_musik'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Mendengarkan Musik <br>
                <img src="images/{{ (isset($information['nyeri_hilang_bila_istirahat']) && $information['nyeri_hilang_bila_istirahat'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Istirahat <br>
                <img src="images/{{ (isset($information['nyeri_hilang_bila_berubah_posisi']) && $information['nyeri_hilang_bila_berubah_posisi'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Berubah Posisi/ Tidur <br>
                <img src="images/{{ (isset($information['nyeri_hilang_bila_lain']) && $information['nyeri_hilang_bila_lain'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Lain-lain <br>
                <img src="images/{{ (isset($information['nyeri_hilang_bila_pemeriksaan']) && $information['nyeri_hilang_bila_pemeriksaan'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Pemeriksaan Intensif Nyeri <br>
            </td>
        </tr>
    </table>
    <table>
        <tr>
            <td style="width: 100px;">Perkusi</td>
            <td style="width: 10px;">:</td>
            <td style="width: 60px;"><img src="images/{{ (isset($information['perkusi']) && $information['perkusi'] == 'Sakit') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Sakit</td>
            <td style="padding-left: 10px; width: 100px;"><img src="images/{{ (isset($information['perkusi']) && $information['perkusi'] == 'Tidak Sakit') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak Sakit</td>
        </tr>
        <tr>
            <td>Tes Sensitifitas</td>
            <td>:</td>
            <td><img src="images/{{ (isset($information['tes_sensitifitas']) && $information['tes_sensitifitas'] == 'Sakit') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Sakit</td>
            <td style="padding-left: 10px"><img src="images/{{ (isset($information['tes_sensitifitas']) && $information['tes_sensitifitas'] == 'Tidak Sakit') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak Sakit</td>
        </tr>
        <tr>
            <td>Tes Angin</td>
            <td>:</td>
            <td><img src="images/{{ (isset($information['tes_angin_sakit']) && $information['tes_angin_sakit'] == 'Sakit') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Sakit</td>
            <td style="padding-left: 10px"><img src="images/{{ (isset($information['tes_angin_sakit']) && $information['tes_angin_sakit'] == 'Tidak Sakit') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak Sakit</td>
        </tr>
    </table>
    <table>
        <tr>
            <td colspan="2" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d; width: 560px;">STATUS FUNGSIONAL:</td>
        </tr>
        <tr>
            <td style="padding-top: 10px;">
                <img src="images/{{ (isset($information['status_fungsional']) && $information['status_fungsional'] == 'Mandiri') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Mandiri <br>
                <img src="images/{{ (isset($information['status_fungsional']) && $information['status_fungsional'] == 'Perlu bantuan, Sebutkan') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Perlu Bantuan, Sebutkan {{ $information['status_fungsional_catatan'] ?? '' }}<br>
                <img src="images/{{ (isset($information['status_fungsional']) && $information['status_fungsional'] == 'Ketergantungan total, dilaporkan kedokter pukul') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Ketergantungan total, dilaporkan kedokter pukul {{ $information['status_fungsional_pukul'] ?? '' }} WIB<br>
            </td>
        </tr>
    </table>

    <!-- TABLE BERBEDA -->
    <table>
        <tr>
            <td colspan="1" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;width: 700px;">ASESMEN RESIKO JATUH DEWASA<br>BERDASARKAN PENILAIAN Skala Jatuh Morse / Morse Falls Scale (Mfs):</td>
        </tr>
        <tr>
            <td style="padding-top: 10px;">
                <table border="0.5" cellspacing="0" cellpadding="1">
                    <tr>
                        <td style="width: 10px;">No</td>
                        <td style="width: 200px; text-align: center; font-weight: bold;">Pengkajian</td>
                        <td style="width: 250px; text-align: center; font-weight: bold;">Status / Keadaan</td>
                        <td style="width: 50px; text-align: center; font-weight: bold;">Skor</td>
                    </tr>
                    <tr>
                        <td rowspan="2">1</td>
                        <td rowspan="2">Riwayat jatuh (baru-baru ini<br>atau dalam 3 bulan terakhir</td>
                        <td>Tidak pernah</td>
                        <td style="text-align:center">0</td>
                    </tr>
                    <tr>
                        <td>Pernah</td>
                        <td style="text-align:center">25</td>
                    </tr>
                    <tr>
                        <td rowspan="2">2</td>
                        <td rowspan="2">Penyakit penyerta</td>
                        <td>Ada</td>
                        <td style="text-align:center">15</td>
                    </tr>
                    <tr>
                        <td>Tidak Ada</td>
                        <td style="text-align:center">0</td>
                    </tr>
                    <tr>
                        <td rowspan="3">3</td>
                        <td rowspan="3">Alat bantu jalan</td>
                        <td>Tanpa alat bantu</td>
                        <td style="text-align:center">0</td>
                    </tr>
                    <tr>
                        <td>Tongkat penyangga<br>(crutch), walker</td>
                        <td style="text-align:center">15</td>
                    </tr>
                    <tr>
                        <td>Kursi</td>
                        <td style="text-align:center">30</td>
                    </tr>
                    <tr>
                        <td rowspan="2">4</td>
                        <td rowspan="2">Pemakaian infus<br>intravena/ heparin</td>
                        <td>Ya</td>
                        <td style="text-align:center">20</td>
                    </tr>
                    <tr>
                        <td>Tidak</td>
                        <td style="text-align:center">0</td>
                    </tr>
                    <tr>
                        <td rowspan="3">5</td>
                        <td rowspan="3">Cara berjalan</td>
                        <td>Normal</td>
                        <td style="text-align:center">0</td>
                    </tr>
                    <tr>
                        <td>Lemah</td>
                        <td style="text-align:center">10</td>
                    </tr>
                    <tr>
                        <td>Terganggu</td>
                        <td style="text-align:center">20</td>
                    </tr>
                    <tr>
                        <td rowspan="2">6</td>
                        <td rowspan="2">Status mental</td>
                        <td>Menyadari kelemahannya</td>
                        <td style="text-align:center">0</td>
                    </tr>
                    <tr>
                        <td>Tidak menyadari<br>kelemahannya</td>
                        <td style="text-align:center">15</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding-top: 10px;">
                <table border="0.5" cellspacing="0" cellpadding="0">
                    <tr>
                        <td>Tingkat risiko</td>
                        <td>Skor Morse</td>
                        <td>Tindakan</td>
                    </tr>
                    <tr>
                        <td>Risiko rendah</td>
                        <td>0 - 24</td>
                        <td>Tidak ada</td>
                    </tr>
                    <tr>
                        <td>Risiko sedang</td>
                        <td>25 - 44</td>
                        <td>Pencegahan jatuh standar</td>
                    </tr>
                    <tr>
                        <td>Risiko tinggi</td>
                        <td> 45</td>
                        <td>Pencegahan</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <table>
        <tr>
            <td colspan="4" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;width: 700px;">KEBUTUHAN EDUKASI:</td>
        </tr>
        <tr>
            <td>a. Bahasa sehari-hari</td>
            <td>:</td>
            <td><img src="images/{{ (isset($information['a_bahasa_sehari_hari']) && $information['a_bahasa_sehari_hari'] == 'Indonesia') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Indonesia</td>
            <td><img src="images/{{ (isset($information['a_bahasa_sehari_hari']) && $information['a_bahasa_sehari_hari'] == 'Lainnya') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Lainnya, {{ $information['bahasa_seharihari_catatan_lainnya_khusus'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>a. Hambatan Belajar</td>
            <td>:</td>
            <td><img src="images/{{ (isset($information['b_hambatan_belajar']) && $information['b_hambatan_belajar'] == 'Tidak Ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Indonesia</td>
            <td><img src="images/{{ (isset($information['b_hambatan_belajar']) && $information['b_hambatan_belajar'] != 'Tidak Ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Lainnya: Bahasa/Penglihatan/Pendengaran/Sensori/Hilang Memori</td>
        </tr>
        <tr>
            <td>c. Tingkat Pendidikan</td>
            <td>:</td>
            <td colspan="2">{{ $information['c_tingkat_pendidikan'] ?? '-' }}</td>
        </tr>
        <tr>
            <td colspan="4">d. Topik Kebutuhan Edukasi Pasien</td>
        </tr>
        <tr>
            <td colspan="3"><img src="images/{{ (isset($information['d_topik_kebutuhan_edukasi_pasien_pengetahuan']) && $information['d_topik_kebutuhan_edukasi_pasien_pengetahuan'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Pengetahuan tentang penyakit/diagnosis</td>
            <td><img src="images/{{ (isset($information['d_topik_kebutuhan_edukasi_pasien_cara_menyikat_gigi']) && $information['d_topik_kebutuhan_edukasi_pasien_cara_menyikat_gigi'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Cara menyikat gigi</td>
        </tr>
        <tr>
            <td colspan="3"><img src="images/{{ (isset($information['d_topik_kebutuhan_edukasi_pasien_rencana_tindakan_medis']) && $information['d_topik_kebutuhan_edukasi_pasien_rencana_tindakan_medis'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Rencana Tindakan Medis</td>
            <td><img src="images/{{ (isset($information['d_topik_kebutuhan_edukasi_pasien_penggunaan']) && $information['d_topik_kebutuhan_edukasi_pasien_penggunaan'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Penggunaan Obat</td>
        </tr>
        <tr>
            <td colspan="3"><img src="images/{{ (isset($information['d_topik_kebutuhan_edukasi_pasien_manajemen_nyeri']) && $information['d_topik_kebutuhan_edukasi_pasien_manajemen_nyeri'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Manajemen Nyeri</td>
            <td><img src="images/{{ (isset($information['d_topik_kebutuhan_edukasi_pasien_lainnya']) && $information['d_topik_kebutuhan_edukasi_pasien_lainnya'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Lainnya {{ $information['kebutuhan_edukasi_pasien_catatan_lainnya_khusus'] ?? ''}}</td>
        </tr>
    </table>

    <table>
        <tr>
            <td colspan="3" style="border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; margin: 10px;width: 700px;"> <b style="margin-left: 10px;">PSIKO-SOSIO-SPIRITUAL-EKONOMI</b></td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;width: 700px;">STATUS PSIKOLOGI:</td>
        </tr>
        <tr>
            <td><img src="images/{{ (isset($information['status_psikologi_marah']) && $information['status_psikologi_marah'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Marah</td>
            <td><img src="images/{{ (isset($information['status_psikologi_depresi']) && $information['status_psikologi_depresi'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Depresi</td>
            <td><img src="images/{{ (isset($information['status_psikologi_tidak_ada_masalah']) && $information['status_psikologi_tidak_ada_masalah'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak Ada Masalah</td>
        </tr>
        <tr>
            <td><img src="images/{{ (isset($information['status_psikologi_takut']) && $information['status_psikologi_takut'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Takut</td>
            <td><img src="images/{{ (isset($information['status_psikologi_gelisah']) && $information['status_psikologi_gelisah'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Gelisah</td>
            <td><img src="images/{{ (isset($information['status_psikologi_lain']) && $information['status_psikologi_lain'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Lain-lain</td>
        </tr>
        <tr>
            <td><img src="images/{{ (isset($information['status_psikologi_cemas']) && $information['status_psikologi_cemas'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Cemas</td>
            <td><img src="images/{{ (isset($information['status_psikologi_kecenderungan']) && $information['status_psikologi_kecenderungan'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Kecenderungan Bunuh Diri</td>
        </tr>
        <tr>
            <td style="padding-top: 10px;">Gangguan Jiwa</td>
            <td style="padding-top: 10px;"><img src="images/{{ (isset($information['gangguan_jiwa']) && $information['gangguan_jiwa'] == 'gangguan_jiwa_tidak') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak</td>
            <td style="padding-top: 10px;"><img src="images/{{ (isset($information['gangguan_jiwa']) && $information['gangguan_jiwa'] == 'gangguan_jiwa_ya') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Iya, Ket: {{ $information['keterangan_khusus_gangguan_jiwa'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding-top: 10px;" valign="top">Motivasi Menerima Informasi</td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['motivasi_menerima_informasi']) && $information['motivasi_menerima_informasi'] == 'motivasi_menerima_informasi_siap') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Siap<br>
                <img src="images/{{ (isset($information['motivasi_menerima_informasi']) && $information['motivasi_menerima_informasi'] == 'motivasi_menerima_informasi_ragu') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Ragu-ragu
            </td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['motivasi_menerima_informasi']) && $information['motivasi_menerima_informasi'] == 'motivasi_menerima_informasi_tidak_siap') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak Siap<br>
                <img src="images/{{ (isset($information['motivasi_menerima_informasi']) && $information['motivasi_menerima_informasi'] == 'motivasi_menerima_informasi_tidak_mau') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak Mau
            </td>
        </tr>
        <tr>
            <td style="padding-top: 10px;" valign="top">Status Pernikahan</td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['status_pernikahan']) && $information['status_pernikahan'] == 'status_pernikahan_lajang') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Lajang<br>
                <img src="images/{{ (isset($information['status_pernikahan']) && $information['status_pernikahan'] == 'status_pernikahan_menikah') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Menikah<br>
            </td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['status_pernikahan']) && $information['status_pernikahan'] == 'status_pernikahan_cerai') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Cerai Tinggal Bersama Keluarga<br>
                <img src="images/{{ (isset($information['status_pernikahan']) && $information['status_pernikahan'] == 'status_pernikahan_ya') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Ya<br>
                <img src="images/{{ (isset($information['status_pernikahan']) && $information['status_pernikahan'] == 'status_pernikahan_tidak') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak, {{ $information['catatan_jelaskan'] ?? '-' }}
            </td>
        </tr>
        <tr>
            <td style="padding-top: 10px;" valign="top">Riwayat Kebiasaan </td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['riwayat_kebiasaan']) && $information['riwayat_kebiasaan'] == 'riwayat_kebiasaan_merokok') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Meroko<br>
                <img src="images/{{ (isset($information['riwayat_kebiasaan']) && $information['riwayat_kebiasaan'] == 'riwayat_kebiasaan_alkohol') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Alkohol<br>
                <img src="images/{{ (isset($information['riwayat_kebiasaan']) && $information['riwayat_kebiasaan'] == 'riwayat_kebiasaan_tidak_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak Ada
            </td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['riwayat_kebiasaan']) && $information['riwayat_kebiasaan'] == 'riwayat_kebiasaan_lainnya') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Lainnya<br>
                Jenis dan Jumlah Per Hari:<br> {{ $information['riwayat_kebiasaan_catatan_lainnya_khusus'] ?? '-' }}
            </td>
        </tr>
        <tr>
            <td style="padding-top: 10px;" valign="top">Hambatan Fisik </td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['hambatan_fisik']) && $information['hambatan_fisik'] == 'hambatan_fisik_pendengaran') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Pendengaran<br>
                <img src="images/{{ (isset($information['hambatan_fisik']) && $information['hambatan_fisik'] == 'hambatan_fisik_bicara') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Bicara<br>
            </td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['hambatan_fisik']) && $information['hambatan_fisik'] == 'hambatan_fisik_penglihatan') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Penglihatan<br>
                <img src="images/{{ (isset($information['hambatan_fisik']) && $information['hambatan_fisik'] == 'hambatan_fisik_tidak_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak Ada
            </td>
        </tr>
        <tr>
            <td style="padding-top: 10px;" valign="top">Hambatan Kognitif </td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['hambatan_kognitif']) && $information['hambatan_kognitif'] == 'hambatan_kognitif_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Ada {{ $information['hambatan_kognitif_catatan'] ?? '' }}<br>
            </td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['hambatan_kognitif']) && $information['hambatan_kognitif'] == 'hambatan_kognitif_tidak_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak Ada
            </td>
        </tr>
        <tr>
            <td style="padding-top: 10px;" valign="top">Hambatan Sosial </td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['hambatan_sosial_budaya']) && $information['hambatan_sosial_budaya'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Budaya<br>
                {{ $information['catatan_budaya'] ?? '' }}
            </td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['hambatan_sosial_kepercayaan']) && $information['hambatan_sosial_kepercayaan'] == 'on') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Kepercayaan<br>
                {{ $information['catatan_kepercayaan'] ?? '' }}
            </td>
        </tr>
        <tr>
            <td style="padding-top: 10px;" valign="top">Kebiasaan Teratur Beribadah </td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['kebiasaan_teratur_beribadah']) && $information['kebiasaan_teratur_beribadah'] == 'kebiasaan_teratur_beribadah_ya') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Iya<br>
            </td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['kebiasaan_teratur_beribadah']) && $information['kebiasaan_teratur_beribadah'] == 'kebiasaan_teratur_beribadah_tidak') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak<br>
            </td>
        </tr>
        <tr>
            <td style="padding-top: 10px;" valign="top">Keyakinan dan Nilai-Nilai Pribadi</td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['keyakinan_dan_nilai_nilai_pribadi']) && $information['keyakinan_dan_nilai_nilai_pribadi'] == 'Tidak ada kebutuhan khusus') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak ada kebutuhan khusus<br>
            </td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['keyakinan_dan_nilai_nilai_pribadi']) && $information['keyakinan_dan_nilai_nilai_pribadi'] == 'Ada kebutuhan khusus terkait (tandai pilihan)') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Ada kebutuhan khusus terkait<br>
            </td>
        </tr>
        <tr>
            <td style="padding-top: 10px;" valign="top">a. Perawatan dilakukan<br>oleh dokter berjenis kelamin</td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['a_perawatan_dilakukan_oleh_dokter_berjenis_kelamin']) && $information['a_perawatan_dilakukan_oleh_dokter_berjenis_kelamin'] == 'a_perawatan_dilakukan_oleh_dokter_berjenis_kelamin_perempuan') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Perempuan<br>
            </td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['a_perawatan_dilakukan_oleh_dokter_berjenis_kelamin']) && $information['a_perawatan_dilakukan_oleh_dokter_berjenis_kelamin'] == 'a_perawatan_dilakukan_oleh_dokter_berjenis_kelamin_laki') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Laki-laki<br>
            </td>
        </tr>
        <tr>
            <td style="padding-top: 10px;" valign="top">b. Menolak perawatan hari tertentu</td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['b_menolak_perawatan_hari_tertentu']) && $information['b_menolak_perawatan_hari_tertentu'] == 'b_menolak_perawatan_hari_tertentu_ya') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Iya {{ $information['catatan_sebutkan_hari'] ?? '' }}<br>
            </td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['b_menolak_perawatan_hari_tertentu']) && $information['b_menolak_perawatan_hari_tertentu'] == 'b_menolak_perawatan_hari_tertentu_tidak') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak<br>
            </td>
        </tr>
        <tr>
            <td style="padding-top: 10px;" valign="top">Menolak makanan tertentu</td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['menolak_makanan_tertentu']) && $information['menolak_makanan_tertentu'] == 'Ya (sebutkan)') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Iya {{ $information['catatan_sebutkan'] ?? '' }}<br>
            </td>
            <td style="padding-top: 10px;" valign="top">
                <img src="images/{{ (isset($information['menolak_makanan_tertentu']) && $information['menolak_makanan_tertentu'] == 'Tidak') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak<br>
            </td>
        </tr>
        <tr>
            <td style="padding-top: 10px;" valign="top">Bahasa yang diakui</td>
            <td style="padding-top: 10px;" valign="top">{{ $information['bahasa_yang_diakui'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding-top: 10px;" valign="top">Ekonomi</td>
            <td style="padding-top: 10px;" valign="top"><img src="images/{{ (isset($information['ekonomi']) && $information['ekonomi'] == 'ekonomi_baik') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Baik <img src="images/{{ (isset($information['ekonomi']) && $information['ekonomi'] == 'ekonomi_sedang') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;margin-left: 45px;"> Sedang</td>
            <td style="padding-top: 10px;" valign="top"><img src="images/{{ (isset($information['ekonomi']) && $information['ekonomi'] == 'ekonomi_rendah') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Rendah</td>
        </tr>
    </table>
    <table>
        <tr>
            <td colspan="6" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;width: 700px;">PEMERIKSAAN FISIK:</td>
        </tr>
        <tr>
            <td style="width: 50px;">TD</td>
            <td style="width: 10px; text-align: center;">:</td>
            <td style="width: 240px;">{{ $information['td'] ?? '-' }} mmHg</td>
            <td style="width: 50px;">BB</td>
            <td style="text-align: center;width: 10px;">:</td>
            <td style="width: 330px;">{{ $information['bb'] ?? '-' }} kg</td>
        </tr>
        <tr>
            <td>Nadi</td>
            <td style="text-align: center;">:</td>
            <td>{{ $information['nadi'] ?? '-' }} x / mnt</td>
            <td>TB</td>
            <td style="text-align: center;">:</td>
            <td>{{ $information['tb'] ?? '-' }} cm</td>
        </tr>
        <tr>
            <td>Suhu</td>
            <td style="text-align: center;">:</td>
            <td>{{ $information['suhu'] ?? '-' }} C</td>
            <td>Kesadaran</td>
            <td style="text-align: center;">:</td>
            <td>{{ $information['kesadaran'] ?? '-' }} GCS</td>
        </tr>
    </table>
    <table>
        <tr>
            <td colspan="6" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;width: 700px;">PEMERIKSAAN LAIN:</td>
        </tr>
        <tr>
            <td style="width: 100px;">Golongan Darah</td>
            <td style="width: 10px; text-align: center;">:</td>
            <td style="width: 240px;">{{ $information['golongan_darah'] ?? '-' }}</td>
            <td style="width: 100px;">Haemophilia</td>
            <td style="text-align: center;width: 10px;">:</td>
            <td style="width: 240px;"><img src="images/{{ (isset($information['haemophilia']) && $information['haemophilia'] == 'haemophilia_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Ada <img src="images/{{ (isset($information['haemophilia']) && $information['haemophilia'] == 'haemophilia_tidak_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;margin-left: 45px;"> Tidak Ada</td>
        </tr>
        <tr>
            <td>Penyakit Jantung</td>
            <td style="text-align: center;">:</td>
            <td><img src="images/{{ (isset($information['penyakit_jantung']) && $information['penyakit_jantung'] == 'penyakit_jantung_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Ada <img src="images/{{ (isset($information['penyakit_jantung']) && $information['penyakit_jantung'] == 'penyakit_jantung_tidak_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;margin-left: 45px;"> Tidak Ada</td>
            <td>Hepatitis</td>
            <td style="text-align: center;">:</td>
            <td><img src="images/{{ (isset($information['hepatitis']) && $information['hepatitis'] == 'hepatitis_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Ada <img src="images/{{ (isset($information['hepatitis']) && $information['hepatitis'] == 'hepatitis_tidak_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;margin-left: 45px;"> Tidak Ada</td>
        </tr>
        <tr>
            <td>Diabetes</td>
            <td style="text-align: center;">:</td>
            <td><img src="images/{{ (isset($information['diabetes']) && $information['diabetes'] == 'diabetes_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Ada <img src="images/{{ (isset($information['diabetes']) && $information['diabetes'] == 'diabetes_tidak_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;margin-left: 45px;"> Tidak Ada</td>
            <td>Gastritis</td>
            <td style="text-align: center;">:</td>
            <td><img src="images/{{ (isset($information['gastritis']) && $information['gastritis'] == 'gastritis_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Ada <img src="images/{{ (isset($information['gastritis']) && $information['gastritis'] == 'gastritis_tidak_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;margin-left: 45px;"> Tidak Ada</td>
        </tr>
    </table>
    <table>
        <tr>
            <td>Penyakit Lainnya</td>
            <td style="text-align: center;">:</td>
            <td colspan="4"><img src="images/{{ (isset($information['penyakit_lainnya']) && $information['penyakit_lainnya'] == 'Tidak Ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak Ada <img src="images/{{ (isset($information['penyakit_lainnya']) && $information['penyakit_lainnya'] == 'Ada, Menular') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;margin-left: 45px;"> Ada, Menular <img src="images/{{ (isset($information['penyakit_lainnya']) && $information['penyakit_lainnya'] == 'Ada, Tidak Menular') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;margin-left: 45px;"> Ada, Tidak Menular</td>
        </tr>
        <tr>
            <td colspan="2"></td>
            <td colspan="4">{{ $information['penyakit_lainnya_catatan'] ?? ''}}</td></tr>
        <tr>
            <td>Alergi Terhadap Obat-obatan</td>
            <td style="text-align: center;">:</td>
            <td colspan="4"><img src="images/{{ (isset($information['alergi_terhadap_obat_obatan']) && $information['alergi_terhadap_obat_obatan'] == 'alergi_terhadap_obat_obatan_tidak_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak Ada <img src="images/{{ (isset($information['alergi_terhadap_obat_obatan']) && $information['alergi_terhadap_obat_obatan'] == 'alergi_terhadap_obat_obatan_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;margin-left: 45px;"> Ada, {{ $information['alergi_terhadap_obat_obatan_catatan'] ?? '-'}}</td>
        </tr>
        <tr>
            <td>Alergi Terhadap Makanan</td>
            <td style="text-align: center;">:</td>
            <td colspan="4"><img src="images/{{ (isset($information['alergi_terhadap_makanan']) && $information['alergi_terhadap_makanan'] == 'alergi_terhadap_makanan_tidak_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak Ada <img src="images/{{ (isset($information['alergi_terhadap_makanan']) && $information['alergi_terhadap_makanan'] == 'alergi_terhadap_makanan_ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;margin-left: 45px;"> Ada, {{ $information['alergi_terhadap_makanan_catatan'] ?? '-'}}</td>
        </tr>
        <tr>
            <td>Pasien Menggunakan Gigi Palsu</td>
            <td style="text-align: center;">:</td>
            <td colspan="4"><img src="images/{{ (isset($information['pasien_menggunakan_gigi_palsu']) && $information['pasien_menggunakan_gigi_palsu'] == 'Tidak Ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak Ada <img src="images/{{ (isset($information['pasien_menggunakan_gigi_palsu']) && $information['pasien_menggunakan_gigi_palsu'] == 'Ada') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;margin-left: 45px;"> Ada</td>
        </tr>
    </table>
    <table>
        <tr>
            <td colspan="2" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;width: 700px;">Skrining Gizi Berdasarkan Nutrisional</td>
        </tr>
        <tr>
            <td colspan="2" style="font-weight: bold; padding: 10px 0; border-bottom: solid 1px #009b4d;width: 700px;">Parameter Skor</td>
        </tr>
        <tr>
            <td colspan="2">Apakah pasien mengalami penurunan BB yang tidak diinginkan dalam 6 bulan terakhir?</td>
        </tr>
        <tr>
            <td style="width: 350px;">
                <img src="images/{{ (isset($information['apakah_pasien_mengalami_penurunan_BB_yang_tidak_diinginkan_dalam_6_bulan_terakhir']) && $information['apakah_pasien_mengalami_penurunan_BB_yang_tidak_diinginkan_dalam_6_bulan_terakhir'] == 'Tidak ada penurunan berat badan = Skor 0') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak ada penurunan berat badan = Skor 0<br>
                <img src="images/{{ (isset($information['apakah_pasien_mengalami_penurunan_BB_yang_tidak_diinginkan_dalam_6_bulan_terakhir']) && $information['apakah_pasien_mengalami_penurunan_BB_yang_tidak_diinginkan_dalam_6_bulan_terakhir'] == 'Tidak yakin = Skor 2') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak yakin = Skor 2
            </td>
            <td style="width: 350px;">
                <img src="images/{{ (isset($information['apakah_pasien_mengalami_penurunan_BB_yang_tidak_diinginkan_dalam_6_bulan_terakhir']) && $information['apakah_pasien_mengalami_penurunan_BB_yang_tidak_diinginkan_dalam_6_bulan_terakhir'] == 'Tidak tahu = Skor 2') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Tidak tahu = Skor 2<br>
                <img src="images/{{ (isset($information['apakah_pasien_mengalami_penurunan_BB_yang_tidak_diinginkan_dalam_6_bulan_terakhir']) && $information['apakah_pasien_mengalami_penurunan_BB_yang_tidak_diinginkan_dalam_6_bulan_terakhir'] == 'Terasa baju lebih longgar = Skor 2') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Terasa baju lebih longgar = Skor 2
            </td>
        </tr>
        <tr>
            <td colspan="2">Jika ya, berapa penurunan berat badan tersebut?</td>
        </tr>
        <tr>
            <td>
                <img src="images/{{ (isset($information['Jika_ya_berapa_penurunan_berat_badan_tersebut']) && $information['Jika_ya_berapa_penurunan_berat_badan_tersebut'] == '1 - 5 = Skor 1') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> 1 - 5 = Skor 1<br>
                <img src="images/{{ (isset($information['Jika_ya_berapa_penurunan_berat_badan_tersebut']) && $information['Jika_ya_berapa_penurunan_berat_badan_tersebut'] == '6 - 10 = Skor 2') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> 6 - 10 = Skor 2
            </td>
            <td>
                <img src="images/{{ (isset($information['Jika_ya_berapa_penurunan_berat_badan_tersebut']) && $information['Jika_ya_berapa_penurunan_berat_badan_tersebut'] == '11 - 15 = Skor 3') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> 11 - 15 = Skor 3<br>
                <img src="images/{{ (isset($information['Jika_ya_berapa_penurunan_berat_badan_tersebut']) && $information['Jika_ya_berapa_penurunan_berat_badan_tersebut'] == '16 = Skor 4') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> 16 = Skor 4
            </td>
        </tr>
        <tr>
            <td>Pasien dengan diagnosis khusus</td>
            <td><img src="images/{{ (isset($information['pasien_dengan_diagnosis_khusus']) && $information['pasien_dengan_diagnosis_khusus'] == 'Ya') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;"> Iya <img src="images/{{ (isset($information['pasien_dengan_diagnosis_khusus']) && $information['pasien_dengan_diagnosis_khusus'] == 'Tidak') ? 'check' : 'uncheck' }}.png" style="width: 15px; margin-right: 5px;margin-left: 45px;"> Tidak</td>
        </tr>
        <tr>
            <td colspan="2"><b>Total skor</b> : {{ ($information['total_skor'] ?? '0')}}</td>
        </tr>
    </table>
    <table border="0.5" cellspacing="0" cellpadding="0" style="margin-top: 20px;">
        <tr>
            <td style="width: 350px; text-align: center; font-weight: bold;">Masalah Keperawatan</td>
            <td style="width: 350px; text-align: center; font-weight: bold;">Rencana Asuhan</td>
        </tr>
        <tr>
            <td>
                <img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"> Gangguan rasa nyaman<br>
                <img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"> Nyeri<br>
                <img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"> Gangguan mobilitas fisik<br>
                <img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"> Risiko jatuh<br>
                <img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"> Nutrisi<br>
                <img src="images/uncheck.png" style="width: 15px; margin-right: 5px;"> Lainnya: _____________<br>
            </td>
            <td>1.<br>2.<br>3.<br>4.<br>5.</td>
        </tr>
    </table>
    <table style="margin-top: 20px;">
        <tr>
            <td style="width: 350px;text-align: center;">Jam: ............. WIB, TTD & NAMA</td>
            <td style="width: 350px;text-align: center;">Jam: ............. WIB, TTD & NAMA</td>
        </tr>
        <tr>
            <td style="text-align: center;">Perawat</td>
            <td style="text-align: center;">Dokter</td>
        </tr>
        <tr>
            <td style="text-align: center; padding-top: 60px;" valign="end">(.................................)</td>
            <td style="text-align: center; padding-top: 60px;" valign="end">(.................................)</td>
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

