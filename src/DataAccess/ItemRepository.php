<?php

declare(strict_types=1);

namespace App\DataAccess;

use App\Domain\Item;
use App\Domain\ItemRepositoryInterface;

class ItemRepository implements ItemRepositoryInterface
{
    public function __construct(private readonly CommerceContext $context) {}
//    public function getFeatureItems(): array
//    {
//        return array_filter($this->context->items, fn($item) => $item->isFeatured);
//    }
    public function getFeatureItems(): array {
        $stmt = $this->context->getConnection()->prepare("
            SELECT * FROM items WHERE isFeatured = true
        ");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_CLASS, Item::class);
    }
}
