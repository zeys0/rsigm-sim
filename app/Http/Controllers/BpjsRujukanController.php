<?php

namespace App\Http\Controllers;

use App\Http\Traits\BpjsTraits;
use Illuminate\Http\Request;

use App\Services\BpjsRujukanService;
use Spipu\Html2Pdf\Html2Pdf;

class BpjsRujukanController extends Controller
{
    use BpjsTraits;
    protected $bpjsRujukanService;

    public function __construct(
        BpjsRujukanService $bpjsRujukanService
    ) {
        $this->bpjsRujukanService = $bpjsRujukanService;
    }

    public function index($idPendaftaran, $idSep)
    {
        return view('pages.bpjs.form_rujukan');
    }

    public function create(Request $request)
    {
        try {
            $created = $this->bpjsRujukanService->create($request);
            if ($created) {
                $response = array(
                    'status'        => true,
                    'message'       => "Create data sukses.",
                    'data'          => $created
                );
            } else {
                $response = array(
                    'status'        => false,
                    'message'       => "Create data gagal.",
                    'data'          => ''
                );
            };
        } catch (\Exception $exception) {
            $response = array(
                'status'    => false,
                'message'   => $exception->getMessage(),
                'data'      => ''
            );
        }

        return response()->json($response);
    }

    public function update(Request $request)
    {
        try {
            $updated = $this->bpjsRujukanService->update($request);
            if ($updated['code']==200) {
                $response = array(
                    'status'        => true,
                    'message'       => 'Rujukan berhasil diubah!',
                    'data'          => $updated['data']
                );
            } else {
                $response = array(
                    'status'        => false,
                    'message'       => $updated['message'],
                    'data'          => ''
                );
            };
        } catch (\Exception $exception) {
            $response = array(
                'status'    => false,
                'message'   => $exception->getMessage(),
                'data'      => ''
            );
        }

        return response()->json($response);
    }

    public function delete(Request $request)
    {
        try {
            $delete = $this->bpjsRujukanService->delete($request);
            if ($delete['code']==200) {
                $response = array(
                    'status'        => true,
                    'message'       => 'Data berhasil dihapus',
                    'data'          => ''
                );
            } else {
                $response = array(
                    'status'        => false,
                    'message'       => $delete['message'],
                    'data'          => ''
                );
            };
        } catch (\Exception $exception) {
            $response = array(
                'status'    => false,
                'message'   => $exception->getMessage(),
                'data'      => ''
            );
        }

        return response()->json($response);
    }

    public function dataApi(Request $request)
    {
        $getData = $this->bpjsRujukanService->getList($request);
        if ($getData['code']==200) {
            $response = array(
                'status'        => true,
                'message'       => $getData['data'],
                'data'          => ''
            );
            $data['data'] = $getData['data']['list'];
            return view('bpjs.rows_data_rujukan', $data);
        } else {
            return '<tr><td colspan="6" class="text-center">Data Tidak Ditemukan.</td></tr>';
        };
    }

    public function getDetail(Request $request)
    {
        $getData = $this->bpjsRujukanService->getDetail($request);
        if ($getData['code']==200) {
            $response = array(
                'status'        => true,
                'message'       => $getData['message'],
                'data'          => $getData['data']['rujukan']
            );

            return response()->json($response);
        } else {
            $response = array(
                'status'        => false,
                'message'       => $getData['message'],
                'data'          => ''
            );
            return response()->json($response);
        };
    }

    public function print($param)
    {
        $getData = $this->requestGetBpjs('/Rujukan/Keluar/' . $param);
        // dd($getData);
        if ($getData['code'] == '200') {
            $data       = $getData['data']['rujukan'];
            $filename   = "rujukan_" . $data['noRujukan'] . ".pdf";
            $content    = view('pages.printTemplate.print_bpjs_rujukan_faskes_lain', $data)->render();
            $html2pdf   = new Html2Pdf('P', 'A4', 'en');
            if (ob_get_contents()) ob_end_clean();
            $html2pdf->writeHTML($content);
            $html2pdf->output($filename);
        } else {
            return '<center><h3 style="padding-top: 100px;">' . $getData['message'] . '</h3></center>';
        }
    }
}
