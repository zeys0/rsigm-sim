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

        foreach ($listAksesMenu as $aksesMenu) {
            if (strpos($currentPath, (url("/") . $aksesMenu->menu_link)) !== false) {
                $getAccess++;
            }

            foreach ($aksesMenu->usersMenuSub as $aksesSubMenu) {
                if (strpos($currentPath, (url("/") . $aksesSubMenu->menu_link)) !== false) {
                    $getAccess++;
                }
            };
        };

        if ($getAccess==0) {
            return abort(404);
        } else {
            return $next($request);
        }
    }
}
