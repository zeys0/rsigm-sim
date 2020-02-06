<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserGroupsGetMenu extends Model
{
    protected $table = 'users_groups_get_menu';

    public function users_groups()
    {
        return $this->belongsTo('App\UserGroups', 'users_groups_id', 'id');
    }

    public function users_menu()
    {
        return $this->belongsTo('App\UserMenu', 'users_menu_id', 'id');
    }
}
