<?php

namespace App\UserInterface;


use App\Domain\IProductService;

class HomeController
{
    public function __construct(private IProductService $productService){}

    public function index(): FeatureProductsViewModel
    {
        $products = $this->productService->getFeatureProducts();

        return new FeatureProductsViewModel(array_map(
            fn($product) => new ProductViewModel($product->name,
                $product->unitPrice
            ),
            $products)
        );
    }
}
