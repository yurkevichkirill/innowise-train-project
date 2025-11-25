<?php

namespace App\DataAccess;

use App\Domain\IItemRepository;

class ItemRepository implements IItemRepository
{
    public function __construct(private readonly CommerceContext $context) {}
    public function getFeatureItems(): array
    {
        return array_filter($this->context->items, fn($item) => $item->isFeatured);
    }
}