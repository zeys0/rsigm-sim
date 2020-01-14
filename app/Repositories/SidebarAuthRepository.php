<?php

namespace App\Repositories;

use App\Users;
use App\UserMenu;
use App\UserGroups;
use Illuminate\Support\Facades\DB;

class SidebarAuthRepository
{
    /**
     * Mengambil seluruh data dalam tabel users_menu berdasarkan id
     * 
     * @param $userId
     * 
     * return mixed
     */

    public function getAllUsersMenu()
    {
        return Users::with('users_groups.users_menu');
    }

    public function getUsersMenu($userId)
    {
        return Users::with('users_groups.users_menu')->where('users.id', '=', $userId);
    }



    public function getUsersGroups($userId)
    {
        return Users::with('user_group')->where('users.id', '=', $userId);
    }
}
