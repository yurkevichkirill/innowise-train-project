<?php

namespace App\Domain;

interface UserContextInterface
{
    public function isInRole();
}