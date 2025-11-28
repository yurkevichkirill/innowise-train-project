<?php

declare(strict_types=1);

namespace App\Domain;

enum Role
{
    case PreferredCustomer;
    case DefaultCustomer;
}
