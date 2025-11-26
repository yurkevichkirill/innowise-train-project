<?php

namespace App\Domain;

class ItemService implements ItemServiceInterface
{
    public function __construct(
        private readonly ItemRepositoryInterface $repository,
        private readonly UserContextInterface $userContext
    ){}

    public function getFeatureItems(): array
    {
        return array_map(fn($item) => $item->applyDiscountFor($this->userContext), $this->repository->getFeatureItems());
    }
}