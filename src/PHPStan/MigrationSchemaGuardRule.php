<?php declare(strict_types=1);

namespace LaraStrict\Conventions\PHPStan;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Facades\Schema;
use PhpParser\Node;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\ObjectType;

/**
 * @implements Rule<CallLike>
 */
final readonly class MigrationSchemaGuardRule implements Rule
{
    private const array SchemaChecks = [
        'hastable',
        'hasview',
        'hascolumn',
        'hascolumns',
        'hasindex',
        'hasforeignkey',
        'whentablehascolumn',
        'whentabledoesnthavecolumn',
        'whentablehasindex',
        'whentabledoesnthaveindex',
    ];

    public function __construct(
        private bool $enabled = true,
    ) {}

    public function getNodeType(): string
    {
        return CallLike::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        if ($this->enabled === false
            || (! $node instanceof MethodCall && ! $node instanceof StaticCall)
            || ! $node->name instanceof Identifier
            || in_array(strtolower($node->name->toString()), self::SchemaChecks, true) === false
            || $scope->getClassReflection()?->is(Migration::class) !== true) {
            return [];
        }

        if ($node instanceof StaticCall) {
            $isSchemaCall = $node->class instanceof Name
                && (new ObjectType(Schema::class))->isSuperTypeOf(new ObjectType($scope->resolveName($node->class)))->yes();
        } else {
            $isSchemaCall = (new ObjectType(Builder::class))->isSuperTypeOf($scope->getType($node->var))->yes();
        }

        if ($isSchemaCall === false) {
            return [];
        }

        return [RuleErrorBuilder::message(sprintf(
            'Schema check %s() in a migration depends on the current database state. Use the schema established by earlier migrations. Roll back an undeployed local migration before editing it.',
            $node->name->toString(),
        ))
            ->identifier('larastrict.migrations.schemaGuard')
            ->build()];
    }
}
