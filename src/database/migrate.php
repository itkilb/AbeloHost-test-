<?php

declare(strict_types=1);

use App\Core\Database;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

try {
    $config = require dirname(__DIR__) . '/config/database.php';

    $pdo = Database::connect($config);

    $schema = file_get_contents(__DIR__ . '/schema.sql');

    if ($schema === false) {
        throw new RuntimeException('Unable to read schema.sql.');
    }

    $pdo->exec($schema);

    echo "Database schema created successfully." . PHP_EOL;

} catch (Throwable $exception) {
    fwrite(
        STDERR,
        'Migration failed: ' . $exception->getMessage() . PHP_EOL
    );

    exit(1);
}