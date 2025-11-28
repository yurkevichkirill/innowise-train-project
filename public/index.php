<?php

declare(strict_types=1);

use App\Router;

require_once 'autoload.php';

try {
    $controller = new App\Container()->get(App\UserInterface\HomeController::class);

    $vm = $controller->index();

    foreach($vm->items as $itemModel) {
        echo $itemModel->summaryText . "<br>";
    }
} catch (Throwable $exception) {
    echo 'Error: ' . $exception->getMessage();
}
