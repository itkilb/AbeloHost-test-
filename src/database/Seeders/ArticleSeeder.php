<?php

declare(strict_types=1);

namespace Database\Seeders;

use Faker\Generator;
use InvalidArgumentException;
use PDO;

final class ArticleSeeder
{
    public function __construct(
        private readonly PDO       $pdo,
        private readonly Generator $faker,
    ) {}

    public function run(
        array $categoryIds,
        int $count = 100,
    ): void {
        if ($categoryIds === [] || $count < 1) {
            throw new InvalidArgumentException(
                'Categories and positive article count are required.'
            );
        }

        $articleStatement = $this->pdo->prepare(
            'INSERT INTO articles (
                title,
                description,
                content,
                image,
                views,
                published_at
            ) VALUES (
                :title,
                :description,
                :content,
                :image,
                :views,
                :published_at
            )'
        );

        $relationStatement = $this->pdo->prepare(
            'INSERT INTO article_category (
                article_id,
                category_id
            ) VALUES (
                :article_id,
                :category_id
            )'
        );

        for ($i = 0; $i < $count; $i++) {
            $articleStatement->execute([
                'title' => $this->faker->sentence(6),
                'description' => $this->faker->paragraph(2),
                'content' => $this->faker->paragraphs(8, true),
                'image' => '/assets/images/placeholder.svg',
                'views' => $this->faker->numberBetween(0, 10000),
                'published_at' => $this->faker
                    ->dateTimeBetween('-1 year', 'now')
                    ->format('Y-m-d H:i:s'),
            ]);

            $articleId = (int) $this->pdo->lastInsertId();

            $selectedCategories = $this->faker->randomElements(
                $categoryIds,
                $this->faker->numberBetween(
                    1,
                    min(3, count($categoryIds))
                )
            );

            foreach ($selectedCategories as $categoryId) {
                $relationStatement->execute([
                    'article_id' => $articleId,
                    'category_id' => $categoryId,
                ]);
            }
        }
    }
}
