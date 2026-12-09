<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Tests\Support\CreatesView;

final class ViewTest extends TestCase
{
    use CreatesView;

    protected function tearDown(): void
    {
        $this->removeCompiledTemplates();
    }

    public function testLayoutAndEmptyHomePageRenderWithoutOutput(): void
    {
        $view = $this->createView();
        ob_start();
        try {
            $html = $view->render('home.tpl', ['categories' => []]);
            $output = ob_get_contents();
        } finally {
            ob_end_clean();
        }
        self::assertSame('', $output);
        self::assertStringContainsString('<!DOCTYPE html>', $html);
        self::assertStringContainsString('Пока нет опубликованных статей.', $html);
        self::assertStringContainsString('/assets/css/app.css', $html);
    }

    public function testHtmlEscapingAndTemplateVariablesDoNotLeakBetweenRenders(): void
    {
        $view = $this->createView();
        $first = $view->render('category.tpl', [
            'category' => ['id' => 1, 'name' => '<script>alert(1)</script>', 'description' => 'Description'],
            'articles' => [], 'sort' => 'date', 'page' => 1, 'total' => 0,
            'totalPages' => 1, 'pages' => [1],
        ]);
        self::assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $first);
        self::assertStringNotContainsString('<script>alert(1)</script>', $first);
        $second = $view->render('home.tpl', ['categories' => []]);
        self::assertStringNotContainsString('alert(1)', $second);
    }

    public function testErrorTemplatesRender(): void
    {
        $view = $this->createView();
        self::assertStringContainsString('<h1>404</h1>', $view->render('errors/404.tpl'));
        self::assertStringContainsString('<h1>500</h1>', $view->render('errors/500.tpl'));
    }
}
