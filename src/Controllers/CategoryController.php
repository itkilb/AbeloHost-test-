<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Exceptions\NotFoundException;
use App\Repositories\ArticleRepository;
use App\Repositories\CategoryRepository;

final class CategoryController
{
    private const PER_PAGE = 9;

    public function __construct(
        private readonly CategoryRepository $categoryRepository,
        private readonly ArticleRepository $articleRepository,
        private readonly View $view,
    ) {}

    public function show(string $id): string
    {
        $categoryId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($categoryId === false) {
            throw new NotFoundException();
        }
        $category = $this->categoryRepository->findById($categoryId);
        if ($category === null) {
            throw new NotFoundException();
        }

        $sort = ($_GET['sort'] ?? null) === 'views' ? 'views' : 'date';
        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $page = $page === false ? 1 : $page;
        $total = $this->articleRepository->countPublishedByCategory($categoryId);
        $totalPages = max(1, (int) ceil($total / self::PER_PAGE));
        if ($page > $totalPages) {
            throw new NotFoundException();
        }

        $articles = $this->articleRepository->findPublishedByCategory(
            $categoryId, $sort, self::PER_PAGE, ($page - 1) * self::PER_PAGE,
        );

        $pages = [];
        for ($number = max(1, $page - 2); $number <= min($totalPages, $page + 2); $number++) {
            $pages[] = $number;
        }

        return $this->view->render('category.tpl', [
            'category' => $category,
            'articles' => $articles,
            'sort' => $sort,
            'page' => $page,
            'total' => $total,
            'totalPages' => $totalPages,
            'pages' => $pages,
        ]);
    }
}
