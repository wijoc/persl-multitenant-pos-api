<?php

namespace App\Enum\Order;

enum OrderStatusEnum: string
{
    case PENDING = "pending";
    case PROCESSING = "processing";
    case ON_HOLD = "on-hold";
    case COMPLETED = "completed";
    case REFUNDED = "refunded";
    case CANCELLED = "cancelled";
}
