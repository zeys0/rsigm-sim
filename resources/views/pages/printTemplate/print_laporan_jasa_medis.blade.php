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
    $totalSebelumPPh= 0;
    $PPh            = 0;
    $grandTotal     = 0;
    $pendaftaran    = 0;
@endphp

@foreach ($data as $data)
    @if ($dokter=='')
        @php 
            $dokter         = $data->dokter;
            $periode        = substr($data->tanggal, 0, 7);
            $nomor          = 1;
            $subTotal       = 0;
            $totalSebelumPPh= 0;
            $PPh            = 0;
            $grandTotal     = 0;

            $subTotal       = $subTotal + $data->jasa_medis2;
            $totalSebelumPPh= $totalSebelumPPh + $data->jasa_medis2;
            $DPP            = $totalSebelumPPh / 2;
            $PPh            = $PPh + $data->pph_rp;
            $grandTotal     = $totalSebelumPPh - $PPh;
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
                        <td style="width: 260px;"></td>
                        <td>
                            <p>Halaman [[page_cu]] Dari [[page_nb]]</p>
                        </td>
                    </tr>
                </table>
            </page_footer>
            <table cellpadding="0" cellspacing="0" style="margin-top: 5px; margin-bottom: 20px;">
                <tr>
                    <td style="font-size: 14px; font-weight: bold; width: 730px; text-align: center;">
                        Laporan Rincian Jasa Medis {{ $dokter }}
                    </td>
                </tr>
                <tr>
                    <td style="font-size: 12px; font-weight: bold; width: 730px; text-align: center;">
                        Periode {{ $tanggal_awal }} s.d {{ $tanggal_akhir }}
                    </td>
                </tr>
            </table>
            <table cellpadding="0" cellspacing="0" style=" margin-bottom: 10px;">
                <tr>
                    <td colspan="6" style="font-weight: bold;">{{\Carbon\Carbon::parse(date('d-m-Y', strtotime($periode)))->locale('id')->isoFormat('MMMM YYYY')}}</td>
                </tr>
                <tr>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:20px; background: #ddd;"> No </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:60px; background: #ddd;"> Tanggal </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:80px; background: #ddd;"> No. RM </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:165px; background: #ddd;"> Pasien </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:235px;; background: #ddd;"> Tindakan </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:70px; background: #ddd;"> Jasa Medis </td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width:20px;">{{ $nomor }}</td>
                    <td style="text-align: center; border: 1px solid black; width: 60px;">{{ date('d-m-Y', strtotime($data->tanggal)) }}</td>
                    <td style="text-align: center; border: 1px solid black; width:80px;">{{ ($data->pasien_type == 'pasien' ? $data->nomor_rm : 'Pasien Luar') }}</td>
                    <td style="border: 1px solid black; width:165px;">{{ $data->pasien_type == 'pasien' ? $data->nama : $data->nama_pasien_luar }}</td>
                    <td style="border: 1px solid black; width:235px;;">{{ $data->nama_tindakan }} (*{{ $data->jumlah }})</td>
                    <td style="text-align: right; border: 1px solid black; width:70px;">{{ number_format($data->jasa_medis2) }}</td>
                </tr> 
    @elseif ($dokter<>$data->dokter)
                <tr>
                    <td colspan="5" style="text-align: center; border: 1px solid black; background: #ddd; font-weight: bold;">Sub Total</td>
                    <td style="text-align: right; border: 1px solid black; background: #ddd; font-weight: bold;">{{ number_format($subTotal) }}</td>
                </tr> 
            </table>
            <table cellpadding="0" cellspacing="0" style="padding-top: 10px;">
                <tr>
                    <td style="width: 460px;"></td>
                    <td style="text-align: left; font-weight: bold; width: 160px;">Total Sebelum PPh</td>
                    <td>:</td>
                    <td style="text-align: right; font-weight: bold; width: 70px;">{{ number_format($totalSebelumPPh) }}</td>
                </tr> 
                <tr>
                    <td style="width: 460px;"></td>
                    <td style="text-align: left; font-weight: bold; width: 160px;">DPP</td>
                    <td>:</td>
                    <td style="text-align: right; font-weight: bold; width: 70px;">{{ number_format($DPP) }}</td>
                </tr> 
                <tr>
                    <td style="width: 460px;"></td>
                    <td style="text-align: left; font-weight: bold; width: 160px;">PPh</td>
                    <td>:</td>
                    <td style="text-align: right; font-weight: bold; width: 70px;">5%</td>
                </tr> 
                <tr>
                    <td style="width: 460px;"></td>
                    <td style="text-align: left; font-weight: bold; width: 160px;">Total PPh</td>
                    <td>:</td>
                    <td style="text-align: right; font-weight: bold; width: 70px;">{{ number_format($PPh) }}</td>
                </tr> 
                <tr>
                    <td style="width: 460px;"></td>
                    <td style="text-align: left; font-weight: bold; width: 160px;">Total Setelah PPh</td>
                    <td>:</td>
                    <td style="text-align: right; font-weight: bold; width: 70px;">{{ number_format($grandTotal) }}</td>
                </tr> 
            </table>
            <table cellpadding="0" cellspacing="0" style="padding-top: 10px;">
                <tr>
                    <td colspan="2" style="text-align: right;">
                        Semarang, {{ $tanggal_sekarang }}
                    </td>
                </tr>
                <tr>
                    <td style="width: 355px; font-weight: bold; height: 100px; border: 1px solid black;">
                        <div style="position:relative; height:100%; text-align: center; width: 100%;">
                            Mengetahui Direktur,
                            <div style="position:absolute; bottom:0; width: 100%;">
                                drg. H. Benni Benyamin, M. Biotech
                            </div>
                        </div>
                    </td>
                    <td style="width: 355px; font-weight: bold; height: 100px; border: 1px solid black;">
                        <div style="position:relative; height:100%; text-align: center; width: 100%;">
                            Dokter,
                            <div style="position:absolute; bottom:0; width: 100%;">
                                {{ $dokter }}
                            </div>
                        </div>
                    </td>
                </tr>
            </table>
            <!-- <table cellpadding="0" cellspacing="0" style="padding-top: 30px;">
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
            </table> -->
        </page>
        @php 
            $dokter         = $data->dokter;
            $periode    = substr($data->tanggal, 0, 7);
            $nomor          = 1;
            $subTotal       = 0;
            $totalSebelumPPh= 0;
            $PPh            = 0;
            $grandTotal     = 0;

            $subTotal       = $subTotal + $data->jasa_medis2;
            $totalSebelumPPh= $totalSebelumPPh + $data->jasa_medis2;
            $DPP            = $totalSebelumPPh / 2;
            $PPh            = $PPh + $data->pph_rp;
            $grandTotal     = $totalSebelumPPh - $PPh;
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
                        <td style="width: 260px;"></td>
                        <td>
                            <p>Halaman [[page_cu]] Dari [[page_nb]]</p>
                        </td>
                    </tr>
                </table>
            </page_footer>
            <table cellpadding="0" cellspacing="0" style="margin-top: 5px; margin-bottom: 20px;">
                <tr>
                    <td style="font-size: 14px; font-weight: bold; width: 730px; text-align: center;">
                        Laporan Rincian Jasa Medis {{ $dokter }}
                    </td>
                </tr>
                <tr>
                    <td style="font-size: 12px; font-weight: bold; width: 730px; text-align: center;">
                        Periode {{ $tanggal_awal }} s.d {{ $tanggal_akhir }}
                    </td>
                </tr>
            </table>

            <table cellpadding="0" cellspacing="0" style="margin-bottom: 10px;">
                <tr>
                    <td colspan="6" style="font-weight: bold;">{{\Carbon\Carbon::parse(date('d-m-Y', strtotime($periode)))->locale('id')->isoFormat('MMMM YYYY')}}</td>
                </tr>
                <tr>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:20px; background: #ddd;"> No </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:60px; background: #ddd;"> Tanggal </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:80px; background: #ddd;"> No. RM </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:165px; background: #ddd;"> Pasien </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:235px;; background: #ddd;"> Tindakan </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:70px; background: #ddd;"> Jasa Medis </td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width:20px;">{{ $nomor }}</td>
                    <td style="text-align: center; border: 1px solid black; width: 60px;">{{ date('d-m-Y', strtotime($data->tanggal)) }}</td>
                    <td style="text-align: center; border: 1px solid black; width:80px;">{{ ($data->pasien_type == 'pasien' ? $data->nomor_rm : 'Pasien Luar') }}</td>
                    <td style="border: 1px solid black; width:165px;">{{ $data->pasien_type == 'pasien' ? $data->nama : $data->nama_pasien_luar }}</td>
                    <td style="border: 1px solid black; width:235px;;">{{ $data->nama_tindakan }} (*{{ $data->jumlah }})</td>
                    <td style="text-align: right; border: 1px solid black; width:70px;">{{ number_format($data->jasa_medis2) }}</td>
                </tr>
    @else 
        @php
            $nomor++;
            $totalSebelumPPh= $totalSebelumPPh + $data->jasa_medis2;
            $DPP            = $totalSebelumPPh / 2;
            $PPh            = $PPh + $data->pph_rp;
            $grandTotal     = $totalSebelumPPh - $PPh;
        @endphp
        @if (substr($data->tanggal, 0, 7) <> $periode)
                <tr>
                    <td colspan="5" style="text-align: center; border: 1px solid black; background: #ddd; font-weight: bold;">SubTotal</td>
                    <td style="text-align: right; border: 1px solid black; background: #ddd; font-weight: bold;">{{ number_format($subTotal) }}</td>
                </tr> 
            </table>
            @php
                $periode = substr($data->tanggal, 0, 7);
                $subTotal       = $data->jasa_medis2;
            @endphp
            <table cellpadding="0" cellspacing="0" style="margin-bottom: 10px;">
                <tr>
                    <td colspan="6" style="font-weight: bold;">{{\Carbon\Carbon::parse(date('d-m-Y', strtotime($periode)))->locale('id')->isoFormat('MMMM YYYY')}}</td>
                </tr>
                <tr>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:20px; background: #ddd;"> No </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:60px; background: #ddd;"> Tanggal </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:80px; background: #ddd;"> No. RM </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:165px; background: #ddd;"> Pasien </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:235px;; background: #ddd;"> Tindakan </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:70px; background: #ddd;"> Jasa Medis </td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width:20px;">{{ $nomor }}</td>
                    <td style="text-align: center; border: 1px solid black; width: 60px;">{{ date('d-m-Y', strtotime($data->tanggal)) }}</td>
                    <td style="text-align: center; border: 1px solid black; width:80px;">{{ ($data->pasien_type == 'pasien' ? $data->nomor_rm : 'Pasien Luar') }}</td>
                    <td style="border: 1px solid black; width:165px;">{{ $data->pasien_type == 'pasien' ? $data->nama : $data->nama_pasien_luar }}</td>
                    <td style="border: 1px solid black; width:235px;;">{{ $data->nama_tindakan }} (*{{ $data->jumlah }})</td>
                    <td style="text-align: right; border: 1px solid black; width:70px;">{{ number_format($data->jasa_medis2) }}</td>
                </tr>
        @else
            @php
                $subTotal       = $subTotal + $data->jasa_medis2;
            @endphp
            <tr>
                <td style="text-align: center; border: 1px solid black; width:20px;">{{ $nomor }}</td>
                <td style="text-align: center; border: 1px solid black; width: 60px;">{{ date('d-m-Y', strtotime($data->tanggal)) }}</td>
                <td style="text-align: center; border: 1px solid black; width:80px;">{{ ($data->pasien_type == 'pasien' ? $data->nomor_rm : 'Pasien Luar') }}</td>
                <td style="border: 1px solid black; width:165px;">{{ $data->pasien_type == 'pasien' ? $data->nama : $data->nama_pasien_luar }}</td>
                <td style="border: 1px solid black; width:235px;;">{{ $data->nama_tindakan }} (*{{ $data->jumlah }})</td>
                <td style="text-align: right; border: 1px solid black; width:70px;">{{ number_format($data->jasa_medis2) }}</td>
            </tr>  
        @endif
    @endif
