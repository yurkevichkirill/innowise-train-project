<?php

namespace App\UserInterface;


use App\Domain\IItemService;

class HomeController
{
    public function __construct(private IItemService $itemService){}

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
