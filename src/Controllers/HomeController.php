<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Repositories\ArticleRepository;
use App\Repositories\CategoryRepository;

final class HomeController
{
    private const ARTICLES_PER_CATEGORY = 3;

    public function __construct(
        private readonly CategoryRepository $categoryRepository,
        private readonly ArticleRepository $articleRepository,
        private readonly View $view,
    ) {}

    public function index(): string
    {
        $categories = $this->categoryRepository
            ->findWithPublishedArticles();

        $articlesByCategory = $this->articleRepository
            ->findLatestByCategory(
                self::ARTICLES_PER_CATEGORY
            );

        foreach ($categories as $key => $category) {
            $categories[$key]['articles'] =
                $articlesByCategory[$category['id']] ?? [];
        }

        return $this->view->render('home.tpl', [
            'categories' => $categories,
        ]);
    }
}
