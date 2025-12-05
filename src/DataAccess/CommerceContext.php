<?php

declare(strict_types=1);

namespace App\DataAccess;

use App\Domain\Item;

class CommerceContext
{
    //public array $items = [];

    public function __construct(
        private \PDO $pdo
    ){}


//    {
//        $this->items = [
//            $this->createItem("Video Card Nvidia 1050TI", 499.99, true),
//            $this->createItem("Processor Intel core I9", 809.90, true),
//            $this->createItem("RAM Kingston 16gb", 56.50, false),
//            $this->createItem("Motherboard ASUS", 248.90, true),
//        ];
//    }
//    public function createItem(string $name, float $unitPrice, bool $isFeatured): Item {
//        $item = new Item();
//        $item->name = $name;
//        $item->unitPrice = $unitPrice;
//        $item->isFeatured = $isFeatured;
//        return $item;
//    }
    public function getProducts(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM items");
        return $stmt->fetchAll(\PDO::FETCH_CLASS, Item::class);
    }

    public function getConnection()
    {
        return $this->pdo;
    }
}
