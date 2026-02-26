<?php

namespace App\Services\Establishment;

use App\Helpers\Date\TimeHelper;
use App\Models\EstablishmentAgenda;
use App\Models\UserAgenda;

class AgendaService
{
    public function isOnExpedient(EstablishmentAgenda $agenda, $date)
    {
        $days = $agenda->establishmentAgendaDays->where('index', $date->dayOfWeek);
        
        if(is_null($days) || sizeof($days) == 0){
            return false;
        }

        foreach ($days as $day) {
            $result = TimeHelper::isDateTimeBetweenTimes($date, $day->start, $day->end);

            if($result) {
                return true;
            }
        }

        return false;
    }

    public function isOnExpedientUser(UserAgenda $agenda, $date)
    {
        $days = $agenda->userAgendaDays->where('index', $date->dayOfWeek);
        
        if(is_null($days) || sizeof($days) == 0){
            return false;
        }

        foreach ($days as $day) {
            $result = TimeHelper::isDateTimeBetweenTimes($date, $day->start, $day->end);

            if($result) {
                return true;
            }
        }

        return false;
    }
}
