<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class AuthProviderController extends Controller
{
    public function authGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function authGoogleCallback()
    {
        $response = Socialite::driver('google')->stateless()->user();
        dd($response);
    }
}
