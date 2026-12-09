<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Exceptions\NotFoundException;
use App\Repositories\ArticleRepository;
use App\Repositories\CategoryRepository;

final class ArticleController
{
    public function __construct(
        private readonly ArticleRepository $articleRepository,
        private readonly CategoryRepository $categoryRepository,
        private readonly View $view,
    ) {}

    public function show(string $id): string
    {
        $articleId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($articleId === false) {
            throw new NotFoundException();
        }
        $article = $this->articleRepository->findPublishedById($articleId);
        if ($article === null) {
            throw new NotFoundException();
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
            $this->articleRepository->incrementViews($articleId);
            $article = $this->articleRepository->findPublishedById($articleId);
            if ($article === null) {
                throw new NotFoundException();
            }
        }

        return $this->view->render('article.tpl', [
            'article' => $article,
            'categories' => $this->categoryRepository->findByArticle($articleId),
            'relatedArticles' => $this->articleRepository->findRelated($articleId),
        ]);
    }
}
