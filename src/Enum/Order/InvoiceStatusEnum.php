<?php

namespace App\Enum\Order;

enum InvoiceStatusEnum: string
{
    case UNPAID = "unpaid";
    case PAID = "paid";
    case PARTIALLY_PAID = "partially_paid";
    case DUE = "due";
    case CANCELED = "canceled";
}
