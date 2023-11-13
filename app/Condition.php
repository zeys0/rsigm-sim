<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Condition extends Model
{
    protected $table = 'condition';
    protected $fillable = ['log_satusehat_id','uuid','clinicalStatus_code','clinicalStatus_display','category_code','category_display','icd10_code','icd10_display','rank'];
}
