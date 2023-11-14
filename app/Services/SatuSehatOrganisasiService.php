<?php

namespace App\Services;

use App\SatuSehatOrganisasi;
use App\Repositories\SatuSehatOrganisasiRepository;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuSehatOrganisasiService
{
    protected $satuSehatOrganisasiRepository;

    public function __construct(SatuSehatOrganisasiRepository $satuSehatOrganisasiRepository)
    {
        $this->satuSehatOrganisasiRepository = $satuSehatOrganisasiRepository;
    }

    public function create(Request $request, $id_organisasi)
    {
        DB::beginTransaction();
        try {
            $this->satuSehatOrganisasiRepository->createOrganisasi(
                $request['name'],
                $id_organisasi,
                $request['reference'],
                $request['type'],
                $request['status']
            );

            DB::commit();
            $res = [
                'status' => true,
                'icon' => 'success',
                'title' => 'Berhasil',
                'message' => 'Organisasi berhasil ditambahkan',
            ];
        } catch (Exception $e) {
            DB::rollBack();
            $res = [
                'status' => false,
                'icon' => 'error',
                'title' => 'Terjadi Kesalahan Pada Aplikasi',
                'message' => $e->getMessage(),
            ];
        }
        return $res;
    }

    public function update(Request $request)
    {
        DB::beginTransaction();
        try {
            $this->satuSehatOrganisasiRepository->updateOrganisasi(
                $request['id'],
                $request['name'],
                $request['reference'],
                $request['type'],
                $request['status']
            );

            DB::commit();
            $res = [
                'status' => true,
                'icon' => 'success',
                'title' => 'Berhasil',
                'message' => 'Organisasi berhasil diupdate',
            ];
        } catch (Exception $e) {
            DB::rollBack();
            $res = [
                'status' => false,
                'icon' => 'error',
                'title' => 'Terjadi Kesalahan Pada Aplikasi',
                'message' => $e->getMessage(),
            ];
        }
        return $res;
    }
}
