<?php

namespace App\Enums;

enum TagType: int
{
    case MATRIX_ORIGIN = 0;
    case EMOTIONAL_OBSERVATION = 1;
    case ACTION_SIGNAL = 2;
    case ACELERATION = 3;
    case FIT_INDEX = 4;
    case FINAL_CLASSIFICATION = 5;
    case QUALIFICATION = 6;
}
