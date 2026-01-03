<?php
namespace App\Controllers;

use App\Models\Category;
use Smarty\Smarty;

class CategoryController {
    public function show($id, $sort) {
        $category = Category::find($id);
        if (!$category) {
            http_response_code(404);
            echo "Category not found";
            return;
        }

        $posts = Category::getPosts($id, $sort);

        $smarty = new Smarty();
        $smarty->setTemplateDir(__DIR__ . '/../views');
        $smarty->setCompileDir(__DIR__ . '/../../tmp');
        $smarty->assign([
            'category' => $category,
            'posts' => $posts,
            'sort' => $sort,
        ]);
        $smarty->display('category.tpl');
    }
}