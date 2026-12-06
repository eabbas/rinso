<?php

namespace app\classes;
use App\Models\setting as modelSetting;

class setting{
    public static function paginationCount(){
        $count = modelSetting::where('meta_key', 'pagination_count')->first();
        $value = $count ? $count->meta_value : 20;
        return $value;
    }
}