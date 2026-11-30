<?php declare(strict_types=1);

namespace LaraStrict\Conventions\PHPStan;

use Illuminate\Support\Str;
use PhpParser\Node;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassConst;
use PhpParser\Node\Stmt\ClassLike;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Enum_;
use PhpParser\Node\Stmt\Nop;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<ClassLike>
 */
final readonly class DomainValuePlacementRule implements Rule
{
    use ApplicationNamespaceMatcher;

    private const array RoleFolders = [
        'Actions', 'Builders', 'Capabilities', 'Commands', 'Config', 'Constants',
        'Contracts', 'Controllers', 'Entities', 'Enum', 'Enums', 'Events',
        'Exceptions', 'Factories', 'Helpers', 'Http', 'Interfaces', 'Jobs',
        'Listeners', 'Managers', 'Middleware', 'Middlewares', 'Models', 'Policies',
        'Providers', 'Queries', 'Requests', 'Resolvers', 'Resources', 'Scopes',
        'Services', 'Transformers', 'routes',
    ];

    /**
     * @param list<string> $applicationNamespaces
     */
    public function __construct(
        private array $applicationNamespaces = ['App\\'],
        private bool $enabled = true,
    ) {
    }

    public function getNodeType(): string
    {
        return ClassLike::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        if ($this->enabled === false || $node->name === null || $node->namespacedName === null) {
            return [];
        }

        $className = $node->namespacedName->toString();
        $prefix = $this->matchingApplicationNamespacePrefix($className, $this->applicationNamespaces);

        if ($prefix === null) {
            return [];
        }

        $segments = explode('\\', substr($className, strlen($prefix)));
        $shortName = $node->name->toString();
        array_pop($segments);

        $isEnum = $node instanceof Enum_;

        $isSharedConstantClass = $node instanceof Class_
            && ($this->isConstantHolder($node) || in_array('Constants', $segments, true));

        if ($isEnum === false && $isSharedConstantClass === false) {
            return [];
        }

        $folder = $isEnum ? 'Enums' : 'Constants';
        $label = $isEnum ? 'Enum' : 'Shared constant class';
        $affix = $isEnum ? 'Enum' : 'Constant';
        $errors = [];

        $domainSegments = array_slice($segments, 0, -1);

        if ($domainSegments === [] || end($segments) !== $folder || array_intersect($domainSegments, self::RoleFolders) !== []) {
            $errors[] = RuleErrorBuilder::message(sprintf('%s %s must be placed directly in the %s folder of a domain or subdomain.', $label, $shortName, $folder))
                ->identifier('larastrict.naming.domainValuePlacement')
                ->build();
        } elseif (str_ends_with(str_replace('\\', '/', $scope->getFile()), '/' . implode('/', $segments) . '/' . $shortName . '.php') === false) {
            $errors[] = RuleErrorBuilder::message(sprintf('%s %s must be declared in %s/%s.php.', $label, $shortName, implode('/', $segments), $shortName))
                ->identifier('larastrict.naming.domainValuePath')
                ->build();
        }

        if (preg_match('/^' . $affix . 's?(?=[A-Z0-9_]|$)|' . $affix . 's?$/', $shortName) === 1) {
            $errors[] = RuleErrorBuilder::message(sprintf('%s %s must omit the "%s" prefix and suffix.', $label, $shortName, $affix))
                ->identifier('larastrict.naming.domainValueAffix')
                ->build();
        } else {
            $singularName = Str::singular($shortName);

            if ($isEnum ? $singularName !== $shortName : $singularName === $shortName) {
                $errors[] = RuleErrorBuilder::message(sprintf('%s %s must have a %s name.', $label, $shortName, $isEnum ? 'singular' : 'plural'))
                    ->identifier('larastrict.naming.domainValueNumber')
                    ->build();
            }
        }

        return $errors;
    }

    private function isConstantHolder(Class_ $node): bool
    {
        if ($node->extends instanceof Name || $node->implements !== []) {
            return false;
        }

        $hasPublicConstant = false;

        foreach ($node->stmts as $member) {
            if ($member instanceof ClassConst) {
                $hasPublicConstant = $hasPublicConstant || $member->isPublic();

                continue;
            }

            if ($member instanceof Nop || ($member instanceof ClassMethod
                && $member->isPrivate()
                && strtolower($member->name->toString()) === '__construct'
                && $member->params === [])) {
                continue;
            }

            return false;
        }

        return $hasPublicConstant;
    }
}
