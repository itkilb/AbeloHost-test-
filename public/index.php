<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use Smarty\Smarty;

$smarty = new Smarty();
$smarty->setTemplateDir(dirname(__DIR__) . '/templates');
$smarty->setCompileDir(dirname(__DIR__) . '/var/templates_c');
$smarty->setCacheDir(dirname(__DIR__) . '/var/cache');
$smarty->setEscapeHtml(true);
$smarty->assign('title', 'Smarty + Rapira');
$smarty->assign('phpVersion', PHP_VERSION);
$smarty->display('index.tpl');
