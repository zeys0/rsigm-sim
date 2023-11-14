<?php

namespace App\Services;

use App\SatuSehatOrganisasi;
use App\Repositories\SatuSehatLocationRepository;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuSehatLocationService
{
    protected $satuSehatLocationRepository;

    public function __construct(SatuSehatLocationRepository $satuSehatLocationRepository)
    {
        $this->satuSehatLocationRepository = $satuSehatLocationRepository;
    }

    public function create($postData)
    {
        DB::beginTransaction();
        // dd($postData);
        try {
            $this->satuSehatLocationRepository->createLocation(
                $postData['id'],
                $postData['nama'],
                $postData['status'],
                $postData['description'],
                $postData['code'],
                $postData['reference']
            );

            DB::commit();
            $res = [
                'status' => true,
                'icon' => 'success',
                'title' => 'Berhasil',
                'message' => 'Location berhasil ditambahkan',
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
            // dd($request->all());
            $this->satuSehatLocationRepository->updateLocation(
                $request['id'],
                $request['nama'],
                $request['status'],
                $request['desc'],
                $request['type'],
                $request['reference']
            );

            DB::commit();
            $res = [
                'status' => true,
                'icon' => 'success',
                'title' => 'Berhasil',
                'message' => 'Location berhasil diupdate',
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
