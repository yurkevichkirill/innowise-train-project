<?php

namespace App\Domain;

class DiscountedProduct
{
    public string $name;
    public float $unitPrice;

    public function __construct(string $name, float $unitPrice)
    {
        $this->name = $name;
        $this->unitPrice = $unitPrice;
    }
}