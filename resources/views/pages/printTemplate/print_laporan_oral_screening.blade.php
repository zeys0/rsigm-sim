<page backbottom="7mm" >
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
    <table cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 90px; border: 1px solid black; text-align: center;">
                <img src="assets/img/logo-lengkap.png" style="width: 90px; margin: 10px;">
            </td>
            <td style="width: 630px; border: 1px solid black;"> 
                <table>
                    <tr>
                        <td style="text-align: center; width: 630px;">KEMENTRIAN RISET, TEKNOLOGI DAN PENDIDIKAN TINGGI
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 630px; font-weight: bold;">UNIVERSITAS ISLAM SULTAN AGUNG
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 630px; font-weight: bold;">RUMAH SAKIT ISLAM GIGI DAN
                            MULUT</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 630px;">JL. RAYA KALIGAWE KM.4 SEMARANG</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 630px;">TELP (024) 6581803, EMAIL : RSIGM@GMAIL.COM</td>
                    </tr>
                </table>
            </td>
        </tr> 
        <tr>
            <td colspan="2" style="border: 1px solid black; padding: 5px; background-color: black; color: white; font-size: 16px; font-weight: bold; text-align: center;">
              Laporan Oral Screening 
            </td>
        </tr>
        <tr>
            <td colspan="2" style="border: 1px solid black; padding: 5px; background-color: black; color: white; font-size: 12px; font-weight: bold; text-align: center;">
              Periode {{ $data->tanggal_awal }} s.d {{ $data->tanggal_akhir }}
            </td>
        </tr>
    </table>
    <table cellpadding="0" cellspacing="0" style=" margin-top: 3em;">
        <tr>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:40px; background: #ddd;">
                No
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">
                No Pendaftaran
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:120px; background: #ddd;">
                Tgl. Daftar
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:90px; background: #ddd;">
                Nomor RM
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">
                Nama Pasien
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">
                Jenis Kelamin
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:130px; background: #ddd;">
                Nama Dokter
            </td>
        </tr>
        @foreach($data as $detail)
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:40px">
                {{$loop->iteration}}
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px">
                {{ $detail->pendaftaran->nomor_pendaftaran }}
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:120px">
                {{ \Carbon\Carbon::parse($detail->pendaftaran->datetime)->locale('id')->isoFormat('Do MMMM YYYY, H:m') }}
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:90px">
                {{ $detail->pasien->nomor_rm }}</td>
            <td style="vertical-align: middle; border: 1px solid black; width:100px">
                {{ $detail->pasien->nama }}</td>
            <td style="vertical-align: middle; border: 1px solid black; width:100px">
                {{ $detail->pasien->kelamin }}
            </td>
            <td style="vertical-align: middle; border: 1px solid black; width:130px">
                @if(isset($detail->dokter->nama))
                {{ $detail->dokter->nama }}
                @else 
                    Belum Terinput
                @endif
            </td>
        </tr>
        @endforeach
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