@endforeach
        <tr>
            <td colspan="5" style="text-align: right; border: 1px solid black; background: #ddd; font-weight: bold;">Sub Total</td>
            <td style="text-align: right; border: 1px solid black; background: #ddd; font-weight: bold;">{{ number_format($subTotal) }}</td>
        </tr> 
    </table>
    <table cellpadding="0" cellspacing="0" style="padding-top: 10px;">
        <tr>
            <td style="width: 460px;"></td>
            <td style="text-align: left; font-weight: bold; width: 160px;">Total Sebelum PPh</td>
            <td>:</td>
            <td style="text-align: right; font-weight: bold; width: 70px;">{{ number_format($totalSebelumPPh) }}</td>
        </tr>
        <tr>
            <td style="width: 460px;"></td>
            <td style="text-align: left; font-weight: bold; width: 160px;">DPP</td>
            <td>:</td>
            <td style="text-align: right; font-weight: bold; width: 70px;">{{ number_format($DPP) }}</td>
        </tr>
        <tr>
            <td style="width: 460px;"></td>
            <td style="text-align: left; font-weight: bold; width: 160px;">PPh</td>
            <td>:</td>
            <td style="text-align: right; font-weight: bold; width: 70px;">5%</td>
        </tr>
        <tr>
            <td style="width: 460px;"></td>
            <td style="text-align: left; font-weight: bold; width: 160px;">Total PPh</td>
            <td>:</td>
            <td style="text-align: right; font-weight: bold; width: 70px;">{{ number_format($PPh) }}</td>
        </tr>
        <tr>
            <td style="width: 460px;"></td>
            <td style="text-align: left; font-weight: bold; width: 160px;">Total Setelah PPh</td>
            <td>:</td>
            <td style="text-align: right; font-weight: bold; width: 70px;">{{ number_format($grandTotal) }}</td>
        </tr> 
    </table>
    <table cellpadding="0" cellspacing="0" style="padding-top: 10px;">
        <tr>
            <td colspan="2" style="text-align: right;">
                Semarang, {{ $tanggal_sekarang }}
            </td>
        </tr>
        <tr>
            <td style="width: 355px; font-weight: bold; height: 100px;">
                <div style="position:relative; height:100%; text-align: center; width: 100%;">
                    Mengetahui Direktur,
                    <div style="position:absolute; bottom:0; width: 100%;">
                        drg. H. Benni Benyamin, M. Biotech
                    </div>
                </div>
            </td>
            <td style="width: 355px; font-weight: bold; height: 100px;">
                <div style="position:relative; height:100%; text-align: center; width: 100%;">
                    Dokter,
                    <div style="position:absolute; bottom:0; width: 100%;">
                        {{ $dokter }}
                    </div>
                </div>
            </td>
        </tr>
    </table>
    <!-- <table cellpadding="0" cellspacing="0" style="padding-top: 30px;">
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
    </table> -->
</page>