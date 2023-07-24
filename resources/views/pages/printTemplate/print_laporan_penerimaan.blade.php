<style>
    table td {
        padding: 2px 4px;
        vertical-align: middle;
    }
</style>

<page backbottom="7mm" backtop="50mm">
    <page_header >
        <table cellpadding="0" cellspacing="0" style="padding-bottom: 0px;">
            <tr>
                <td style="width: 120px; ">
                    <img src="assets/img/logo.png" style="width: 100px; margin-bottom: 10px;">
                </td>
                <td style="width: 925px;">
                    <table>
                        <tr>
                            <td style="text-align: center; width: 925px; color:#af5088; font-weight: bold; font-size: 20px;">RUMAH SAKIT ISLAM GIGI DAN MULUT SULTAN AGUNG</td>
                        </tr>
                        <tr>
                            <td style="text-align: center; width: 925px; font-weight: bold; color:#059555; font-size: 16px; ">UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)</td>
                        </tr>
                        <tr>
                            <td style="text-align: center; width: 925px; font-size: 14px;">JL. Raya Kaligawe Km.4 50112 Telp. (024) 6581803</td>
                        </tr>
                        <tr>
                            <td style="text-align: center; width: 925px; font-size: 12px;"> <u style="color: blue;">email : rsigm@unissula.ac.id </u>  web : rsigm.unissula.ac.id</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; margin: 10px;"> <b style="margin-left: 10px;">a leading islamic dental education and service</b> </td>
            </tr>
        </table>
    </page_header>
    <page_footer>
        <table>
            <tr>
                <td>
                    <p>Dicetak tanggal: {{ $printDate }}, Oleh:  {{ $printedBy }}</p>
                </td>
                <td style="width: 600px;"></td>
                <td>
                    <p>Halaman [[page_cu]] Dari [[page_nb]]</p>
                </td>
            </tr>
        </table>
    </page_footer>
    <table cellpadding="0" cellspacing="0" style=" margin-top: 0px;">
        <tr>
            <td style="padding: 5px; font-size: 14px; font-weight: bold; width: 1060px; text-align: center;">
                Laporan Penerimaan Unit
            </td>
        </tr>
        <tr>
            <td style="padding: 5px; font-size: 12px; font-weight: bold; width: 1060px;">
                Periode {{ $tanggal_awal }} s.d {{ $tanggal_akhir }}
            </td>
        </tr>
    </table>
    <table cellpadding="0" cellspacing="0" style=" margin-top: 3em;">
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:20px; background: #ddd;"> No </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:70px; background: #ddd;"> Tanggal </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:90px; background: #ddd;"> Profit Center </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:90px; background: #ddd;"> Nomor RM</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:150px; background: #ddd;"> Nama Pasien </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;"> Nama Dokter </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:40px; background: #ddd;"> Kode </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;"> Tindakan </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;"> Metode Pembayaran </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;"> Biaya </td>
        </tr>
        @php
            $total = 0;
        @endphp
        @foreach($data as $detail)
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:20px"> {{$loop->iteration}} </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:70px">
                {{ \Carbon\Carbon::parse($detail->tanggal)->locale('id')->isoFormat('Do MMMM YYYY') }}
            </td>
            <td style="vertical-align: middle; border: 1px solid black; width:90px"> {{ $detail->unit }} </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:90px"> {{ $detail->nomor_rm }} </td>
            <td style="vertical-align: middle; border: 1px solid black; width:150px;"> {{ $detail->nama }} </td>
            <td style="vertical-align: middle; border: 1px solid black; width:125px">
                {{ $detail->dokter }}
            </td>
            <td style="vertical-align: middle; border: 1px solid black; width:40px; text-align: center;">{{ $detail->kode_tindakan }} </td>
            <td style="vertical-align: middle; border: 1px solid black; width:100px"> {{ ($detail->nama_tindakan) }} </td>
            <td style="vertical-align: middle; border: 1px solid black; width:100px; text-align: left; ">{{ $detail->pembayaran_jenis ?? '-' }}</td>
            <td style="vertical-align: middle; border: 1px solid black; width:100px; text-align: right; ">{{ number_format($detail->tarif_pembulatan) }}</td>
            @php
                $total = $total + $detail->tarif_pembulatan;
            @endphp
        </tr>
        @endforeach
        <tr>
            <td colspan="9" style="font-weight: bold; font-size: 16px; text-align: center; border: 1px solid black;">Grand Total</td>
            <td style="font-weight: bold; font-size: 16px; text-align: right; border: 1px solid black;">{{ number_format($total) }}</td>
        </tr>

    </table>
</page>
