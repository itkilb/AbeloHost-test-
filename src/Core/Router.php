<?php

declare(strict_types=1);

namespace App\Core;

use App\Exceptions\MethodNotAllowedException;
use App\Exceptions\NotFoundException;

final class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function add(
        string $method,
        string $path,
        callable $handler,
    ): void {
        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $this->compile($path),
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $uri): string
    {
        $method = strtoupper($method);
        $path = parse_url($uri, PHP_URL_PATH);

        if (!is_string($path)) {
            throw new NotFoundException();
        }

        $path = $this->normalize($path);
        $allowedMethods = [];

        foreach ($this->routes as $route) {
            if (!preg_match($route['pattern'], $path, $matches)) {
                continue;
            }

            if ($route['method'] !== $method && !($method === 'HEAD' && $route['method'] === 'GET')) {
                $allowedMethods[] = $route['method'];
                if ($route['method'] === 'GET') {
                    $allowedMethods[] = 'HEAD';
                }

                continue;
            }

            $parameters = array_filter(
                $matches,
                'is_string',
                ARRAY_FILTER_USE_KEY
            );

            return ($route['handler'])(
                ...array_values($parameters)
            );
        }

        if ($allowedMethods !== []) {
            throw new MethodNotAllowedException(
                array_values(array_unique($allowedMethods))
            );
        }

        throw new NotFoundException();
    }

    private function compile(string $path): string
    {
        $path = $this->normalize($path);

        $segments = explode('/', $path);

        foreach ($segments as &$segment) {
            if (preg_match(
                '/^\{([a-zA-Z_][a-zA-Z0-9_]*)\}$/',
                $segment,
                $matches
            )) {
                $segment = '(?P<' . $matches[1] . '>[^/]+)';
            } else {
                $segment = preg_quote($segment, '~');
            }
        }

        unset($segment);

        return '~^' . implode('/', $segments) . '$~D';
    }

    private function normalize(string $path): string
    {
        return '/' . trim($path, '/');
    }
}
