<?php

namespace App\DataAccess;

use App\Domain\IProductRepository;

class ProductRepository implements IProductRepository
{
    public function __construct(private readonly CommerceContext $context) {}
    public function getFeatureProducts(): array
    {
        return array_filter($this->context->products, fn($product) => $product->isFeatured);
    }
}