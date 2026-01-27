<?php
session_start();

require_once __DIR__ . '/../app/Config/app.php';
require_once __DIR__ . '/../app/Config/database.php';

spl_autoload_register(function ($class) {
    $baseDir = __DIR__ . '/../app/';
    $class = str_replace('\\', '/', $class);
    $file = $baseDir . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

use Core\Router;

$router = new Router();
require_once __DIR__ . '/../app/routes.php';

$router->dispatch();
