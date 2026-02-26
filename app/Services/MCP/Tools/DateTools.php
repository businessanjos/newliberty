<?php

namespace App\Services\MCP\Tools;

class DateTools
{
    public static function getCurrentDate()
    {
        return date('l Y-m-d H:i:s');
    }
}
