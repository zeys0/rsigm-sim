<?php

namespace App\Http\Middleware;

use Closure;
use JWTAuth;
use DB;
use App\LogApi;
use Tymon\JWTAuth\Exceptions\JWTException;

class VerifyJWTToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */

    public function handle($request, Closure $next)
    {
        $today_full = date('Y-m-d H:i:s');
        try {
            JWTAuth::parseToken('bearer', 'Authorization')->authenticate();
            // $user   = JWTAuth::toUser($request->input('token'));
        } catch (JWTException $e) {
            if ($e instanceof \Tymon\JWTAuth\Exceptions\TokenExpiredException ) {
                LogApi::insert([
                    'id_gerai'      => (empty($request->header('Gerai')) ? 'XXXXXXXX' : $request->header('gerai')),
                    'id_user'       => 'XXXXXXXX',
                    'tanggal_api'   => date('Y-m-d H:i:s'),
                    'url_api'       => $request->fullUrl(),
                    'message_api'   => 'Token Expired',
                    'status_api'    => '0',
                    'token'         => $request->header('Authorization'),
                    'ip'            => $request->ip(),
                    'method'        => $request->method()
                ]);
                $response   = array(
                    'api_status'    => 0,
                    'api_message'   => 'Token Expired',
                    'check'         => $request->header('Authorization')
                );
                return response()->json($response, $e->getStatusCode());
            } else if ($e instanceof \Tymon\JWTAuth\Exceptions\TokenInvalidException ) {
                LogApi::insert([
                    'id_gerai'      => (empty($request->header('Gerai')) ? 'XXXXXXXX' : $request->header('gerai')),
                    'id_user'       => 'XXXXXXXX',
                    'tanggal_api'   => date('Y-m-d H:i:s'),
                    'url_api'       => $request->fullUrl(),
                    'message_api'   => 'Token Invalid',
                    'status_api'    => '0',
                    'token'         => $request->header('Authorization'),
                    'ip'            => $request->ip(),
                    'method'        => $request->method()
                ]);

                $response   = array(
                    'api_status'    => 0,
                    'api_message'   => 'Token Invalid',
                    'check'         => $request->header('Authorization')
                );
                return response()->json($response, $e->getStatusCode());
            } else {
                LogApi::insert([
                    'id_gerai'      => (empty($request->header('Gerai')) ? 'XXXXXXXX' : $request->header('gerai')),
                    'id_user'       => 'XXXXXXXX',
                    'tanggal_api'   => date('Y-m-d H:i:s'),
                    'url_api'       => $request->fullUrl(),
                    'message_api'   => 'Token is Required',
                    'status_api'    => '0',
                    'token'         => '',
                    'ip'            => $request->ip(),
                    'method'        => $request->method()
                ]);
                $response   = array(
                    'api_status'    => 0,
                    'api_message'   => 'Token is Required'
                );
                return response()->json($response);
            }
        }
        LogApi::insert([
            'id_gerai'      => (empty($request->header('Gerai')) ? 'XXXXXXXX' : $request->header('gerai')),
            'id_user'       => 'XXXXXXXX',
            'tanggal_api'   => date('Y-m-d H:i:s'),
            'url_api'       => $request->fullUrl(),
            'message_api'   => 'Token OK',
            'status_api'    => '1',
            'token'         => $request->header('Authorization'),
            'ip'            => $request->ip(),
            'method'        => $request->method()
        ]);
        return $next($request);
    }
}
