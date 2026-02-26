<?php

namespace App\Enums;

enum ModelKanban: string
{
    case KanbanDefault = "App\Models\KanbanList";
    case KanbanCustom = "App\Models\KanbanColumn";
}
