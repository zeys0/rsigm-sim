<style>
    table td {
        padding: 2px 4px;
        vertical-align: middle;
    }
</style>

<page backbottom="7mm" backtop="50mm">
    <page_header >
        <table cellpadding="0" cellspacing="0">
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
        <table cellpadding="0" cellspacing="0" style=" margin-top: 5px;">
            <tr>
                <td style="padding: 5px; font-size: 14px; font-weight: bold; width: 1060px; text-align: center;">
                    Laporan Buku Besar
                </td>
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
    <table cellpadding="0" cellspacing="0">
        <tr>
            <td colspan="13" style="padding: 5px; font-size: 12px; font-weight: bold;">
                Periode {{ $tanggal_awal }} s.d {{ $tanggal_akhir }}
            </td>
        </tr>
        <tr>
            <td style="text-align: center; vertical-align: middle; font-size: 11px; border: 1px solid black; width:15px; background: #ddd;"> No </td>
            <td style="text-align: center; vertical-align: middle; font-size: 11px; border: 1px solid black; width:65px; background: #ddd;"> Tanggal </td>
            <td style="text-align: center; vertical-align: middle; font-size: 11px; border: 1px solid black; width:60px; background: #ddd;"> Profit Center </td>
            <td style="text-align: center; vertical-align: middle; font-size: 11px; border: 1px solid black; width:70px; background: #ddd;"> Nomor RM</td>
            <td style="text-align: center; vertical-align: middle; font-size: 11px; border: 1px solid black; width:90px; background: #ddd;"> Nama Pasien </td>
            <td style="text-align: center; vertical-align: middle; font-size: 11px; border: 1px solid black; width:90px; background: #ddd;"> Nama Dokter </td>
            <td style="text-align: center; vertical-align: middle; font-size: 11px; border: 1px solid black; width: 35px;px; background: #ddd;"> Kode </td>
            <td style="text-align: center; vertical-align: middle; font-size: 11px; border: 1px solid black; width:90px; background: #ddd;"> Tindakan </td>
            <td style="text-align: center; vertical-align: middle; font-size: 11px; border: 1px solid black; width:60px; background: #ddd;"> Cost </td>
            <td style="text-align: center; vertical-align: middle; font-size: 11px; border: 1px solid black; width:60px; background: #ddd;"> Laba </td>
            <td style="text-align: center; vertical-align: middle; font-size: 11px; border: 1px solid black; width:60px; background: #ddd;"> Jasa Medis </td>
            <td style="text-align: center; vertical-align: middle; font-size: 11px; border: 1px solid black; width:60px; background: #ddd;"> Tarif </td>
            <td style="text-align: center; vertical-align: middle; font-size: 11px; border: 1px solid black; width:60px; background: #ddd;"> Tarif Pembulatan </td>
        </tr>
        @php
            $sum_total_cost         = 0;
            $sum_laba2              = 0;
            $sum_jasa_medis2        = 0;
            $sum_tarif              = 0;
            $sum_tarif_pembulatan   = 0;
        @endphp
        @foreach($data as $detail)
        <tr>
            <td style="text-align: center; vertical-align: middle; font-size: 11px; border: 1px solid black; width:15px"> {{$loop->iteration}} </td>
            <td style="text-align: center; vertical-align: middle; font-size: 11px; border: 1px solid black; width:65px">
                {{ \Carbon\Carbon::parse($detail->tanggal)->locale('id')->isoFormat('Do MMMM YYYY') }}
            </td>
            <td style="vertical-align: middle; font-size: 11px; border: 1px solid black; width:60px">{{ $detail->unit }}</td>
            <td style="text-align: center; vertical-align: middle; font-size: 11px; border: 1px solid black; width:70px"> {{ $detail->pasien_type == 'pasien' ? $detail->nomor_rm : "Pasien Luar" }} </td>
            <td style="vertical-align: middle; font-size: 11px; border: 1px solid black; width:90px;"> {{ $detail->pasien_type == 'pasien' ? $detail->nama : $detail->nama_pasien_luar }} </td>
            <td style="vertical-align: middle; font-size: 11px; border: 1px solid black; width:90px"> {{ $detail->dokter }} </td>
            <td style="vertical-align: middle; font-size: 11px; border: 1px solid black; width:35px; text-align: center;">{{ $detail->kode_tindakan }} </td>
            <td style="vertical-align: middle; font-size: 11px; border: 1px solid black; width:100px;"> {{ ($detail->nama_tindakan) }} </td>
            <td style="vertical-align: middle; font-size: 11px; border: 1px solid black; width:60px; text-align: right; ">{{ number_format($detail->total_cost) }}</td>
            <td style="vertical-align: middle; font-size: 11px; border: 1px solid black; width:60px; text-align: right; ">{{ number_format($detail->laba2) }}</td>
            <td style="vertical-align: middle; font-size: 11px; border: 1px solid black; width:60px; text-align: right; ">{{ number_format($detail->jasa_medis2) }}</td>
            <td style="vertical-align: middle; font-size: 11px; border: 1px solid black; width:60px; text-align: right; ">{{ number_format($detail->tarif) }}</td>
            <td style="vertical-align: middle; font-size: 11px; border: 1px solid black; width:60px; text-align: right; ">{{ number_format($detail->tarif_pembulatan) }}</td>
            @php
                $sum_total_cost         = $sum_total_cost + $detail->total_cost;
                $sum_laba2              = $sum_laba2 + $detail->laba2;
                $sum_jasa_medis2        = $sum_jasa_medis2 + $detail->jasa_medis2;
                $sum_tarif              = $sum_tarif + $detail->tarif;
                $sum_tarif_pembulatan   = $sum_tarif_pembulatan + $detail->tarif_pembulatan;
            @endphp
        </tr>
        @endforeach
        <tr>
            <td colspan="8" style="font-weight: bold; font-size: 12px; text-align: center; border: 1px solid black;">Total</td>
            <td style="font-weight: bold; font-size: 11px; text-align: right; border: 1px solid black;">{{ number_format($sum_total_cost) }}</td>
            <td style="font-weight: bold; font-size: 11px; text-align: right; border: 1px solid black;">{{ number_format($sum_laba2) }}</td>
            <td style="font-weight: bold; font-size: 11px; text-align: right; border: 1px solid black;">{{ number_format($sum_jasa_medis2) }}</td>
            <td style="font-weight: bold; font-size: 11px; text-align: right; border: 1px solid black;">{{ number_format($sum_tarif) }}</td>
            <td style="font-weight: bold; font-size: 11px; text-align: right; border: 1px solid black;">{{ number_format($sum_tarif_pembulatan) }}</td>
        </tr>

    </table>
</page>
