<?php

declare(strict_types=1);

namespace App\Repositories;

use InvalidArgumentException;
use PDO;

final class ArticleRepository
{
    private const SUMMARY_COLUMNS =
        'a.id, a.image, a.title, a.description, a.views, a.published_at';

    public function __construct(
        private readonly PDO $pdo,
    ) {}

    /**
     * @param int $id
     * @return array|null
     */
    public function findPublishedById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, image, title, description, content, views,
                    published_at, created_at, updated_at
             FROM articles WHERE id = :id AND published_at <= NOW()'
        );
        $statement->execute(['id' => $id]);
        $article = $statement->fetch(PDO::FETCH_ASSOC);

        return $article === false ? null : $article;
    }

    /**
     * @param int $limitPerCategory
     * @return array
     */
    public function findLatestByCategory(int $limitPerCategory = 3): array
    {
        $this->validateLimit($limitPerCategory);

        $statement = $this->pdo->prepare(
            'SELECT category_id, id, image, title, description, views, published_at
             FROM (
                 SELECT ac.category_id, ' . self::SUMMARY_COLUMNS . ',
                        ROW_NUMBER() OVER (
                            PARTITION BY ac.category_id
                            ORDER BY a.published_at DESC, a.id DESC
                        ) AS position_in_category
                 FROM articles a
                 JOIN article_category ac ON ac.article_id = a.id
                 WHERE a.published_at <= NOW()
             ) ranked
             WHERE position_in_category <= :limit
             ORDER BY category_id ASC, published_at DESC, id DESC'
        );
        $statement->bindValue(':limit', $limitPerCategory, PDO::PARAM_INT);
        $statement->execute();

        $grouped = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $article) {
            $categoryId = (int) $article['category_id'];
            unset($article['category_id']);
            $grouped[$categoryId][] = $article;
        }

        return $grouped;
    }

    /**
     * @param int $categoryId
     * @return int
     */
    public function countPublishedByCategory(int $categoryId): int
    {
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) FROM articles a
             JOIN article_category ac ON ac.article_id = a.id
             WHERE ac.category_id = :category_id AND a.published_at <= NOW()'
        );
        $statement->execute(['category_id' => $categoryId]);

        return (int) $statement->fetchColumn();
    }

    /**
     * @param int $categoryId
     * @param string $sort
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function findPublishedByCategory(
        int $categoryId,
        string $sort = 'date',
        int $limit = 9,
        int $offset = 0,
    ): array {
        $this->validateLimit($limit);
        if ($offset < 0) {
            throw new InvalidArgumentException('Offset must not be negative.');
        }

        $orderBy = match ($sort) {
            'views' => 'a.views DESC, a.id DESC',
            default => 'a.published_at DESC, a.id DESC',
        };

        $statement = $this->pdo->prepare(
            'SELECT ' . self::SUMMARY_COLUMNS . '
             FROM articles a
             JOIN article_category ac ON ac.article_id = a.id
             WHERE ac.category_id = :category_id AND a.published_at <= NOW()
             ORDER BY ' . $orderBy . ' LIMIT :limit OFFSET :offset'
        );
        $statement->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @param int $articleId
     * @param int $limit
     * @return array
     */
    public function findRelated(int $articleId, int $limit = 3): array
    {
        $this->validateLimit($limit);

        $statement = $this->pdo->prepare(
            'SELECT ' . self::SUMMARY_COLUMNS . '
             FROM articles a
             WHERE a.id <> :excluded_id AND a.published_at <= NOW()
               AND EXISTS (
                   SELECT 1 FROM article_category candidate
                   JOIN article_category current_article
                     ON current_article.category_id = candidate.category_id
                   WHERE candidate.article_id = a.id
                     AND current_article.article_id = :article_id
               )
             ORDER BY a.published_at DESC, a.id DESC
             LIMIT :limit'
        );
        $statement->bindValue(':excluded_id', $articleId, PDO::PARAM_INT);
        $statement->bindValue(':article_id', $articleId, PDO::PARAM_INT);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @param int $articleId
     * @return void
     */
    public function incrementViews(int $articleId): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE articles SET views = views + 1
             WHERE id = :id AND published_at <= NOW()'
        );
        $statement->execute(['id' => $articleId]);
    }

    /**
     * @param int $limit
     * @return void
     */
    private function validateLimit(int $limit): void
    {
        if ($limit < 1) {
            throw new InvalidArgumentException('Limit must be positive.');
        }
    }
}
