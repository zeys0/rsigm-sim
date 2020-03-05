<?php

namespace App\Http\Controllers;

use App\Services\DatatableService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\RiwayatPasien;
use Exception;
use App\LogTindakan;
use Spipu\Html2Pdf\Html2Pdf;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    public function index()
    {
        //
    }

    /**
     * Fungsi untuk menyimpan data billing dan mengupdate total cost
     * 
     * @param Request $request menerima data dari view
     * 
     * @return mixed
     */
    public function saveBillingData(Request $request)
    {
        for ($i = 0; $i < count($request->logtindakanid); $i++) {

            try {
                DB::beginTransaction();
                $totalCost = $request->fixedCost[$i] + $request->variabelCost[$i];
                $hargaJual = $totalCost + $request->laba[$i];
                $tarif = $hargaJual + $request->jasaMedis[$i];
                LogTindakan::find($request->logtindakanid[$i])
                    ->update(
                        [
                            'fixed_cost' => $request->fixedCost[$i],
                            'variabel_cost' => $request->variabelCost[$i],
                            'total_cost' => $totalCost,
                            'laba' => $request->laba[$i],
                            'harga_jual' => $hargaJual,
                            'jasa_medis' => $request->jasaMedis[$i],
                            'tarif' => $tarif,
                            'tarif_pembulatan' => ceil($tarif),
                            'user_id' => Auth::user()->id
                        ]
                    );
                DB::commit();
                $response = [
                    'status' => true,
                    'message' => 'Berhasil mengedit data'
                ];
            } catch (\Exception $e) {
                DB::rollback();
                $response = [
                    'status' => false,
                    'message' => 'Gagal mengedit data'
                ];
                throw $e;
            }
        }

        return response()->json($response);
    }
}
