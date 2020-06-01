<style>
    table td {
        padding: 2px 4px;
        vertical-align: middle;
    }
</style>

<page backbottom="7mm" backtop="70mm">
    <page_header >
        <div >
            <img src="assets/img/logo_rsi.png" style="width: auto; height: 220px; ">
        </div>
    </page_header>
    <table cellpadding="0" cellspacing="0" style=" width: 510px;" align="center">
        <tr>
            <td style="font-size: 20px; width: 150px;">Nama</td>
            <td style="font-size: 20px; width: 150px; text-align: right; ">:</td>
            <td style="font-size: 20px; width: 260px; ">{{ $data->pasien_name }}</td>
        </tr>
        <tr>
            <td style="font-size: 20px; width: 150px;">NIK</td>
            <td style="font-size: 20px; width: 150px; text-align: right; ">:</td>
            <td style="font-size: 20px; width: 260px; ">{{ $data->pasien_ktp }}</td>
        </tr>
        <tr>
            <td style="font-size: 20px; width: 150px;">Jenis Kelamin</td>
            <td style="font-size: 20px; width: 150px; text-align: right; ">:</td>
            <td style="font-size: 20px; width: 400px; ">{{ $data->pasien_kelamin }} </td> 
        </tr>
        <tr>
            <td style="font-size: 20px; width: 150px;">Tanggal Lahir</td>
            <td style="font-size: 20px; width: 150px; text-align: right; ">:</td>
            <td style="font-size: 20px; width: 400px; ">{{ $data->pasien_tanggal_lahir }} </td> 
        </tr>
        <tr>
            <td style="font-size: 20px; width: 150px;">Alamat</td>
            <td style="font-size: 20px; width: 150px; text-align: right; ">:</td>
            <td style="font-size: 20px; width: 400px; ">{{ $data->pasien_alamat }} </td> 
        </tr>
    </table>
    <table cellpadding="0" cellspacing="0" style=" width: 650px;" align="center">
        <tr>
            <td style="font-size: 22px; font-weight: bold; text-align: center; padding-top: 20px;" colspan="3">Nomor Pendaftaran</td>
        </tr>
        <tr>
            <td style="font-size: 22px; font-weight: bold; text-align: center;" colspan="3">
            <h1>
                {{ $data->nomor_pendaftaran }}
            </h1>    
            </td>
        </tr>
    </table>
    <hr>
    <table cellpadding="0" cellspacing="0" style=" width: 650px;"  align="center">
        <tr>
            <td style="font-size: 20px; font-weight: bold; width: 650px; text-align: center;"> <u>Catatan</u></td>
        </tr>
        <tr>
            <td style="font-size: 20px; width: 650px; text-align: center; padding-top: 10px;">Silahkan Tunjukan bukti pendaftaran ini kepada petugas untuk validasi data dan mendapatkan antrian</td>
        </tr>
    </table>

</page>