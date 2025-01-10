<table cellpadding="1" cellspacing="2" style=" margin-top: 5px;">
  <tr>
    <td style="vertical-align: top; font-size: 14px; width: 25mm;">No. RM</td>
    <td style="vertical-align: top; font-size: 14px; width: 05mm; text-align: center;">:</td>
    <td style="vertical-align: top; font-size: 14px; width: 55mm;">{{ $data->pasien->nomor_rm }}</td>
    <td style="vertical-align: top; font-size: 14px; width: 25mm;">Tanggal Lahir</td>
    <td style="vertical-align: top; font-size: 14px; width: 05mm; text-align: center;">:</td>
    <td style="vertical-align: top; font-size: 14px; width: 55mm;">{{ \Carbon\Carbon::parse($data->pasien->tanggal_lahir)->format('d-m-Y') }}</td>
  </tr>
</table>
