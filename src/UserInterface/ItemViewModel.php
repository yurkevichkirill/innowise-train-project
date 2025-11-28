<?php

declare(strict_types=1);

namespace App\UserInterface;

class ItemViewModel
{
    public string $summaryText;
    public function __construct($name, $unitPrice)
    {
        $price = number_format($unitPrice, 2, '.', '');
        $this->summaryText = "$name - $price";
    }
}
