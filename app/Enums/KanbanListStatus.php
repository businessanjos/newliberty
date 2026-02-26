<?php

namespace App\Enums;

enum KanbanListStatus: int
{
    case MESSAGES = 1;
    case CONVERSATIONS = 2;
    case APPOINTMENTS = 3;
    case CONFIRMED_CONSULTATION = 4;
    case CONSULTATIONS = 5;
    case SALES = 6;
    case NOSHOW = 7;

    function inClinicaRyka()
    {
        return match($this) {
            KanbanListStatus::MESSAGES => 'MESSAGE',
            KanbanListStatus::CONVERSATIONS => 'CONVERSATION',
            KanbanListStatus::APPOINTMENTS => 'SCHEDULE',
            KanbanListStatus::CONFIRMED_CONSULTATION => 'CONFIRMATION',
            KanbanListStatus::CONSULTATIONS => 'APPOINTMENT',
            KanbanListStatus::SALES => 'SALE',
            KanbanListStatus::NOSHOW => 'NOSHOW',
        };
    }

    function label(): string
    {
        return match($this) {
            self::MESSAGES => 'Mensagens',
            self::CONVERSATIONS => 'Conversas',
            self::APPOINTMENTS => 'Agendamentos',
            self::CONFIRMED_CONSULTATION => 'Confirmação',
            self::CONSULTATIONS => 'Consultas',
            self::SALES => 'Vendas',
            self::NOSHOW => 'No show',
        };
    }

}
