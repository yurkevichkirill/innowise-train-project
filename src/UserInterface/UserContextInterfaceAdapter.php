<?php

declare(strict_types=1);

namespace App\UserInterface;

use App\Domain\UserContextInterface;
use App\Domain\Role;

class UserContextInterfaceAdapter implements UserContextInterface
{
    private Role $role = Role::DefaultCustomer;
    public function isInRole(): bool
    {
        return $this->role === Role::PreferredCustomer;
    }
}
