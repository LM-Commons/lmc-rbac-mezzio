<?php

declare(strict_types=1);

namespace Lmc\Rbac\Mezzio\Role;

use ArrayIterator;
use Laminas\Permissions\Rbac\RoleInterface;
use Override;
use RecursiveIterator;
use Traversable;

use function iterator_to_array;

/**
 * @extends ArrayIterator<array-key, RoleInterface>
 * @implements RecursiveIterator<array-key, RoleInterface>
 */
class RecursiveRoleIterator extends ArrayIterator implements RecursiveIterator
{
    /**
     * Override constructor to accept {@link Traversable} as well
     *
     * @param iterable<array-key, RoleInterface> $roles
     */
    public function __construct(iterable $roles)
    {
        if ($roles instanceof Traversable) {
            $roles = iterator_to_array($roles);
        }

        parent::__construct($roles);
    }

    /**
     * @psalm-capabilities read-props
     */
    #[Override]
    public function valid(): bool
    {
        return $this->current() instanceof RoleInterface;
    }

    #[Override]
    public function hasChildren(): bool
    {
        $current = $this->current();

        if (! $current instanceof RoleInterface) {
            return false;
        }
        return ! empty($current->getChildren());
    }

    #[Override]
    public function getChildren(): ?RecursiveRoleIterator
    {
        $current = $this->current();

        if (! $current instanceof RoleInterface) {
            return null;
        }
        return new RecursiveRoleIterator($current->getChildren());
    }
}
