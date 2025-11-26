<?php

namespace App\Domain;

interface ItemRepositoryInterface
{
    public function getFeatureItems(): array;
}