<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan {{ $data->nama_laporan }}</title>
</head>

<body style="font-size: 14px;">
    <table cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 90px; border: 1px solid black;">
                <img src='assets/img/logo-lengkap.png' style=" width: 90px; margin: 5px;">
            </td>
            <td style="width: 637px; border: 1px solid black;">
                <table>
                    <tr>
                        <td style="text-align: center; width: 637px;">KEMENTRIAN RISET, TEKNOLOGI DAN PENDIDIKAN TINGGI
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 637px; font-weight: bold;">UNIVERSITAS ISLAM SULTAN AGUNG
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 637px; font-weight: bold;">RUMAH SAKIT ISLAM GIGI DAN
                            MULUT</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 637px;">JL. RAYA KALIGAWE KM.4 SEMARANG</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 637px;">TELP (024) 6581803, EMAIL : RSIGM@GMAIL.COM</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2"
                style="border: 1px solid black; padding: 5px; background-color: black; color: white; font-size: 16px; font-weight: bold; text-align: center;">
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
                Nama Dokter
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
                {{ $detail->dokter->nama ?? 'Belum ditentukan' }}</td>
        </tr>
        @endforeach
    </table>
    <page_footer>
        <p>Dicetak oleh {{ $data->printedBy }} pada {{ $data->printDate }}</p>
    </page_footer>
</body>

</html>
