<?php

namespace App\Helpers\Date;

class FormatMinutesToText
{
    // Função com o objetivo de converter minutos para texto em extenso para utilizar nas views
    public static function formatMinutesToText(int $minutes)
    {
        if ($minutes <= 0) {
            return null;
        }

        $parts = [];

        $weeks = floor($minutes / 10080);
        if ($weeks > 0) {
            $parts[] = $weeks . ' sem';
            $minutes %= 10080;
        }

        $days = floor($minutes / 1440);
        if ($days > 0) {
            $parts[] = $days . ($days > 1 ? ' dias' : ' dia');
            $minutes %= 1440;
        }

        $hours = floor($minutes / 60);
        if ($hours > 0) {
            $parts[] = $hours . 'h';
            $minutes %= 60;
        }

        if ($minutes > 0) {
            $parts[] = $minutes . 'min';
        }

        return implode(' ', $parts);
    }
}
