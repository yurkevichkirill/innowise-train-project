<?php

declare(strict_types=1);

namespace App\Domain;

class DiscountedItem
{
    public function __construct(
        public string $name,
        public float $unitPrice
    ) {}
}
