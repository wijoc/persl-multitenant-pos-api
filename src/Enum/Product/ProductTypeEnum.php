<?php

namespace App\Enum\Product;

enum ProductTypeEnum: string
{
    case SIMPLE = "simple";
    case VARIANT = "variant";
    case BUNDLE = "bundle";
}
