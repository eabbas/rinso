<?php

namespace App\classes;
use App\Models\setting;

class siteSetting{
    public static function paginationCount(){
        $count = setting::where('meta_key', 'pagination_count')->first();
        $value = $count ? $count->meta_value : 20;
        return $value;
    }
}