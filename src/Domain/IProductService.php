<?php

namespace App\Domain;

interface IProductService
{
    public function getFeatureProducts(): array;
}