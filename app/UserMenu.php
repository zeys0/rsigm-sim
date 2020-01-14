<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserMenu extends Model
{
    protected $table = 'users_menu';

    public function users_groups()
    {
        return $this->belongsToMany('App\UserGroups', 'users_groups_get_menu', 'users_menu_id', 'users_groups_id');
    }
}
