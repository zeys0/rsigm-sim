<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Cetak Label</title>
</head>

<body style="font-size: 11px;">
    <table cellpadding="0" cellspacing="0" rowspacing="0" width="150">
        <tr>
            <td colspan="3"><b>{{ strtoupper(substr($data->nama, 0,22)) }}</b></td>
        </tr>
        <tr>
            <td><b>{{ $data->nomor_rm }}</b></td>
            <td style="text-align: center !important">
                @if($data->kelamin == 'Laki-laki')
                L
                @elseif($data->kelamin == 'Perempuan')
                P
                @endif
            </td>
            <td style="text-align: right">
                {{ $data->tanggal_lahir }}
            </td>
        </tr>
        <tr>
            <td colspan="3" style="font-size: 8px;">
                {{ strlen($data->alamat) > 65 ? substr($data->alamat,0,65)."..." : $data->alamat}}
            </td>
        </tr>
        <tr>
            <td colspan="3" style="font-size: 8px;">
                <?php $bday = new DateTime($data->tanggal_lahir); // Your date of birth
                $today = new Datetime(date('m.d.y'));
                $diff = $today->diff($bday);
                printf('%d Tahun %d Bulan %d Hari', $diff->y, $diff->m, $diff->d); ?>
            </td>
        </tr>
        <tr>
            @if($data->check_nomor_pendaftaran == false)
            <td colspan="3">
                <span style="text-align: center">NOREG: {{ $data->nomor_pendaftaran }}</span>
                <span style="text-align: center; margin-top: 5px;">{{ $data->ktp ?? '' }}</span>
            </td>
            @else
            <td colspan="3">
                <barcode dimension="1D" type="C128" value="{{ str_replace('-', '', $data->nomor_pendaftaran) }}"
                    label="none" style="width:100%; height:6mm; color: #000; font-size: 3mm; label: none"></barcode>
                <span style="text-align: center; margin-top: 5px;">{{ $data->ktp ?? '' }}</span>
            </td>
            @endif
        </tr>
    </table>
</body>

<script>
    $(document).ready(function () {
        var today = new Date();
        var tgl = "{{ $data->tanggal_lahir }}";
        tglLahir = new Date(tgl);
        var age = Math.floor((today - tglLahir) / (365.25 * 24 * 60 * 60 *
            1000));
        $('#usia').html(age + ' Tahun');
    })

</script>

</html>
