<?php

declare(strict_types=1);

namespace Tests\Support;

use App\Core\View;
use Smarty\Smarty;

trait CreatesView
{
    private string $templateDirectory;

    protected function createView(): View
    {
        $this->templateDirectory = sys_get_temp_dir() . '/blog-phpunit-' . bin2hex(random_bytes(8));
        mkdir($this->templateDirectory, 0700, true);
        $smarty = new Smarty();
        $smarty->setTemplateDir(dirname(__DIR__, 2) . '/src/resources/views');
        $smarty->setCompileDir($this->templateDirectory);
        $smarty->setCacheDir($this->templateDirectory);
        $smarty->setCaching(false);
        $smarty->setEscapeHtml(true);

        return new View($smarty);
    }

    protected function removeCompiledTemplates(): void
    {
        if (!isset($this->templateDirectory)) {
            return;
        }
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->templateDirectory, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST,
        );
        foreach ($iterator as $file) {
            $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }
        rmdir($this->templateDirectory);
    }
}
