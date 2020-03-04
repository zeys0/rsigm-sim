<?php

namespace App\Http\Controllers;

use App\Services\DatatableService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Repositories\RiwayatPasienRepository;
use Exception;
use App\LogTindakan;
use App\LogBilling;
use Spipu\Html2Pdf\Html2Pdf;
use Illuminate\Support\Facades\Auth;
use App\Helpers\CustomHelpers;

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
                $totalCost = CustomHelpers::parseNumber($request->fixedCost[$i]) + CustomHelpers::parseNumber($request->variabelCost[$i]);
                $hargaJual = $totalCost + CustomHelpers::parseNumber($request->laba[$i]);
                $tarif = $hargaJual + CustomHelpers::parseNumber($request->jasaMedis[$i]);
                LogTindakan::find($request->logtindakanid[$i])
                    ->update(
                        [
                            'fixed_cost' => CustomHelpers::parseNumber($request->fixedCost[$i]),
                            'variabel_cost' => CustomHelpers::parseNumber($request->variabelCost[$i]),
                            'total_cost' => CustomHelpers::parseNumber($totalCost),
                            'laba' => CustomHelpers::parseNumber($request->laba[$i]),
                            'harga_jual' => CustomHelpers::parseNumber($hargaJual),
                            'jasa_medis' => CustomHelpers::parseNumber($request->jasaMedis[$i]),
                            'tarif' => CustomHelpers::parseNumber($tarif),
                            'tarif_pembulatan' => ceil($tarif),
                            'user_id' => Auth::user()->id
                        ]
                    );
                LogBilling::where('log_pendaftaran_id', '=', $request->logPendaftaranId)->update(
                    [
                        'pembayaran_total' => CustomHelpers::parseNumber($request->billingGrandtotal),
                        'pembayaran_diskon' => CustomHelpers::parseNumber($request->billingSetelahDiskon),
                        'pembayaran_bersih' => CustomHelpers::parseNumber($request->billingBayar)
                    ]
                );
                RiwayatPasienRepository::insertTotalCost($request->logPendaftaranId, $request->logidpasien[$i], CustomHelpers::parseNumber($request->subTotalPerLog[$i]));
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
