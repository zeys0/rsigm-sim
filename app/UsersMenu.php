<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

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
        return $this->hasMany('App\UsersGroupsGetMenu', 'id', 'users_groups_id');
    }

    public function users()
    {
        return $this->hasMany('App\Users', 'id', 'users_groups_id');
    }
}
