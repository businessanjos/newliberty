<?php

namespace App\Enums;

enum TemplateTypesEnum: int
{
    case CAMPAIGN = 1;
    case FOLLOW_UP = 2;
    case APPOINTMENT_REMINDER= 3;
    case APPOINTMENT_CONFIRMATION = 4;
    case QUICK_MESSAGES = 5;

    public static function hasDate(): array
    {
        return [self::APPOINTMENT_REMINDER->value, self::APPOINTMENT_CONFIRMATION->value];
    }
}
