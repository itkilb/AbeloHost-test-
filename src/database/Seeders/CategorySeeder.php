<?php

declare(strict_types=1);

namespace Database\Seeders;

use PDO;

final class CategorySeeder
{
    public function __construct(
        private readonly PDO $pdo,
    ) {}

    public function run(): array
    {
        $categories = [
            [
                'name' => 'PHP',
                'description' => 'Разработка приложений на PHP.',
            ],
            [
                'name' => 'JavaScript',
                'description' => 'Современная JavaScript-разработка.',
            ],
            [
                'name' => 'Backend',
                'description' => 'Серверная разработка.',
            ],
            [
                'name' => 'Frontend',
                'description' => 'Разработка интерфейсов.',
            ],
            [
                'name' => 'Databases',
                'description' => 'Работа с базами данных.',
            ],
            [
                'name' => 'DevOps',
                'description' => 'Инфраструктура и автоматизация.',
            ],
            [
                'name' => 'Architecture',
                'description' => 'Архитектура приложений.',
            ],
            [
                'name' => 'Security',
                'description' => 'Безопасность приложений.',
            ],
        ];

        $statement = $this->pdo->prepare(
            'INSERT INTO categories (name, description)
             VALUES (:name, :description)'
        );

        $categoryIds = [];

        foreach ($categories as $category) {
            $statement->execute($category);

            $categoryIds[] = (int) $this->pdo->lastInsertId();
        }

        return $categoryIds;
    }
}
