<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);

return [
    'template_dir' => $root . '/src/resources/views',
    'compile_dir' => $root . '/storage/smarty/compile',
    'cache_dir' => $root . '/storage/smarty/cache',
    'caching' => false,
    'compile_check' => true,
    'escape_html' => true,
];
