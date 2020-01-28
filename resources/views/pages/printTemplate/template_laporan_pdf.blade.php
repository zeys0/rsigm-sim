<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan</title>
</head>

<body style="font-size: 14px;">
    <table cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 149px; border: 1px solid black; text-align: center;">
                <img src="assets/img/logo-lengkap.png" style="width: 90px; margin: 10px;">
            </td>
            <td style="width: 589px; border: 1px solid black;">
                <table>
                    <tr>
                        <td style="text-align: center; width: 585px;">KEMENTRIAN RISET, TEKNOLOGI DAN PENDIDIKAN TINGGI
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 585px; font-weight: bold;">UNIVERSITAS ISLAM SULTAN AGUNG
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 585px; font-weight: bold;">RUMAH SAKIT ISLAM GIGI DAN
                            MULUT</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 585px;">JL. RAYA KALIGAWE KM.4 SEMARANG</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 585px;">TELP (024) 6581803</td>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 585px;">EMAIL : RSIGM@GMAIL.COM</td>
                    </tr>
                </table>
            </td>
            <!-- <td style="width: 195px; border: 1px solid black; padding: 5px;">
                <table>
                    <tr>
                        <td style="width: 80px;">Laporan</td>
                        <td style="width: 5px;">:</td>
                        <td style="width: 107px;">{{$data->nama_laporan}}</td>
                    </tr>
                    <tr>
                        <td style="width: 80px;">Per tanggal</td>
                        <td style="width: 5px;">:</td>
                        <td style="width: 107px;">{{$data->tanggal_awal}}</td>
                    </tr>
                    <tr>
                        <td style="width: 80px;">Sampai</td style="width: 80px;">
                        <td style="width: 5px;">:</td>
                        <td style="width: 107px;">{{$data->tanggal_akhir}}</td>
                    </tr>
                    <tr>
                    </tr>
                    <tr>
                    </tr>
                </table>
            </td> -->
        </tr>
    </table>
    <h3 style="margin: 15px 0px; text-align: center;">{{$data->nama_laporan}}</h3>
    <table cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 130px;">Jenis Pemeriksaan</td>
            <td>:</td>
            <td>{{ ucfirst($data->jenis_pemeriksaan) }}</td>
        </tr>
        <tr>
            <td>Periode</td>
            <td>:</td>
            <td>{{ $data->tanggal_awal }} s.d {{ $data->tanggal_akhir }}</td>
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
                {{ $detail->pendaftaran->datetime }}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:110px">
                {{ $detail->pasien->nomor_rm }}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:128px">
                {{ $detail->pasien->nama }}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px">
                {{ $detail->pasien->kelamin }}</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:120px">
                {{ $detail->teknik_radiologi->nama }}</td>
        </tr>
        @endforeach
        <tr>
            <td colspan="2"
                style="text-align: center; vertical-align: middle; border: 1px solid black; background: #ddd;">Total
                Data</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black;">{{ $data->totalData }}</td>
        </tr>
    </table>
    <page_footer>
        <p>Dicetak oleh {{ $data->printedBy }} pada {{ $data->printDate }}</p>
    </page_footer>
</body>

</html>
