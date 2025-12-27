<?php

namespace App\Enum\MediaUsage;

enum UsageTypeEnum: string
{
    case PRODUCT_THUMBNAIL = "product_thumbnail";
    case PRODUCT_IMAGES = "product_images";
    case PRODUCT_REVIEW = "product_review";
    case SHOP_LOGO = "shop_logo";
    case SHOP_REVIEW = "shop_review";
    case USER_PROFILE_PICTURE = "user_profile_picture";
    case USER_GALLERY = "user_gallery";
}
