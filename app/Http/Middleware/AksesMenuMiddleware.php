<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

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
        $currentPath    = $request->fullUrl();
        $getAccess      = 0;
        $listAksesMenu  = Session::get('sidebarMenu');

        foreach ($listAksesMenu as $listAksesMenu) {
            if (strpos($currentPath, (url("/") . $listAksesMenu->menu_link)) !== false) {
                $getAccess++;
            }
        };

        if ($getAccess==0) {
            return abort(404);
        } else {
            return $next($request);
        }
    }
}
