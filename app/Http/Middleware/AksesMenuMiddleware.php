<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class AksesMenuMiddleware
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
        $listAksesMenu = Auth::user()->users_groups->users_groups_get_menu_all;
        return $next($request);
    }
}
