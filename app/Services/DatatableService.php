<?php


namespace App\Services;

use Carbon\Carbon;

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
                'created_at',
                function ($datum) {
                    return Carbon::parse($datum->created_at)->locale('id')->isoFormat('Do MMMM YYYY');
                }
            )
            ->addColumn(
                'action',
                function ($datum) use ($urlClosure) {
                    return  '<a href="'.$urlClosure($datum).'" class="btn btn-xs btn-round btn-success">
                            <i class="la flaticon-search-2"></i>
                        </a>';
                }
            )
            ->addColumn(
                'dokter',
                function ($datum) {
                    if (empty($datum->dokter_id)) {
                        return "-";
                    } else {
                        return optional($datum->dokter)->name;
                    }
                }
            )
            ->addIndexColumn()
            ->make(true);
    }
}
