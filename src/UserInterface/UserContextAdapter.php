<?php

namespace App\UserInterface;

use App\Domain\IUserContext;
use App\Domain\Role;

class UserContextAdapter implements IUserContext
{
    //заглушка
    private Role $role = Role::PreferredCustomer;
    public function isInRole(): bool
    {
        return $this->role === Role::PreferredCustomer;
    }
}