<?php

namespace App\Domain;

class ItemService implements IItemService
{
    public function __construct(
        private readonly IItemRepository $repository,
        private readonly IUserContext    $userContext
    ){}

    public function getFeatureItems(): array
    {
        return array_map(fn($item) => $item->applyDiscountFor($this->userContext), $this->repository->getFeatureItems());
    }
}