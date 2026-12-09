<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\CategoryController;
use App\Controllers\ArticleController;
use App\Core\Application;
use App\Core\Database;
use App\Core\Router;
use App\Core\View;
use App\Repositories\ArticleRepository;
use App\Repositories\CategoryRepository;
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

$databaseConfig = require $root . '/src/config/database.php';
$pdo = Database::connect($databaseConfig);

$categoryRepository = new CategoryRepository($pdo);
$articleRepository = new ArticleRepository($pdo);

$homeController = new HomeController(
    $categoryRepository,
    $articleRepository,
    $view,
);


$categoryController = new CategoryController($categoryRepository, $articleRepository, $view);
$articleController = new ArticleController($articleRepository, $categoryRepository, $view);

$router = new Router();

$registerRoutes = require $root . '/src/routes/web.php';

$registerRoutes($router, $homeController, $categoryController, $articleController);

return new Application($router, $view);
