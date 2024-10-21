<?php

namespace App\Services;

use App\MasterAgama;

class MasterAgamaService
{
    public function get($id)
    {
        return MasterAgama::where('id', $id)->first();
    }

    public function getAll()
    {
        return MasterAgama::orderby('agama', 'asc')->get();
    }

    public function store($request)
    {
        if ($this->_checkMasterAgamaExists($request->agama)) {
            return MasterAgama::create([
                'agama' => $request->agama
            ]);
        } else {
            return false;
        }
    }

    public function update($request)
    {
        if ($this->_checkMasterAgamaExists($request->agama, $request->id)) {
            return MasterAgama::where('id', $request->id)->update(
                [
                    'agama' => $request->agama
                ]
                );
        } else {
            return false;
        }
    }

    public function delete($request)
    {
        try {
            MasterAgama::where('id', $request->id)->delete();
            return true;
        } catch (\Exception $e) {
            throw new \Exception("Gagal menghapus data agama.");
        }
    }

    private function _checkMasterAgamaExists($agama, $except = null)
    {
        if ($except == null) {
            if (MasterAgama::where('agama', $agama)->count() > 0) {
                throw new \Exception("Agama sudah ada.");
            }
            return true;
        } else {
            if (MasterAgama::where('agama', $agama)->whereNotIn('id', [$except])->count() > 0) {
                throw new \Exception("Agama sudah ada.");
            }
            return true;
        }
    }
}
