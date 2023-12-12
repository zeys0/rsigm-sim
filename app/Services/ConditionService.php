<?php

namespace App\Services;

use App\Repositories\ConditionRepository;
use Exception;
use Illuminate\Support\Facades\DB;

class ConditionService
{
    protected $conditionRepository;

    public function __construct(ConditionRepository $conditionRepository)
    {
        $this->conditionRepository = $conditionRepository;
    }

    public function create($postData)
    {
        DB::beginTransaction();
        try{
            $this->conditionRepository->createCondition($postData);
            DB::commit();
            $res = [
                'status' => true,
                'icon' => 'success',
                'title' => 'Berhasil',
                'message' => 'Condition berhasil ditambahkan',
            ];
        } catch(Exception $e){
            DB::rollBack();
            $res = [
                'status' => false,
                'icon'  => 'error',
                'title' => 'Terjadi Kesalahan Pada Aplikasi',
                'message'   => $e->getMessage(),
            ];
        }

        return $res;
    }
}

