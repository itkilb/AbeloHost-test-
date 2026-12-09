<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Core\Application;
use App\Core\Router;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;
use Tests\Support\CreatesView;

final class ApplicationTest extends TestCase
{
    use CreatesView;

    protected function tearDown(): void
    {
        $this->removeCompiledTemplates();
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    #[DataProvider('requests')]
    public function testHttpStatusBodyAndErrorTemplates(string $method, string $uri, int $status, string $body): void
    {
        $router = new Router();
        $router->get('/', static fn (): string => 'Home response');
        $router->get('/failure', static function (): string { throw new \RuntimeException('Private error details'); });
        $_SERVER['REQUEST_METHOD'] = $method;
        $_SERVER['REQUEST_URI'] = $uri;
        // Expected server exceptions are logged, never included in the response.
        ini_set('error_log', '/dev/null');
        $app = new Application($router, $this->createView());
        ob_start();
        try {
            $app->run();
            $html = ob_get_contents();
        } finally {
            ob_end_clean();
        }
        self::assertSame($status, http_response_code());
        if ($method === 'HEAD') {
            self::assertSame('', $html);
        } else {
            self::assertStringContainsString($body, $html);
        }
        self::assertStringNotContainsString('Private error details', $html);
    }

    public static function requests(): array
    {
        return [
            ['GET', '/', 200, 'Home response'],
            ['HEAD', '/', 200, ''],
            ['GET', '/missing', 404, 'Запрашиваемая страница не найдена'],
            ['HEAD', '/missing', 404, ''],
            ['POST', '/', 405, '405 Method Not Allowed'],
            ['GET', '/failure', 500, 'Произошла внутренняя ошибка сервера'],
            ['HEAD', '/failure', 500, ''],
        ];
    }
}
