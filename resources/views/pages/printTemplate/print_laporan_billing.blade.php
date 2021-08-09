<page backbottom="7mm" backtop="45mm" >
    <page_header >
        <table cellpadding="0" cellspacing="0">
            <tr>
                <td style="width: 90px; ">
                    <img src="assets/img/logo.png" style="width: 90px; margin-bottom: 10px;">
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
                <td style="padding: 5px; font-size: 14px; font-weight: bold; width: 630px; text-align: center;">{{ $data->nama_laporan }}</td>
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
                    <p>Dicetak tanggal: {{ $data->printDate }}, Oleh:  {{ $data->printedBy }} 11111 Halaman [[page_cu]] Dari [[page_nb]]</p>
                </td>
                <td>
                    <p>Halaman [[page_cu]] Dari [[page_nb]]</p>
                </td>
            </tr>
        </table>
    </page_footer>
    <table cellpadding="0" cellspacing="0" style=" margin-top: 3em;">
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:40px; background: #ddd;">No</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">No Pendaftaran
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:120px; background: #ddd;">Tgl. Daftar
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">Nomor RM</td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:120px; background: #ddd;">Nama Pasien
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">Jenis Kelamin
            </td>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px; background: #ddd;">Total
            </td>
        </tr>
        @php 
            $grandTotal = 0;
        @endphp
        @foreach($data as $detail)
            
            <tr>
                <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:40px">{{$loop->iteration}}</td>
                <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px">{{ $detail->logPendaftaran->nomor_pendaftaran }}</td>
                <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:120px">{{ \Carbon\Carbon::parse($detail->logPendaftaran->datetime)->locale('id')->isoFormat('Do MMMM YYYY') }}
                </td>
                <td style="text-align: center; vertical-align: middle; border: 1px solid black; width:100px">{{ $detail->pasien_type == 'pasien' ? $detail->pasien->nomor_rm : 'Pasien Luar' }}</td>
                <td style="vertical-align: middle; border: 1px solid black; width:120px">{{ $detail->pasien_type == 'pasien' ? $detail->pasien->nama : $detail->pasien_luar->nama }}</td>
                <td style="vertical-align: middle; border: 1px solid black; width:100px">{{ $detail->pasien_type == 'pasien' ? $detail->pasien->kelamin : $detail->pasien_luar->kelamin}}
                </td>
                <td style="vertical-align: middle; border: 1px solid black; width:100px; text-align:right">
                    {{ number_format($detail->pembayaran_diskon) }}
                </td>
            </tr>
            @php 
                $grandTotal += $detail->pembayaran_diskon;
            @endphp
        @endforeach
    
        <tr>
            <td colspan="6" style="text-align: right; vertical-align: middle; border: 1px solid black;"><b>Grand Total</b></td>
            <td style="text-align: right; vertical-align: middle; border: 1px solid black">{{ number_format($grandTotal) }}</td>
        </tr>
    
    </table>
    <!-- <table style="margin-bottom: 3em;">
        <tr> 
            @if(isset($total))
            @foreach($total as $dokter => $key)
            <tr>
                <td>
                    @if($dokter)
                    {{ $dokter }}
                    @else
                        belum terinput
                    @endif
                </td>
                <td>:</td>
                <td>
                    {{ count($key) }} data
                </td>
            </tr>
            @endforeach
            @endif
        </tr>
    </table> -->
    </page>
    
    