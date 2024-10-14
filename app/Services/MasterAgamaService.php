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
        return MasterAgama::where('id', $request->id)->delete();
    }

    private function _checkMasterAgamaExists($agama, $except = null)
    {
        if ($except == null) {
            return (MasterAgama::where('agama', $agama)->count() == 0) ? true : false;
        } else {
            return (MasterAgama::where('agama', $agama)->whereNotIn('id', [$except])) ? true : false;
        }
    }
}
