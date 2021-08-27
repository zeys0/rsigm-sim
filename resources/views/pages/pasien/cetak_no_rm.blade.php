<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Cetak Label</title>
</head>

<body style="font-size: 12px;">
    <div  style="border-bottom: #000 dashed;padding: 10px 0; text-align: center; width: 100%;">
        <span>TRACER</span><br>
        <span>RSIGM SULTAN AGUNG</span>
    </div>
    <div style="padding: 10px 0; width: 100%;">
        <table width="100%" cellpadding="0" cellspacing="0" rowspacing="0">
            <tr>
                <td style="text-align: left; width: 130px;">{{ date('d/M/Y H:i:s', strtotime(now())) }}</td>
                <td style="text-align: right; width: 135px;">NOREG: {{ $data->nomor_pendaftaran }}</td>
            </tr>
        </table>
    </div>
    <div style="text-align: center; padding: 10px 0 10px 0; width: 100%; height: 150px; display: flex !important; align-items: center !important; justify-content: center !important;">
        <h3>{{ $data->pasien->nomor_rm }}</h3>
        <h4 style="margin-top: -10px;"><b>{{ $data->pasien->nama }}</b></h4><br>
        <span style="margin-top: -20px; font-size: 14px;">{{ $data->masterUnit->unit }}</span><br><br>
        <span style="margin-top: -20px; font-size: 14px;">Operator: {{ Auth()->user()->name }}</span>
    </div>
    <div  style="border-top: #000 dashed; width: 100%; padding: 10px 0; text-align: center;">
        <span>Perhatian! Rekam medis yang sudah selesai digunakan segera dikembalikan ke petugas dalam wakt 24 jam!</span>
    </div>
</body>

</html>
