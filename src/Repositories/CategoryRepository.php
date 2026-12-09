<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class CategoryRepository
{
    public function __construct(
        private readonly PDO $pdo,
    ) {}

    /**
     * @param int $id
     * @return array|null
     */
    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name, description FROM categories WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $category = $statement->fetch(PDO::FETCH_ASSOC);

        return $category === false ? null : $category;
    }

    /**
     * @return array
     */
    public function findWithPublishedArticles(): array
    {
        $statement = $this->pdo->query(
            'SELECT c.id, c.name, c.description
             FROM categories c
             WHERE EXISTS (
                 SELECT 1 FROM article_category ac
                 JOIN articles a ON a.id = ac.article_id
                 WHERE ac.category_id = c.id AND a.published_at <= NOW()
             )
             ORDER BY c.name ASC, c.id ASC'
        );

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @param int $articleId
     * @return array
     */
    public function findByArticle(int $articleId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT c.id, c.name, c.description
             FROM categories c
             JOIN article_category ac ON ac.category_id = c.id
             WHERE ac.article_id = :article_id
             ORDER BY c.name ASC, c.id ASC'
        );
        $statement->execute(['article_id' => $articleId]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}
