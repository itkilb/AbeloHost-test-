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
    ) {}

    public function run(): void
    {
        try {
            $response = $this->router->dispatch(
                $_SERVER['REQUEST_METHOD'] ?? 'GET',
                $_SERVER['REQUEST_URI'] ?? '/'
            );

            http_response_code(200);

            echo $response;

        } catch (NotFoundException $exception) {
            http_response_code(404);

            echo '404 Not Found';

        } catch (MethodNotAllowedException $exception) {
            http_response_code(405);

            header(
                'Allow: ' . implode(
                    ', ',
                    $exception->getAllowedMethods()
                )
            );

            echo '405 Method Not Allowed';

        } catch (Throwable $exception) {
            error_log((string) $exception);

            http_response_code(500);

            echo '500 Internal Server Error';
        }
    }
}
