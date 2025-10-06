<?php

namespace App\Http\Controllers;

use App\Http\Traits\BpjsTraits;
use Illuminate\Http\Request;
use App\Services\BpjsRencanaKontrolService;
use Spipu\Html2Pdf\Html2Pdf;

class BpjsVclaimRencanaKontrolController extends Controller
{
    use BpjsTraits;
    protected $rencanaKontrolService;

    public function __construct(
        BpjsRencanaKontrolService $rencanaKontrolService
    ) {
        $this->rencanaKontrolService = $rencanaKontrolService;
    }

    public function dataDetail(Request $request)
    {
        $rencanaKontrol = $this->requestGetBpjs('/RencanaKontrol/noSuratKontrol/'. $request->noSuratKontrol);

        if ($rencanaKontrol['code']==200) {
            $response = array(
                'status'        => true,
                'message'       => 'Success',
                'data'          => $rencanaKontrol['data']
            );
        } else {
            $response = array(
                'status'        => false,
                'message'       => $rencanaKontrol['message'],
                'data'          => ''
            );
        };

        return response()->json($response);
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
            // Surat Perintah Rawat Inap
            $responsePost = $this->rencanaKontrolService->createSpri($request);
        } else {
            // Rencana Kontrol
            $responsePost = $this->rencanaKontrolService->create($request);
        }
        if ($responsePost) {
            $response = array(
                'status'        => true,
                'message'       => "Create data sukses.",
                'data'          => $responsePost
            );
        } else {
            $response = array(
                'status'        => false,
                'message'       => "Create data gagal.",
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

    public function print(Request $request)
    {
        $rencanaKontrol = $this->requestGetBpjs('/RencanaKontrol/noSuratKontrol/'. $request->noSuratKontrol);

        if ($rencanaKontrol['code'] == '200') {
            $data = $rencanaKontrol['data'];

            if ($data['jnsKontrol'] == 1) { // ambil data peserta untuk SPRI
                $peserta = $this->requestGetBpjs('/Peserta/nokartu/'. $request->noKartu .'/tglSEP/2022-01-01')['data']['peserta'];
                $data['sep']['peserta'] = array(
                    "noKartu"   => $peserta['noKartu'],
                    "nama"      => $peserta['nama'],
                    "tglLahir"  => $peserta['tglLahir'],
                    "kelamin"   => $peserta['sex'],
                    "hakKelas"  => $peserta['hakKelas']['keterangan'] == null ? $peserta['hakKelas']['keterangan'] : '-'
                );
            }
            $filename = 'Surat_' . $data['namaJnsKontrol'] . '_' . $data['noSuratKontrol'] . ".pdf";
            $content        = view('pages.printTemplate.print_bpjs_surat_kontrol', $data)->render();
            $html2pdf       = new Html2Pdf('P', 'A4', 'en');
            if (ob_get_contents()) ob_end_clean();
            $html2pdf->writeHTML($content);
            $html2pdf->output($filename);
        } else {
            return '<center><h3 style="padding-top: 100px;">' . $rencanaKontrol['message'] . '</h3></center>';
        }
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

