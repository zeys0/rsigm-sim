<?php

namespace App\Services;

use App\Repositories\DokterEksternalRepository;
use Exception;

class DokterEksternalService
{
    protected $dokterEksternalRepository;

    public function __construct(DokterEksternalRepository $dokterEksternalRepository)
    {
        $this->dokterEksternalRepository = $dokterEksternalRepository;
    }

    public function store($request)
    {
        try {
            $result = $this->dokterEksternalRepository->create([
                'nama'     => $request->nama,
                'alamat'   => $request->alamat,
                'telepon'  => $request->telepon,
            ]);

            return [
                'status'  => (bool) $result,
                'message' => $result ? 'Simpan data sukses.' : 'Simpan data gagal.',
            ];
        } catch (Exception $e) {
            return [
                'status'  => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function update($request)
    {
        try {
            $result = $this->dokterEksternalRepository->update($request->id, [
                'nama'    => $request->nama,
                'alamat'  => $request->alamat,
                'telepon' => $request->telepon,
            ]);

            return [
                'status'  => (bool) $result,
                'message' => $result ? 'Update data sukses.' : 'Update data gagal.',
            ];
        } catch (Exception $e) {
            return [
                'status'  => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function delete(int $id)
    {
        try {
            $result = $this->dokterEksternalRepository->delete($id);

            return [
                'status'  => (bool) $result,
                'message' => $result ? 'Hapus data sukses.' : 'Hapus data gagal.',
            ];
        } catch (Exception $e) {
            return [
                'status'  => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function query()
    {
        return $this->dokterEksternalRepository->query();
    }

    public function getList(string $search = '', int $limit = 10)
    {
        return $this->dokterEksternalRepository->getList($search, $limit);
    }
}
