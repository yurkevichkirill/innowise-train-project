<?php

require_once 'autoload.php';

//use App\DataAccess\CommerceContext;
//use App\DataAccess\ItemRepository;
//use App\Domain\ItemService;
//use App\UserInterface\HomeController;
//use App\UserInterface\UserContextInterfaceAdapter;
try {
    $controller = new App\Container()->get(App\UserInterface\HomeController::class);

    $vm = $controller->index();

    foreach($vm->items as $itemModel) {
        echo $itemModel->summaryText . "<br>";
    }
} catch (Throwable $exception) {
    echo 'Ошибка: ' . $exception->getMessage();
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

