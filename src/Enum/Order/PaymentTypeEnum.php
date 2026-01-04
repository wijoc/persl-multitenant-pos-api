<?php

namespace App\Enum\Order;

enum PaymentTypeEnum: string
{
    case INBOUND = "inbound";
    case OUTBOUND = "outbound";
}
