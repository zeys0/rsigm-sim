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

    /**
     * Fungsi untuk mencetak data billing
     * 
     * @param Request $request menerima data request
     * 
     * @return mixed
     */
    public function cetakBilling(Request $request)
    {
        $dataLogId = explode(",", $request->dataLogId);
        $riwayatBilling = LogTindakan::whereIn('log_id', $dataLogId)->where('deleted_at', '=', null)->get();
        $riwayatBillingLogId = LogTindakan::select('log_id')->whereIn('log_id', $dataLogId)->where('deleted_at', '=', null)->pluck('log_id')->toArray();
        $logBilling = LogBilling::where('log_pendaftaran_id', '=', $request->id)->with('pasien')->with('logPendaftaran')->first();
        $data['data'] = LogTindakan::whereIn('log_id', $dataLogId)->where('deleted_at', '=', null)->get();
        $data['data']->riwayatBillingLogId = $riwayatBillingLogId;
        $data['data']->logBilling = $logBilling;
        $data['data']->dataLogId = $dataLogId;
        $totalHarga = 0;

        if ($data['data'] == null) {
            return redirect()->back();
        }

        foreach ($data['data'] as $dataTindakan) {
            $totalHarga += $dataTindakan->tarif_pembulatan;
        }

        $data['data']->hargaTerbilang = $this->_convertHargaTerbilang($totalHarga);
        $data['data']->namaKasir = Auth::user()->name;
        $data['dataDetail'] = json_decode($data['data']);

        $content        = view('pages.billing.cetak_billing_pdf', $data)->render();
        $html2pdf       = new Html2Pdf('P', 'A4', 'en');
        ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output();
    }

    /**
     * Fungsi untuk mengubah data angka ke terbilang
     * 
     * @param $nilai menerima data angka
     * 
     * @return string
     */
    private function _convertHargaTerbilang($nilai)
    {
        $nilai = abs($nilai);
        $huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
        $temp = "";
        if ($nilai < 12) {
            $temp = " " . $huruf[$nilai];
        } else if ($nilai < 20) {
            $temp = $this->_convertHargaTerbilang($nilai - 10) . " belas";
        } else if ($nilai < 100) {
            $temp = $this->_convertHargaTerbilang($nilai / 10) . " puluh" . $this->_convertHargaTerbilang($nilai % 10);
        } else if ($nilai < 200) {
            $temp = " seratus" . $this->_convertHargaTerbilang($nilai - 100);
        } else if ($nilai < 1000) {
            $temp = $this->_convertHargaTerbilang($nilai / 100) . " ratus" . $this->_convertHargaTerbilang($nilai % 100);
        } else if ($nilai < 2000) {
            $temp = " seribu" . $this->_convertHargaTerbilang($nilai - 1000);
        } else if ($nilai < 1000000) {
            $temp = $this->_convertHargaTerbilang($nilai / 1000) . " ribu" . $this->_convertHargaTerbilang($nilai % 1000);
        } else if ($nilai < 1000000000) {
            $temp = $this->_convertHargaTerbilang($nilai / 1000000) . " juta" . $this->_convertHargaTerbilang($nilai % 1000000);
        } else if ($nilai < 1000000000000) {
            $temp = $this->_convertHargaTerbilang($nilai / 1000000000) . " milyar" . $this->_convertHargaTerbilang(fmod($nilai, 1000000000));
        } else if ($nilai < 1000000000000000) {
            $temp = $this->_convertHargaTerbilang($nilai / 1000000000000) . " trilyun" . $this->_convertHargaTerbilang(fmod($nilai, 1000000000000));
        }
        return $temp;
    }
}
