<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Controllers\ArticleController;
use App\Controllers\CategoryController;
use App\Controllers\HomeController;
use App\Exceptions\NotFoundException;
use App\Repositories\ArticleRepository;
use App\Repositories\CategoryRepository;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\CreatesView;
use Tests\Support\DatabaseTestCase;

final class ControllerTest extends DatabaseTestCase
{
    use CreatesView;

    private CategoryController $category;
    private ArticleController $article;
    private HomeController $home;
    private array $previousGet;
    private array $previousServer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->previousGet = $_GET;
        $this->previousServer = $_SERVER;
        $_GET = [];
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $view = $this->createView();
        $categories = new CategoryRepository($this->pdo);
        $articles = new ArticleRepository($this->pdo);
        $this->category = new CategoryController($categories, $articles, $view);
        $this->article = new ArticleController($articles, $categories, $view);
        $this->home = new HomeController($categories, $articles, $view);
    }

    protected function tearDown(): void
    {
        $_GET = $this->previousGet;
        $_SERVER = $this->previousServer;
        $this->removeCompiledTemplates();
        parent::tearDown();
    }

    public function testHomeDisplaysThreeCardsPerNonemptyCategory(): void
    {
        $html = $this->home->index();
        self::assertSame(3, substr_count($html, 'class="category-section"'));
        self::assertSame(7, substr_count($html, 'class="article-card"'));
        self::assertStringNotContainsString('Future only', $html);
        self::assertStringNotContainsString('Empty category', $html);
        self::assertStringContainsString('/category/1', $html);
    }

    public function testCategoryPaginationPreservesSortAndDoesNotOverlap(): void
    {
        $_GET = ['sort' => 'views'];
        $first = $this->category->show('1');
        self::assertSame(9, substr_count($first, 'class="article-card"'));
        self::assertStringContainsString('/article/1"', $first);
        self::assertStringNotContainsString('/article/10"', $first);
        $_GET['page'] = '2';
        $second = $this->category->show('1');
        self::assertSame(3, substr_count($second, 'class="article-card"'));
        self::assertStringContainsString('/article/10"', $second);
        self::assertStringNotContainsString('/article/1"', $second);
        self::assertStringContainsString('sort=views&amp;page=1', $second);
        self::assertStringContainsString('aria-current="page">2', $second);
    }

    #[DataProvider('invalidQueries')]
    public function testInvalidQueryFallsBackToFirstPageAndDateSorting(array $query): void
    {
        $_GET = $query;
        $html = $this->category->show('1');
        self::assertSame(9, substr_count($html, 'class="article-card"'));
        self::assertStringContainsString('/article/12"', $html);
        self::assertStringContainsString('value="date" selected', $html);
    }

    public static function invalidQueries(): array
    {
        return [
            [['page' => '-1', 'sort' => 'invalid']],
            [['page' => '0']],
            [['page' => 'abc']],
            [['page' => '999999999999999999999999']],
            [['page' => ['2'], 'sort' => ['views']]],
        ];
    }

    public function testOutOfRangePageReturnsNotFound(): void
    {
        $_GET = ['page' => '3'];
        $this->expectException(NotFoundException::class);
        $this->category->show('1');
    }

    public function testEmptyCategoryShowsMessageWithoutPagination(): void
    {
        $html = $this->category->show('3');
        self::assertStringContainsString('пока нет опубликованных статей', $html);
        self::assertStringNotContainsString('class="pagination"', $html);
    }

    #[DataProvider('missingPages')]
    public function testInvalidIdsAndMissingOrUnpublishedEntitiesReturnNotFound(string $controller, string $id): void
    {
        $this->expectException(NotFoundException::class);
        $this->{$controller}->show($id);
    }

    public static function missingPages(): array
    {
        $cases = [];
        foreach (['category', 'article'] as $controller) {
            foreach (['abc', '0', '-1', '999', '9999999999999999999999999'] as $id) {
                $cases[] = [$controller, $id];
            }
        }
        $cases[] = ['article', '13'];
        return $cases;
    }

    public function testArticleShowsEscapedContentCategoriesRelatedAndUpdatedViews(): void
    {
        $html = $this->article->show('1');
        self::assertStringContainsString('Просмотров: 100', $html);
        self::assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $html);
        self::assertStringNotContainsString('<script>alert(1)</script>', $html);
        self::assertStringContainsString('/category/1', $html);
        self::assertStringContainsString('/category/2', $html);
        self::assertSame(3, substr_count($html, 'class="article-card"'));
        self::assertStringNotContainsString('/article/14"', $html);
        $this->article->show('1');
        self::assertSame(101, (int) $this->pdo->query('SELECT views FROM articles WHERE id=1')->fetchColumn());
    }

    public function testHeadDoesNotIncrementViewsAndUnrelatedArticleHasNoRelatedBlock(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'HEAD';
        $html = $this->article->show('14');
        self::assertStringNotContainsString('related-title', $html);
        self::assertSame(0, (int) $this->pdo->query('SELECT views FROM articles WHERE id=14')->fetchColumn());
    }
}
