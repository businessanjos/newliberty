<?php

namespace App\Helpers\Google;

use Carbon\Carbon;

class EventHelper
{
    public static function isBetweenEvents($events, $date)
    {
        foreach ($events as $event) {
            $start = $event->getStart()->getDateTime() ?: $event->getStart()->getDate();
            $end = $event->getEnd()->getDateTime() ?: $event->getEnd()->getDate();

            if($date->gt(Carbon::parse($start)->subMinutes(40)) && $date->lt(Carbon::parse($end))){
                return true;
            }
        }
        return false;
    }
}
