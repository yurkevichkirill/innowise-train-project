<?php

require_once 'autoload.php';

//use App\DataAccess\CommerceContext;
//use App\DataAccess\SqlProductRepository;
//use App\Domain\ProductService;
//use App\UserInterface\HomeController;
//use App\UserInterface\UserContextAdapter;

$controller = new App\UserInterface\HomeController(
        new App\Domain\ProductService(
                new App\DataAccess\SqlProductRepository(
                        new App\DataAccess\CommerceContext()),
                new App\UserInterface\UserContextAdapter()));

$vm = $controller->index();

foreach($vm->products as $productModel) {
    echo $productModel->summaryText . "<br>";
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

