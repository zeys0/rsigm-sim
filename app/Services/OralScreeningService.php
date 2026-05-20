<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\LogOdontogram;
use App\LogOdontogramDetail;
use App\LogRekamMedis;
use Illuminate\Support\Facades\DB;

use App\Models\LogType;
use App\Models\StatusTransaksi;

use App\Repositories\LogOralScreeningRepository;
use App\Repositories\RiwayatPasienRepository;
use App\Repositories\LogTindakanRepository;

use App\Services\OdontogramService;
use Illuminate\Support\Str;

class OralScreeningService
{
    protected $riwayatPasienRepository;
    protected $logOralScreeningRepository;
    protected $logTindakanRepository;
    protected $odontogramService;

    public function __construct(
        RiwayatPasienRepository $riwayatPasienRepository,
        LogOralScreeningRepository $logOralScreeningRepository,
        LogTindakanRepository $logTindakanRepository,
        OdontogramService $odontogramService
    ) {
        $this->riwayatPasienRepository = $riwayatPasienRepository;
        $this->logOralScreeningRepository = $logOralScreeningRepository;
        $this->logTindakanRepository = $logTindakanRepository;
        $this->odontogramService = $odontogramService;
    }

    /**
     * @param int $pendaftaranId
     * @param int $userId
     * @param int $pasienId
     * @param $referensi
     */
    public function createOralScreening(int $pendaftaranId, int $userId, int $pasienId, String $tipePasien, ?int $unitId, $information = '[]', String $logType = LogType::ORAL_SCREENING)
    {
        try {
            $masterFormMap = [
                'Pediatric' => 'oral-screening-pediatric',
                'Geriatri'  => 'oral-screening-geriatri',
            ];
            $instalasi_id = DB::table('log_pendaftaran')->where('id', $pendaftaranId)->value('instalasi_id');

            $rekamMedis = LogRekamMedis::create([
                'log_pendaftaran_id' => $pendaftaranId,
                'tipe'               => 'Oral Screening - ' . $tipePasien,
                'master_form'        => $masterFormMap[$tipePasien] ?? 'oral-screening-2',
                'tanggal_mulai'      => date('Y-m-d H:i:s'),
                'instalasi_id'       => $instalasi_id,
                'unit_id'            => 2,
                'pasien_id'          => $pasienId,
                'information'        => $information,
                'status'             => StatusTransaksi::READY,
                'user_id'            => $userId,
                'sort'               => 0,
            ]);

            $this->odontogramService->createFromLastData($logType, 'log_rekam_medis', $rekamMedis->id, $pasienId);

            return $this->riwayatPasienRepository->create(
                $pendaftaranId,
                2,
                $pasienId,
                '',
                $logType,
                'log_rekam_medis',
                $rekamMedis->id,
                ''
            );
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getLine() . '--' . $e->getMessage()
            ]);
        }
    }

    /**
     * @param Request $request
     */
    public function update(Request $request)
    {
        $information = array_filter($request->all());
        unset($information['_token']);
        unset($information['_method']);

        // $errorBag = $this->validateRequiredField($information);
        // if (count($errorBag) > 0) {
        //     if (count($errorBag) == 1) {
        //         $errorMessage = "Yang terhormat DPJP / Perawat kolom " . $errorBag[0]['label'] . " wajib diisi";
        //     } else {
        //         $errors = $errorBag;
        //         $lastError = array_pop($errors);
        //         $errorMessage = "Yang terhormat DPJP / Perawat kolom " . implode(", ", array_column($errors, 'label')) . " dan " . $lastError['label'] . " wajib diisi";
        //     }
        //     return $response = [
        //         'status'        => false,
        //         'errors'        => $errorBag,
        //         'message'       => $errorMessage,
        //     ];
        // }

        $this->logOralScreeningRepository->update(
            $request->oral_screening_id,
            json_encode($information),
            isset($request->finalize) ? StatusTransaksi::DONE : StatusTransaksi::READY
        );

        $logOralScreeningId = $request->oral_screening_id;

        $rekamMedisId = DB::table('log_rekam_medis')
            ->where('referensi_id', $logOralScreeningId)
            ->where('referensi_tabel', 'log_oral_screening')
            ->value('id');

        if (isset($request->finalize)) {
            DB::update(
                "UPDATE riwayat_pasien SET log_status='Done'
                WHERE log_type='Oral Screening' AND log_table='log_rekam_medis' AND log_id={$rekamMedisId};"
            );
        }

        // Simpan Tindakan
        if (isset($request->tindakan_id) && $request->biaya_tindakan>0) {
            if (empty($request->tenaga_medis_id) || empty($request->sebagai)) {
                $response   = array(
                    'status'        => false,
                    'message'       => 'Mohon, masukan nama atau status tenaga medis',
                );
                return response()->json($response);
            }
            $logTindakanRepository = new LogTindakanRepository;
            $logTindakanRepository->simpanTindakan($request, 'Oral Screening', 'log_rekam_medis', $rekamMedisId);
        }

        // Odontogram
        $resultOdontogram = $this->odontogramService->save($request, 'Oral Screening', 'log_rekam_medis', $rekamMedisId);

        $response   = array(
            'status'        => true,
            'message'       => 'Update data sukses',
        );

        return $response;
    }

    public function cetakOralScreening($id)
    {
        return LogOralScreening::where('id', $id)->with('pasien')->first();
    }

    public function validateRequiredField(array $data)
    {
        $emptyField = [];
        if (empty($data['dokter_id'])) {
            array_push($emptyField, [
                'name' => 'dokter_id',
                'label' => 'Nama Dokter'
            ]);
        }
        if (empty($data['perawat_id'])) {
            array_push($emptyField, [
                'name' => 'perawat_id',
                'label' => 'Nama Perawat'
            ]);
        }
        if (empty($data['keluhan_utama'])) {
            array_push($emptyField, [
                'name'=> 'keluhan_utama',
                'label'=> 'Keluhan Utama'
            ]);
        }
        if (empty($data['riwayat_kesehatan'])) {
            array_push($emptyField, [
                'name' => 'riwayat_kesehatan',
                'label' => 'Riwayat Kesehatan'
            ]);
        }
        return $emptyField;
    }

    public function validatePemeriksaanFisik($request)
    {
        $error = false;
        $emptyData = [];
        $dataNeedToValidate = [
            'td', 'nadi', 'suhu', 'bb', 'tb', 'kesadaran', 'golongan_darah', 'penyakit_jantung', 'diabetes', 'haemophilia', 'hepatitis', 'gastritis', 'pasien_menggunakan_gigi_palsu', 'penyakit_lainnya', 'alergi_terhadap_obat_obatan', 'alergi_terhadap_makanan',
            'perawat_skrining_nyeri', 'skala_nyeri', 'a_bahasa_sehari_hari', 'c_tingkat_pendidikan', 'assessment_nyeri'
        ];
        $dataOptionalToValidate = [
            'penyakit_lainnya' => 'penyakit_lainnya_catatan',
            'alergi_terhadap_obat_obatan' => 'alergi_terhadap_obat_obatan_catatan',
            'alergi_terhadap_makanan' => 'alergi_terhadap_makanan_catatan'
        ];


        // Validate optional required data
        foreach ($dataOptionalToValidate as $requiredForm => $detailRequiredForm) {
            if ($requiredForm == 'penyakit_lainnya' && strtolower($request[$requiredForm]) != 'tidak ada') {
                array_push($dataNeedToValidate, $detailRequiredForm);
            } else {
                if ($requiredForm != 'penyakit_lainnya' && !Str::contains(strtolower($request[$requiredForm]), '_tidak_ada')) {
                    array_push($dataNeedToValidate, $detailRequiredForm);
                }
            }
        }

        // Validate required data
        foreach ($dataNeedToValidate as $formName) {
            if (!isset($request[$formName]) || $request[$formName] == null || $request[$formName] == '') {
                $error = true;
                $name = str_replace('_', ' ', $formName);
                $name = (Str::contains($name, 'catatan') ? 'catatan ' . str_replace('catatan', '', $name) : $name);
                array_push($emptyData, (strlen($name) == 2 ? strtoupper($name) : ucfirst($name)));
            }
        }

        return [
            'error' => $error,
            'detail' => implode(', ', $emptyData)
        ];
    }
}
