<?php

declare(strict_types=1);

namespace App;

class Container implements ContainerInterface
{
    private array $objects = [];
    public function __construct()
    {
        $this->objects = [
            DataAccess\CommerceContext::class => fn() => new DataAccess\CommerceContext(),
            UserInterface\UserContextInterfaceAdapter::class => fn() => new UserInterface\UserContextInterfaceAdapter(),
            DataAccess\ItemRepository::class => fn() => new DataAccess\ItemRepository($this->get(DataAccess\CommerceContext::class)),
            Domain\ItemService::class => fn() => new Domain\ItemService($this->get(DataAccess\ItemRepository::class), $this->get(UserInterface\UserContextInterfaceAdapter::class)),
            UserInterface\HomeController::class => fn() => new UserInterface\HomeController($this->get(Domain\ItemService::class))
        ];
    }
    public function has(string $id): bool
    {
        return isset($this->objects[$id]);
    }
    public function get(string $id): mixed
    {
        return $this->objects[$id]();
    }
}
