<?php

declare(strict_types=1);

use App\Core\Router;
use App\Core\View;

return static function (
    Router $router,
    View $view,
): void {
    $router->get(
        '/',
        static fn (): string => $view->render(
            'home.tpl',
            [
                'heading' => 'Добро пожаловать в DevBlog',
                'description' => 'Блог о разработке и технологиях.',
            ]
        )
    );

    $router->get(
        '/category/{id}',
        static fn (string $id): string => $view->render(
            'category.tpl',
            ['id' => $id]
        )
    );

    $router->get(
        '/article/{id}',
        static fn (string $id): string => $view->render(
            'article.tpl',
            ['id' => $id]
        )
    );
};
