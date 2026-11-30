<?php declare(strict_types=1);

namespace LaraStrict\Conventions\PHPStan;

use PhpParser\Node;
use PHPStan\Analyser\Error;
use PHPStan\Analyser\IgnoreErrorExtension;
use PHPStan\Analyser\Scope;

final readonly class LegacyExclusion implements IgnoreErrorExtension
{
    /**
     * @param list<non-empty-string> $excludedNamespaces
     * @param list<non-empty-string> $excludedPaths
     */
    public function __construct(
        private array $excludedNamespaces = [],
        private array $excludedPaths = [],
    ) {}

    public function shouldIgnore(Error $error, Node $node, Scope $scope): bool
    {
        $identifier = $error->getIdentifier();

        if ($identifier === null || (str_starts_with($identifier, 'larastrict.') === false && $identifier !== 'larstrict.usableInContainer')) {
            return false;
        }

        if ($this->excludedNamespaces !== [] && $this->matchesNamespace($scope->getNamespace())) {
            return true;
        }

        if ($this->excludedPaths !== []) {
            $file = str_replace('\\', '/', $error->getTraitFilePath() ?? $error->getFilePath());

            foreach ($this->excludedPaths as $excludedPath) {
                $path = rtrim(str_replace('\\', '/', $excludedPath), '/');

                if ($path !== '' && ($file === $path || str_starts_with($file, $path . '/'))) {
                    return true;
                }
            }
        }

        return false;
    }

    private function matchesNamespace(?string $namespace): bool
    {
        if ($namespace === null) {
            return false;
        }

        $namespace = strtolower($namespace) . '\\';

        foreach ($this->excludedNamespaces as $excludedNamespace) {
            $prefix = strtolower(trim($excludedNamespace, '\\')) . '\\';

            if (str_starts_with($namespace, $prefix)) {
                return true;
            }
        }

        return false;
    }
}
