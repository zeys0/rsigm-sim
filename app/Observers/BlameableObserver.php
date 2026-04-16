<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class BlameableObserver
{
    public function creating(Model $model)
    {
        $userId = Auth::id();
        $model->created_by = $userId;
        $model->updated_by = $userId;
    }

    public function updating(Model $model)
    {
        $model->updated_by = Auth::id();
    }

    public function deleting(Model $model)
    {
        $model->deleted_by = Auth::id();
    }
}
