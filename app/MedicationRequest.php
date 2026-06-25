<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MedicationRequest extends Model
{
    protected $table    = 'medication_request';
    protected $fillable = [
        'log_satusehat_id', 
        'log_resep_detail_id', 
        'uuid', 
        'medication_uuid', 
        'status'
    ];
}