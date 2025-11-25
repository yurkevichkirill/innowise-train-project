<?php

namespace App\Domain;

class Product
{
    public string $name;
    public float $unitPrice;
    public bool $isFeatured;

    public function applyDiscountFor($user): DiscountedProduct
    {
        $preferred = $user->isInRole();
        $discount = $preferred ? 0.95 : 1;
        return new DiscountedProduct($this->name, $this->unitPrice * $discount);
    }
}