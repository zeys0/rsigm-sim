<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MedicationDispense extends Model
{
    protected $table = 'medication_dispense';
    protected $fillable = [
        'log_satusehat_id', 
        'log_farmasi_detail_id', 
        'uuid', 
        'status'
    ];
}