<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\SidebarAuthRepository;
use Illuminate\Support\Facades\Auth;
use App\UserGroups;
use App\UserMenu;

class TestSidebarRepositoryController extends Controller
{
    public function index(SidebarAuthRepository $sidebar)
    {
        $data = $sidebar->getUsersMenu(Auth::id())->get();
        foreach ($data as $dt) {
            foreach ($dt->users_groups->users_menu as $menu) {
                echo $menu['menu_name'];
            }
        }
    }
}
