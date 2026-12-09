<?php

declare(strict_types=1);

namespace Lmc\Rbac\Mezzio\Role;

use Laminas\Permissions\Rbac\RoleInterface;
use Override;
use RecursiveIteratorIterator;
use Traversable;

/**
 * Create a {@link RecursiveRoleIterator} and wrap it into a {@link RecursiveIteratorIterator}
 */
class RecursiveRoleIteratorStrategy implements TraversalStrategyInterface
{
    /**
     * @param iterable<array-key, RoleInterface> $roles
     * @return RecursiveIteratorIterator
     */
    #[Override]
    public function getRolesIterator(iterable $roles): Traversable
    {
        return new RecursiveIteratorIterator(
            new RecursiveRoleIterator($roles),
            RecursiveIteratorIterator::SELF_FIRST
        );
    }
}
