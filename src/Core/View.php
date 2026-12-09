<?php

declare(strict_types=1);

namespace App\Core;

use Smarty\Smarty;

final class View
{
    public function __construct(
        private readonly Smarty $smarty,
    ) {}

    public function render(
        string $template,
        array $data = [],
    ): string {
        $view = $this->smarty->createTemplate($template);

        $view->assign($data);

        return $view->fetch();
    }
}
