<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use JWTAuth;

class ApiController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->middleware('jwt.auth', ['except' => []]);
    }

    public function home(Request $request)
    {
        $user = JWTAuth::parseToken()->authenticate();

        return response()->json($user);
    }
}
