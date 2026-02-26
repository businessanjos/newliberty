<?php

namespace App\Enums;

enum TemplateStatusEnum: string
{
    case APPROVED = 'APPROVED';
    case REJECTED = 'REJECTED';
    case PENDING  = 'PENDING';
}
