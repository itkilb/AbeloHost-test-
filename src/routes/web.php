<?php

declare(strict_types=1);

use App\Core\Router;

return static function (Router $router): void {
    $router->get(
        '/',
        static fn (): string => 'Home page'
    );

    $router->get(
        '/category/{id}',
        static fn (string $id): string =>
            'Category ID: ' . htmlspecialchars(
                $id,
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            )
    );

    $router->get(
        '/article/{id}',
        static fn (string $id): string =>
            'Article ID: ' . htmlspecialchars(
                $id,
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            )
    );
};
