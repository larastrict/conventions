<?php declare(strict_types=1);

namespace LaraStrict\Conventions\Architecture;

final class CapabilityNamespace
{
    public const array RoleFolders = [
        'Actions', 'Builders', 'Capabilities', 'Commands', 'Config', 'Constants',
        'Contracts', 'Controllers', 'Entities', 'Enum', 'Enums', 'Events',
        'Exceptions', 'Factories', 'Helpers', 'Http', 'Interfaces', 'Jobs',
        'Listeners', 'Managers', 'Middleware', 'Middlewares', 'Models', 'Policies',
        'Providers', 'Queries', 'Requests', 'Resolvers', 'Resources', 'Scopes',
        'Services', 'Transformers', 'routes',
    ];

    /**
     * @param list<string> $segments Namespace segments without the class name.
     */
    public static function contains(array $segments): bool
    {
        $index = array_search('Capabilities', $segments, true);

        return $index !== false && $index > 0 && isset($segments[$index + 1]);
    }

    /**
     * @param list<string> $segments Namespace segments without the class name.
     */
    public static function hasRoleFolder(array $segments): bool
    {
        $index = array_search('Capabilities', $segments, true);

        if ($index === false) {
            return false;
        }

        unset($segments[$index]);

        return array_intersect($segments, self::RoleFolders) !== [];
    }

    /**
     * @param list<string> $segments Namespace segments without the class name.
     */
    public static function componentRole(array $segments, string $shortName): ?string
    {
        if (self::contains($segments) === false) {
            return null;
        }

        foreach ([
            'Contract' => 'Contracts',
            'Interface' => 'Interfaces',
            'Service' => 'Services',
            'Action' => 'Actions',
            'Query' => 'Queries',
            'Factory' => 'Factories',
            'Builder' => 'Builders',
            'Transformer' => 'Transformers',
            'Controller' => 'Controllers',
            'Manager' => 'Managers',
            'Resolver' => 'Resolvers',
            'Policy' => 'Policies',
            'Middleware' => 'Middleware',
            'Listener' => 'Listeners',
        ] as $suffix => $role) {
            if (str_ends_with($shortName, $suffix)) {
                return $role;
            }
        }

        return null;
    }
}
