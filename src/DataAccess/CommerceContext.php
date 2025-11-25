<?php

namespace App\DataAccess;

use App\Domain\Product;

class CommerceContext
{
    public array $products = [];

    public function __construct()
    {
        $this->products = [
            $this->createProduct("Chocolate Paradise", 49.99, true),
            $this->createProduct("Asparagus Supreme", 89.90, true),
            $this->createProduct("Regular Apple", 5.50, false),
            $this->createProduct("Premium Steak", 199.90, true),
        ];
    }
    public function createProduct(string $name, float $unitPrice, bool $isFeatured): Product {
        $product = new Product();
        $product->name = $name;
        $product->unitPrice = $unitPrice;
        $product->isFeatured = $isFeatured;
        return $product;
    }
}