<?php

require_once 'autoload.php';

//use App\DataAccess\CommerceContext;
//use App\DataAccess\ItemRepository;
//use App\Domain\ItemService;
//use App\UserInterface\HomeController;
//use App\UserInterface\UserContextAdapter;

$controller = new App\UserInterface\HomeController(
        new App\Domain\ItemService(
                new App\DataAccess\ItemRepository(
                        new App\DataAccess\CommerceContext()),
                new App\UserInterface\UserContextAdapter()));

$vm = $controller->index();

foreach($vm->items as $itemModel) {
    echo $itemModel->summaryText . "<br>";
}
//$routes = require __DIR__ . '/../src/routes.php';
//
//$router = new Router();
//
//$router->initializeControllers();
//
//echo "<pre>";
//var_dump($router->routes);
//echo "</pre>";

//$router->handler('http://localhost/', 'GET');
//$router->handler('http://localhost/users', 'GET');
//$router->handler('http://localhost/users/1', 'GET');
//echo "<pre>";
//$router->handler('http://localhost/users/1', 'GET');
//echo "</pre>";

