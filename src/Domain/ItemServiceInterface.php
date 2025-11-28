<?php

declare(strict_types=1);

namespace App\Domain;

interface ItemServiceInterface
{
    public function getFeatureItems(): array;
}
