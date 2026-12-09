<?php

declare(strict_types=1);

use App\Core\Application;
use App\Core\Router;
use App\Core\View;
use Smarty\Smarty;

require dirname(__DIR__) . '/vendor/autoload.php';

$root = dirname(__DIR__);

$config = require $root . '/src/config/smarty.php';

$smarty = new Smarty();

$smarty->setTemplateDir($config['template_dir']);
$smarty->setCompileDir($config['compile_dir']);
$smarty->setCacheDir($config['cache_dir']);

$smarty->setCaching($config['caching']);
$smarty->setCompileCheck($config['compile_check']);
$smarty->setEscapeHtml($config['escape_html']);

$view = new View($smarty);

$router = new Router();

$registerRoutes = require $root . '/src/routes/web.php';

$registerRoutes($router, $view);

return new Application($router, $view);
