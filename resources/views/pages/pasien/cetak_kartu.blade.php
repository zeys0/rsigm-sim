<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Cetak Label</title>
    <style>
        .container {
            display: flex;
            position: absolute;
            justify-content: flex-end;
        }

        .end {
            display: flex;
            flex-direction: column-reverse;
            align-items: flex-end;
        }

    </style>
</head>

<body style="font-size: 10px; padding: 0;">

    <!-- untuk mengatur jarak ke kanan tambah width -->
    <table cellpadding="0" cellspacing="6" rowspacing="3" width="500" style="text-align: right">

        <!-- untuk mengatur jarak ke bawah masih manual, tambahkan baris -->
        <tr>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="3"><b>{{ strtoupper($data->nama) }}</b></td>
        </tr>
        <tr>
            <td colspan="3">
                {{ $data->kelamin }}, {{ date("d/m/Y", strtotime($data->tanggal_lahir)) }}
            </td>
        </tr>
        <tr>
            <td colspan="3">RM : {{ $data->nomor_rm }}</td>
        </tr>
        <tr>
            <td colspan="3">
                <barcode dimension="1D" type="EAN13" value="{{ str_replace('-', '', $data->nomor_rm) }}" label="none"
                    style="width:55%; height:6mm; color: #000; font-size: 0; label: none"></barcode>
            </td>
        </tr>
    </table>
</body>

</html>
