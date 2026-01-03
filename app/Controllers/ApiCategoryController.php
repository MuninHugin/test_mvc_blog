<?php
namespace App\Controllers;
use App\Models\Category;
use Smarty\Smarty;

class ApiCategoryController {
    public function getPosts($categoryId, $sort) {
        $posts = Category::getPosts($categoryId, $sort);

        $smarty = new Smarty();
        $smarty->setTemplateDir(__DIR__ . '/../views');
        $smarty->setCompileDir(__DIR__ . '/../../tmp');
        $smarty->assign('posts', $posts);
        echo $smarty->fetch('posts_list.tpl');
    }
}