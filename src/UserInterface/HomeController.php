<?php

declare(strict_types=1);

namespace App\UserInterface;

use App\Domain\ItemServiceInterface;

class HomeController
{
    public function __construct(private ItemServiceInterface $itemService){}

    public function index(): FeatureItemsViewModel
    {
        $items = $this->itemService->getFeatureItems();

        return new FeatureItemsViewModel(array_map(
            fn($item) => new ItemViewModel($item->name,
                $item->unitPrice
            ),
                $items)
        );
    }
}
