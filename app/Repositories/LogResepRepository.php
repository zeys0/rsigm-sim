<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helpers\CustomHelpers;
use App\LogResep;
use App\LogResepDetail;
use App\LogSpesialis;
use App\LogFarmasi;
use App\LogFarmasiDetail;
use App\Services\RacikanService;

class LogResepRepository
{
    // =========================================================================
    //  FIND OR CREATE LOG RESEP
    // =========================================================================

    public function findOrCreateLogResep(
        $idPendaftaran, $log_type, $log_table, $log_id, Request $request
    ) {
        $checkAvailable = LogResep::where('log_type',  $log_type)
            ->where('log_table', $log_table)
            ->where('log_id',    $log_id)
            ->first();

        // Tentukan dokter_id dari berbagai sumber (IGD / Spesialis / Klinik Integrasi)
        if (isset($request->dokter_id)) {
            $dokterId = $request->dokter_id;
        } elseif (isset($request->spesialis_dokterid)) {
            $dokterId = $request->spesialis_dokterid;
        } elseif (isset($request->supervisor_id)) {
            $dokterId = $request->supervisor_id;
        } else {
            throw new \Exception("Dokter harus diisi!");
        }

        if ($checkAvailable !== null) {
            // Resep sudah ada — kembalikan apa adanya.
            // no_resep TIDAK boleh di-regenerate agar nomor konsisten.
            return $checkAvailable;
        }

        // no_resep dibentuk dari log_pendaftaran_id yang sudah dijamin unik
        // oleh sistem pendaftaran. 1 pendaftaran = 1 resep = 1 no_resep.
        // Tidak perlu lock atau counter tambahan sama sekali.
        $noResep = $this->generateNoResep($idPendaftaran);

        $logResep = LogResep::create([
            'log_pendaftaran_id' => $idPendaftaran,
            'log_type'           => $log_type,
            'log_table'          => $log_table,
            'log_id'             => $log_id,
            'no_resep'           => $noResep,
            'user_id'            => Auth::user()->id,
            'dokter_id'          => $dokterId,
        ]);

        // Sinkron log_resep_id DAN no_resep ke log_farmasi sekaligus
        // agar keduanya selalu konsisten tanpa perlu update kedua kali.
        LogFarmasi::where('log_pendaftaran_id', $idPendaftaran)
            ->update([
                'log_resep_id' => $logResep->id,
                'no_resep'     => $noResep,
            ]);

        return $logResep;
    }

    // =========================================================================
    //  GENERATE NO RESEP
    // =========================================================================

    /**
     * Generate nomor resep dari log_pendaftaran_id.
     *
     * Format: RES-YYMMDD-{log_pendaftaran_id}
     * Contoh: RES-260601-79965
     *
     * Keunikan dijamin karena:
     *   1. log_pendaftaran_id sudah unik di sistem pendaftaran
     *   2. 1 pendaftaran hanya bisa punya 1 log_resep (tipe_resep
     *      menentukan tunggal/racikan/campuran, bukan baris baru)
     *   3. UNIQUE constraint di kolom no_resep sebagai jaring pengaman
     *
     * Tidak perlu lock atau tabel counter — kompleksitas nol.
     */
    private function generateNoResep($idPendaftaran)
    {
        $tgl = date('ymd'); // format 2 digit tahun: 260601
        return 'RES-' . $tgl . '-' . $idPendaftaran;
    }

    // =========================================================================
    //  GET DATA OBAT
    // =========================================================================

    public function getDataObat($log_resep_id)
    {
        return LogResepDetail::where('log_resep_id', $log_resep_id)->get();
    }

    // =========================================================================
    //  CREATE LOG RESEP DETAIL
    // =========================================================================

