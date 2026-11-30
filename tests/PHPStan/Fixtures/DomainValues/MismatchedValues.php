<?php declare(strict_types=1);

namespace App\Orders\Enums;

enum OrderPriority
{
    case Normal;
}

namespace App\Orders\Constants;

final class OrderOptions
{
    public const int MaxItems = 10;
}
