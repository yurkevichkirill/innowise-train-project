<?php

namespace App;

interface ContainerInterface
{
    public function has(string $id);

    public function get(string $id);
}