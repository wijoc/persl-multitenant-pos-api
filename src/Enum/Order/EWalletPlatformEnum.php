<?php

namespace App\Enum\Order;

enum EWalletPlatformEnum: string
{
    case GOPAY = "gopay";
    case OVO = "ovo";
    case DANA = "dana";
    case OTHER = "other";
}
