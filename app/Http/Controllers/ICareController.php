<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BpjsVclaimService;

class ICareController extends Controller
{
    protected $bpjsVclaimService;
    public function __construct() {
        $this->bpjsVclaimService = new BpjsVclaimService();
    }

    public function getBPJSUrl(Request $request)
    {
        $res = $this->bpjsVclaimService->getICareFKRTL($request);
        if ($res['code'] === 200) {
            return response()->json($res);
        }
        return response()->json($res);
    }
}
