<style>
    table td {
        padding: 2px 4px;
        vertical-align: middle;
    }
</style>

<page backbottom="7mm" backtop="45mm">
    <page_header >
        <table cellpadding="0" cellspacing="0">
            <tr>
                <td style="width: 80px; ">
                    <img src="assets/img/logo.png" style="width: 80px; margin-bottom: 10px;">
                </td>
                <td style="width: 630px;"> 
                    <table>
                        <tr>
                            <td style="text-align: center; width: 630px; color:#af5088; font-weight: bold; font-size: 20px;">RUMAH SAKIT ISLAM GIGI DAN MULUT SULTAN AGUNG</td>
                        </tr>
                        <tr>
                            <td style="text-align: center; width: 630px; font-weight: bold; color:#059555; font-size: 16px; ">UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)</td>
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
            <tr> 
                <td colspan="2" style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; margin: 10px;"> <b style="margin-left: 10px;">a leading islamic dental education and service</b> </td>
            </tr>
        </table>
        <table cellpadding="0" cellspacing="0" style=" margin-top: 5px;">
            <tr>
                <td style="padding: 5px; font-size: 14px; font-weight: bold; width: 630px; text-align: center;">Laporan Farmasi</td>
            </tr>
            <tr>
                <td style="padding: 5px; font-size: 12px; font-weight: bold; width: 630px;">
                    Periode {{ $data->tanggal_awal }} s.d {{ $data->tanggal_akhir }}
                </td>
            </tr>
        </table>
    </page_header>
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
    <table cellpadding="0" cellspacing="0" style=" margin-top: 3em;">
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:20px; background: #ddd;"> No </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:60px; background: #ddd;"> Tanggal </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:90px; background: #ddd;"> Nomor RM</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:170px; background: #ddd;"> Nama Pasien </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">Nama Obat</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:50px; background: #ddd;">Jumlah Obat</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:120pxpx; background: #ddd;">Harga Obat</td>
        </tr>
        @php
            $total = 0;
        @endphp
        @foreach($data as $detail)
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:20px"> {{$loop->iteration}} </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:60px">
                {{ \Carbon\Carbon::parse($detail->created_at)->locale('id')->isoFormat('DD-MM-YYYY') }}
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:90px"> {{ $detail->pendaftaran->pasien->nomor_rm }} </td>
            <td style="vertical-align: middle; border: 1px solid black; width:170px;"> {{ $detail->pendaftaran->pasien->nama }} </td>
            <td style="text-align: left; align-items: center; vertical-align: middle; border: 1px solid black; width:100px"> 
                @foreach($detail->logFarmasiDetail as $obat)
                    {{$obat->nama_obat}}
                    @if($loop->last)
                    @else 
                        <br>
                    @endif
                @endforeach
            </td>
            <td style="text-align: right; vertical-align: middle; border: 1px solid black; width:20px"> 
                @foreach($detail->logFarmasiDetail as $obat)
                    {{$obat->jumlah}}
                @if($loop->last)
                @else 
                    <br>
                @endif
            @endforeach
            </td>
            <td style="text-align: right; vertical-align: middle; border: 1px solid black; width:120px"> 
                @foreach($detail->logFarmasiDetail as $obat)
                    @php
                        $hargaBaris = in_array($obat->tipe, ['NC', 'LF']) ? ($obat->harga_jual * $obat->jumlah) : $obat->harga_jual;
                    @endphp
                    {{number_format($hargaBaris)}}
                    @php
                        $total = $total + $hargaBaris;
                    @endphp
                    @if($loop->last)
                    @else 
                        <br>
                    @endif
                @endforeach
            </td>
        </tr>
        @endforeach     
        <tr>
            <td colspan="6" style="font-weight: bold; font-size: 16px; text-align: center; border: 1px solid black;">Grand Total</td>
            <td style="font-weight: bold; font-size: 16px; text-align: right; border: 1px solid black;">{{ number_format($total) }}</td>
        </tr>   
    </table>
</page>