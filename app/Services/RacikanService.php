<?php

namespace App\Services;

use App\LogResepDetail;
use Exception;

class RacikanService
{

    public function validateRacikanComponents(array $components): bool
    {
        if (count($components) < 2) {
            throw new Exception('Racikan harus memiliki minimal 2 komponen obat');
        }

        $obatIds = array_column($components, 'obat_id');
        if (count($obatIds) !== count(array_unique($obatIds))) {
            throw new Exception('Terdapat duplikasi obat dalam kelompok racikan');
        }

        return true;
    }

    public function groupRacikanItems(array $items): array
    {
        $grouped = [
            'tunggal' => [],
            'racikan_groups' => []
        ];

        foreach ($items as $item) {
            if (empty($item['racikan_reference'])) {
                $grouped['tunggal'][] = $item;
            } else {
                $groupKey = $item['racikan_reference'];
                if (!isset($grouped['racikan_groups'][$groupKey])) {
                    $grouped['racikan_groups'][$groupKey] = [];
                }
                $grouped['racikan_groups'][$groupKey][] = $item;
            }
        }

        return $grouped;
    }

    public function generateKelompokRacikanId(int $counter = 1): string
    {
        return 'racik_' . time() . '_' . $counter;
    }

    public function getRacikanComponents(string $kelompokRacikan): array
    {
        return LogResepDetail::where('racikan_reference', $kelompokRacikan)
            ->get()
            ->toArray();
    }

    public function extractObatIds(array $racikanGroup): array
    {
        return array_map(function ($item) {
            return $item['obat_id'] ?? $item->obat_id;
        }, $racikanGroup);
    }

    public function getTotalQuantityPerComponent(array $racikanGroup): array
    {
        $quantities = [];
        foreach ($racikanGroup as $item) {
            $obatId = $item['obat_id'] ?? $item->obat_id;
            $qty = $item['jumlah'] ?? $item->jumlah;
            
            if (!isset($quantities[$obatId])) {
                $quantities[$obatId] = 0;
            }
            $quantities[$obatId] += (float) $qty;
        }

        return $quantities;
    }
}
