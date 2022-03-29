<?php

namespace App\Http\Controllers;

use App\Http\Traits\BpjsTraits;
use Illuminate\Http\Request;
use App\Services\RencanaKontrolService;

class BpjsVclaimRencanaKontrolController extends Controller
{
    use BpjsTraits;
    protected $rencanaKontrolService;

    public function __construct(
        RencanaKontrolService $rencanaKontrolService
    ) {
        $this->rencanaKontrolService = $rencanaKontrolService;
    }

    public function getDpjp(Request $request)
    {
        $tanggal = date('Y-m-d', strtotime($request->tanggal_kontrol));
        $getDPJP = $this->requestGetBpjs('/RencanaKontrol/JadwalPraktekDokter/JnsKontrol/' . $request->jenis_kontrol . '/KdPoli/' . $request->poli_bpjs . '/TglRencanaKontrol/' . $tanggal);
        return response()->json($getDPJP);
    }

    public function create(Request $request)
    {
        $this->validate(
            $request,
            [
                'no_sep'            => 'required',
                'no_kartu'          => 'required',
                'dpjp_bpjs'         => 'required',
                'poli_bpjs'         => 'required',
                'tanggal_kontrol'   => 'required'
            ]
        );

        if ($request->jenis_kontrol==1) {
            // dd("SPRI");
            // Surat Perintah Rawat Inap
            $responsePost = $this->rencanaKontrolService->createSpri($request);
        } else {
            // dd("Rencana Kontrol");
            // Rencana Kontrol
            $responsePost = $this->rencanaKontrolService->create($request);
        }
        if ($responsePost['code']==200) {
            $response = array(
                'status'        => true,
                'message'       => $responsePost['data'],
                'data'          => ''
            );
        } else {
            $response = array(
                'status'        => false,
                'message'       => $responsePost['message'],
                'data'          => ''
            );
        };

        return response()->json($response);
    }

    public function update(Request $request)
    {
        $responsePut = $this->rencanaKontrolService->update($request);
        if ($responsePut['code']==200) {
            $response = array(
                'status'        => true,
                'message'       => 'Data berhasil diubah',
                'data'          => $responsePut['data']
            );
        } else {
            $response = array(
                'status'        => false,
                'message'       => $responsePut['message'],
                'data'          => ''
            );
        };

        return response()->json($response);
    }

    public function delete(Request $request)
    {
        $responseDelete = $this->rencanaKontrolService->delete($request);
        if ($responseDelete['code']==200) {
            $response = array(
                'status'        => true,
                'message'       => $responseDelete['data'],
                'data'          => ''
            );
        } else {
            $response = array(
                'status'        => false,
                'message'       => $responseDelete['message'],
                'data'          => ''
            );
        };

        return response()->json($response);
    }

    public function dataApi(Request $request)
    {
        $getData = $this->rencanaKontrolService->getListSuratKontrol($request);
        if ($getData['code']==200) {
            $response = array(
                'status'        => true,
                'message'       => $getData['data'],
                'data'          => ''
            );
            $data['data'] = $getData['data']['list'];
            // dd($data);
            return view('bpjs.rows_data_rencana_kontrol', $data);
        } else {
            return '<tr><td colspan="6" class="text-center">Data Tidak Ditemukan.</td></tr>';
        };
    }
}

