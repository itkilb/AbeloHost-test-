<?php

declare(strict_types=1);

use App\Core\Database;
use Database\Seeders\ArticleSeeder;
use Database\Seeders\CategorySeeder;
use Faker\Factory;

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require dirname(__DIR__, 2) . '/vendor/autoload.php';

$pdo = null;

try {
    $config = require dirname(__DIR__) . '/config/database.php';

    $pdo = Database::connect($config);
    $faker = Factory::create('ru_RU');

    $reset = in_array('--reset', $argv, true);

    $pdo->beginTransaction();

    $hasCategories = (bool) $pdo
        ->query('SELECT EXISTS(SELECT 1 FROM categories)')
        ->fetchColumn();

    $hasArticles = (bool) $pdo
        ->query('SELECT EXISTS(SELECT 1 FROM articles)')
        ->fetchColumn();

    if ($hasCategories || $hasArticles) {
        if (!$reset) {
            throw new RuntimeException(
                'Database is not empty. Use --reset to replace data.'
            );
        }

        $pdo->exec('DELETE FROM article_category');
        $pdo->exec('DELETE FROM articles');
        $pdo->exec('DELETE FROM categories');
    }

    $categorySeeder = new CategorySeeder($pdo);
    $articleSeeder = new ArticleSeeder($pdo, $faker);

    $categoryIds = $categorySeeder->run();

    $articleCount = 100;

    $articleSeeder->run($categoryIds, $articleCount);

    $pdo->commit();

    echo "Database seeded successfully." . PHP_EOL;
    echo "Categories: " . count($categoryIds) . PHP_EOL;
    echo "Articles: " . $articleCount . PHP_EOL;

} catch (Throwable $exception) {
    if ($pdo !== null && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    fwrite(
        STDERR,
        'Seeding failed: ' . $exception->getMessage() . PHP_EOL
    );

    exit(1);
}
