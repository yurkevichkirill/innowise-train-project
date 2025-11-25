<?php

namespace App\UserInterface;

readonly class FeatureProductsViewModel
{
    public array $products;

    public function __construct($products)
    {
        $this->products = $products;
    }
}