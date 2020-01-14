<?php

namespace App\Repositories;

use App\Users;
use App\UserMenu;
use App\UserGroups;
use Illuminate\Support\Facades\DB;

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
        $menu = Users::with('users_groups.users_menu')->firstOrFail();
        $user_menu = $menu->users_groups->users_menu;
        return $user_menu;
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
        $menu = Users::with('users_groups.users_menu')->where('users.id', '=', $userId)->firstOrFail();
        $user_menu = $menu->users_groups->users_menu;
        return $user_menu;
    }
}
