<?php

namespace App\UserInterface;

readonly class FeatureProductsViewModel
{
    public function __construct(public array $products) {}
}