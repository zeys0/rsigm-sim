<style>
    table td {
        padding: 2px 4px;
        vertical-align: middle;
    }
</style>
@php 
    $dokter         = '';
    $nomor          = 0;
    $subTotal       = 0;
    $grandTotal     = 0;
    $pendaftaran    = 0;
@endphp

@foreach ($data as $data)
    @if ($dokter=='')
        @php 
            $dokter         = $data->name;
            $pendaftaran    = $data->pendaftaran_id;
            $nomor          = 1;
            $subTotal       = 0;
            $grandTotal     = 0;

            $subTotal       = $subTotal + $data->jasa_medis;
            $grandTotal     = $grandTotal + $data->jasa_medis;
        @endphp
        <page backbottom="7mm" backtop="40mm">
            <page_header >
                <table cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="width: 120px; ">
                            <img src="assets/img/logo.png" style="width: 100px; margin-bottom: 10px;">
                        </td>
                        <td style="width: 590px;"> 
                            <table>
                                <tr>
                                    <td style="text-align: center; width: 590px; color:#af5088; font-weight: bold; font-size: 20px;">RUMAH SAKIT ISLAM GIGI DAN MULUT SULTAN AGUNG</td>
                                </tr>
                                <tr>
                                    <td style="text-align: center; width: 590px; font-weight: bold; color:#059555; font-size: 16px; ">UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)</td>
                                </tr>
                                <tr>
                                    <td style="text-align: center; width: 590px; font-size: 14px;">JL. Raya Kaligawe Km.4 50112 Telp. (024) 6581803</td>
                                </tr>
                                <tr>
                                    <td style="text-align: center; width: 590px; font-size: 12px;"> <u style="color: blue;">email : rsigm@unissula.ac.id </u>  web : rsigm.unissula.ac.id</td>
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
                            <p>Dicetak tanggal : {{ $printDate }}, Oleh:  {{ $printedBy }}</p>
                        </td>
                        <td style="width: 630px;"></td>
                        <td>
                            <p>Halaman [[page_cu]] Dari [[page_nb]]</p>
                        </td>
                    </tr>
                </table>
            </page_footer>
            <table cellpadding="0" cellspacing="0" style="margin-top: 5px;">
                <tr>
                    <td style="font-size: 14px; font-weight: bold; width: 730px; text-align: center;">
                        Laporan Jasa Medis
                    </td>
                </tr>
                <tr>
                    <td style="font-size: 14px; font-weight: bold; width: 730px; text-align: center;">
                        Nama : {{ $dokter }}
                    </td>
                </tr>
                <tr>
                    <td style="font-size: 12px; font-weight: bold; width: 730px; text-align: center;">
                        Periode {{ $tanggal_awal }} s.d {{ $tanggal_akhir }}
                    </td>
                </tr>
            </table>
            
            <table cellpadding="0" cellspacing="0" style="margin-bottom: 5px;">
                <tr>
                    <td style="width: 100px;">Nomor RM</td>
                    <td style="width: 005px;">:</td>
                    <td style="width: 200px;">{{ $pendaftaran }}</td>
                    <td style="width: 130px;">Tanggal</td>
                    <td style="width: 005px;">:</td>
                    <td style="width: 200px;">{{ $data->nomor_rm }}</td>
                </tr>
                <tr>
                    <td style="width: 100px;">Nama Pasien</td>
                    <td style="width: 005px;">:</td>
                    <td style="width: 200px;">{{ $data->nama_pasien }}</td>
                    <td style="width: 130px;">Nomor Pendaftaran</td>
                    <td style="width: 005px;">:</td>
                    <td style="width: 200px;">{{ $pendaftaran }}</td>
                </tr>
            </table>
            <table cellpadding="0" cellspacing="0" style=" margin-bottom: 10px;">
                <tr>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:40px; background: #ddd;"> No </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:500px; background: #ddd;"> Nama Tindakan </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:150px; background: #ddd;"> Jasa Medis </td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black;">{{ $nomor }}</td>
                    <td style="border: 1px solid black;">{{ $data->nama_tindakan }}</td>
                    <td style="text-align: right; border: 1px solid black;">{{ number_format($data->jasa_medis) }}</td>
                </tr> 
    @elseif ($dokter<>$data->name)
                <tr>
                    <td colspan="2" style="text-align: center; border: 1px solid black; background: #ddd; font-weight: bold;">GrandTotal</td>
                    <td style="text-align: right; border: 1px solid black; background: #ddd; font-weight: bold;">{{ number_format($subTotal) }}</td>
                </tr> 
            </table>
            <table cellpadding="0" cellspacing="0" style="padding-top: 10px;">
                <tr>
                    <td style="width: 355px; text-align: center; font-weight: bold; border: 1px solid black;">GrandTotal</td>
                    <td style="width: 355px; text-align: center; font-weight: bold; border: 1px solid black;">Tanda Tangan</td>
                </tr>
                <tr>
                    <td style="width: 355px; text-align: center; font-weight: bold; border: 1px solid black; height: 50px; vertical-align: bottom;">Rp. {{ number_format($grandTotal) }}</td>
                    <td style="width: 355px; text-align: center; font-weight: bold; border: 1px solid black; height: 50px; vertical-align: bottom;">{{ $dokter }}</td>
                </tr>
            </table>
            <table cellpadding="0" cellspacing="0" style="padding-top: 30px;">
                <tr>
                    <td style="width: 355px;"></td>
                    <td style="width: 355px; text-align: center;">
                        Semarang, {{ $tanggal_sekarang }}
                        <br>
                        <b>DIREKTUR</b>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <b>drg. H. Benni Benyamin, M. Biotech</b>
                    </td>
                </tr>
            </table>
        </page>
        @php 
            $dokter         = $data->name;
            $pendaftaran    = $data->pendaftaran_id;
            $nomor          = 1;
            $subTotal       = 0;
            $grandTotal     = 0;

            $subTotal   = $subTotal + $data->jasa_medis;
            $grandTotal = $grandTotal + $data->jasa_medis;
        @endphp
        <page backbottom="7mm" backtop="40mm">
            <page_header >
                <table cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="width: 120px; ">
                            <img src="assets/img/logo.png" style="width: 100px; margin-bottom: 10px;">
                        </td>
                        <td style="width: 590px;"> 
                            <table>
                                <tr>
                                    <td style="text-align: center; width: 590px; color:#af5088; font-weight: bold; font-size: 20px;">RUMAH SAKIT ISLAM GIGI DAN MULUT SULTAN AGUNG</td>
                                </tr>
                                <tr>
                                    <td style="text-align: center; width: 590px; font-weight: bold; color:#059555; font-size: 16px; ">UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)</td>
                                </tr>
                                <tr>
                                    <td style="text-align: center; width: 590px; font-size: 14px;">JL. Raya Kaligawe Km.4 50112 Telp. (024) 6581803</td>
                                </tr>
                                <tr>
                                    <td style="text-align: center; width: 590px; font-size: 12px;"> <u style="color: blue;">email : rsigm@unissula.ac.id </u>  web : rsigm.unissula.ac.id</td>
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
                            <p>Dicetak tanggal : {{ $printDate }}, Oleh:  {{ $printedBy }}</p>
                        </td>
                        <td style="width: 630px;"></td>
                        <td>
                            <p>Halaman [[page_cu]] Dari [[page_nb]]</p>
                        </td>
                    </tr>
                </table>
            </page_footer>
            <table cellpadding="0" cellspacing="0" style="margin-top: 5px;">
                <tr>
                    <td style="font-size: 14px; font-weight: bold; width: 730px; text-align: center;">
                        Laporan Jasa Medis
                    </td>
                </tr>
                <tr>
                    <td style="font-size: 14px; font-weight: bold; width: 730px; text-align: center;">
                        Nama : {{ $dokter }}
                    </td>
                </tr>
                <tr>
                    <td style="font-size: 12px; font-weight: bold; width: 730px; text-align: center;">
                        Periode {{ $tanggal_awal }} s.d {{ $tanggal_akhir }}
                    </td>
                </tr>
            </table>

            <table cellpadding="0" cellspacing="0" style="margin-bottom: 5px;">
                <tr>
                    <td style="width: 100px;">Nomor RM</td>
                    <td style="width: 005px;">:</td>
                    <td style="width: 200px;">{{ $pendaftaran }}</td>
                    <td style="width: 100px;">Tanggal</td>
                    <td style="width: 005px;">:</td>
                    <td style="width: 200px;">{{ $data->nomor_rm }}</td>
                </tr>
                <tr>
                    <td style="width: 100px;">Nama Pasien</td>
                    <td style="width: 005px;">:</td>
                    <td style="width: 200px;">{{ $data->nama_pasien }}</td>
                    <td style="width: 130px;">Nomor Pendaftaran</td>
                    <td style="width: 005px;">:</td>
                    <td style="width: 200px;">{{ $pendaftaran }}</td>
                </tr>
            </table>
            <table cellpadding="0" cellspacing="0" style="margin-bottom: 10px;">
                <tr>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:40px; background: #ddd;"> No </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:500px; background: #ddd;"> Nama Tindakan </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:150px; background: #ddd;"> Jasa Medis </td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black;">{{ $nomor }}</td>
                    <td style="border: 1px solid black;">{{ $data->nama_tindakan }}</td>
                    <td style="text-align: right; border: 1px solid black;">{{ number_format($data->jasa_medis) }}</td>
                </tr>
    @else 
        @php
            $nomor++;
            $grandTotal = $grandTotal + $data->jasa_medis;
        @endphp
        @if ($data->pendaftaran_id <> $pendaftaran)
                <tr>
                    <td colspan="2" style="text-align: center; border: 1px solid black; background: #ddd; font-weight: bold;">SubTotal</td>
                    <td style="text-align: right; border: 1px solid black; background: #ddd; font-weight: bold;">{{ number_format($subTotal) }}</td>
                </tr> 
            </table>
            @php
                $pendaftaran    = $data->pendaftaran_id;
                $subTotal       = $data->jasa_medis;
            @endphp
            <table cellpadding="0" cellspacing="0" style="margin-bottom: 5px;">
                <tr>
                    <td style="width: 100px;">Nomor RM</td>
                    <td style="width: 005px;">:</td>
                    <td style="width: 200px;">{{ $pendaftaran }}</td>
                    <td style="width: 100px;">Tanggal</td>
                    <td style="width: 005px;">:</td>
                    <td style="width: 200px;">{{ $data->nomor_rm }}</td>
                </tr>
                <tr>
                    <td style="width: 100px;">Nama Pasien</td>
                    <td style="width: 005px;">:</td>
                    <td style="width: 200px;">{{ $data->nama_pasien }}</td>
                    <td style="width: 130px;">Nomor Pendaftaran</td>
                    <td style="width: 005px;">:</td>
                    <td style="width: 200px;">{{ $pendaftaran }}</td>
                </tr>
            </table>
            <table cellpadding="0" cellspacing="0" style="margin-bottom: 10px;">
                <tr>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:40px; background: #ddd;"> No </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:500px; background: #ddd;"> Nama Tindakan </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:150px; background: #ddd;"> Jasa Medis </td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black;">{{ $nomor }}</td>
                    <td style="border: 1px solid black;">{{ $data->nama_tindakan }}</td>
                    <td style="text-align: right; border: 1px solid black;">{{ number_format($data->jasa_medis) }}</td>
                </tr>
        @else
            @php
                $subTotal       = $subTotal + $data->jasa_medis;
            @endphp
            <tr>
                <td style="text-align: center; border: 1px solid black;">{{ $nomor }}</td>
                <td style="border: 1px solid black;">{{ $data->nama_tindakan }}</td>
                <td style="text-align: right; border: 1px solid black;">{{ number_format($data->jasa_medis) }}</td>
            </tr>  
        @endif
    @endif
