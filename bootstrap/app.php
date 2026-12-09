<?php

declare(strict_types=1);

use App\Core\Application;
use App\Core\Router;

require dirname(__DIR__) . '/vendor/autoload.php';

$router = new Router();

$registerRoutes = require dirname(__DIR__) . '/src/routes/web.php';

$registerRoutes($router);

return new Application($router);
