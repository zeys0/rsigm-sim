<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * FEFO (First Expired, First Out) Distribution Service
 * 
 * Handles FEFO stock distribution logic for medication allocation.
 * This service centralizes the FEFO algorithm to avoid duplication
 * and ensure consistent behavior across the application.
 */
class FEFOService
{
    /**
     * Calculate FEFO distribution for a requested quantity
     * 
     * @param int $obatId Master obat ID
     * @param int|float $jumlahNeeded Quantity needed
     * @return array Distribution data with 'distribusi', 'total_terpenuhi', 'kurang', 'cukup' keys
     */
    public function calculateDistribution($obatId, $jumlahNeeded)
    {
        $jumlahDibutuhkan = (int) $jumlahNeeded;

        // Get all available batches ordered by expiry (FEFO)
        $batches = DB::table('log_stock_movements')
            ->select('nomor_batch', 'expired_date', DB::raw('SUM(kuantitas) as sisa_stok'))
            ->where('master_obat_id', $obatId)
            ->groupBy('nomor_batch', 'expired_date')
            ->havingRaw('SUM(kuantitas) > 0')
            ->orderBy('expired_date', 'asc')  // Expired soonest first
            ->get();

        $totalStok  = $batches->sum('sisa_stok');
        $sisa       = $jumlahDibutuhkan;
        $distribusi = [];

        // Distribute batches following FEFO principle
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
            'kurang'          => $sisa,        // 0 = cukup, >0 = stok kurang
            'cukup'           => $sisa <= 0,
        ];
    }

    /**
     * Get available batches for an obat (for dropdown, etc)
     * 
     * @param int $obat_id Master obat ID
     * @return array Array of available batches with batch info
     */
    public function getAvailableBatches($obat_id)
    {
        $stocks = DB::table('log_stock_movements')
            ->select(
                'nomor_batch',
                'expired_date',
                DB::raw('SUM(kuantitas) as sisa_stok')
            )
            ->where('master_obat_id', $obat_id)
            ->groupBy('nomor_batch', 'expired_date')
            ->havingRaw('SUM(kuantitas) > 0')
            ->orderBy('expired_date', 'asc') // FEFO: expired terdekat dulu
            ->get()
            ->map(function ($item) {
                return [
                    'id'      => $item->nomor_batch,   // value untuk <option>
                    'no_batch'=> $item->nomor_batch,
                    'expired' => $item->expired_date ? substr($item->expired_date, 0, 10) : '-',
                    'stok'    => $item->sisa_stok,
                ];
            });

        return $stocks->toArray();
    }
}
