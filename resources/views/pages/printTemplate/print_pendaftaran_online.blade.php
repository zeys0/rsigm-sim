<style>
    table td {
        vertical-align: middle;
    }
</style>

<page backtop="15mm">
    <page_header >
        <div style="text-align: center;">
            <img src="assets/img/logo_rsi.png" style="width: auto; height: 50px; ">
        </div>
    </page_header>
    <table cellpadding="0" cellspacing="0" style=" width: 20px; " align="center">
        <tr>
            <td style="font-size: 8px; width: 20px;">Nama</td>
            <td style="font-size: 8px; width: 20px; text-align: right; ">:</td>
            <td style="font-size: 8px; width: 20px; ">{{ $data->pasien_name }}</td>
        </tr>
        <tr>
            <td style="font-size: 8px; width: 20px;">NIK</td>
            <td style="font-size: 8px; width: 20px; text-align: right; ">:</td>
            <td style="font-size: 8px; width: 20px; ">{{ $data->pasien_ktp }}</td>
        </tr>
        <tr>
            <td style="font-size: 8px; width: 20px;">Jenis Kelamin</td>
            <td style="font-size: 8px; width: 20px; text-align: right; ">:</td>
            <td style="font-size: 8px; width: 20px; ">{{ $data->pasien_kelamin }} </td> 
        </tr>
        <tr>
            <td style="font-size: 8px; width: 20px;">Tanggal Lahir</td>
            <td style="font-size: 8px; width: 20px; text-align: right; ">:</td>
            <td style="font-size: 8px; width: 40px; ">{{ $data->pasien_tanggal_lahir }} </td> 
        </tr>
        <tr>
            <td style="font-size: 8px; width: 20px;">Alamat</td>
            <td style="font-size: 8px; width: 20px; text-align: right; ">:</td>
            <td style="font-size: 8px; width: 40px; ">{{ $data->pasien_alamat }} </td> 
        </tr>
    </table>

    <div style="font-size: 10px; font-weight: bold; text-align: center; padding-top: 20px;">
        Nomor Pendaftaran
    </div>
    <div style="text-align: center;">
        <h6>
            {{ $data->nomor_pendaftaran }}
        </h6>
    </div>
    <hr>
    <table cellpadding="0" cellspacing="0" style=" width: 100px;"  align="center">
        <tr>
            <td style="font-size: 10px; font-weight: bold; width: 100px; text-align: center;"> <u>Catatan</u></td>
        </tr>
        <tr>
            <td style="font-size: 8px; width: 100px; text-align: justify;">Silahkan Tunjukan bukti pendaftaran ini kepada petugas untuk validasi data dan mendapatkan antrian</td>
        </tr>
    </table>

</page>