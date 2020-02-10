<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UsersGroups extends Model
{
    use SoftDeletes;
    protected $connection   = 'mysql';
    protected $table        = 'users_groups';
    protected $softDelete = true;

    protected $fillable = [
        'id',
        'groups_name'
    ];

    protected $hidden = [];

    public function users_groups_get_menu()
    {
        return $this->hasMany('App\UsersGroupGetMenu', 'id', 'users_groups_id')
            ->where(DB::raw('menu_is_main in (id)'));
    }

    public function users()
    {
        return $this->hasMany('App\Users', 'id', 'users_groups_id');
    }
}
