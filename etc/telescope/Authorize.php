<?php

namespace Laravel\Telescope\Http\Middleware;

use Illuminate\Support\Facades\Auth;
use Laravel\Telescope\Telescope;

class Authorize
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Illuminate\Http\Response
     */
    public function handle($request, $next)
    {
        // return Telescope::check($request) ? $next($request) : abort(403);
        if (Auth::check($request) && (Auth::user()->users_groups_id==1)) {
            return $next($request);
        }
        return redirect('/');
    }
}
