<page backbottom="7mm" backtop="45mm" backleft="5mm">
    <page_header>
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
        </table>
        <table style="margin-bottom: 10px;">
            <tr>
                <td colspan="2" style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; width: 720px; margin: 5px;"> <b style="margin-left: 10px;">a leading islamic dental education and service</b> </td>
            </tr>
        </table>
    </page_header>
    <table style="margin-bottom: 10px;">
        <tr>
            <td style="width: 350px;">
                <table cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="width: 110px;">No Rekam Medis</td>
                        <td style="width: 10px;">:</td>
                        <td style="width: 250px;">{{ ($data->logBilling->pasien_type == 'pasien') ? $data->logBilling->pasien->nomor_rm : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 110px;">Nama</td>
                        <td style="width: 10px;">:</td>
                        <td style="width: 250px;">{{ ($data->logBilling->pasien_type == 'pasien') ? $data->logBilling->pasien->nama : $data->logBilling->pasien_luar->nama }}</td>
                    </tr>
                    <tr>
                        <td style="width: 110px;">Alamat</td>
                        <td style="width: 10px;">:</td>
                        <td style="width: 250px;">{{ ($data->logBilling->pasien_type == 'pasien') ? $data->logBilling->pasien->alamat : $data->logBilling->pasien_luar->alamat }}</td>
                    </tr>
                    <tr>
                        <td style="width: 110px;">Tanggal Lahir</td>
                        <td style="width: 10px;">:</td>
                        <td style="width: 250px;">{{ ($data->logBilling->pasien_type == 'pasien') ? Carbon\Carbon::create(date('Y-m-d', strtotime($data->logBilling->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') : Carbon\Carbon::create(date('Y-m-d', strtotime($data->logBilling->pasien_luar->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
                    </tr>
                    <tr>
                        <td style="width: 110px;">Jenis Kelamin</td>
                        <td style="width: 10px;">:</td>
                        <td style="width: 250px;">{{ ($data->logBilling->pasien_type == 'pasien') ? $data->logBilling->pasien->kelamin : $data->logBilling->pasien_luar->kelamin }}</td>
                    </tr>
                </table>
            </td>
            <td style="width: 350px; vertical-align: top;">
                <table cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="width: 110px;">No Pendaftaran</td>
                        <td style="width: 10px;">:</td>
                        <td style="width: 250px;">{{ $data->logBilling->logPendaftaran->nomor_pendaftaran }}</td>
                    </tr>
                    @if($data->namaMahasiswa != "")
                        <tr>
                            <td style="width: 110px;">Dokter</td>
                            <td style="width: 10px;">:</td>
                            <td style="width: 250px">{{ $data->namaDokter }}</td>
                        </tr>
                        <tr>
                            <td style="width: 110px;">DGM</td>
                            <td style="width: 10px;">:</td>
                            <td style="width: 250px">{{ $data->namaMahasiswa }}</td>
                        </tr>
                    @else
                        <tr>
                            <td style="width: 110px;">Nama Dokter</td>
                            <td style="width: 10px;">:</td>
                            @if($data->namaDokter != null)
                                <td style="width: 250px;">{{ $data->namaDokter }}</td>
                            @else
                                <td style="width: 250px;">Belum ditentukan</td>
                            @endif
                        </tr>
                    @endif
                    <tr>
                        <td style="width: 110px;">Tanggal</td>
                        <td style="width: 10px;">:</td>
                        <td style="width: 250px;">{{ Carbon\Carbon::create(date('Y-m-d', strtotime($data->logBilling->updated_at)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <table cellpadding="0" cellspacing="0" border="1" style="margin-top:20px;">
        <tr>
            <td style="width: 20px;text-align: center; font-weight: bold; padding: 4px;">No</td>
            <td style="width: 380px;text-align: left; font-weight: bold; padding: 4px;">Nama Tindakan</td>
            <td style="width: 90px;text-align: right; font-weight: bold; padding: 4px;">Harga</td>
            <td style="width: 30px;text-align: right; font-weight: bold; padding: 4px;">Qty</td>
            <td style="width: 90px;text-align: right; font-weight: bold; padding: 4px;">Total</td>
        </tr>
        @php
        $subTotal = 0;
        @endphp
        @foreach($data as $dataTindakan)
        <tr>
            <td style="text-align: center; padding: 5px;">{{ $loop->iteration }}</td>
            <td style="padding: 5px;">{{ $dataTindakan->nama_tindakan }}</td>
            <td style="text-align: right; padding: 5px;">{{ number_format($dataTindakan->tarif_pembulatan) }}</td>
            <td style="text-align: right; padding: 5px;">{{ number_format($dataTindakan->jumlah) }}</td>
            <td style="text-align: right; padding: 5px;">{{ number_format($dataTindakan->total_tarif) }}</td>
        </tr>
        @php
        $subTotal += $dataTindakan->total_tarif
        @endphp
        @endforeach
        <tr>
            <td colspan="4" style="text-align: center; font-weight: bold; padding: 5px;">SubTotal </td>
            <td style="text-align: right; font-weight: bold; padding: 5px;">{{ number_format($subTotal) }}</td>
        </tr>
    </table>
    <table cellpadding="0" cellspacing="0" style="margin-top: 20px; border: 0;">
        <tr>
            <td rowspan="6" style="width: 418px; vertical-align: top;">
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
                {{ number_format($data->totalTindakan + $data->totalFarmasi) }}
            </td>
        </tr>
        <tr>
            <td style="width: 150px; text-align: right; padding: 4px;">Diskon</td>
            <td style="width: 6px; text-align: right; padding: 4px;">:</td>
            <td style="width: 90px; text-align: right; font-weight: bold; padding: 4px;">
                {{ number_format(($data->totalTindakan + $data->totalFarmasi) - $data->logBilling->pembayaran_diskon) }}</td>
        </tr>
        <tr>
            <td style="width: 150px; text-align: right; padding: 4px;">Grand Total</td>
            <td style="width: 6px; text-align: right; padding: 4px;">:</td>
            <td style="width: 90px; text-align: right; font-weight: bold; padding: 4px;">
                {{ number_format($data->totalSetelahDiskon) }}</td>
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
                {{ number_format($data->logBilling->pembayaran_bersih - ($data->totalSetelahDiskon - ($data->totalSetelahDiskon - $data->logBilling->pembayaran_diskon))) }}
            </td>
        </tr>
    </table>
    <page_footer>
        <table>
            <tr>
                <td>
                    <p>Dicetak tanggal: {{ date('d-m-Y') }}, Oleh:  {{ Auth()->user()->name }}</p>
                </td>
                <td style="width: 310px;"></td>
                <td style="text-align: right;">
                    <p>Halaman [[page_cu]] Dari [[page_nb]]</p>
                </td>
            </tr>
        </table>
    </page_footer>
</page>

@if(count($data->riwayatFarmasi) > 0)
<page backbottom="7mm" backtop="45mm" backleft="5mm">
    <page_header>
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
        </table>
        <table style="margin-bottom: 10px;">
            <tr>
                <td colspan="2" style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; width: 720px; margin: 5px;"> <b style="margin-left: 10px;">a leading islamic dental education and service</b> </td>
            </tr>
        </table>
    </page_header>
    <table style="margin-bottom: 10px;">
        <tr>
            <td style="width: 350px;">
                <table cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="width: 110px;">No Rekam Medis</td>
                        <td style="width: 10px;">:</td>
                        <td style="width: 250px;">{{ ($data->logBilling->pasien_type == 'pasien') ? $data->logBilling->pasien->nomor_rm : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 110px;">Nama</td>
                        <td style="width: 10px;">:</td>
                        <td style="width: 250px;">{{ ($data->logBilling->pasien_type == 'pasien') ? $data->logBilling->pasien->nama : $data->logBilling->pasien_luar->nama }}</td>
                    </tr>
                    <tr>
                        <td style="width: 110px;">Alamat</td>
                        <td style="width: 10px;">:</td>
                        <td style="width: 250px;">{{ ($data->logBilling->pasien_type == 'pasien') ? $data->logBilling->pasien->alamat : $data->logBilling->pasien_luar->alamat }}</td>
                    </tr>
                    <tr>
                        <td style="width: 110px;">Tanggal Lahir</td>
                        <td style="width: 10px;">:</td>
                        <td style="width: 250px;">{{ ($data->logBilling->pasien_type == 'pasien') ? Carbon\Carbon::create(date('Y-m-d', strtotime($data->logBilling->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') : Carbon\Carbon::create(date('Y-m-d', strtotime($data->logBilling->pasien_luar->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
                    </tr>
                    <tr>
                        <td style="width: 110px;">Jenis Kelamin</td>
                        <td style="width: 10px;">:</td>
                        <td style="width: 250px;">{{ ($data->logBilling->pasien_type == 'pasien') ? $data->logBilling->pasien->kelamin : $data->logBilling->pasien_luar->kelamin }}</td>
                    </tr>
                </table>
            </td>
            <td style="width: 350px; vertical-align: top;">
                <table cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="width: 110px;">No Pendaftaran</td>
                        <td style="width: 10px;">:</td>
                        <td style="width: 250px;">{{ $data->logBilling->logPendaftaran->nomor_pendaftaran }}</td>
                    </tr>
                    <tr>
                        <td style="width: 110px;">Nama Dokter</td>
                        <td style="width: 10px;">:</td>
                        @if($data->namaDokter != null)
                            <td style="width: 250px;">{{ $data->namaDokter }}</td>
                        @else
                            <td style="width: 250px;">Belum ditentukan</td>
                        @endif
                    </tr>
                    <tr>
                        <td style="width: 110px;">Tanggal</td>
                        <td style="width: 10px;">:</td>
                        <td style="width: 250px;">{{ Carbon\Carbon::create(date('Y-m-d', strtotime($data->logBilling->updated_at)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    @php
    $subTotalFarmasi = 0;
    $subTotalBahan = 0;
    $subBahan = 0;
    @endphp

    @if(count($data->riwayatFarmasi) > 0)
        <table cellpadding="0" cellspacing="0" border="1" style="margin-top:20px">
            <tr>
                <td style="width: 20px;text-align: center; font-weight: bold; padding: 4px;">No</td>
                <td style="width: 130px;text-align: left; font-weight: bold; padding: 4px;">Nama Obat</td>
                <td style="width: 50px;text-align: center; font-weight: bold; padding: 4px;">Dosis</td>
                <td style="width: 50px;text-align: center; font-weight: bold; padding: 4px;">Jumlah</td>
                <td style="width: 115px;text-align: center; font-weight: bold; padding: 4px;">Cara Pemberian</td>
                <td style="width: 115px;text-align: center; font-weight: bold; padding: 4px;">Waktu Pemberian</td>
                <td style="width: 90px;text-align: right; font-weight: bold; padding: 4px;">Harga</td>
            </tr>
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
    @endif
    @if($data->bahanList!=null)
    <table cellpadding="0" cellspacing="0" border="1" style="margin-top:20px;">
        <tr>
            <td style="width: 20px;text-align: center; font-weight: bold; padding: 4px;">No</td>
            <td style="width: 320px;  text-align: center; font-weight: bold; padding: 4px;">Nama Bahan</td>
            <td style="width: 90px;  text-align: center; font-weight: bold; padding: 4px;">Harga Jual</td>
            <td style="width: 90px;  text-align: center; font-weight: bold; padding: 4px;">Jumlah</td>
            <td style="width: 90px;  text-align: center; font-weight: bold; padding: 4px;">Harga</td>
        </tr>
        @foreach($data->bahanList as $dataBahan)
        <tr>
            <td style="padding:5px; text-align: center;">{{ $loop->iteration }}</td>
            <td style="padding:5px; text-align: left;">{{ $dataBahan->nama_bahan }}</td>
            <td style="padding:5px; text-align: right;">{{ number_format($dataBahan->harga_jual) }}</td>
            <td style="text-align:right; padding: 5px;">{{ number_format($dataBahan->jumlah_bahan) }}</td>
            <td style="text-align:right; padding: 5px;">{{ number_format($dataBahan->harga_jual) }}</td>
        </tr>
        @php
        $subBahan = $dataBahan->harga_jual * $dataBahan->jumlah_bahan;
        $subTotalBahan += $subBahan;
        @endphp
        @endforeach
        <tr>
            <td colspan="4" style="text-align: center; font-weight: bold; padding: 5px;">SubTotal </td>
            <td style="text-align: right; font-weight: bold; padding: 5px;">{{ number_format($subTotalBahan) }}</td>
        </tr>
    </table>
    @endif

    @php
    $totalBiaya = $subTotalFarmasi + $subTotal + $subTotalBahan;
    @endphp
    <table cellpadding="0" cellspacing="0" style="margin-top: 20px; border: 0;">
        <tr>
            <td rowspan="6" style="width: 418px; vertical-align: top;">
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
    <page_footer>
        <table>
            <tr>
                <td>
                    <p>Dicetak tanggal: {{ date('d-m-Y') }}, Oleh:  {{ Auth()->user()->name }}</p>
                </td>
                <td style="width: 310px;"></td>
                <td style="text-align: right;">
                    <p>Halaman [[page_cu]] Dari [[page_nb]]</p>
                </td>
            </tr>
        </table>
    </page_footer>
</page>
@endif
