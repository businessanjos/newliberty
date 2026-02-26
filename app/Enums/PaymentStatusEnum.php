<?php

namespace App\Enums;

use Html;

/**
 * Class PaymentStatusEnum
 *
 * @package App\Enums
 */
class PaymentStatusEnum
{
    const PENDING = 'pending';
    const PAID = 'paid';
    const FAILED = 'failed';
    const REFUNDED = 'refunded';
    const PROCESSING = 'processing';
    const CANCELLED = 'cancelled';
}