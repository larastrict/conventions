<?php declare(strict_types=1);

namespace LaraStrict\ConventionsTests\PHPStan;

use LaraStrict\Conventions\PHPStan\ControllerConventionRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<ControllerConventionRule>
 */
final class ControllerConventionRuleTest extends RuleTestCase
{
    /**
     * @var list<non-empty-string>|null
     */
    private ?array $allowedPrefixes = null;

    /**
     * @var list<non-empty-string>
     */
    private array $additionalPrefixes = [];

    protected function getRule(): Rule
    {
        return $this->allowedPrefixes === null
            ? new ControllerConventionRule(additionalPrefixes: $this->additionalPrefixes)
            : new ControllerConventionRule(allowedPrefixes: $this->allowedPrefixes, additionalPrefixes: $this->additionalPrefixes);
    }

    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/controllers.neon'];
    }

    public function testConcreteControllersExposeOnePublicInstanceAction(): void
    {
        $this->analyse([__DIR__ . '/Fixtures/Controllers/PublicActions.php'], [
            ['Controller SaveOrder must end with "Controller".', 14],
            ['Controller UpdateOrderController must expose a public instance __invoke() method.', 37],
            ['Controller UpdateOrderController may expose only __invoke() as a public action. update() is also public.', 37],
            ['Controller DeleteOrderController may expose only __invoke() as a public action. inheritedHelper() is also public.', 57],
            ['Controller DeleteOrderController may expose only __invoke() as a public action. traitHelper() is also public.', 57],
            ['Controller ExportOrder must end with "Controller".', 68],
            ['Controller ImportOrder must end with "Controller".', 86],
        ]);
    }

    public function testDefaultPrefixesRequireARecognizedOperationAndSubject(): void
    {
        $prefixes = implode(', ', ControllerConventionRule::DefaultAllowedPrefixes);

        $this->analyse([__DIR__ . '/Fixtures/Controllers/OperationNames.php'], [
            ['Controller GetawayController must start with an allowed operation prefix followed by a subject (' . $prefixes . ').', 21],
            ['Controller GetController must start with an allowed operation prefix followed by a subject (' . $prefixes . ').', 29],
            ['Controller ExportOrderController must start with an allowed operation prefix followed by a subject (' . $prefixes . ').', 44],
        ]);
    }

    public function testEmptyPrefixListDisablesPrefixCheck(): void
    {
        $this->allowedPrefixes = [];

        $this->analyse([__DIR__ . '/Fixtures/Controllers/OperationNames.php'], []);
    }

    public function testConfiguredPrefixesMustBeFollowedByASubject(): void
    {
        $this->allowedPrefixes = ['Get', 'Approve'];

        $this->analyse([__DIR__ . '/Fixtures/Controllers/OperationNames.php'], [
            ['Controller GetawayController must start with an allowed operation prefix followed by a subject (Get, Approve).', 21],
            ['Controller GetController must start with an allowed operation prefix followed by a subject (Get, Approve).', 29],
            ['Controller SendOrderController must start with an allowed operation prefix followed by a subject (Get, Approve).', 37],
            ['Controller ExportOrderController must start with an allowed operation prefix followed by a subject (Get, Approve).', 44],
        ]);
    }

    public function testAdditionalPrefixesCanExtendTheDefaultList(): void
    {
        $this->additionalPrefixes = ['Get', 'Export'];
        $prefixes = implode(', ', [...ControllerConventionRule::DefaultAllowedPrefixes, 'Export']);

        $this->analyse([__DIR__ . '/Fixtures/Controllers/OperationNames.php'], [
            ['Controller GetawayController must start with an allowed operation prefix followed by a subject (' . $prefixes . ').', 21],
            ['Controller GetController must start with an allowed operation prefix followed by a subject (' . $prefixes . ').', 29],
        ]);
    }

    public function testAdditionalPrefixesCanExtendAReplacementList(): void
    {
        $this->allowedPrefixes = ['Get', 'Approve'];
        $this->additionalPrefixes = ['Send', 'Export'];

        $this->analyse([__DIR__ . '/Fixtures/Controllers/OperationNames.php'], [
            ['Controller GetawayController must start with an allowed operation prefix followed by a subject (Get, Approve, Send, Export).', 21],
            ['Controller GetController must start with an allowed operation prefix followed by a subject (Get, Approve, Send, Export).', 29],
        ]);
    }
}
