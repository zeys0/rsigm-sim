<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * 
 * FEFO (First Expired, First Out) Distribution Service
 */
class FEFOService
{
    public function calculateDistribution($obatId, $jumlahNeeded)
    {
        $jumlahDibutuhkan = (int) $jumlahNeeded;

        $batches = DB::table('log_stock_movements')
            ->select('nomor_batch', 'expired_date', DB::raw('SUM(kuantitas) as sisa_stok'))
            ->where('master_obat_id', $obatId)
            ->whereRaw('DATE(expired_date) >= CURDATE()') 
            ->groupBy('nomor_batch', 'expired_date')
            ->havingRaw('SUM(kuantitas) > 0')
            ->orderBy('expired_date', 'asc')
            ->get();

        $totalStok  = $batches->sum('sisa_stok');
        $sisa       = $jumlahDibutuhkan;
        $distribusi = [];

        foreach ($batches as $batch) {
            if ($sisa <= 0) break;

            $ambil = min($sisa, (int) $batch->sisa_stok);
            $distribusi[] = [
                'nomor_batch'  => $batch->nomor_batch,
                'expired_date' => substr($batch->expired_date, 0, 10),
                'sisa_stok'    => (int) $batch->sisa_stok,
                'akan_diambil' => $ambil,
            ];
            $sisa -= $ambil;
        }

        return [
            'distribusi'      => $distribusi,
            'jumlah_diminta'  => $jumlahDibutuhkan,
            'total_terpenuhi' => $jumlahDibutuhkan - $sisa,
            'kurang'          => $sisa,
            'cukup'           => $sisa <= 0,
        ];
    }

    /**
     * Enforcement stok: lempar Exception kalau stok tidak cukup.
     *
     * @throws \Exception
     */
    public function validateStokCukup($obatId, $jumlahNeeded, $namaObat = null)
    {
        $jumlahDibutuhkan = (float) $jumlahNeeded;

        if ($jumlahDibutuhkan <= 0) {
            $nama = $namaObat ?: "obat ID {$obatId}";
            throw new \Exception("Jumlah {$nama} tidak boleh 0 atau kosong");
        }

        $hasil = $this->calculateDistribution($obatId, $jumlahDibutuhkan);

        if (!$hasil['cukup']) {
            $nama = $namaObat ?: "obat ID {$obatId}";
            throw new \Exception(
                "Stok {$nama} tidak mencukupi. Diminta {$hasil['jumlah_diminta']}, " .
                "tersedia {$hasil['total_terpenuhi']}, kurang {$hasil['kurang']}."
            );
        }

        return $hasil;
    }

    public function getAvailableBatches($obat_id)
    {
        $stocks = DB::table('log_stock_movements')
            ->select(
                'nomor_batch',
                'expired_date',
                DB::raw('SUM(kuantitas) as sisa_stok')
            )
            ->where('master_obat_id', $obat_id)
            ->whereRaw('DATE(expired_date) >= CURDATE()')  
            ->groupBy('nomor_batch', 'expired_date')
            ->havingRaw('SUM(kuantitas) > 0')
            ->orderBy('expired_date', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'id'      => $item->nomor_batch,
                    'no_batch'=> $item->nomor_batch,
                    'expired' => $item->expired_date ? substr($item->expired_date, 0, 10) : '-',
                    'stok'    => $item->sisa_stok,
                ];
            });

        return $stocks->toArray();
    }
}