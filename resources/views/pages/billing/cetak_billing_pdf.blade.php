<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Rujukan Eksternal</title>
    <style>
        table {
            border-collapse: collapse;
        }

    </style>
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
                        <td style="width: 090px;">No. RM</td>
                        <td style="width: 010px;">:</td>
                        <td style="width: 190px;">{{ $data->logBilling->pasien->nomor_rm }}</td>
                    </tr>
                    <tr>
                        <td style="width: 090px;">Nama</td>
                        <td style="width: 010px;">:</td>
                        <td style="width: 190px;">{{ $data->logBilling->pasien->nama }}</td>
                    </tr>
                    <tr>
                        <td style="width: 090px; vertical-align: top;">Alamat</td>
                        <td style="width: 010px; vertical-align: top;">:</td>
                        <td style="width: 190px;">{{ $data->logBilling->pasien->alamat }}</td>
                    </tr>
                    <tr>
                        <td style="width: 090px;">Tanggal Lahir</td>
                        <td style="width: 010px;">:</td>
                        <td style="width: 190px;">
                            {{ Carbon\Carbon::create(date('Y-m-d', strtotime($data->logBilling->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }}
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 090px;">Jenis Kelamin</td>
                        <td style="width: 010px;">:</td>
                        <td style="width: 190px;">{{ $data->logBilling->pasien->kelamin }}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td></td>
        </tr>
        <tr style="padding: 20px 0px 0px 0px;">
            <td colspan="2">No Pendaftaran : {{ $data->logBilling->log_pendaftaran_id }}</td>
            <td>Nama Dokter</td>
        </tr>
    </table>
    <table style="margin-top: 20px;">
        <tr>
            <td>Tanggal :
                {{ Carbon\Carbon::create(date('Y-m-d', strtotime($data->logBilling->updated_at)))->locale('id')->isoFormat('Do MMMM YYYY') }}
            </td>
        </tr>
    </table>
    <table cellpadding="0" cellspacing="0" border="1">
        <tr>
            <td style="width: 20px;text-align: center; font-weight: bold;">No</td>
            <td style="width: 608px;text-align: center; font-weight: bold;">Nama Tindakan</td>
            <td style="width: 100px;text-align: center; font-weight: bold;">Harga</td>
        </tr>
        @php
        $subTotal = 0;
        @endphp
        @foreach($data as $dataTindakan)
        <tr>
            <td style="text-align: center;">{{ $loop->iteration }}</td>
            <td>{{ $dataTindakan->nama_tindakan }}</td>
            <td style="text-align: right;">{{ number_format($dataTindakan->tarif_pembulatan) }}</td>
        </tr>
        @php
        $subTotal += $dataTindakan->tarif_pembulatan;
        @endphp
        @endforeach
        <tr>
            <td colspan="2" style="text-align: center; font-weight: bold;">SubTotal </td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($subTotal) }}</td>
        </tr>
    </table>
    <table cellpadding="0" cellspacing="0" style="margin-top: 50px;">
        <tr>
            <td style="width: 630px; text-align: right;">Total</td>
            <td style="width: 6px; text-align: right;">:</td>
            <td style="width: 100px; text-align: right; font-weight: bold;">{{ number_format($subTotal) }}</td>
        </tr>
        <tr>
            <td style="width: 630px; text-align: right;">Diskon</td>
            <td style="width: 6px; text-align: right;">:</td>
            <td style="width: 100px; text-align: right; font-weight: bold;">
                {{ number_format($subTotal - $data->logBilling->pembayaran_diskon) }}</td>
        </tr>
        <tr>
            <td style="width: 630px; text-align: right;">Grand Total</td>
            <td style="width: 6px; text-align: right;">:</td>
            <td style="width: 100px; text-align: right; font-weight: bold;">
                {{ number_format($subTotal - ($subTotal - $data->logBilling->pembayaran_diskon)) }}</td>
        </tr>
        <tr>
            <td style="width: 630px; text-align: right;">Bayar</td>
            <td style="width: 6px; text-align: right;">:</td>
            <td style="width: 100px; text-align: right; font-weight: bold;">
                {{ number_format($data->logBilling->pembayaran_bersih) }}</td>
        </tr>
        <tr>
            <td style="width: 630px; text-align: right;">Kembali</td>
            <td style="width: 6px; text-align: right;">:</td>
            <td style="width: 100px; text-align: right; font-weight: bold;">
                {{ number_format($data->logBilling->pembayaran_bersih - ($subTotal - ($subTotal - $data->logBilling->pembayaran_diskon))) }}
            </td>
        </tr>
    </table>
    <table cellpadding="0" cellspacing="0" style="margin-top: 50px;">
        <tr>
            <td style="width: 600px">Terbilang</td>
            <td>Kasir</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">{{ ucwords($data->hargaTerbilang) }} Rupiah</td>
            <td rowspan="3" style="font-weight: bold;padding-top: 50px;">{{ $data->namaKasir }}</td>
        </tr>
        <tr>
            <td colspan="2"></td>
        </tr>
        <tr>
            <td colspan="2"></td>
        </tr>
    </table>
</body>
