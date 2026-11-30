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
        ], []);
    }

    public function testMisplacedAndIncorrectlyNamedDeclarations(): void
    {
        $this->analyse([__DIR__ . '/Fixtures/DomainValues/MisplacedValues.php'], [
            ['Enum EnumOrderStatus must omit the "Enum" prefix and suffix.', 5],
            ['Enum EnumOrderStatus must be placed directly in {Domain}/Enums.', 5],
            ['Enum OrderStatuses must be placed directly in {Domain}/Enums.', 10],
            ['Enum OrderStatuses must have a singular name.', 10],
            ['Shared constant class OrderConstant must omit the "Constant" prefix and suffix.', 15],
            ['Shared constant class OrderConstant must be placed directly in {Domain}/Constants.', 15],
            ['Shared constant class OrderHeader must be placed directly in {Domain}/Constants.', 20],
            ['Shared constant class OrderHeader must have a plural name.', 20],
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
