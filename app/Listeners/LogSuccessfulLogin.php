<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Authenticated;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;
use App\UsersMenu;
use Illuminate\Support\Facades\Session;

class LogSuccessfulLogin
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(Authenticated $event)
    {
        if (Session::has('sidebarMenu')) {
            // Session ready
        } else {
            $sidebarMenu = UsersMenu::whereHas(
                'users_groups_get_menu',
                function($query) {
                    $query->where('users_groups_id', '=', Auth::user()->users_groups_id);
                }
            )
            ->with('usersMenuSub')
            ->where('menu_is_main', '=', 0)
            ->orderBy('menu_sort', 'asc')
            ->get();

            Session::put('sidebarMenu', $sidebarMenu);
        }
    }
}
