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
        $currentPath    = "/" . $request->route()->uri;
        $getAccess      = 0;
        // $listAksesMenu  = DB::select(
        //     "SELECT a.* FROM users_menu a INNER JOIN users_groups_get_menu b ON a.id=b.users_menu_id 
        //     WHERE b.users_groups_id=$sersGroupsId AND a.menu_link LIKE '/$currentPath%';"
        // );

        $listAksesMenu  = DB::select(
            "SELECT a.* FROM users_menu a INNER JOIN users_groups_get_menu b ON a.id=b.users_menu_id 
            WHERE b.users_groups_id=$sersGroupsId AND a.deleted_at IS NULL;"
        );

        foreach ($listAksesMenu as $listAksesMenu) {
            if (strpos($currentPath, $listAksesMenu->menu_link) !== false) {
                $getAccess++;
            }
        }

        if ($getAccess==0) {
            return abort(404);
        } else {
            return $next($request);
        }
    }
}
