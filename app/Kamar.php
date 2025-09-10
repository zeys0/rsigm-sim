<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $connection   = 'mysql';
    protected $table        = 'kamar';
    protected $softDelete   = true;

    protected $fillable = [
        'id',
        'kamar_type_id',
        'nomor',
        'keterangan',
        'status_kamar',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    public function kamar_type()
    {
        return $this->belongsTo('App\KamarType', 'kamar_type_id', 'id');
    }

    /**
     * Get formatted options for select dropdown
     *
     * @return array
     */
    public static function getSelectOptions()
    {
        return static::with('kamar_type')->get()->map(function ($kamar) {
            $optionLabel = '';

            if ($kamar->kamar_type) {
                $optionLabel .= $kamar->kamar_type->type . ' - ';
            }

            $optionLabel .= $kamar->nomor;

            return [
                'value' => $kamar->id,
                'label' => $optionLabel
            ];
        })->toArray();
    }
}
