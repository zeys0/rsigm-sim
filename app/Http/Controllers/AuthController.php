<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use JWTAuth;
use JWTAuthException;
use App\User;

class AuthController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->middleware('jwt.auth', ['except' => ['login']]);
    }

    public function login(Request $request)
    {
        // $data           = Request::json()->all();
        $username = $request->input('username');
        $password = $request->input('password');
        if ($user = User::where('username', '=', $username)->first()) {
            $credentials = [
                'email' => $user->email,
                'password' => $password,
            ];
            $token = null;
            try {
                if (!$token = JWTAuth::attempt($credentials)) {
                    return response()->json([
                        'api_status' => 0,
                        'api_message' => 'Password tidak sesuai',
                    ], 404);
                }
            } catch (JWTAuthException $e) {
                return response()->json([
                    'api_status' => 0,
                    'api_message' => 'Username dan Password tidak sesuai',
                ], 404);
            }
            $response = [
                'api_status' => 0,
                'api_message' => 'Login sukses.',
                'test' => $user,
                'token' => $token,
            ];

            return response()->json($response, 200);
        } else {
            $response = [
                'api_status' => 0,
                'api_message' => 'Username tidak terdaftar.',
                'username' => $username,
                'password' => $password,
                'data' => Request::json()->all(),
            ];

            return response()->json($response, 404);
        }
    }
}
