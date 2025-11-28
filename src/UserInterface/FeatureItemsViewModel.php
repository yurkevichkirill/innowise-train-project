<?php

declare(strict_types=1);

namespace App\UserInterface;

readonly class FeatureItemsViewModel
{
    public function __construct(public array $items) {}
}
