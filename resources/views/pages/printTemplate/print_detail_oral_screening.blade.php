<page backbottom="7mm" backtop="45mm" backleft="5mm" >
    <page_header >
        <table cellpadding="0" cellspacing="0">
            <tr>
                <td style="width: 90px; ">
                    <img src="assets/img/logo.png" style="width: 90px;">
                </td>
                <td style="width: 650px;"> 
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
    </page_header>
    <table cellpadding="0" cellspacing="0" width="100%" style="margin-top: -30px;">
        <tr>
            <td style="padding: 5px; font-size: 14px; font-weight: bold; text-align: center; width: 690px;">Detail Oral Screening</td>
        </tr>
    </table>
    <table cellpadding="1" cellspacing="2" style=" margin-top: 5px;" width="100%">
        <tr>
            <td style="font-size: 14px; width: 100px;">No. RM</td>
            <td style="font-size: 14px; text-align: center; width: 10px;">:</td>
            <td style="font-size: 14px; width: 300px;">{{ $data->pasien->nomor_rm }}</td>
            <td style="font-size: 14px; width: 100px;" valign="top">Alamat</td>
            <td style="font-size: 14px; text-align: center; width: 10px;" valign="top">:</td>
            <td style="font-size: 14px;" valign="top" rowspan="2">{{ $data->pasien->alamat }}</td>
        </tr>
        <tr>
            <td style="font-size: 14px; width: 100px;">Nama Pasien</td>
            <td style="font-size: 14px; text-align: center; width: 10px;">:</td>
            <td style="font-size: 14px;">{{ $data->pasien->nama }}</td>
        </tr>
        <tr>
            <td style="font-size: 14px; width: 100px;">Jenis Kelamin</td>
            <td style="font-size: 14px; text-align: center; width: 10px;">:</td>
            <td style="font-size: 14px;">{{ $data->pasien->kelamin }}</td>
        </tr>
        <tr>
            <td style="font-size: 14px; width: 100px;">Tanggal Lahir</td>
            <td style="font-size: 14px; text-align: center; width: 10px;">:</td>
            <td style="font-size: 14px;">{{ \Carbon\Carbon::parse($data->pasien->tanggal_lahir)->format('d-m-Y') }}</td>
        </tr>
    </table>
    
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
</page>

