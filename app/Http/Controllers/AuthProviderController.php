<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class AuthProviderController extends Controller
{
    public function authGoogle()
    {
        return Socialite::driver('google')->setScopes([
            'https://www.googleapis.com/auth/drive'
        ])->with(["access_type" => "offline", "prompt" => "consent select_account"])->redirect();
    }

    public function authGoogleCallback()
    {
        $path = base_path() . env('GOOGLE_TOKENS_PATH');
        $credsPath = base_path() . env('GOOGLE_CREDS_PATH');
        $response = Socialite::driver('google')->stateless()->user();
        $jsonData = [
            'access_token' => $response->token,
            'expires_in' => $response->expiresIn,
            'scope' => "https://www.googleapis.com/auth/drive.readonly https://www.googleapis.com/auth/drive.appdata https://www.googleapis.com/auth/drive.photos.readonly https://www.googleapis.com/auth/drive.file https://www.googleapis.com/auth/drive.scripts https://www.googleapis.com/auth/drive.metadata https://www.googleapis.com/auth/drive.metadata.readonly https://www.googleapis.com/auth/drive",
            'token_type' => 'Bearer'
        ];
        $content = json_encode($jsonData, JSON_UNESCAPED_SLASHES);
        $fp = fopen($path, 'w');
        fwrite($fp, $content);
        fclose($fp);

        $creds = [
            'refresh_token' => $response->refreshToken,
            'client_id' => env('GOOGLE_CLIENT_ID'),
            'project_id' => 'rsigm-387806',
            'auth_uri' => 'https://accounts.google.com/o/oauth2/auth',
            'token_uri' => 'https://oauth2.googleapis.com/token',
            'auth_provider_x509_cert_url' => 'https://www.googleapis.com/oauth2/v1/certs',
            'client_secret' => env('GOOGLE_CLIENT_SECRET'),
            'redirect_uris' => ['http://localhost:8080/'],
            'javascript_origins' => ['http://localhost:8080'],
            'code' => '4/0AbUR2VM8YglyvAN8CcEHU2jie5wJwX308TSDGxnNG9ksEhELIMpcUiYH9S7qUmoE1xtY-A'
        ];
        $credsContent = json_encode($creds, JSON_UNESCAPED_SLASHES);
        $fp = fopen($credsPath, 'w');
        fwrite($fp, $credsContent);
        fclose($fp);

        return redirect('/home')->with('success', 'Token autentikasi Google berhasil diperbaharui');
    }
}
