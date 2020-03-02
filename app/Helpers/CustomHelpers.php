<?php
namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class CustomHelpers {
    public static function parse_number($number, $dec_point=null) 
    {
        if (empty($dec_point)) {
            $locale = localeconv();
            $dec_point = $locale['decimal_point'];
        }
        return floatval(str_replace($dec_point, '.', preg_replace('/[^\d'.preg_quote($dec_point).']/', '', $number)));
    }
}