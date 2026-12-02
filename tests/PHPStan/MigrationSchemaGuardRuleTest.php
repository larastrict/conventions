<?php declare(strict_types=1);

namespace LaraStrict\ConventionsTests\PHPStan;

use LaraStrict\Conventions\PHPStan\MigrationSchemaGuardRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<MigrationSchemaGuardRule>
 */
final class MigrationSchemaGuardRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new MigrationSchemaGuardRule();
    }

    public function testSchemaChecksInAnonymousMigrationsAreReported(): void
    {
        $this->analyse([__DIR__ . '/Fixtures/Migrations/GuardedSchemaMigration.php'], [
            [$this->message('hasColumn'), 11],
            [$this->message('whenTableDoesntHaveColumn'), 16],
            [$this->message('hasIndex'), 23],
            [$this->message('hasTable'), 24],
        ]);
    }

    public function testDirectChangesAndUnrelatedCallsAreAllowed(): void
    {
        $this->analyse([__DIR__ . '/Fixtures/Migrations/DirectSchemaMigration.php'], []);
    }

    private function message(string $method): string
    {
        return sprintf(
            'Schema check %s() in a migration depends on the current database state. Use the schema established by earlier migrations. Roll back an undeployed local migration before editing it.',
            $method,
        );
    }
}
