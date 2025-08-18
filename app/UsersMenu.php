<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class UsersMenu extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'users_menu';
    protected $softDelete = true;

    protected $fillable = [
        'id',
        'menu_number',
        'menu_name',
        'menu_icon',
        'menu_link',
        'menu_sort',
        'menu_is_main'
    ];

    protected $hidden = [];

    public function users_groups_get_menu()
    {
        return $this->hasMany('App\UsersGroupsGetMenu', 'users_menu_id', 'id');
    }

    public function users()
    {
        return $this->hasMany('App\Users', 'id', 'users_groups_id');
    }

    public function usersMenuSub()
    {
        return $this->hasMany('App\UsersMenu', 'menu_is_main', 'menu_number')
            ->whereHas(
                'users_groups_get_menu',
                function($query) {
                    $query->where('users_groups_id', '=', Auth::user()->users_groups_id);
                    $query->where('deleted_at', '=', null);
                }
            )
            ->orderBy('menu_sort', 'asc');
    }
}
