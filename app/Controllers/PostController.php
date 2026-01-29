<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Post;
use App\Utils\Sanitizer;
use Smarty;
use PDO;

final class PostController
{
    public function __construct(private PDO $pdo, private Smarty $smarty)
    {
    }

    public function show(string $slug): void
    {
        $post = Post::findBySlug($this->pdo, $slug);
        if (!$post) {
            http_response_code(404);
            $this->smarty->display('404.tpl');
            return;
        }

        Post::incrementViews($this->pdo, (int) $post['id']);
        $post['views'] = (int) $post['views'] + 1;
        $categories = Post::categories($this->pdo, (int) $post['id']);
        $categoryIds = array_map(static fn(array $c): int => (int) $c['id'], $categories);

        $this->smarty->assign('related', Post::related($this->pdo, (int) $post['id'], $categoryIds, 3));
        $relatedHtml = $this->smarty->fetch('partials/related.tpl');

        $post['body_html'] = Sanitizer::html((string) $post['body']);

        $this->smarty->assign('post', $post);
        $this->smarty->assign('categories', $categories);
        $this->smarty->assign('relatedHtml', $relatedHtml);
        $this->smarty->display('post.tpl');
    }
}
