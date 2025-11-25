<?php

namespace App\Domain;

class ProductService implements IProductService
{
    private readonly IProductRepository $repository;
    private readonly IUserContext $userContext;
    public function __construct($repository, $userContext)
    {
        $this->repository = $repository;
        $this->userContext = $userContext;
    }

    public function getFeatureProducts(): array
    {
        return array_map(fn($product) => $product->applyDiscountFor($this->userContext), $this->repository->getFeatureProducts());
    }
}