    public function createLogResepDetail($idResep, Request $request)
    {
        $idObat      = $request->id_obat      ?? [];
        $namaObat    = $request->nama_obat    ?? [];
        $merekObat   = $request->merek_obat   ?? [];
        $sediaanObat = $request->sediaan_obat ?? [];
        $jumlahObat  = $request->jumlah_obat  ?? [];
        $tipeObat    = $request->tipe_obat    ?? [];

        for ($i = 0; $i < count($idObat); $i++) {
            $tipe   = $tipeObat[$i] ?? null;
            $obatId = $idObat[$i]   ?? null;
            $isLF   = ($tipe === 'LF');

            if (!$isLF && empty($obatId)) continue;
            if ($isLF && empty($namaObat[$i])) continue;

            if ($isLF) {
                LogResepDetail::create([
                    'log_resep_id'   => $idResep,
                    'tipe'           => 'LF',
                    'obat_id'        => null,
                    'nama_obat'      => $namaObat[$i],
                    'jumlah'         => (float) CustomHelpers::parseNumber($jumlahObat[$i] ?? 0),
                    'nama_satuan'    => $request->nama_satuan[$i]      ?? null,
                    'aturan_pakai'   => $request->aturan_pakai[$i]     ?? null,
                    'keterangan'     => $request->keterangan_resep[$i] ?? null,
                    'harga_jual'     => 0,
                ]);
                continue;
            }

            $masterObat = DB::table('master_obat as mo')
                ->leftJoin('master_obat_satuan as mos', 'mo.satuan_id', '=', 'mos.id')
                ->leftJoin('master_sediaan as msd', 'mo.sediaan_id', '=', 'msd.id')
                ->leftJoin('master_rute_pemberian as mrp', 'mo.rute_id', '=', 'mrp.id')
                ->where('mo.id', $obatId)
                ->select('mo.*', 'mos.nama_satuan', 'msd.nama_sediaan', 'mrp.nama_rute as cara_pemberian')
                ->first();

            LogResepDetail::create([
                'log_resep_id'    => $idResep,
                'obat_id'         => $obatId,
                'nama_obat'       => !empty($namaObat[$i])    ? $namaObat[$i]    : ($masterObat->nama_obat ?? null),
                'merek'           => !empty($merekObat[$i])   ? $merekObat[$i]   : ($masterObat->merek ?? null),
                'sedian_obat'     => !empty($sediaanObat[$i]) ? $sediaanObat[$i] : ($masterObat->nama_sediaan ?? null),
                'jumlah'          => (float) CustomHelpers::parseNumber($jumlahObat[$i] ?? 0),
                'dosis'           => !empty($request->dosis_obat[$i])          ? $request->dosis_obat[$i]          : ($masterObat->dosis ?? null),
                'aturan_pakai'    => $request->aturan_pakai[$i]                ?? null,
                'keterangan'      => $request->keterangan_resep[$i]            ?? null,
                'cara_pemberian'  => !empty($request->cara_pemberian_obat[$i]) ? $request->cara_pemberian_obat[$i] : ($masterObat->cara_pemberian ?? null),
                'waktu_pemberian' => $request->waktu_pemberian_obat[$i]        ?? null,
                'harga_jual'      => CustomHelpers::parseNumber($request->harga_obat[$i] ?? 0),
                'satuan_id'       => !empty($request->satuan_id[$i])           ? $request->satuan_id[$i]           : ($masterObat->satuan_id ?? null),
                'nama_satuan'     => !empty($request->nama_satuan[$i])         ? $request->nama_satuan[$i]         : ($masterObat->nama_satuan ?? null),
                'etiket'          => $request->etiket[$i]                      ?? null,
            ]);
        }
    }

    // =========================================================================
    //  CREATE LOG FARMASI DETAIL
    // =========================================================================

