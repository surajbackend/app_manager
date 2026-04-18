<?php

use Carbon\Carbon;

if (!function_exists('_d')) {
    function _d($date)
    {
        return date('d/m/Y', strtotime($date));
    }
}

if (!function_exists('showNewModuleFlag')) {
    function showNewModuleFlag($module)
    {
        $endDate = $module->created_at->copy()->addDays(10);
        return now()->lt($endDate);
    }
}