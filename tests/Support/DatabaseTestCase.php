<?php

declare(strict_types=1);

namespace Tests\Support;

use PDO;
use PHPUnit\Framework\TestCase;

abstract class DatabaseTestCase extends TestCase
{
    protected PDO $pdo;
    private static ?PDO $connection = null;

    protected function setUp(): void
    {
        // Deliberately independent of DB_*: never connect to the application's database.
        if (self::$connection === null) {
            self::$connection = new PDO(
                'mysql:host=mysql-test;port=3306;dbname=blog_phpunit;charset=utf8mb4',
                'phpunit', 'phpunit',
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                 PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                 PDO::ATTR_EMULATE_PREPARES => false],
            );
            self::$connection->exec(file_get_contents(dirname(__DIR__, 2) . '/src/database/schema.sql'));
        }
        $this->pdo = self::$connection;
        $this->pdo->beginTransaction();
        $this->insertFixtures();
    }

    protected function tearDown(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }

    private function insertFixtures(): void
    {
        $this->pdo->exec("INSERT INTO categories (id, name, description) VALUES
            (1, 'PHP', 'PHP category'), (2, 'MySQL', 'MySQL category'),
            (3, 'Empty', 'Empty category'), (4, 'Future', 'Future only'),
            (5, 'Other', 'Unrelated category')");
        $insert = $this->pdo->prepare('INSERT INTO articles
            (id, title, description, content, image, views, published_at)
            VALUES (?, ?, ?, ?, ?, ?, ?)');
        for ($id = 1; $id <= 13; $id++) {
            $date = $id === 13 ? '2099-01-01 00:00:00' : sprintf('2020-01-%02d 00:00:00', $id);
            $insert->execute([$id, "Article {$id}", 'Description', "<script>alert(1)</script>\nSecond line", '/assets/images/placeholder.svg', 100 - $id, $date]);
            $this->pdo->exec("INSERT INTO article_category VALUES ({$id}, 1)");
        }
        $this->pdo->exec('INSERT INTO article_category VALUES (1,2),(2,2),(3,2),(13,4)');
        $insert->execute([14, 'Unrelated', 'Description', 'Text', '/assets/images/placeholder.svg', 0, '2020-01-14 00:00:00']);
        $this->pdo->exec('INSERT INTO article_category VALUES (14,5)');
    }

    protected function ids(array $rows): array
    {
        return array_map(static fn (array $row): int => (int) $row['id'], $rows);
    }
}
