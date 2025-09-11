<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class KamarType extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'kamar_type';
    protected $softDelete   = true;

    protected $fillable = [
        'id',
        'type',
        'keterangan',
        'harga',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    public function kamar()
    {
        return $this->hasMany('App\Kamar', 'id', 'kamar_type_id');
    }

    /**
     * Get formatted options for select dropdown
     *
     * @return array
     */
    public static function getSelectOptions()
    {
        return static::get()->map(function ($kamarType) {
            return [
                'value' => $kamarType->id,
                'label' => $kamarType->type
            ];
        })->toArray();
    }
}
