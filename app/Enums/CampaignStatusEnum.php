<?php

namespace App\Enums;

enum CampaignStatusEnum: int
{
    case SCHEDULED = 1;
    case PROCESSING = 2;
    case PAUSED = 3;
    case FINISHED = 4;
    case CANCELED = 5;
    case STOPPED = 6;
    case FAILED = 7;

    function label(): string
    {
        return match($this) {
            self::SCHEDULED => 'Agendado',
            self::PROCESSING => 'Processando',
            self::PAUSED => 'Pausado',
            self::FINISHED => 'Finalizado',
            self::CANCELED => 'Cancelado',
            self::STOPPED => 'Parado',
            self::FAILED => 'Falhou',
        };
    }

    public function isFinalized(): bool
    {
        return in_array($this, [self::FINISHED, self::CANCELED, self::STOPPED, self::FAILED]);
    }

    public static function finalizedStatus() : array
    {
        return [self::FINISHED, self::CANCELED, self::STOPPED, self::FAILED];
    }
}
