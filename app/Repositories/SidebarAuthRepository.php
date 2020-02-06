<?php

namespace App\Repositories;

use App\Users;
use App\UserMenu;
use App\UserGroups;
use App\UserGroupsGetMenu;
use Illuminate\Support\Facades\DB;
use Auth;

class SidebarAuthRepository
{
    /**
     * Mengambil seluruh data dalam tabel users_menu
     * 
     * @param 
     * 
     * return mixed
     */

    public function getAllUsersMenu()
    {
        // $menu = Users::with('users_groups.users_menu')->firstOrFail();
        // $user_menu = $menu->users_groups->users_menu;
        // return $user_menu;
    }

    /**
     * Mengambil seluruh data dalam tabel users_menu berdasarkan id user
     * 
     * @param $$userId
     * 
     * return mixed
     */

    public function getUsersMenu($userId)
    {
        // $menu = Users::with('users_groups.users_menu')->where('users.id', '=', $userId)->firstOrFail();
        $menu = UserGroupsGetMenu::whereHas(
            'users_groups',
            function ($usersGroups) use ($userId) {
                $usersGroups->where('id', '=', Auth::user()->users_groups_id);
            }
        )
            ->whereHas(
                'users_menu',
                function ($usersMenu) {
                    $usersMenu->where('menu_is_main', '=', '0');
                }
            )
            ->get()
            ->sortBy('users_menu.menu_number');
        // dd($menu->users_menu());
        // $user_menu = $menu->users_menu;
        // dd($user_menu);
        // return $user_menu;
        return $menu;
    }

    /**
     * Mendapatkan menu per menu id
     * 
     * @param $userId User id
     * @param $menuid Menu id
     * 
     * @return mixed
     */
    public function getSubUserMenu($userId, $menu_id)
    {
        $menu = UserGroupsGetMenu::whereHas(
            'users_groups',
            function ($usersGroups) use ($userId) {
                $usersGroups->where('id', '=', Auth::user()->users_groups_id);
            }
        )
            ->whereHas(
                'users_menu',
                function ($usersMenu) use ($menu_id) {
                    $usersMenu->where('menu_is_main', '=', $menu_id);
                }
            )
            ->get()
            ->sortBy('users_menu.menu_number');

        return $menu;
    }
}
