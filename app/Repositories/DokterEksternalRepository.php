<?php

namespace App\Repositories;

use App\MasterDokterEksternal;
use Illuminate\Support\Facades\DB;

class DokterEksternalRepository
{
    public function query()
    {
        return MasterDokterEksternal::query();
    }

    public function create(array $data)
    {
        return MasterDokterEksternal::create($data);
    }

    public function update(int $id, array $data)
    {
        return MasterDokterEksternal::find($id)->update($data);
    }

    public function delete(int $id)
    {
        return MasterDokterEksternal::find($id)->delete();
    }

    public function getList(string $search = '', int $limit = 10)
    {
        return MasterDokterEksternal::select('id', 'nama', 'nama as text')
            ->where(DB::raw('UPPER(nama)'), 'like', '%' . strtoupper($search) . '%')
            ->offset(0)
            ->limit($limit)
            ->get();
    }
}
