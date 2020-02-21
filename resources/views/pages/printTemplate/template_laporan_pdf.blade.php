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
            <td style="width: 90px; border: 1px solid black;">
                <img src="assets/img/logo-lengkap.png" style="width: 80px; margin: 5px;">
            </td>
            <td style="width: 644px; border: 1px solid black;">
                <table>
                    <tr>
                        <td style="text-align: center; width: 644px;">KEMENTRIAN RISET, TEKNOLOGI DAN PENDIDIKAN TINGGI
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 644px; font-weight: bold;">UNIVERSITAS ISLAM SULTAN AGUNG
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 644px; font-weight: bold;">RUMAH SAKIT ISLAM GIGI DAN
                            MULUT</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 644px;">JL. RAYA KALIGAWE KM.4 SEMARANG</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 644px;">TELP (024) 6581803, EMAIL : RSIGM@GMAIL.COM</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2"
                style="border: 1px solid black; padding: 5px; background-color: black; color: white; font-size: 16px; font-weight: bold; text-align: center;margin-bottom:10px">
                {{ $data->nama_laporan }}
            </td>
        </tr>
        <tr>
            <td colspan="2"
                style="border: 1px solid black; padding: 5px; background-color: black; color: white; font-size: 12px; font-weight: bold; text-align: center;">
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