<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Notifications\MailResetPasswordNotification;

class User extends Authenticatable
{
    use Notifiable;
    use HasRoles;
    use SoftDeletes;

    protected $table = 'users';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
        'users_groups_id',
        'deposit',
        'tipe',
        'spesialis_id',
        'kode_dokter_bpjs',
        'nama_dokter_bpjs'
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
