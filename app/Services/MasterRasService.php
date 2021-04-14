<?php

namespace App\Services;

use App\MasterRas;

class MasterRasService
{
    public function get($id)
    {
        return MasterRas::where('id', $id)->first();
    }

    public function getAll()
    {
        return MasterRas::orderby('ras', 'asc')->get();
    }

    public function store($request)
    {
        if ($this->_checkMasterRasExists($request->ras)) {
            return MasterRas::create([
                'ras' => $request->ras
            ]);
        } else {
            return false;
        }
    }

    public function update($request)
    {
        if ($this->_checkMasterRasExists($request->ras, $request->id)) {
            return MasterRas::where('id', $request->id)->update(
                [
                    'ras' => $request->ras
                ]
                );
        } else {
            return false;
        }
    }

    public function delete($request)
    {
        return MasterRas::where('id', $request->id)->delete();
    }

    private function _checkMasterRasExists($ras, $except = null)
    {
        if ($except == null) {
            return (MasterRas::where('ras', $ras)->count() == 0) ? true : false;
        } else {
            return (MasterRas::where('ras', $ras)->whereNotIn('id', [$except])) ? true : false;
        }
    }
}