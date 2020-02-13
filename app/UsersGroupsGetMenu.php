<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UsersGroupsGetMenu extends Model
{
    use SoftDeletes;
    protected $table = 'users_groups_get_menu';

    protected $fillable = [
        'users_groups_id',
        'users_menu_id',
    ];

    public function users_groups()
    {
        return $this->belongsTo('App\UsersGroups', 'users_groups_id', 'id');
    }

    public function users_menu()
    {
        return $this->belongsTo('App\UsersMenu', 'users_menu_id', 'id');
    }
}