    public function createLogFarmasiDetail($idFarmasi, Request $request)
    {
        $idObat             = $request->id_obat               ?? [];
        $namaObat           = $request->nama_obat             ?? [];
        $merekObat          = $request->merek_obat            ?? [];
        $sediaanObat        = $request->sediaan_obat          ?? [];
        $dosisObat          = $request->dosis_obat            ?? [];
        $jumlahObat         = $request->jumlah_obat           ?? [];
        $caraPemberianObat  = $request->cara_pemberian_obat   ?? [];
        $waktuPemberianObat = $request->waktu_pemberian_obat  ?? [];
        $hargaJualObat      = $request->harga_obat            ?? [];
        $idSatuan           = $request->satuan_id             ?? [];
        $namaSatuan         = $request->nama_satuan           ?? [];
        $eTiket             = $request->etiket                ?? [];
        $keteranganResep    = $request->keterangan_resep      ?? [];
        $aturanPakai        = $request->aturan_pakai          ?? [];
        $nomorBatch         = $request->nomor_batch           ?? [];
        $expiredDate        = $request->expired_date          ?? [];
        $tipeObat           = $request->tipe_obat             ?? [];

        // 1. Handle Obat Tunggal + Luar Formularium
        for ($i = 0; $i < count($idObat); $i++) {
            $tipe = $tipeObat[$i] ?? null;
            $isLF = ($tipe === 'LF');

            if ($isLF) {
                if (empty($namaObat[$i])) continue;

                LogFarmasiDetail::create([
                    'log_farmasi_id' => $idFarmasi,
                    'tipe'           => 'LF',
                    'obat_id'        => null,
                    'nama_obat'      => $namaObat[$i],
                    'jumlah'         => CustomHelpers::parseNumber($jumlahObat[$i] ?? 0),
                    'nama_satuan'    => $namaSatuan[$i]      ?? null,
                    'aturan_pakai'   => $aturanPakai[$i]     ?? null,
                    'keterangan'     => $keteranganResep[$i] ?? null,
                    'harga_jual'     => 0,
                ]);
                continue;
            }

            if (empty($idObat[$i])) continue;

            LogFarmasiDetail::create([
                'log_farmasi_id'  => $idFarmasi,
                'obat_id'         => $idObat[$i],
                'nama_obat'       => $namaObat[$i]           ?? null,
                'merek'           => $merekObat[$i]          ?? null,
                'sedian_obat'     => $sediaanObat[$i]        ?? null,
                'dosis'           => $dosisObat[$i]          ?? null,
                'jumlah'          => CustomHelpers::parseNumber($jumlahObat[$i] ?? 0),
                'cara_pemberian'  => $caraPemberianObat[$i]  ?? null,
                'waktu_pemberian' => $waktuPemberianObat[$i] ?? null,
                'satuan_id'       => $idSatuan[$i]           ?? null,
                'nama_satuan'     => $namaSatuan[$i]         ?? null,
                'etiket'          => $eTiket[$i]             ?? null,
                'keterangan'      => $keteranganResep[$i]    ?? null,
                'harga_jual'      => CustomHelpers::parseNumber($hargaJualObat[$i] ?? 0),
                'aturan_pakai'    => $aturanPakai[$i]        ?? null,
                'nomor_batch'     => $nomorBatch[$i]         ?? null,
                'expired_date'    => $expiredDate[$i]        ?? null,
            ]);
        }

        // 2. Handle Obat Racikan (placeholder billing)
        if ($request->has('racikan_items') && !empty($request->racikan_items)) {
            $racikanItems = is_string($request->racikan_items)
                ? json_decode($request->racikan_items, true)
                : $request->racikan_items;

            if (is_array($racikanItems)) {
                foreach ($racikanItems as $groupKey => $components) {
                    $firstComponent = $components[0] ?? null;
                    if (!$firstComponent) continue;

                    $metodeRacikDisplay = $firstComponent['metode_racikan'] ?? 'Campuran';
                    $namaObatDisplay    = 'Obat Racikan ' . $metodeRacikDisplay;

                    $jumlahRacikStr = isset($firstComponent['jumlah_total_racik'])
                        ? $firstComponent['jumlah_total_racik']
                        : (isset($firstComponent['jumlah_racik']) ? $firstComponent['jumlah_racik'] : '1');
                    $jumlahRacik = (float) str_replace(',', '.', $jumlahRacikStr);
                    if ($jumlahRacik <= 0) $jumlahRacik = 1;

                    $totalHargaEstimasi = 0;
                    foreach ($components as $comp) {
                        $compObatId = $comp['obat_id'] ?? null;
                        if ($compObatId) {
                            $mObat = DB::table('master_obat')->where('id', $compObatId)->first();
                            if ($mObat) {
                                $compQty = (float) str_replace(',', '.', ($comp['jumlah'] ?? 0));
                                $totalHargaEstimasi += ($mObat->harga_jual * $compQty);
                            }
                        }
                    }

                    LogFarmasiDetail::create([
                        'log_farmasi_id'    => $idFarmasi,
                        'racikan_reference' => $groupKey,
                        'obat_id'           => null,
                        'tipe'              => 'EP',
                        'nama_obat'         => $namaObatDisplay,
                        'jumlah'            => 1,
                        'aturan_pakai'      => isset($firstComponent['aturan_pakai_racik']) ? $firstComponent['aturan_pakai_racik'] : (isset($firstComponent['aturan_pakai']) ? $firstComponent['aturan_pakai'] : null),
                        'keterangan'        => isset($firstComponent['catatan_racik'])      ? $firstComponent['catatan_racik']      : (isset($firstComponent['keterangan'])  ? $firstComponent['keterangan']  : null),
                        'metode_racikan'    => $firstComponent['metode_racikan'] ?? null,
                        'harga_jual'        => $totalHargaEstimasi,
                    ]);
                }
            }
        }
    }

    // =========================================================================
    //  DELETE
    // =========================================================================

    public function deleteLogResepDetailByPendaftaranId($idPendaftaran)
    {
        $checkAvailable = LogResep::where('log_pendaftaran_id', $idPendaftaran)->first();
        if ($checkAvailable !== null) {
            return LogResepDetail::where('log_resep_id', $checkAvailable->id)->delete();
        }
        return true;
    }

    public function deleteLogFarmasiDetailByPendaftaranId($idPendaftaran)
    {
        $checkAvailable = LogFarmasi::where('log_pendaftaran_id', $idPendaftaran)->first();
        if ($checkAvailable !== null) {
            // Iterasi per-record agar Eloquent delete() ter-trigger
            // (bulk ->delete() tidak memanggil override delete() pada model,
            //  sehingga child log_farmasi_racikan_detail tidak ter-soft-delete)
            LogFarmasiDetail::where('log_farmasi_id', $checkAvailable->id)
                ->get()
                ->each(function ($detail) {
                    // Soft-delete komponen racikan terlebih dahulu agar
                    // deleted_at terisi (DB cascade hanya hard-delete)
                    \App\LogFarmasiRacikanDetail::where('log_farmasi_detail_id', $detail->id)
                        ->get()
                        ->each(function ($komponen) {
                            $komponen->delete();
                        });

                    $detail->delete();
                });
        }
        return true;
    }

