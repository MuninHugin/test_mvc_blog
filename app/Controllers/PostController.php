<?php
namespace App\Controllers;

use App\Models\Post;
use Smarty\Smarty;

class PostController {
    public function show($id) {
        $post = Post::find($id);
        if (!$post) {
            http_response_code(404);
            echo "Post not found";
            return;
        }

        Post::incrementViews($id);
        $similar = Post::getSimilar($id);

        $smarty = new Smarty();
        $smarty->setTemplateDir(__DIR__ . '/../views');
        $smarty->setCompileDir(__DIR__ . '/../../tmp');
        $smarty->assign([
            'post' => $post,
            'similar' => $similar
        ]);
        $smarty->display('post.tpl');
    }
}