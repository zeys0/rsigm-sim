<?php


namespace App\Services;

use Datatables;
use Closure;

class DatatableService
{
    /**
     * @param  $data
     * @param  Closure $urlClosure
     * @return mixed
     */
    public function logTransaction($data, Closure $urlClosure)
    {
        $datatable = Datatables::of($data);
        return $datatable
            ->addColumn(
                'action',
                function ($datum) use ($urlClosure) {
                    return  '<a href="'.$urlClosure($datum).'" class="btn btn-xs btn-round btn-success">
                            <i class="la flaticon-search-2"></i>
                        </a>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }
}