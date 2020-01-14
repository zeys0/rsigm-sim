<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserGroups extends Model
{
    protected $table = 'users_groups';

    public function users()
    {
        return $this->belongsTo('App\Users', 'users_groups_id', 'id');
    }

    public function users_menu()
    {
        return $this->belongsToMany('App\UserMenu', 'users_groups_get_menu', 'users_groups_id', 'users_menu_id');
    }
}
