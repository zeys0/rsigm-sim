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
                        <td style="width: 090px;">Laporan</td>
                        <td style="width: 010px;">:</td>
                        <td style="width: 190px;">{{$data->nama_laporan}}</td>
                    </tr>
                    <tr>
                        <td style="width: 090px;">Per tanggal</td>
                        <td style="width: 010px;">:</td>
                        <td style="width: 190px;">{{$data->tanggal_awal}}</td>
                    </tr>
                    <tr>
                        <td style="width: 090px;">Sampai</td>
                        <td style="width: 010px;">:</td>
                        <td style="width: 190px;">{{$data->tanggal_akhir}}</td>
                    </tr>
                    <tr>
                    </tr>
                    <tr>
                    </tr>
                </table>
            </td>
            <table>
                <tr>
                    <th style="text-align: center; vertical-align: middle;">No</th>
                    <th style="text-align: center; vertical-align: middle;">No Pendaftaran</th>
                    <th style="text-align: center; vertical-align: middle;">Tgl. Daftar</th>
                    <th style="text-align: center; vertical-align: middle;">Nomor RM</th>
                    <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                    <th style="text-align: center; vertical-align: middle;">Jenis Kelamin</th>
                    <th style="text-align: center; vertical-align: middle;">Teknik Radiologi</th>
                </tr>
                @foreach($dataDetail as $detail)
                <tr>
                    <td></td>
                    <td>{{ $detail->pendaftaran->nomor_pendaftaran }}</td>
                    <td>{{ $detail->pendaftaran->datetime }}</td>
                    <td>{{ $detail->pasien->nomor_rm }}</td>
                    <td>{{ $detail->pasien->nama }}</td>
                    <td>{{ $detail->pasien->kelamin }}</td>
                    <td>{{ $detail->teknik_radiologi->nama }}</td>
                </tr>
                @endforeach
            </table>
        </tr>
    </table>
</body>

</html>
