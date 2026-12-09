<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Repositories\ArticleRepository;
use App\Repositories\CategoryRepository;
use InvalidArgumentException;
use Tests\Support\DatabaseTestCase;

final class RepositoryTest extends DatabaseTestCase
{
    public function testCategoriesExcludeEmptyAndFutureOnlyAndReturnArticleCategories(): void
    {
        $repo = new CategoryRepository($this->pdo);
        self::assertSame([2, 5, 1], $this->ids($repo->findWithPublishedArticles()));
        self::assertSame([2, 1], $this->ids($repo->findByArticle(1)));
        self::assertSame('Empty', $repo->findById(3)['name']);
        self::assertNull($repo->findById(999));
        self::assertSame([], $repo->findByArticle(999));
    }

    public function testHomepageHasThreeLatestArticlesForEachCategory(): void
    {
        $repo = new ArticleRepository($this->pdo);
        $grouped = $repo->findLatestByCategory();
        self::assertSame([12, 11, 10], $this->ids($grouped[1]));
        self::assertSame([3, 2, 1], $this->ids($grouped[2]));
        self::assertSame([14], $this->ids($grouped[5]));
        self::assertArrayNotHasKey(3, $grouped);
        self::assertArrayNotHasKey(4, $grouped);
        self::assertSame([12], $this->ids($repo->findLatestByCategory(1)[1]));
    }

    public function testSortingPaginationAndCountsExcludeFuturePublications(): void
    {
        $repo = new ArticleRepository($this->pdo);
        self::assertSame(12, $repo->countPublishedByCategory(1));
        self::assertSame(0, $repo->countPublishedByCategory(999));
        self::assertSame([12, 11, 10], $this->ids($repo->findPublishedByCategory(1, 'date', 3)));
        self::assertSame([1, 2, 3], $this->ids($repo->findPublishedByCategory(1, 'views', 3)));
        self::assertSame([4, 5, 6], $this->ids($repo->findPublishedByCategory(1, 'views', 3, 3)));
        self::assertSame([], $repo->findPublishedByCategory(1, 'date', 9, 100));
        self::assertSame([], $repo->findPublishedByCategory(3));
        self::assertSame([12, 11, 10], $this->ids($repo->findPublishedByCategory(1, 'views; DROP TABLE articles', 3)));
    }

    public function testEqualDatesAndViewsHaveDeterministicIdOrdering(): void
    {
        $this->pdo->exec("UPDATE articles SET published_at='2020-02-01', views=200 WHERE id IN (1,2)");
        $repo = new ArticleRepository($this->pdo);
        self::assertSame([2, 1], $this->ids($repo->findPublishedByCategory(1, 'date', 2)));
        self::assertSame([2, 1], $this->ids($repo->findPublishedByCategory(1, 'views', 2)));
    }

    public function testRelatedArticlesExcludeSelfFutureUnrelatedAndDuplicates(): void
    {
        $repo = new ArticleRepository($this->pdo);
        self::assertSame([12, 11, 10], $this->ids($repo->findRelated(1)));
        $all = $this->ids($repo->findRelated(1, 20));
        self::assertSame(range(12, 2), $all);
        self::assertSame($all, array_values(array_unique($all)));
        self::assertSame([], $repo->findRelated(14));
        self::assertSame([], $repo->findRelated(999));
    }

    public function testArticleDetailsAndAtomicViewIncrements(): void
    {
        $repo = new ArticleRepository($this->pdo);
        self::assertNull($repo->findPublishedById(13));
        self::assertNull($repo->findPublishedById(999));
        self::assertStringContainsString('Second line', $repo->findPublishedById(1)['content']);
        $repo->incrementViews(1);
        $repo->incrementViews(1);
        self::assertSame(101, (int) $repo->findPublishedById(1)['views']);
        $repo->incrementViews(13);
        $repo->incrementViews(999);
        self::assertSame(87, (int) $this->pdo->query('SELECT views FROM articles WHERE id=13')->fetchColumn());
    }

    public function testInvalidPaginationIsRejected(): void
    {
        $repo = new ArticleRepository($this->pdo);
        foreach ([fn () => $repo->findLatestByCategory(0),
            fn () => $repo->findRelated(1, -1),
            fn () => $repo->findPublishedByCategory(1, 'date', 0),
            fn () => $repo->findPublishedByCategory(1, 'date', 9, -1)] as $call) {
            try {
                $call();
                self::fail('Invalid pagination accepted');
            } catch (InvalidArgumentException $e) {
                self::assertNotSame('', $e->getMessage());
            }
        }
    }
}
