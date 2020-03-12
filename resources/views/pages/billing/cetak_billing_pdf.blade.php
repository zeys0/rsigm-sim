<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Cetak Billing</title>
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
            <td colspan="2">No Pendaftaran : {{ $data->logBilling->logPendaftaran->nomor_pendaftaran }}</td>
            <td>Nama Dokter : </td>
        </tr>
    </table>
    <table style="margin-bottom: 10px;">
        <tr>
            <td>Tanggal :
                {{ Carbon\Carbon::create(date('Y-m-d', strtotime($data->logBilling->updated_at)))->locale('id')->isoFormat('Do MMMM YYYY') }}
            </td>
        </tr>
    </table>
    <table cellpadding="0" cellspacing="0" border="1">
        <tr>
            <td style="width: 20px;text-align: center; font-weight: bold; padding: 4px;">No</td>
            <td style="width: 580px;text-align: left; font-weight: bold; padding: 4px;">Nama Tindakan</td>
            <td style="width: 90px;text-align: right; font-weight: bold; padding: 4px;">Harga</td>
        </tr>
        @php
        $subTotal = 0;
        @endphp
        @foreach($data as $dataTindakan)
        <tr>
            <td style="text-align: center; padding: 5px;">{{ $loop->iteration }}</td>
            <td style="padding: 5px;">{{ $dataTindakan->nama_tindakan }}</td>
            <td style="text-align: right; padding: 5px;">{{ number_format($dataTindakan->tarif_pembulatan) }}</td>
        </tr>
        @php
        $subTotal += $dataTindakan->tarif_pembulatan;
        @endphp
        @endforeach
        <tr>
            <td colspan="2" style="text-align: center; font-weight: bold; padding: 5px;">SubTotal </td>
            <td style="text-align: right; font-weight: bold; padding: 5px;">{{ number_format($subTotal) }}</td>
        </tr>
    </table>
    <table cellpadding="0" cellspacing="0" border="1" style="margin-top:20px">
        <tr>
            <td style="width: 20px;text-align: center; font-weight: bold; padding: 4px;">No</td>
            <td style="width: 130px;text-align: left; font-weight: bold; padding: 4px;">Nama Obat</td>
            <td style="width: 50px;text-align: center; font-weight: bold; padding: 4px;">Dosis</td>
            <td style="width: 50px;text-align: center; font-weight: bold; padding: 4px;">Jumlah</td>
            <td style="width: 137px;text-align: center; font-weight: bold; padding: 4px;">Cara Pemberian</td>
            <td style="width: 137px;text-align: center; font-weight: bold; padding: 4px;">Waktu Pemberian</td>
            <td style="width: 90px;text-align: right; font-weight: bold; padding: 4px;">Harga</td>
        </tr>
        @php
        $subTotalFarmasi = 0;
        @endphp
        @foreach($data->riwayatFarmasi as $dataFarmasi)
        <tr>
            <td style="padding:5px; text-align: center;">{{ $loop->iteration }}</td>
            <td style="padding:5px;width: 126px">{{ $dataFarmasi->nama_obat }}</td>
            <td style="padding:5px;">{{ $dataFarmasi->dosis }}</td>
            <td style="text-align:right; padding: 5px;">{{ $dataFarmasi->jumlah }}</td>
            <td style="padding:5px">{{ $dataFarmasi->cara_pemberian }}</td>
            <td style="padding:5px">{{ $dataFarmasi->waktu_pemberian }}</td>
            <td style="text-align:right; padding: 5px;">{{ number_format($dataFarmasi->harga_jual) }}</td>
        </tr>
        @php
        $subTotalFarmasi += $dataFarmasi->harga_jual;
        @endphp
        @endforeach
        <tr>
            <td colspan="6" style="text-align: center; font-weight: bold; padding: 5px;">SubTotal </td>
            <td style="text-align: right; font-weight: bold; padding: 5px;">{{ number_format($subTotalFarmasi) }}</td>
        </tr>
    </table>
    @php
    $totalBiaya = $subTotalFarmasi + $subTotal;
    @endphp
    <table cellpadding="0" cellspacing="0" style="margin-top: 20px;">
        <tr>
            <td rowspan="6" style="width: 450px; vertical-align: top;">
                Terbilang : <br>
                <b>{{ ucwords($data->hargaTerbilang) }} Rupiah</b>
                <br>
                <br>
                Kasir
                <br>
                <br>
                <br>
                <b>{{ $data->namaKasir }}</b>
            </td>
            <td style="width: 150px; text-align: right; padding: 4px;">Total</td>
            <td style="width: 6px; text-align: right; padding: 4px;">:</td>
            <td style="width: 90px; text-align: right; font-weight: bold; padding: 4px;">
                {{ number_format($totalBiaya) }}
            </td>
        </tr>
        <tr>
            <td style="width: 150px; text-align: right; padding: 4px;">Diskon</td>
            <td style="width: 6px; text-align: right; padding: 4px;">:</td>
            <td style="width: 90px; text-align: right; font-weight: bold; padding: 4px;">
                {{ number_format($totalBiaya - $data->logBilling->pembayaran_diskon) }}</td>
        </tr>
        <tr>
            <td style="width: 150px; text-align: right; padding: 4px;">Grand Total</td>
            <td style="width: 6px; text-align: right; padding: 4px;">:</td>
            <td style="width: 90px; text-align: right; font-weight: bold; padding: 4px;">
                {{ number_format($totalBiaya - ($totalBiaya - $data->logBilling->pembayaran_diskon)) }}</td>
        </tr>
        <tr>
            <td style="width: 150px; text-align: right; padding: 4px;">Bayar</td>
            <td style="width: 6px; text-align: right; padding: 4px;">:</td>
            <td style="width: 90px; text-align: right; font-weight: bold; padding: 4px;">
                {{ number_format($data->logBilling->pembayaran_bersih) }}</td>
        </tr>
        <tr>
            <td style="width: 150px; text-align: right; padding: 4px;">Kembali</td>
            <td style="width: 6px; text-align: right; padding: 4px;">:</td>
            <td style="width: 90px; text-align: right; font-weight: bold; padding: 4px;">
                {{ number_format($data->logBilling->pembayaran_bersih - ($totalBiaya - ($totalBiaya - $data->logBilling->pembayaran_diskon))) }}
            </td>
        </tr>
    </table>
</body>
