<?php
namespace App\Http\Responses;

use App\RiwayatPasien;
use Illuminate\Contracts\Support\Responsable;
use App\LogRawatInap;
use App\LogBahan;
use App\Kamar;
use App\Karyawan;
use App\LogRawatInapLayanan;

class RawatInapFormResponse implements Responsable
{
    private $rawatInap;
    private $riwayatPasien;
    private $information;

    /**
     * Create new instances for dependencies.
     *
     * @param \App\LogRawatInap $rawatInap
     * @param \App\RiwayatPasien $riwayatPasien
     */
    public function __construct(LogRawatInap $rawatInap, RiwayatPasien $riwayatPasien)
    {
        $this->riwayatPasien = $riwayatPasien;
        $this->rawatInap = $rawatInap;
        $this->information = json_decode($rawatInap->information);
    }

    /**
     * Create an HTTP response that represents the object.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function toResponse($request)
    {
        return view('pages.rawat_inap.rawat_inap_detail', $this->getData());
    }

    public function toView()
    {
        return \View::make('pages.rawat_inap.form_rawat_inap', $this->getData());
    }

    protected function getData()
    {
        $data = $this->getMergedData();

        $string = file_get_contents(base_path("etc/forms/RawatInap.json"));
        $form = json_decode($string, true);

        $riwayatPasien = $this->riwayatPasien;

        if ($this->rawatInap->layanan && $this->rawatInap->layanan->isNotEmpty()) {
            $dataLayanan = $this->rawatInap->layanan;
        } else {
            $dataLayanan = isset($data['log_pendaftaran_id'])
                ? LogRawatInapLayanan::where('log_pendaftaran_id', $data['log_pendaftaran_id'])->get()
                : [];
        }

        $information = $this->information;

        if (isset($data['log_id'])) {
            $dataBahan = LogBahan::where('log_id', '=', $data['log_id'])->get();
        } else {
            $dataBahan = [];
        }

        if ($this->rawatInap->resep != null) {
            $dataResep = $this->rawatInap->resep->resep_detail;
        } else {
            $dataResep = [];
        }

        $finalisasi = null;
        if (isset($data['log_pendaftaran_id'])) {
            $finalisasi = LogRawatInap::with('dokter:id,name')
                ->where('log_pendaftaran_id', '=', $data['log_pendaftaran_id'])
                ->first();
        }

        $kamarList = Kamar::get();
        $dokterList = Karyawan::where('tipe', '=', 'Dokter')
            ->orWhere('tipe', '=', 'Perawat')
            ->get();

        return compact(
            'data',
            'form',
            'riwayatPasien',
            'dataLayanan',
            'dataBahan',
            'dataResep',
            'finalisasi',
            'kamarList',
            'dokterList',
            'information'
        );
    }

    protected function getMergedData()
    {
        $data = [];

        if ($this->rawatInap->unit) {
            $unitData = json_decode(json_encode($this->rawatInap->unit), true);
            if (is_array($unitData)) {
                $data = array_merge($data, $unitData);
            }
        }

        if ($this->rawatInap->pasien) {
            $pasienData = json_decode(json_encode($this->rawatInap->pasien), true);
            if (is_array($pasienData)) {
                $data = array_merge($data, $pasienData);
            }
        }

        $rawatInapData = json_decode(json_encode($this->rawatInap), true);
        if (is_array($rawatInapData)) {
            $data = array_merge($data, $rawatInapData);
        }

        if ($this->rawatInap->unit && $this->rawatInap->unit->unit) {
            $unitUnitData = json_decode(
                json_encode([
                    'unit' => $this->rawatInap->unit->unit,
                ]),
                true
            );
            if (is_array($unitUnitData)) {
                $data = array_merge($data, $unitUnitData);
            }
        }

        if ($this->information) {
            $informationData = json_decode(json_encode($this->information), true);
            if (is_array($informationData)) {
                $data = array_merge($data, $informationData);
            }
        }

        return $data;
    }
}
