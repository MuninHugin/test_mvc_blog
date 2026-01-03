<?php
namespace App\Controllers;

use App\Models\Category;
use App\Models\Post;
use Smarty\Smarty;

class HomeController {
    public function index() {
        $categories = Category::allWithPostsCount();
        $categoriesWithPosts = [];

        foreach ($categories as $cat) {
            $posts = Post::getLatestByCategory($cat['id']);
            $categoriesWithPosts[] = array_merge($cat, ['latest_posts' => $posts]);
        }

        $smarty = new Smarty();
        $smarty->setTemplateDir(__DIR__ . '/../views');
        $smarty->setCompileDir(__DIR__ . '/../../tmp');
        $smarty->assign('categories', $categoriesWithPosts);
        $smarty->display('home.tpl');
    }
}