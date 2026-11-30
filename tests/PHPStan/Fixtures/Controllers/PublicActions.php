<?php declare(strict_types=1);

namespace App\ControllerRules\Http\Controllers;

use Illuminate\Routing\Controller;

abstract class BaseController extends Controller
{
    public function inheritedHelper(): void
    {
    }
}

final class SaveOrder extends Controller
{
    public function __invoke(): void
    {
    }
}

final class GetOrderController extends Controller
{
    public function __construct()
    {
    }

    public function __invoke(): void
    {
        $this->helper();
    }

    private function helper(): void
    {
    }
}

final class UpdateOrderController
{
    public function update(): void
    {
    }

    protected function prepare(): void
    {
    }
}

namespace App\ControllerRules\Http\TenantApi\RemoveOrder;

trait OrderHelpers
{
    public function traitHelper(): void
    {
    }
}

final class DeleteOrderController extends \App\ControllerRules\Http\Controllers\BaseController
{
    use OrderHelpers;

    public function __invoke(): void
    {
    }
}

namespace App\ControllerRules\Http;

final class ExportOrder extends \Illuminate\Routing\Controller
{
    public function __invoke(): void
    {
    }
}

namespace App\ControllerRules\Services;

final class OrderTransformer
{
    public function __invoke(): void
    {
    }
}

namespace App\ControllerRules\Http\TenantApi;

final class ImportOrder
{
    public function __invoke(): void
    {
    }
}
