<?php declare(strict_types=1);

namespace LaraStrict\ConventionsTests\PHPStan;

use LaraStrict\Conventions\PHPStan\DomainValuePlacementRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<DomainValuePlacementRule>
 */
final class DomainValuePlacementRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new DomainValuePlacementRule();
    }

    public function testDomainEnumsAndSharedConstants(): void
    {
        $this->analyse([
            __DIR__ . '/Fixtures/DomainValues/Orders/Enums/OrderStatus.php',
            __DIR__ . '/Fixtures/DomainValues/Orders/Constants/OrderHeaders.php',
            __DIR__ . '/Fixtures/DomainValues/Orders/Returns/Enums/ReturnStatus.php',
            __DIR__ . '/Fixtures/DomainValues/Orders/Returns/Inspections/Constants/InspectionHeaders.php',
        ], []);
    }

    public function testCapabilitiesCannotOwnEnumAndConstantFolders(): void
    {
        $this->analyse([
            __DIR__ . '/Fixtures/DomainValues/Orders/Capabilities/Tracking/Constants/TrackingHeaders.php',
            __DIR__ . '/Fixtures/DomainValues/Orders/Capabilities/Tracking/Enums/TrackingStatus.php',
        ], [
            ['Shared constant class TrackingHeaders must be placed directly in the Constants folder of a domain or subdomain.', 5],
            ['Enum TrackingStatus must be placed directly in the Enums folder of a domain or subdomain.', 5],
        ]);
    }

    public function testMisplacedAndIncorrectlyNamedDeclarations(): void
    {
        $this->analyse([__DIR__ . '/Fixtures/DomainValues/MisplacedValues.php'], [
            ['Enum EnumOrderStatus must omit the "Enum" prefix and suffix.', 5],
            ['Enum EnumOrderStatus must be placed directly in the Enums folder of a domain or subdomain.', 5],
            ['Enum OrderStatuses must be placed directly in the Enums folder of a domain or subdomain.', 10],
            ['Enum OrderStatuses must have a singular name.', 10],
            ['Shared constant class OrderConstant must omit the "Constant" prefix and suffix.', 15],
            ['Shared constant class OrderConstant must be placed directly in the Constants folder of a domain or subdomain.', 15],
            ['Shared constant class OrderHeader must be placed directly in the Constants folder of a domain or subdomain.', 20],
            ['Shared constant class OrderHeader must have a plural name.', 20],
            ['Enum PaymentStatus must be placed directly in the Enums folder of a domain or subdomain.', 37],
            ['Shared constant class TrackingHeaders must be placed directly in the Constants folder of a domain or subdomain.', 44],
            ['Enum ShippingStatus must be placed directly in the Enums folder of a domain or subdomain.', 51],
            ['Enum GlobalStatus must be placed directly in the Enums folder of a domain or subdomain.', 58],
            ['Enum TrackingStatus must be placed directly in the Enums folder of a domain or subdomain.', 65],
            ['Enum CapabilityStatus must be placed directly in the Enums folder of a domain or subdomain.', 72],
            ['Enum ModelStatus must be placed directly in the Enums folder of a domain or subdomain.', 79],
        ]);
    }

    public function testFileMustMatchTheNamespaceAndName(): void
    {
        $this->analyse([__DIR__ . '/Fixtures/DomainValues/MismatchedValues.php'], [
            ['Enum OrderPriority must be declared in Orders/Enums/OrderPriority.php.', 5],
            ['Shared constant class OrderOptions must be declared in Orders/Constants/OrderOptions.php.', 12],
        ]);
    }
}
