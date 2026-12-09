<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Core\Router;
use App\Exceptions\MethodNotAllowedException;
use App\Exceptions\NotFoundException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RouterTest extends TestCase
{
    #[DataProvider('getRequests')]
    public function testGetRouteAndHeadFallback(string $method, string $uri): void
    {
        $router = new Router();
        $router->get('/category/{id}', static fn (string $id): string => 'Category ' . $id);
        self::assertSame('Category 42', $router->dispatch($method, $uri));
    }

    public static function getRequests(): array
    {
        return [
            ['GET', '/category/42'],
            ['get', '/category/42?sort=views&page=2'],
            ['GET', '/category/42/'],
            ['HEAD', '/category/42'],
        ];
    }

    public function testMultipleParametersArePassedInPathOrder(): void
    {
        $router = new Router();
        $router->get('/category/{category}/article/{article}', static fn (string $c, string $a): string => "$c:$a");
        self::assertSame('2:9', $router->dispatch('GET', '/category/2/article/9'));
    }

    public function testStaticRouteCharactersAreNotRegexOperators(): void
    {
        $router = new Router();
        $router->get('/feed.json', static fn (): string => 'feed');
        self::assertSame('feed', $router->dispatch('GET', '/feed.json'));
        $this->expectException(NotFoundException::class);
        $router->dispatch('GET', '/feedXjson');
    }

    public function testUnknownPathReturnsNotFoundEvenForPost(): void
    {
        $router = new Router();
        $router->get('/', static fn (): string => 'home');
        $this->expectException(NotFoundException::class);
        $router->dispatch('POST', '/missing');
    }

    public function testMethodNotAllowedContainsUniqueAllowedMethods(): void
    {
        $router = new Router();
        $router->get('/', static fn (): string => 'home');
        $router->add('POST', '/', static fn (): string => 'created');
        try {
            $router->dispatch('DELETE', '/');
            self::fail('Expected MethodNotAllowedException');
        } catch (MethodNotAllowedException $e) {
            self::assertSame(['GET', 'HEAD', 'POST'], $e->getAllowedMethods());
        }
    }

    public function testRegisteredPostHandlerIsCalled(): void
    {
        $router = new Router();
        $router->get('/', static fn (): string => 'home');
        $router->add('POST', '/', static fn (): string => 'created');
        self::assertSame('created', $router->dispatch('POST', '/'));
    }
}
