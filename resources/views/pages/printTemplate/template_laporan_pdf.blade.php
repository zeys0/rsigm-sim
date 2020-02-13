<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan</title>
</head>

<body style="font-size: 14px;">
    <table cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 90px; border: 1px solid black;">
                <img src="assets/img/logo-lengkap.png" style="width: 80px; margin: 5px;">
            </td>
            <td style="width: 300px; border: 1px solid black;">
                <table>
                    <tr>
                        <td style="text-align: center; width: 300px;">KEMENTRIAN RISET, TEKNOLOGI DAN PENDIDIKAN TINGGI
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 300px; font-weight: bold;">UNIVERSITAS ISLAM SULTAN AGUNG
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 300px; font-weight: bold;">RUMAH SAKIT ISLAM GIGI DAN
                            MULUT</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 300px;">JL. RAYA KALIGAWE KM.4 SEMARANG</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 300px;">TELP (024) 6581803</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 300px;">EMAIL : RSIGM@GMAIL.COM</td>
                    </tr>
                </table>
            </td>
            <td style="width: 320px; border: 1px solid black; padding: 5px;">
                <table>
                    <tr>
                        <td style="width: 120px;">Laporan</td>
                        <td style="width: 005px;">:</td>
                        <td style="width: 175px;">{{ $data->nama_laporan }}</td>
                        <!-- <img src="images/check.png" style="width: 14px; margin-right: 5px;"> -->
                    </tr>
                    <tr>
                        <td style="width: 120px;">Periode</td>
                        <td style="width: 005px;">:</td>
                        <td style="width: 175px;">{{ $data->tanggal_awal }}</td>
                    </tr>
                    <tr>
                        <td style="width: 120px;">Hingga</td>
                        <td style="width: 005px;">:</td>
                        <td style="width: 175px;">{{ $data->tanggal_akhir}}</td>
                    </tr>
                    <tr>
                        <td style="width: 120px;">Jenis Pemeriksaan</td>
                        <td style="width: 005px;">:</td>
                        <td style="width: 175px;">{{ ucfirst($data->jenis_pemeriksaan) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="3"
                style="border: 1px solid black; padding: 5px; background-color: black; color: white; font-size: 16px; font-weight: bold; text-align: center;margin-bottom:10px">
                {{ $data->nama_laporan }}
            </td>
        </tr>
        <tr>
            <td colspan="3">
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
            </td>
        </tr>
        @if(isset($total))
        <tr>
            <td colspan="3">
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

        @endif
    </table>
    <page_footer>
        <p>Dicetak oleh {{ $data->printedBy }} pada {{ $data->printDate }}</p>
    </page_footer>
</body>

</html>
