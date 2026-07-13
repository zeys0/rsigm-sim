<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\LogStockOpname;
use App\LogStockMovement;

class LogStockOpnameController extends Controller
{
    public function create(Request $request)
    {
        $this->validate(
            $request,
            [
                'master_obat_id'     => 'required|integer',
                'nomor_batch'        => 'required|string',
                'expired_date'       => 'required|date',
                'kuantitas'          => 'required|numeric|not_in:0',
                'alasan_penyesuaian' => 'nullable|string',
                'notes'              => 'nullable|string',
            ]
        );

        try {
            DB::transaction(function () use ($request) {

                $alasan         = $request->alasan_penyesuaian ?? 'Stok Opname';
                $tipePergerakan = 'penyesuaian';

                if (in_array($alasan, ['Pemusnahan', 'Kadaluarsa'])) {
                    $tipePergerakan = 'pemusnahan';
                }

                $kuantitas = (int) $request->kuantitas;

                $opname = LogStockOpname::create([
                    'master_obat_id'     => $request->master_obat_id,
                    'nomor_batch'        => $request->nomor_batch,
                    'expired_date'       => $request->expired_date,
                    'alasan_penyesuaian' => $alasan,
                    'notes'              => $request->notes,
                    'created_by'         => auth()->id(),
                ]);

                // Hitung stok sebelumnya spesifik per obat + batch + expired_date
                $stockSebelumnya = (int) LogStockMovement::where('master_obat_id', $request->master_obat_id)
                                        ->where('nomor_batch',  $request->nomor_batch)
                                        ->where('expired_date', $request->expired_date)
                                        ->sum('kuantitas');

                LogStockMovement::create([
                    'master_obat_id'   => $request->master_obat_id,
                    'nomor_batch'      => $request->nomor_batch,
                    'expired_date'     => $request->expired_date,
                    'tipe_pergerakan'  => $tipePergerakan,
                    'referensi_id'     => $opname->id,
                    'referensi_type'   => 'App\\LogStockOpname',
                    'kuantitas'        => $kuantitas,
                    'stock_sebelumnya' => $stockSebelumnya,
                    'stock_setelahnya' => $stockSebelumnya + $kuantitas,
                    'notes'            => $request->notes,
                    'created_by'       => auth()->id(),
                ]);
            });

            $response = ['status' => true, 'message' => 'Update stok opname sukses.'];

        } catch (\Exception $e) {
            $response = [
                'status'  => false,
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ];
        }

        return response()->json($response);
    }
}
