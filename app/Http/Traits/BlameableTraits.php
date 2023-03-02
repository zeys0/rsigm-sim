<?php

namespace App\Http\Traits;

use App\Observers\BlameableObserver;

trait BlameableTraits
{
    public static function bootBlameableTraits()
    {
        static::observe(BlameableObserver::class);
    }
}
