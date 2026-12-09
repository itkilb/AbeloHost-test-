<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

final class MethodNotAllowedException extends RuntimeException
{
    public function __construct(
        private readonly array $allowedMethods,
    ) {
        parent::__construct('Method not allowed.');
    }

    public function getAllowedMethods(): array
    {
        return $this->allowedMethods;
    }
}