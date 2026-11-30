<?php declare(strict_types=1);

namespace App\ControllerRules\Http\TenantApi;

final class GetOrdersController
{
    public function __invoke(): void
    {
    }
}

final class ApproveOrderController
{
    public function __invoke(): void
    {
    }
}

// A partial word must not match an operation prefix.

final class GetawayController
{
    public function __invoke(): void
    {
    }
}

// An operation alone still needs a subject.
final class GetController
{
    public function __invoke(): void
    {
    }
}

// An operation from Confirme also belongs to the default list.
final class SendOrderController
{
    public function __invoke(): void
    {
    }
}

final class ExportOrderController
{
    public function __invoke(): void
    {
    }
}
