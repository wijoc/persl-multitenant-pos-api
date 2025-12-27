<?php

namespace App\Enum\MediaUsage;

enum ResourceTypeEnum: string
{
    case USER = "user";
    case SHOP = "shop";
    case PRODUCT = "product";
    case REVIEW = "review";
    case INVOICE = "invoice";
    case PAYMENT = "payment";
}
