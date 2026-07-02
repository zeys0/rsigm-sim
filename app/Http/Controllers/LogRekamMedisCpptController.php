<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\LogRekamMedisCppt;
use App\LogRekamMedis;
use Illuminate\Support\Facades\Auth;
use App\LogIcd9;
use App\LogIcd10;
use Spipu\Html2Pdf\Html2Pdf;

use App\Repositories\IcdRepository;

class LogRekamMedisCpptController extends Controller
{
    protected $icdRepository;

    public function __construct(IcdRepository $icdRepository)
    {
        $this->icdRepository = $icdRepository;
    }

    public function index(string $id)
    {
        $data = LogRekamMedisCppt::where('id', $id)
            ->with('logIcd9')
            ->with('logIcd10')
            ->first();
        if ($data != null) {
            $response = array(
                'status'        => true,
                'message'       => 'Sukses.',
                'data'          => $data,
            );
        } else {
            $response = array(
                'status'        => true,
                'message'       => 'Data tidak ditemukan.',
                'data'          => $data,
            );
        }

        return response()->json($response);
    }

    public function store(Request $request)
    {
        $parent = LogRekamMedis::find($request->log_rekam_medis_id);
        if ($parent && $parent->status === 'Done') {
            return response()->json(['status' => false, 'message' => 'Data sudah difinalisasi, tidak dapat diubah.'], 403);
        }

        $fulldate       = date('Y-m-d H:i:s');
        $information    = array_filter($request->all());
        unset($information['_token']);
        unset($information['_method']);
        unset($information['cppt_id']);

        if (isset($request->cppt_id)) {
            // Update
            try {
                $updated = LogRekamMedisCppt::where('id', $request->cppt_id)
                    ->update(
                        [
                            'log_pendaftaran_id' => $request->log_pendaftaran_id,
                            'log_rekam_medis_id' => $request->log_rekam_medis_id,
                            'user_id' => Auth::user()->id,
                            'dokter_id' => $request->dokter_id,
                            'tipe' => $request->tipe,
                            'datetime' => $fulldate,
                            'information' => json_encode($information)
                        ]
                    );

                // ada atau tadak dihapus dulu, kendala awalnya ada tapi dihapus semua maka jika hapus ada di dalam kondisi maka tetap tidak ada action hapusnya
                LogIcd9::where('log_rekam_medis_cppt_id', $request->cppt_id)->delete();
                LogIcd10::where('log_rekam_medis_cppt_id', $request->cppt_id)->delete();
                if (isset($request->icd9id) || isset($request->icd10id)) {
                    $this->icdRepository->saveLogIcd($request, $request->cppt_id);
                }

                $response = array(
                    'status'        => true,
                    'message'       => 'Update data sukses.',
                    'data'          => $updated,
                );
            } catch (\Exception $exception) {
                $response = array(
                    'status' => false,
                    'message' => 'Update data gagal.',
                    'error' => $exception->getMessage()
                );
            }

        } else {
            //Create
            try {
                $created = LogRekamMedisCppt::create(
                    [
                        'log_pendaftaran_id' => $request->log_pendaftaran_id,
                        'log_rekam_medis_id' => $request->log_rekam_medis_id,
                        'user_id' => Auth::user()->id,
                        'dokter_id' => $request->dokter_id,
                        'tipe' => $request->tipe,
                        'datetime' => $fulldate,
                        'information' => json_encode($information)
                    ]
                );

                if (isset($request->icd9id) || isset($request->icd10id)) {
                    $this->icdRepository->saveLogIcd($request, $created->id);
                }

                $response = array(
                    'status'        => true,
                    'message'       => 'Simpan data sukses.',
                    'data'          => $created,
                );
            } catch (\Exception $exception) {
                $response = array(
                    'status' => false,
                    'message' => 'Simpan data gagal.',
                    'error' => $exception->getMessage()
                );
            }
        }
        return response()->json($response);
    }

    public function show(int $id)
    {
        $data = LogRekamMedisCppt::where('id', $id)
            ->with('logIcd9')
            ->with('logIcd10')
            ->first();
        if ($data != null) {
            $response = array(
                'status'        => true,
                'message'       => 'Sukses.',
                'data'          => $data,
            );
        } else {
            $response = array(
                'status'        => true,
                'message'       => 'Data tidak ditemukan.',
                'data'          => $data,
            );
        }

        return response()->json($response);
    }

    public function update()
    {

    }

    public function setDefaultCppt(Request $request)
    {
        // Set all to false first
        LogRekamMedisCppt::where('log_rekam_medis_id',$request->rekam_medis_id)
            ->update(
                [
                    'is_default' => false
                ]
            );

        // Set selected to true
        LogRekamMedisCppt::where('id',$request->cppt_id)
            ->update(
                [
                    'is_default' => true
                ]
            );

        $response   = array(
            'status'    => true,
            'message'   => 'Update default CPPT sukses.'
        );

        return response()->json($response);
    }

    public function destroy(Request $request, $id)
    {
        $cppt = LogRekamMedisCppt::find($id);
        if ($cppt) {
            $parent = LogRekamMedis::find($cppt->log_rekam_medis_id);
            if ($parent && $parent->status === 'Done') {
                return response()->json(['status' => false, 'message' => 'Data sudah difinalisasi, tidak dapat dihapus.'], 403);
            }
        }

        $resultDelete = LogRekamMedisCppt::where('id', '=', $id)->delete();

        if ($resultDelete) {
            $response   = array(
                'status'    => true,
                'message'   => 'Hapus data sukses.'
            );
        } else {
            $response   = array(
                'status'    => false,
                'message'   => 'Hapus data gagal.'
            );
        }

        return response()->json($response);
    }

    public function print(string $id)
    {
        $data['data'] = LogRekamMedisCppt::where('id', $id)
            ->with('logIcd9')
            ->with('logIcd10')
            ->first();

        $filename = 'CPPT_Rawat_Inap_' . date('YmdHis') . '.pdf';
        $content = view('pdf.pdf_cppt_rawat_inap', $data)->render();
        $html2pdf = new Html2Pdf('P', 'F4', 'en');
        if (ob_get_contents()) ob_end_clean();
        $html2pdf->writeHTML($content);
        $html2pdf->output($filename);
    }
}