@endforeach
        <tr>
            <td colspan="2" style="text-align: center; border: 1px solid black; background: #ddd; font-weight: bold;">GrandTotal</td>
            <td style="text-align: right; border: 1px solid black; background: #ddd; font-weight: bold;">{{ number_format($subTotal) }}</td>
        </tr> 
    </table>
    <table cellpadding="0" cellspacing="0" style="padding-top: 10px;">
        <tr>
            <td style="width: 355px; text-align: center; font-weight: bold; border: 1px solid black;">GrandTotal</td>
            <td style="width: 355px; text-align: center; font-weight: bold; border: 1px solid black;">Tanda Tangan</td>
        </tr>
        <tr>
            <td style="width: 355px; text-align: center; font-weight: bold; border: 1px solid black; height: 50px; vertical-align: bottom;">Rp. {{ number_format($grandTotal) }}</td>
            <td style="width: 355px; text-align: center; font-weight: bold; border: 1px solid black; height: 50px; vertical-align: bottom;">{{ $dokter }}</td>
        </tr>
    </table>
    <table cellpadding="0" cellspacing="0" style="padding-top: 30px;">
        <tr>
            <td style="width: 355px;"></td>
            <td style="width: 355px; text-align: center;">
                Semarang, {{ $tanggal_sekarang }}
                <br>
                <b>DIREKTUR</b>
                <br>
                <br>
                <br>
                <br>
                <br>
                <b>drg. H. Benni Benyamin, M. Biotech</b>
            </td>
        </tr>
    </table>
</page>