<style>
    * {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
    }
</style>

<page backtop="0mm" backbottom="0mm" backleft="0mm" backright="0mm" style=" border:1px solid black; padding:2mm;">
    <table style="width:100%; border-collapse:collapse; padding-top:2mm;">
        <tr>
            <td style="width:14mm; text-align:left; vertical-align:middle; padding-left:3mm;">
                <img src="{{ public_path('assets/img/logo-lengkap-mini-hitam.png') }}" style="width:15mm;">
            </td>
            <td style="text-align:center; vertical-align:middle; padding-left:3mm;">
                <p style="font-size:9pt; font-weight:bold; line-height:1.3;">INSTALASI FARMASI</p>
                <p style="font-size:9pt; font-weight:bold; line-height:1.3;">RSIGM SULTAN AGUNG</p>
                <p style="font-size:7pt; line-height:1.4;">Jl. Raya Kaligawe Km.4 Semarang</p>
                <p style="font-size:7pt; line-height:1.4;">Telp. (024) 6581803</p>
            </td>
        </tr>
    </table>

    <div style="padding:0 2mm;">
        <hr style="border:1px solid black; margin:3px 0; width:100%;">
    </div>

   <div style="text-align:center; margin-top:3px; margin-bottom:3px;">
        <span style="font-size:8pt; font-weight:bold; border-bottom:1px solid black; padding-bottom:1px;">
            {{ $apoteker->name ?? 'Nama Apoteker' }}
        </span><br>
        <span style="font-size:8pt;">SIPA: {{ $apoteker->sip_nomor ?? '440/XXXX/2024' }}</span>
    </div>

    <table style="width:100%; border:1px solid black; border-collapse:collapse;">
        <tr>
            <td style="padding:2mm;">

                <table style="width:100%; border-collapse:collapse; margin-bottom:5px;">
                    <tr>
                        <td style="width:14mm; font-size:7.5pt; line-height:1.7; vertical-align:top;">
                            Nama</td>
                        <td style="width:3mm; font-size:7.5pt; line-height:1.7; vertical-align:top;">:
                        </td>
                        <td style="font-size:7.5pt; font-weight:bold; line-height:1.7; vertical-align:top; word-wrap:break-word; word-break:break-word; white-space:normal;">{{
                            strtoupper($pasien->nama ?? '-') }}</td>
                    </tr>
                    <tr>
                        <td style="width:14mm; font-size:7.5pt;  line-height:1.7; vertical-align:top;">
                            No RM</td>
                        <td style="width:3mm; font-size:7.5pt; line-height:1.7; vertical-align:top;">:
                        </td>
                        <td style="font-size:7.5pt; line-height:1.7; vertical-align:top; word-wrap:break-word; word-break:break-word; white-space:normal;">{{
                            $pasien->nomor_rm ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width:14mm; font-size:7.5pt; line-height:1.7; vertical-align:top;">
                            Tgl Lahir</td>
                        <td style="width:3mm; font-size:7.5pt; font-weight:bold; line-height:1.7; vertical-align:top;">:
                        </td>
                        <td style="font-size:7.5pt; line-height:1.7; vertical-align:top; word-wrap:break-word; word-break:break-word; white-space:normal;">{{
                            $pasien && $pasien->tanggal_lahir ? \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('d-m-Y') : '-' }}</td>
                    </tr>
                </table>

                <p style="font-size:8.5pt; font-weight:bold; text-align:center; margin-top:2mm; word-wrap:break-word; word-break:break-word; white-space:normal;">
                    @if($type === 'racik')
                        {{ strtoupper($namaObatDisplay ?? 'OBAT RACIKAN') }}
                    @else
                        {{ strtoupper($detail->nama_obat ?? '') }}
                        ({{ $detail->jumlah ?? '' }} {{ strtoupper($detail->nama_satuan ?? 'TABLET') }})
                    @endif
                </p>

                @php
                $expiredDateParsed = null;
                if (!empty($expiredDate) && $expiredDate !== '0000-00-00' && $expiredDate !== '0000-00-00 00:00:00') {
                try {
                $expiredDateParsed = \Carbon\Carbon::parse($expiredDate);
                } catch (\Exception $e) {
                $expiredDateParsed = null;
                }
                }
                @endphp
                @if($expiredDateParsed)
                <p style="font-size:8.5pt; line-height:1.5; text-align:center; margin-top:1mm;">
                    Exp. date: {{ $expiredDateParsed->format('d/m/Y') }}
                </p>
                @endif

                <p style="font-size:8.5pt; line-height:1.5; text-align:center; margin-bottom:2mm; word-wrap:break-word; word-break:break-word; white-space:normal;">
                    {{ strtoupper($aturanPakai ?? '-') }}
                </p>

                @if(!empty($keteranganLabel))
                <table style="width:100%; border-collapse:collapse; margin-bottom:5px; table-layout:fixed;">
                    <tr>
                        <td style="width:14mm; font-size:7.5pt; font-weight:bold; line-height:1.6; vertical-align:top;">
                            Catatan</td>
                        <td style="width:3mm; font-size:7.5pt; font-weight:bold; line-height:1.6; vertical-align:top;">:
                        </td>
                        <td style="width:55mm; font-size:7.5pt; font-weight:bold; line-height:1.6; vertical-align:top; word-wrap:break-word;">{{
                            strtoupper($keteranganLabel) }}</td>
                    </tr>
                </table>
                @endif

                <div style="text-align:center; margin-top:10mm;">
                    <p style="font-size:6.5pt; line-height:1.4; margin-bottom:2px;">Tanggal {{ date('d-m-Y H:i:s') }}</p>
                    <p style="font-size:6.5pt; font-weight:bold; line-height:1.5; text-align:center;">
                        Setiap penyakit ada obatnya. Apabila ditemukan<br>
                        obat yang tepat untuk suatu penyakit,<br>
                        akan sembuhkan penyakit itu dengan izin<br>
                        Allah 'azza wajalla." (HR Muslim)
                    </p>
                </div>
            </td>
        </tr>
    </table>

</page>
