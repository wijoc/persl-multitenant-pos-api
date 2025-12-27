<?php

namespace App\Enum\Order;

enum PaymentStatusEnum: string
{
    case UNPAID = "unpaid";
    case PAID = "paid";
    case PARTIALLY_PAID = "partially-paid";
    case REFUNDED = "refunded";
    case PARTIALLY_REFUNDED = "partially-refunded";
}
