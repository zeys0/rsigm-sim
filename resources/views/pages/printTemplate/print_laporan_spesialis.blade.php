<page backbottom="7mm" backtop="45mm">
    <page_header >
        <table cellpadding="0" cellspacing="0">
            <tr>
                <td style="width: 90px; ">
                    <img src="assets/img/logo.png" style="width: 90px; margin-bottom: 10px;">
                </td>
                <td style="width: 630px;">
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
        <table cellpadding="0" cellspacing="0" style=" margin-top: 5px;">
            <tr>
                <td style="padding: 5px; font-size: 14px; font-weight: bold; width: 630px; text-align: center;">{{ $data->nama_laporan }}</td>
            </tr>
            <tr>
                <td style="padding: 5px; font-size: 12px; font-weight: bold; width: 630px;">
                    Periode {{ $data->tanggal_awal }} s.d {{ $data->tanggal_akhir }}
                </td>
            </tr>
        </table>
    </page_header>
    <page_footer>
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
    </page_footer>
    <table cellpadding="0" cellspacing="0" style=" margin-top: 3em;">
        <tr>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:40px; background: #ddd;">
                No</td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:80px; background: #ddd;">
                Tgl. Daftar
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">
                Nama Pasien
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:90px; background: #ddd;">
                Nomor RM</td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:60px; background: #ddd;">
                Umur
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">
                Jenis Kelamin
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">
                Cara Pembayaran
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">
                Kunjungan
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">
                Diagnosa ICD 10
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">
                Tindakan ICD 9
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">
                Nama Dokter
            </td>
        </tr>
        @php
        $number = 1;
        @endphp
        @foreach($data->chunk(100) as $chunk)
          @foreach($chunk as $detail)
            @php
            $birthDate = \Carbon\Carbon::parse($detail->pasien->tanggal_lahir);
            $dateTime = \Carbon\Carbon::parse($detail->datetime);

            $diff = $birthDate->diff($dateTime);
            @endphp
              <tr>
                <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:40px">
                    {{$number++}}</td>
                <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:80px">
                    {{ $detail->pendaftaran->nomor_pendaftaran }}</td>
                <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:120px">
                    {{ $detail->pasien->nama }}
                </td>
                <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:90px">
                    {{ $detail->pasien->nomor_rm }}</td>
                <td style="vertical-align: middle; border: 1px solid black; width:60px">
                    {{ $diff->format('%y tahun') }}</td>
                <td style="vertical-align: middle; border: 1px solid black; width:100px">
                    {{ $detail->pasien->kelamin }}
                </td>
                <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px">
                  @if(isset($detail->billing->pembayaran_jenis))
                  {{ $detail->billing->pembayaran_jenis }}
                    @else
                        Belum Terinput
                    @endif
                  </td>
                <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px">
                  {{ $detail->pendaftaran->status_pasien }}
                </td>

                <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px">
                  @if($detail->getIcd10->count() > 0)
                      @foreach($detail->getIcd10 as $icd10)
                          {{ $icd10->nama_icd10 }}<br>
                      @endforeach
                    @else
                        Belum Terinput
                    @endif
                </td>

                <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px">
                  @if($detail->getIcd9->count() > 0)
                        @foreach($detail->getIcd9 as $icd9)
                            {{ $icd9->nama_icd9 }}<br>
                        @endforeach
                    @else
                        Belum Terinput
                    @endif
                </td>

                <td style="vertical-align: middle; border: 1px solid black; width:100px">
                  @if(isset($detail->dokter->name))
                    {{ $detail->dokter->name}}
                  @else
                      Belum Terinput
                  @endif
              </td>
            </tr>
          @endforeach
        @endforeach

        <tr>

        </tr>

    </table>
    <table style="margin-bottom: 3em;">
        <tr>
            @if(isset($total))
            @foreach($total as $dokter => $key)
            <tr>
                <td>
                    @if($dokter)
                    {{ $dokter }}
                    @else
                        belum terinput
                    @endif
                </td>
                <td>:</td>
                <td>
                    {{ count($key) }} data
                </td>
            </tr>
            @endforeach
            @endif
        </tr>
    </table>
</page>

