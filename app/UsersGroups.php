<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use DB;

class UsersGroups extends Model
{
    use SoftDeletes;
    protected $connection   = 'mysql';
    protected $table        = 'users_groups';

    protected $fillable = [
        'id',
        'groups_name'
    ];

    protected $hidden = [];

    public function users_groups_get_menu()
    {
        return $this->hasMany('App\UsersGroupsGetMenu', 'id', 'users_groups_id')
            ->where(DB::raw('menu_is_main in (id)'));
    }

    public function users_groups_get_menu_all()
    {
        return $this->hasMany('App\UsersGroupsGetMenu', 'id', 'users_groups_id');
    }

    public function users_groups_menu_default() 
    {
        return $this->belongsTo('App\UsersGroupsGetMenu', 'id', 'users_groups_id')
            ->whereHas(
                'users_menu', 
                function ($query) {
                    $query->where('menu_is_main', '=', 0);
                    $query->where('menu_sort', '=', 0);
                }
            );
    }

    public function users()
    {
        return $this->hasMany('App\Users', 'id', 'users_groups_id');
    }

    public function user()
    {
        return $this->hasMany('App\User', 'id', 'users_groups_id');
    }
}
