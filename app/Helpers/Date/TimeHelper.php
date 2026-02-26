<?php

namespace App\Helpers\Date;

use Carbon\Carbon;

class TimeHelper
{
    public static function isDateTimeBetweenTimes($dateTime, $start, $end)
    {
        $timeStart = Carbon::createFromTimeString($start)->setDate(0, 1, 1);
        $timeEnd = Carbon::createFromTimeString($end)->setDate(0, 1, 1);


        $timeDate = $dateTime->copy()->setDate(0, 1, 1);

        if($timeDate->lt(Carbon::parse($timeStart)) || $timeDate->gt(Carbon::parse($timeEnd))){
            return false;
        }

        return true;
    }
}
