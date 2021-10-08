<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\SidebarAuthRepository;
use Illuminate\Support\Facades\Auth;
use App\UserGroups;
use App\UserMenu;

class TestSidebarRepositoryController extends Controller
{

    /**
     * Contoh penggunaan sidebar 
     * 
     */

    public function index(SidebarAuthRepository $sidebar)
    {
        $data = $sidebar->getUsersMenu(Auth::id());
        foreach ($data as $dt) {
            echo "<a href='$dt->menu_link'><i class='$dt->menu_icon'></i> $dt->menu_name</a><br>";
        }
    }
}
