<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\ApiCategoryController;
use App\Controllers\HomeController;
use App\Controllers\CategoryController;
use App\Controllers\PostController;

// Настройка маршрутизации
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$segments = explode('/', trim($path, '/'));

if ($segments[0] === 'api') {
    if ($segments[1] === 'category' && isset($segments[2]) && $segments[3] === 'posts') {
        $categoryId = (int)$segments[2];
        (new ApiCategoryController())->getPosts($categoryId, $_GET['sort'] ?? 'date', $_GET['page'] ?? 1);
        exit;
    }
}

$controller = $segments[0] ?? 'home';
$action = $segments[1] ?? null;

switch ($controller) {
    case '':
    case 'home':
        (new HomeController())->index();
        break;

    case 'category':
        $categoryId = $action ?? 0;
        (new CategoryController())->show($categoryId, $_GET['sort'] ?? 'date', $_GET['page'] ?? 1);
        break;

    case 'post':
        $postId = $action ?? 0;
        (new PostController())->show($postId);
        break;

    default:
        http_response_code(404);
        echo "Page not found";
}