<?php

namespace App\Domain;

class ProductService implements IProductService
{
    public function __construct(
        private readonly IProductRepository $repository,
        private readonly IUserContext $userContext
    ){}

    public function getFeatureProducts(): array
    {
        return array_map(fn($product) => $product->applyDiscountFor($this->userContext), $this->repository->getFeatureProducts());
    }
}