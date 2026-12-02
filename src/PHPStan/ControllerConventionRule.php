<?php declare(strict_types=1);

namespace LaraStrict\Conventions\PHPStan;

use Illuminate\Routing\Controller;
use LaraStrict\Conventions\Architecture\HttpNamespace;
use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use ReflectionMethod;

/**
 * @implements Rule<InClassNode>
 */
final readonly class ControllerConventionRule implements Rule
{
    use ApplicationNamespaceMatcher;

    public const array DefaultAllowedPrefixes = [
        'Append', 'Approve', 'Claim', 'Confirm', 'Create', 'Delete', 'Discard',
        'Get', 'Has', 'List', 'Login', 'Post', 'Put', 'Reject', 'Save', 'Send',
        'Set', 'Show', 'Start', 'Store', 'Update', 'Validate', 'Verify',
    ];

    /**
     * @var list<non-empty-string>
     */
    private array $allowedPrefixes;

    /**
     * @param list<string> $applicationNamespaces
     * @param list<non-empty-string> $allowedPrefixes
     * @param list<non-empty-string> $additionalPrefixes
     */
    public function __construct(
        private array $applicationNamespaces = ['App\\'],
        array $allowedPrefixes = self::DefaultAllowedPrefixes,
        private bool $enabled = true,
        array $additionalPrefixes = [],
    ) {
        $this->allowedPrefixes = array_values(array_unique([...$allowedPrefixes, ...$additionalPrefixes]));
    }

    public function getNodeType(): string
    {
        return InClassNode::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $declaration = $node->getOriginalNode();

        if ($this->enabled === false || ! $declaration instanceof Class_ || $declaration->isAbstract() || $declaration->isAnonymous()) {
            return [];
        }

        $class = $node->getClassReflection();
        $className = $class->getName();

        if ($this->matchingApplicationNamespacePrefix($className, $this->applicationNamespaces) === null) {
            return [];
        }

        $segments = explode('\\', $className);
        $shortName = array_pop($segments);
        $hasSuffix = str_ends_with($shortName, 'Controller');
        $isInHttpArea = HttpNamespace::isControllerNamespace($segments)
            && ($hasSuffix || $class->hasNativeMethod('__invoke'));

        if (in_array('Controllers', $segments, true) === false
            && $isInHttpArea === false
            && ! isset($class->getAncestors()[Controller::class])) {
            return [];
        }

        $errors = [];
        $line = $declaration->getStartLine();

        if ($hasSuffix === false) {
            $errors[] = RuleErrorBuilder::message(sprintf('Controller %s must end with "Controller".', $shortName))
                ->identifier('larastrict.naming.controllerSuffix')
                ->line($line)
                ->build();
        } elseif ($this->hasAllowedPrefix(substr($shortName, 0, -strlen('Controller'))) === false) {
            $errors[] = RuleErrorBuilder::message(sprintf(
                'Controller %s must start with an allowed operation prefix followed by a subject (%s).',
                $shortName,
                implode(', ', $this->allowedPrefixes),
            ))
                ->identifier('larastrict.naming.controllerPrefix')
                ->line($line)
                ->build();
        }

        $isInvokable = false;

        foreach ($class->getNativeReflection()->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            $methodName = strtolower($method->getName());

            if ($methodName === '__invoke' && $method->isStatic() === false) {
                $isInvokable = true;

                continue;
            }

            if ($methodName === '__construct'
                || $this->matchingApplicationNamespacePrefix($method->getDeclaringClass()->getName(), $this->applicationNamespaces) === null) {
                continue;
            }

            $errors[] = RuleErrorBuilder::message(sprintf(
                'Controller %s may expose only __invoke() as a public action. %s() is also public.',
                $shortName,
                $method->getName(),
            ))
                ->identifier('larastrict.architecture.controllerPublicApi')
                ->line($line)
                ->build();
        }

        if ($isInvokable === false) {
            $errors[] = RuleErrorBuilder::message(sprintf('Controller %s must expose a public instance __invoke() method.', $shortName))
                ->identifier('larastrict.architecture.controllerInvokeMethod')
                ->line($line)
                ->build();
        }

        return $errors;
    }

    private function hasAllowedPrefix(string $operation): bool
    {
        foreach ($this->allowedPrefixes as $prefix) {
            if (preg_match('/^' . preg_quote($prefix, '/') . '[A-Z0-9]/', $operation) === 1) {
                return true;
            }
        }

        return $this->allowedPrefixes === [];
    }
}
