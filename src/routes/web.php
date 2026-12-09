<?php

declare(strict_types=1);

use App\Controllers\ArticleController;
use App\Controllers\CategoryController;
use App\Controllers\HomeController;
use App\Core\Router;

return static function (
    Router $router,
    HomeController $homeController,
    CategoryController $categoryController,
    ArticleController $articleController,
): void {
    $router->get('/', [$homeController, 'index']);
    $router->get('/category/{id}', [$categoryController, 'show']);
    $router->get('/article/{id}', [$articleController, 'show']);
};
