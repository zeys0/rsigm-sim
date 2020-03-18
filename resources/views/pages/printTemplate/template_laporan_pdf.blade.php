<page backbottom="7mm" backtop="7mm" >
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
            <td style="width: 90px; ">
                <img src="assets/img/logo.png" style="width: 90px; margin: 10px;">
            </td>
            <td style="width: 630px; "> 
                <table>
                    <tr>
                        <td style="text-align: center; width: 630px; color:#af5088; font-weight: bold; font-size: 20px;">RUMAH SAKIT ISLAM GIGI DAN MULUT SULTAN AGUNG
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 630px; font-weight: bold; color:#059555; font-size: 16px; ">UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)
                        </td>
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
            <td colspan="2" style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; width: 720px; margin: 10px;"> <b style="margin-left: 10px;">a leading islamic dental education and service</b> </td>
        </tr>

    </table>
    <table cellpadding="0" cellspacing="0" style=" margin-top: 3em;">
        <tr>
            <td style="border: 1px solid black; padding: 5px; background-color: black; color: white; font-size: 16px; font-weight: bold; text-align: center; width: 720px;">
              {{ $data->nama_laporan }}
            </td>
        </tr>
        <tr>
            <td style="border: 1px solid black; padding: 5px; background-color: black; color: white; font-size: 12px; font-weight: bold; text-align: center; width: 720px;">
              Periode {{ $data->tanggal_awal }} s.d {{ $data->tanggal_akhir }}
            </td>
        </tr>
    </table>
    <table cellpadding="0" cellspacing="0" style=" margin-top: 2em;">
        <tr style="padding: 2em;">
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:20px; background: #ddd;">
                No</td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:120px; background: #ddd;">
                No Pendaftaran
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">
                Tgl. Daftar
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:110px; background: #ddd;">
                Nomor RM</td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:128px; background: #ddd;">
                Nama Pasien
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">
                Jenis Kelamin
            </td>
            <td
                style="text-align: center; vertical-align: middle; border: 1px solid black; width:120px; background: #ddd;">
                Teknik
                Radiologi
            </td>
        </tr>
        @foreach($data as $detail)
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:20px">
                {{$loop->iteration}}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:120px">
                {{ $detail->pendaftaran->nomor_pendaftaran }}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px">
                {{ \Carbon\Carbon::parse($detail->pendaftaran->datetime)->locale('id')->isoFormat('Do MMMM YYYY, H:m') }}
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:110px">
                {{ $detail->pasien->nomor_rm }}</td>
            <td style="vertical-align: middle; border: 1px solid black; width:128px">
                {{ $detail->pasien->nama }}</td>
            <td style="vertical-align: middle; border: 1px solid black; width:100px">
                {{ $detail->pasien->kelamin }}</td>
            <td style="vertical-align: middle; border: 1px solid black; width:120px">
                {{ $detail->teknik_radiologi->nama }}</td>
        </tr>
        @endforeach
    </table>
    @if(isset($total))
    <table cellpadding="0" cellspacing="0">
        <tr>
            <td colspan="2">
                <table cellpadding="0" cellspacing="0" style=" margin-top: 2em;">
                    <tr>
                        <td
                            style="text-align: center; vertical-align: middle; border: 1px solid black; width:120px; background: #ddd;">
                            Pemeriksaan</td>
                        <td
                            style="text-align: center; vertical-align: middle; border: 1px solid black; width:120px; background: #ddd;">
                            Total data</td>
                    </tr>
                    @foreach($total as $jenisPemeriksaan => $key)
                    <tr>
                        <td style="border: 1px solid black; width:20px">
                            {{ $jenisPemeriksaan }}</td>
                        <td style="border: 1px solid black; width:20px">
                            {{ count($key) }} data</td>
                    </tr>
                    @endforeach
                </table>
            </td>
        </tr>
    </table>
    @endif
</page>