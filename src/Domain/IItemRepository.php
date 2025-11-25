<?php

namespace App\Domain;

interface IItemRepository
{
    public function getFeatureItems(): array;
}