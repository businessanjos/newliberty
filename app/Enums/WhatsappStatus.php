<?php

namespace App\Enums;

/**
 * Class WhatsappStatus
 *
 * @package App\Enums
 */
enum WhatsappStatus: string
{
    case GREEN = 'GREEN';
    case YELLOW = 'YELLOW';
    case RED = 'RED';

    case UNKNOWN = 'UNKNOWN';

    case VERIFIED = 'VERIFIED';
    case NOT_VERIFIED = 'NOT_VERIFIED';
    case EXPIRED = 'EXPIRED';


    public function toHtml(): string
    {
        return match ($this) {
            // Qualidade do telefone
            self::GREEN => '<span class="badge bg-success text-white">Alta</span>',
            self::YELLOW => '<span class="badge bg-warning text-white">Média</span>',
            self::RED => '<span class="badge bg-danger text-white">Baixa</span>',

            self::UNKNOWN => '<span class="badge bg-dark text-white">N/A</span>',

            // Status do telefone
            self::VERIFIED => '<span class="badge bg-success text-white">Verificado</span>',
            self::NOT_VERIFIED => '<span class="badge bg-danger text-white">Não Verificado</span>',
            self::EXPIRED => '<span class="badge bg-warning text-white">Expirado</span>'
        };
    }
}