    // =========================================================================
    //  CREATE RESEP DETAIL WITH RACIKAN
    // =========================================================================

    public function createLogResepDetailWithRacikan(
        $idResep, Request $request, RacikanService $racikanService = null
    ) {
        if ($racikanService === null) {
            $racikanService = new RacikanService();
        }

        // Handle obat tunggal
        $this->createLogResepDetail($idResep, $request);

        // Handle racikan
        if ($request->has('racikan_items') && !empty($request->racikan_items)) {
            $racikanItems = is_string($request->racikan_items)
                ? json_decode($request->racikan_items, true)
                : $request->racikan_items;

            if (is_array($racikanItems)) {
                foreach ($racikanItems as $groupKey => $components) {
                    $racikanService->validateRacikanComponents($components);

                    $firstComponent = $components[0] ?? null;
                    if (!$firstComponent) continue;

                    $metodeRacikDisplay = $firstComponent['metode_racikan'] ?? 'Campuran';
                    $jumlahBungkus      = (float) str_replace(',', '.', ($firstComponent['jumlah_racik'] ?? '1'));
                    $namaObatDisplay    = 'Obat Racikan ' . $metodeRacikDisplay . ' (' . ($jumlahBungkus + 0) . ' bks)';

                    $parentDetail = LogResepDetail::create([
                        'log_resep_id'      => $idResep,
                        'racikan_reference' => $groupKey,
                        'tipe'              => 'EP',
                        'obat_id'           => null,
                        'nama_obat'         => $namaObatDisplay,
                        'jumlah'            => 1,
                        'aturan_pakai'      => $firstComponent['aturan_pakai'] ?? null,
                        'keterangan'        => isset($firstComponent['catatan_racik']) ? $firstComponent['catatan_racik'] : (isset($firstComponent['keterangan']) ? $firstComponent['keterangan'] : null),
                        'metode_racikan'    => $firstComponent['metode_racikan'] ?? null,
                    ]);

                    foreach ($components as $component) {
                        $obatId     = !empty($component['obat_id']) ? $component['obat_id'] : null;
                        $masterObat = null;

                        if ($obatId) {
                            $masterObat = DB::table('master_obat as mo')
                                ->leftJoin('master_obat_satuan as mos', 'mo.satuan_id', '=', 'mos.id')
                                ->leftJoin('master_sediaan as msd', 'mo.sediaan_id', '=', 'msd.id')
                                ->where('mo.id', $obatId)
                                ->select('mo.*', 'mos.nama_satuan', 'msd.nama_sediaan')
                                ->first();
                        }

                        $jumlahKomponen = (float) str_replace(',', '.', ($component['jumlah'] ?? '0'));

                        \App\LogResepRacikanDetail::create([
                            'log_resep_detail_id' => $parentDetail->id,
                            'obat_id'             => $obatId,
                            'nama_obat'           => $masterObat ? $masterObat->nama_obat   : ($component['nama_obat']   ?? null),
                            'merek'               => $masterObat ? $masterObat->merek        : ($component['merek']       ?? null),
                            'sedian_obat'         => $masterObat ? $masterObat->nama_sediaan : ($component['sedian_obat'] ?? null),
                            'jumlah'              => $jumlahKomponen,
                            'dosis'               => !empty($component['dosis']) ? $component['dosis'] : null,
                            'satuan_id'           => $masterObat ? $masterObat->satuan_id   : (!empty($component['satuan_id'])   ? $component['satuan_id']   : null),
                            'nama_satuan'         => $masterObat ? $masterObat->nama_satuan : ($component['nama_satuan'] ?? null),
                            'harga_jual'          => $masterObat ? $masterObat->harga_jual  : CustomHelpers::parseNumber($component['harga_jual'] ?? 0),
                        ]);
                    }
                }

                // Update tipe_resep
                $adaTunggal = $request->has('id_obat')
                    && count($request->id_obat) > 0
                    && !empty(array_filter($request->id_obat));

                LogResep::where('id', $idResep)->update([
                    'tipe_resep' => $adaTunggal ? 'campuran' : 'racikan',
                ]);
            }
        }
    }

    // =========================================================================
    //  GET RACIKAN GROUPS
    // =========================================================================

    public function getRacikanGroups($idResep)
    {
        $racikanService = new RacikanService();
        $items = LogResepDetail::where('log_resep_id', $idResep)->get()->toArray();
        return $racikanService->groupRacikanItems($items);
    }
}
