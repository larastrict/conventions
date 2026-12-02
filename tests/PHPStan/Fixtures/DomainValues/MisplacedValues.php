<?php declare(strict_types=1);

namespace App\Orders\Services;

enum EnumOrderStatus
{
    case Pending;
}

enum OrderStatuses: string
{
    case Pending = 'pending';
}

final class OrderConstant
{
    public const string DefaultCurrency = 'CZK';
}

final class OrderHeader
{
    public const string OrderId = 'X-Order-Id';
}

final class Order extends \Illuminate\Database\Eloquent\Model
{
    public const string AttributeReference = 'reference';
}

final class OrderRequest extends \Illuminate\Foundation\Http\FormRequest
{
    public const string KeyReference = 'reference';
}

namespace App\Orders\Http\Payments\Enums;

enum PaymentStatus
{
    case Pending;
}

namespace App\Orders\Shipping\Models\Tracking\Constants;

final class TrackingHeaders
{
    public const string TrackingId = 'X-Tracking-Id';
}

namespace App\Orders\Enums\Shipping;

enum ShippingStatus
{
    case Pending;
}

namespace App\Enums;

enum GlobalStatus
{
    case Pending;
}

namespace App\Orders\Capabilities\Tracking;

enum TrackingStatus
{
    case Pending;
}

namespace App\Orders\Capabilities\Enums;

enum CapabilityStatus
{
    case Pending;
}

namespace App\Orders\Capabilities\Tracking\Models\Enums;

enum ModelStatus
{
    case Pending;
}
