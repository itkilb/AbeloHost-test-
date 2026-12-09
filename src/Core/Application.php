<?php

declare(strict_types=1);

namespace App\Core;

use App\Exceptions\MethodNotAllowedException;
use App\Exceptions\NotFoundException;
use Throwable;

final class Application
{
    public function __construct(
        private readonly Router $router,
        private readonly View $view,
    ) {}

    public function run(): void
    {
        header('Content-Type: text/html; charset=UTF-8');

        try {
            $response = $this->router->dispatch(
                $_SERVER['REQUEST_METHOD'] ?? 'GET',
                $_SERVER['REQUEST_URI'] ?? '/'
            );

            http_response_code(200);

            $this->output($response);

        } catch (NotFoundException $exception) {
            $this->renderError(404, '404 Not Found');

        } catch (MethodNotAllowedException $exception) {
            header(
                'Allow: ' . implode(
                    ', ',
                    $exception->getAllowedMethods()
                )
            );

            http_response_code(405);

            $this->output('405 Method Not Allowed');

        } catch (Throwable $exception) {
            error_log((string) $exception);

            $this->renderError(
                500,
                '500 Internal Server Error'
            );
        }
    }

    private function output(string $body): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
            echo $body;
        }
    }

    private function renderError(
        int $status,
        string $fallback,
    ): void {
        http_response_code($status);

        try {
            $this->output($this->view->render(
                "errors/{$status}.tpl"
            ));
        } catch (Throwable $exception) {
            error_log((string) $exception);

            $this->output($fallback);
        }
    }
}
