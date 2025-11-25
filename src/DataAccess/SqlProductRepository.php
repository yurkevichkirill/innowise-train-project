<?php

namespace App\DataAccess;

use App\Domain\IProductRepository;

class SqlProductRepository implements IProductRepository
{
    private $context;
    public function __construct($context)
    {
        $this->context = $context;
    }
    public function getFeatureProducts(): array
    {
        return array_filter($this->context->products, fn($product) => $product->isFeatured);
    }
}