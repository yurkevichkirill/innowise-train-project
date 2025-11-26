<?php

namespace App\UserInterface;

use App\Domain\UserContextInterface;
use App\Domain\Role;

class UserContextInterfaceAdapter implements UserContextInterface
{
    //заглушка
    private Role $role = Role::PreferredCustomer;
    public function isInRole(): bool
    {
        return $this->role === Role::PreferredCustomer;
    }
}