<?php

declare(strict_types=1);

return [
    'host' => getenv('DB_HOST') ?: 'mysql',
    'port' => (int) (getenv('DB_PORT') ?: 3306),
    'database' => getenv('DB_DATABASE') ?: 'testing',
    'username' => getenv('DB_USERNAME') ?: 'testing',
    'password' => getenv('DB_PASSWORD') ?: '',
];
