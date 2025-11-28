<?php

declare(strict_types=1);

namespace App\Domain;

class Item
{
    public string $name;
    public float $unitPrice;
    public bool $isFeatured;

    public function applyDiscountFor($user): DiscountedItem
    {
        $preferred = $user->isInRole();
        $discount = $preferred ? 0.9 : 1;
        return new DiscountedItem($this->name, $this->unitPrice * $discount);
    }
}
