<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use Notifiable;
    use HasRoles;
    use SoftDeletes;

    // protected $connection = 'mysql_rbac';
    protected $table = 'users';
    //public $timestamps = false;

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'name', 
        'email', 
        'password', 
        'username', 
        'users_groups_id', 
        'deposit', 
        'tipe', 
        'spesialis_id'
    ];

    protected $hidden = [
        'password',
        'salt',
        'activation_code',
        'forgotten_password_code',
        'forgotten_password_time',
        'remember_code',
        'created_on',
        'last_login',
        'active',
        'api_key',
        'remember_token',
        'api_token'
    ];

    /**
     * Send the password reset notification.
     *
     * @param string $token
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new MailResetPasswordNotification($token));
    }

    public function users_groups()
    {
        return $this->belongsTo('App\UsersGroups', 'users_groups_id', 'id');
    }

    public function kelompok_mahasisw()
    {
        return $this->belongsTo('App\KelompokMahasiswa', 'kelompok_mahasiswa_id', 'id');
    }
}
