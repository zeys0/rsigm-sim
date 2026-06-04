<style>
    * {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
    }
</style>

<page backtop="0mm" backbottom="0mm" backleft="0mm" backright="0mm" style=" border:1px solid black; padding:2mm;">

    {{-- ══════════ HEADER: LOGO + NAMA RS ══════════ --}}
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

    {{-- ══════════ APOTEKER ══════════ --}}
    <div style="text-align:center; margin-top:3px; margin-bottom:3px;">
        <span style="font-size:8pt; font-weight:bold;">{{ $apoteker->name ?? 'Nama Apoteker' }}</span><br>
        <span style="font-size:8pt; font-weight:bold;">SIP: {{ $apoteker->sip_nomor ?? '440/XXXX/2024' }}</span>
    </div>

    {{-- ══════════ KOTAK UTAMA ══════════ --}}
    <table style="width:100%; border:1px solid black; border-collapse:collapse;">
        <tr>
            <td style="padding:2mm;">

                {{-- ══════════ DATA PASIEN ══════════ --}}
                <table style="width:100%; border-collapse:collapse; margin-bottom:5px;">
                    <tr>
                        <td style="width:14mm; font-size:7.5pt; font-weight:bold; line-height:1.7; vertical-align:top;">
                            Nama</td>
                        <td style="width:3mm; font-size:7.5pt; font-weight:bold; line-height:1.7; vertical-align:top;">:
                        </td>
                        <td style="font-size:7.5pt; font-weight:bold; line-height:1.7; vertical-align:top;">{{
                            strtoupper($pasien->nama ?? '-') }}</td>
                    </tr>
                    <tr>
                        <td style="width:14mm; font-size:7.5pt; font-weight:bold; line-height:1.7; vertical-align:top;">
                            No RM</td>
                        <td style="width:3mm; font-size:7.5pt; font-weight:bold; line-height:1.7; vertical-align:top;">:
                        </td>
                        <td style="font-size:7.5pt; font-weight:bold; line-height:1.7; vertical-align:top;">{{
                            $pasien->nomor_rm ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width:14mm; font-size:7.5pt; font-weight:bold; line-height:1.7; vertical-align:top;">
                            Tgl Lahir</td>
                        <td style="width:3mm; font-size:7.5pt; font-weight:bold; line-height:1.7; vertical-align:top;">:
                        </td>
                        <td style="font-size:7.5pt; font-weight:bold; line-height:1.7; vertical-align:top;">{{
                            $pasien->tanggal_lahir ?? '-' }}</td>
                    </tr>
                </table>

                {{-- ══════════ NAMA OBAT & ATURAN PAKAI ══════════ --}}
                {{--
                PERBAIKAN 1: Nama obat racikan menggunakan $namaObatDisplay
                yang sudah berisi "Obat Racikan {metode} ({jumlah} bks)"
                dari log_resep_detail. Untuk tunggal tetap pakai $detail->nama_obat.
                --}}
                <div style="text-align:center; margin-bottom:5px; padding-top:2mm; padding-bottom:2mm;">
                    <p style="font-size:8.5pt; font-weight:bold; line-height:1.4; text-align:center;">
                        @if($type === 'racik')
                        {{-- Nama display racikan: "Obat Racikan Puyer (4 bks)" --}}
                        {{ strtoupper($namaObatDisplay ?? 'OBAT RACIKAN') }}
                        @else
                        {{-- Tunggal: nama obat + jumlah seperti semula --}}
                        {{ strtoupper($detail->nama_obat ?? '') }}
                        @if(isset($detail->jumlah)) ({{ $detail->jumlah }} TABLET) @endif
                        @endif
                    </p>
                    <p style="font-size:8.5pt; font-weight:bold; line-height:1.4; text-align:center;">
                        {{ strtoupper($resepDetail->aturan_pakai ?? '-') }}
                    </p>
                </div>


                {{-- ══════════ CATATAN ══════════ --}}
                {{--
                PERBAIKAN 2: Catatan label menggunakan $keteranganLabel
                yang sudah diprioritaskan dari input apoteker di form farmasi.
                Fallback ke keterangan resep dokter jika apoteker tidak isi.
                --}}
                @if(!empty($keteranganLabel))
                <table style="width:100%; border-collapse:collapse; margin-bottom:5px;">
                    <tr>
                        <td style="width:14mm; font-size:7.5pt; font-weight:bold; line-height:1.6; vertical-align:top;">
                            Catatan</td>
                        <td style="width:3mm; font-size:7.5pt; font-weight:bold; line-height:1.6; vertical-align:top;">:
                        </td>
                        <td style="font-size:7.5pt; font-weight:bold; line-height:1.6; vertical-align:top;">{{
                            strtoupper($keteranganLabel) }}</td>
                    </tr>
                </table>
                @endif

                {{-- ══════════ FOOTER ══════════ --}}

                <div style="text-align:center; margin-top:15mm;">
                    <p style="font-size:6.5pt; line-height:1.4; margin-bottom:2px;">Tgl {{ date('Y-m-d H:i:s') }}</p>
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
    <div style="padding:0 2mm;">
        <hr style="border:1px solid black; margin:3px 0; width:100%;">
    </div>

</page>