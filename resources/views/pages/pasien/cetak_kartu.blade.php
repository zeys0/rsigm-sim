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
  <table cellpadding="0" cellspacing="6" rowspacing="3" width="500" style="text-align: left">
    <tr>
      <td colspan="3" style="height: 160px; vertical-align: bottom; line-height: 1.6;">
        <b>{{ strtoupper($data->nama) }}</b><br>
        {{ $data->kelamin }}, {{ date("d/m/Y", strtotime($data->tanggal_lahir)) }}<br>
        RM : {{ $data->nomor_rm }}<br>
        <barcode dimension="1D" type="C128" value="{{ str_replace('-', '', $data->nomor_rm) }}" label="none"
          style="width:55%; height:6mm; color: #000; font-size: 0; label: none"></barcode>
      </td>
    </tr>
  </table>
</body>

</html>
