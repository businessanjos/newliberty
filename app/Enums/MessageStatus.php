<?php

namespace App\Enums;

enum MessageStatus: int
{
    case RECEIVED = 1;
    case IN_THREAD = 2;
    case WAITING_RUN = 3;
    case SCHEDULED = 4;
    case SENT = 5;
}
