<?php

namespace App\Http\Middleware;

use Closure;
use Auth;
use DB;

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
        $sersGroupsId   = Auth::user()->users_groups->id;
        $currentPath   = $request->route()->uri;
        $listAksesMenu  = DB::select(
            "SELECT a.* FROM users_menu a INNER JOIN users_groups_get_menu b ON a.id=b.users_menu_id 
            WHERE b.users_groups_id=$sersGroupsId AND a.menu_link LIKE '/$currentPath%';"
        );

        if (count($listAksesMenu)==0) {
            return abort(404);
        } else {
            return $next($request);
        }
    }
}
