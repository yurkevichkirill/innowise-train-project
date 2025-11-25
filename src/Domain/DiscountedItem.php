<?php

namespace App\Domain;

class DiscountedItem
{
    public function __construct(
        public string $name,
        public float $unitPrice
    ) {}
}