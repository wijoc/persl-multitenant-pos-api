<?php

namespace App\Enum\Order;

enum PaymentMethodTypeEnum: string
{
    case CASH = "cash";
    case NON_CASH = "non-cash";
    case INVOICE = "invoice";
    case PAYMENT_GATEWAY = "payment-gateway";
}
