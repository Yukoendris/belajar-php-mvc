<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Yuko\Belajar\Php\Mvc\App\Router;
use Yuko\Belajar\Php\Mvc\Controller\HomeController;
use Yuko\Belajar\Php\Mvc\Controller\ProductController;
use Yuko\Belajar\Php\Mvc\Middleware\AuthMiddleware;

Router::add('GET', '/products/([0-9a-zA-Z]*)/categories/([0-9a-zA-Z]*)', ProductController::class, 'categories');

Router::add('GET', '/', HomeController::class, 'index');
Router::add('GET', '/hello', HomeController::class, 'hello', [AuthMiddleware::class]);
Router::add('GET', '/world', HomeController::class, 'world');

Router::run();