<?php

namespace App\Http\Middleware;

use Closure;
use JWTAuth;
use DB;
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
            // JWTAuth::parseToken('bearer', 'Authorization')->authenticate();
            $user   = JWTAuth::toUser($request->input('token'));
        } catch (JWTException $e) {
            if ($e instanceof \Tymon\JWTAuth\Exceptions\TokenExpiredException ) {
                $response   = array(
                    'api_status'    => 0,
                    'api_message'   => 'Token Expired',
                    'check'         => $request->header('Authorization')
                );
                return response()->json($response, $e->getStatusCode());
            } else if ($e instanceof \Tymon\JWTAuth\Exceptions\TokenInvalidException ) {
                $response   = array(
                    'api_status'    => 0,
                    'api_message'   => 'Token Invalid',
                    'check'         => $request->header('Authorization')
                );
                return response()->json($response, $e->getStatusCode());
            } else {
                $response   = array(
                    'api_status'    => 0,
                    'api_message'   => 'Token is Required'
                );
                return response()->json($response);
            }
        }
        return $next($request);
    }
}
