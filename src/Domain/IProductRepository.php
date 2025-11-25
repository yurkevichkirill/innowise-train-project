<?php

namespace App\Domain;

interface IProductRepository
{
    public function getFeatureProducts(): array;
}